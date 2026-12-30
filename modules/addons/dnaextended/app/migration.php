<?php

namespace DNA_Extended;

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Moves a domain to Domain Name API when the customer pays its renewal.
 *
 * The renewal hook only puts the domain in a queue and tells WHMCS that the
 * renewal is taken care of; it runs while a payment is being processed, so it
 * must be quick. The cron then turns off lock and ID protection at the old
 * registrar, gets the transfer code and starts the transfer. When any of that
 * does not work out, the domain waits for the decision of an admin and is tried
 * again every day. It is never renewed at its old registrar on its own.
 *
 * Do not load app/module.php or app/app.php from here. They bring the addon's
 * own copy of the API library, and the registrar module loads a second copy of
 * the same classes in the same request.
 */
class migration
{
    const TABLE = 'mod_dnaextended_migrations';

    // queued       waiting for the cron: unlock, get the code, start the transfer
    // needs_code   the old registrar did not return a code, an admin has to enter it
    // transferring the transfer runs at Domain Name API
    // problem      not moved, an admin has to decide
    // renewing     an admin chose to renew it at the old registrar
    const OPEN = ['queued', 'needs_code', 'transferring', 'problem', 'renewing'];

    // An admin can decide about these; a running transfer or renewal is left alone.
    const DECIDABLE = ['queued', 'needs_code', 'problem'];

    const DEFAULT_DAYS  = 15;
    const MAX_ATTEMPTS  = 8;
    const TRANSFER_DAYS = 8;
    // An undecided domain is reported every day from this many days before expiry.
    const REMIND_DAYS   = 5;
    const DAY           = 1440;

    /** @var array|null */
    private $settings = null;

    public static function install()
    {
        if (Capsule::schema()->hasTable(self::TABLE)) {
            if (!Capsule::schema()->hasColumn(self::TABLE, 'auto_retry')) {
                Capsule::schema()->table(self::TABLE, function ($table) {
                    $table->tinyInteger('auto_retry')->default(1);
                });
            }
            return;
        }
        Capsule::schema()->create(self::TABLE, function ($table) {
            $table->increments('id');
            $table->integer('domain_id')->index();
            $table->string('domain', 255);
            $table->string('old_registrar', 64);
            $table->date('old_expiry');
            $table->tinyInteger('had_privacy')->default(0);
            $table->text('code')->nullable();
            $table->string('status', 32)->index();
            $table->string('message', 500)->nullable();
            $table->integer('attempts')->default(0);
            $table->tinyInteger('renew_called')->default(0);
            $table->tinyInteger('alerted')->default(0);
            $table->tinyInteger('auto_retry')->default(1);
            $table->dateTime('next_try')->nullable();
            $table->dateTime('claimed_until')->nullable();
            $table->dateTime('transfer_started')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    #region Settings

    public function settings()
    {
        if ($this->settings === null) {
            $rows = Capsule::table('tblconfiguration')->where('setting', 'LIKE', 'DNAmigration%')->get();
            $raw  = [];
            foreach ($rows as $row) {
                $raw[$row->setting] = $row->value;
            }
            $mode = $raw['DNAmigrationMode'] ?? 'off';
            $this->settings = [
                'mode'        => in_array($mode, ['off', 'test', 'live'], true) ? $mode : 'off',
                'days'        => self::days($raw['DNAmigrationDays'] ?? ''),
                'registrars'  => self::csv($raw['DNAmigrationRegistrars'] ?? ''),
                'tlds'        => self::csv($raw['DNAmigrationTlds'] ?? 'com,net,org,info,biz'),
                'nameservers' => self::csv($raw['DNAmigrationNameservers'] ?? ''),
            ];
        }
        return $this->settings;
    }

    public function saveSettings(array $input)
    {
        $values = [
            'DNAmigrationMode'        => in_array($input['mode'] ?? '', ['test', 'live'], true) ? $input['mode'] : 'off',
            'DNAmigrationDays'        => (string) self::days($input['days'] ?? ''),
            'DNAmigrationRegistrars'  => implode(',', self::csv($input['registrars'] ?? '')),
            'DNAmigrationTlds'        => implode(',', self::csv($input['tlds'] ?? '')),
            'DNAmigrationNameservers' => implode(',', self::csv($input['nameservers'] ?? '')),
        ];
        foreach ($values as $setting => $value) {
            Capsule::table('tblconfiguration')->updateOrInsert(
                ['setting' => $setting],
                ['value' => $value, 'updated_at' => date('Y-m-d H:i:s')]
            );
        }
        $this->settings = null;
    }

    /** 0 is a valid choice, an empty field is not. */
    private static function days($value)
    {
        return is_numeric($value) ? max(0, (int) $value) : self::DEFAULT_DAYS;
    }

    public static function csv($text)
    {
        $list = preg_split('/[\s,;]+/', strtolower((string) $text), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_unique(array_filter(array_map(function ($item) {
            return trim(preg_replace('/[^a-z0-9._-]/', '', $item), '.');
        }, $list))));
    }

    #endregion

    /**
     * PreRegistrarRenewDomain. Returns null to let WHMCS renew as usual.
     */
    public function onRenew(array $params)
    {
        $domain = Capsule::table('tbldomains')->where('id', (int) ($params['domainid'] ?? 0))->first();
        if (!$domain) {
            return null;
        }

        // Checked even when the feature is off: a domain in the queue has been paid for.
        $open = Capsule::schema()->hasTable(self::TABLE)
            ? Capsule::table(self::TABLE)->where('domain_id', $domain->id)->whereIn('status', self::OPEN)->first()
            : null;
        if ($open) {
            // The renewal chosen by an admin comes through this hook as well.
            return $open->status === 'renewing'
                ? null
                : ['abortWithError' => 'The domain is being moved to Domain Name API. See DNA Extended > Domain Move.'];
        }

        if ($this->settings()['mode'] === 'off') {
            return null;
        }

        self::install();

        $reason = $this->ineligible($domain, (int) ($params['regperiod'] ?? $domain->registrationperiod));

        if ($this->settings()['mode'] === 'test') {
            logActivity('DNA Extended (test mode): ' . $domain->domain . ($reason === null
                ? ' would be moved from ' . $domain->registrar . ' to Domain Name API. Renewed as usual.'
                : ' would not be moved: ' . $reason), $domain->userid);
            return null;
        }
        if ($reason !== null) {
            $this->recordSkipped($domain, $reason);
            return null;
        }

        try {
            Capsule::table(self::TABLE)->insert([
                'domain_id'     => $domain->id,
                'domain'        => $domain->domain,
                'old_registrar' => $domain->registrar,
                'old_expiry'    => $domain->expirydate,
                'had_privacy'   => $domain->idprotection ? 1 : 0,
                'status'        => 'queued',
                'next_try'      => date('Y-m-d H:i:s'),
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Never fall through to a renewal at the old registrar.
            logActivity('DNA Extended: ' . $domain->domain . ' could not be queued: ' . $e->getMessage(), $domain->userid);
            return ['abortWithError' => 'The domain could not be queued to move to Domain Name API. It was not renewed.'];
        }
        logActivity('DNA Extended: ' . $domain->domain . ' was queued to move to Domain Name API. No renewal was sent to ' . $domain->registrar . '.', $domain->userid);

        return ['abortWithSuccess' => true];
    }

    /**
     * AfterRegistrar* hooks: they only run when a registrar module was really called,
     * so the activity log shows what was sent for a domain and what was not.
     */
    public function logCall($function, array $vars)
    {
        $domain = Capsule::table('tbldomains')->where('id', (int) ($vars['params']['domainid'] ?? 0))->first();
        if (!$domain || !Capsule::schema()->hasTable(self::TABLE)) {
            return;
        }
        $renewal = $function === 'RenewDomain' && $this->settings()['mode'] !== 'off'
            && in_array(strtolower((string) $domain->registrar), $this->settings()['registrars'], true);
        if (!$renewal && !Capsule::table(self::TABLE)->where('domain_id', $domain->id)->whereIn('status', self::OPEN)->exists()) {
            return;
        }
        // The answer can hold the transfer code, so only its error is written.
        $results = $vars['results'] ?? null;
        $error   = is_array($results) ? self::error($results) : '';
        $detail  = '';
        if ($function === 'SaveRegistrarLock') {
            // The API of WHMCS sends an empty value to unlock.
            $detail = ($vars['params']['lockenabled'] ?? '') === 'locked' ? ' (locked)' : ' (unlocked)';
        } elseif ($function === 'IDProtectToggle') {
            $detail = empty($vars['params']['protectenable']) ? ' (off)' : ' (on)';
        }
        if (empty($vars['functionExists'])) {
            $error = 'not supported by the module';
        }
        logActivity('DNA Extended: ' . $domain->domain . ': ' . $domain->registrar . ' > ' . $function . $detail . ': '
            . ($error === '' ? 'OK' : mb_substr($error, 0, 300)), $domain->userid);
    }

    /** Shows on the page why a domain of a selected registrar was not moved. */
    private function recordSkipped($domain, $reason)
    {
        if (!in_array(strtolower((string) $domain->registrar), $this->settings()['registrars'], true)) {
            return;
        }
        $now  = date('Y-m-d H:i:s');
        $time = strtotime((string) $domain->expirydate);
        Capsule::table(self::TABLE)->updateOrInsert(
            ['domain_id' => $domain->id, 'status' => 'skipped'],
            [
                'domain'        => $domain->domain,
                'old_registrar' => $domain->registrar,
                'old_expiry'    => $time && $time > 0 ? date('Y-m-d', $time) : '1970-01-01',
                'message'       => 'Left to ' . $domain->registrar . ' for renewal: ' . mb_substr($reason, 0, 400),
                'created_at'    => $now,
                'updated_at'    => $now,
            ]
        );
    }

    /**
     * Why the domain must be renewed at its registrar, or null when it can move.
     */
    public function ineligible($domain, $years)
    {
        $s   = $this->settings();
        $tld = strtolower(substr(strrchr((string) $domain->domain, '.') ?: '', 1));

        if ((string) $domain->registrar === '' || $domain->registrar === 'domainnameapi') {
            return 'not at another registrar';
        }
        if (!in_array(strtolower($domain->registrar), $s['registrars'], true)) {
            return 'registrar ' . $domain->registrar . ' is not selected';
        }
        if ($domain->status !== 'Active') {
            return 'domain is not active';
        }
        // .tr is transferred by a different process.
        if ($tld === 'tr' || !in_array($tld, $s['tlds'], true)) {
            return 'extension .' . $tld . ' is not selected';
        }
        // A transfer extends the domain by exactly one year.
        if ((int) $years !== 1) {
            return 'renewal is for ' . (int) $years . ' years';
        }
        $left = self::daysLeft($domain->expirydate);
        if ($left === null) {
            return 'expiry date is unknown';
        }
        if ($left < $s['days']) {
            return $left . ' days until expiry, the minimum is ' . $s['days'];
        }
        $registered = strtotime((string) $domain->registrationdate);
        if (!$registered || $registered > time() - 60 * 86400) {
            return 'registered or transferred less than 60 days ago';
        }
        $failed = Capsule::table(self::TABLE)->where('domain_id', $domain->id)
            ->whereIn('status', ['renewed', 'failed'])
            ->where('updated_at', '>', date('Y-m-d H:i:s', time() - 90 * 86400))->first();
        if ($failed) {
            return 'an earlier attempt did not work out: ' . $failed->message;
        }
        return null;
    }

    public static function daysLeft($date)
    {
        $time = strtotime((string) $date);
        return !$time || $time < 86400 ? null : (int) floor(($time - strtotime(date('Y-m-d'))) / 86400);
    }

    /**
     * Cron: takes every open domain one step further. Switching the feature off
     * stops new domains only; the ones already paid for are finished.
     */
    public function process($limit = 20)
    {
        if (!Capsule::schema()->hasTable(self::TABLE)) {
            return;
        }
        self::install();
        $now  = date('Y-m-d H:i:s');
        $rows = Capsule::table(self::TABLE)->whereIn('status', self::OPEN)
            ->where(function ($q) use ($now) {
                $q->whereNull('next_try')->orWhere('next_try', '<=', $now);
            })->orderBy('next_try')->limit($limit)->get();

        foreach ($rows as $row) {
            // One cron at a time per domain; a crashed run frees it after 30 minutes.
            $claimed = Capsule::table(self::TABLE)->where('id', $row->id)->where('status', $row->status)
                ->where(function ($q) use ($now) {
                    $q->whereNull('claimed_until')->orWhere('claimed_until', '<', $now);
                })->update(['claimed_until' => date('Y-m-d H:i:s', time() + 1800)]);
            if (!$claimed) {
                continue;
            }
            try {
                // An admin may have decided between the query and the claim.
                $this->step(Capsule::table(self::TABLE)->where('id', $row->id)->first());
            } catch (\Throwable $e) {
                $this->save($row, ['message' => $e->getMessage()], 60);
            }
            Capsule::table(self::TABLE)->where('id', $row->id)->update(['claimed_until' => null]);
        }
    }

    private function step($row)
    {
        $domain = Capsule::table('tbldomains')->where('id', $row->domain_id)->first();
        if (!$domain) {
            $this->save($row, ['status' => 'failed', 'message' => 'The domain was deleted from WHMCS.']);
            return;
        }
        // WHMCS added the year when the hook reported success, but nothing is renewed yet.
        if (in_array($row->status, self::DECIDABLE, true)) {
            Capsule::table('tbldomains')->where('id', $row->domain_id)->update(['expirydate' => $row->old_expiry]);
        }
        if ($row->status === 'renewing') {
            $this->renewAtOldRegistrar($row);
        } elseif ($row->status === 'transferring') {
            $this->followTransfer($row);
        } elseif ($row->status === 'problem' || ($row->status === 'needs_code' && !$row->code)) {
            $this->waitForDecision($row);
        } else {
            $this->startTransfer($row);
        }
    }

    /** Runs once a day per domain. */
    private function waitForDecision($row)
    {
        $left = self::daysLeft($row->old_expiry);
        if ($left !== null && $left <= self::REMIND_DAYS && $left >= -self::REMIND_DAYS) {
            $this->alert($row, 'Paid, but neither moved nor renewed. Days until expiry: ' . $left . '. ' . $row->message, true);
        }
        if ($row->status === 'problem' && $row->auto_retry) {
            $this->save($row, ['status' => 'queued', 'attempts' => 0]);
            return;
        }
        $this->save($row, [], self::DAY);
    }

    private function startTransfer($row)
    {
        if ($row->attempts >= self::MAX_ATTEMPTS) {
            $this->problem($row, $row->message);
            return;
        }

        $dna = $this->client();

        // An earlier run may have started the transfer without seeing the answer.
        if ($row->attempts > 0 && $this->statusAtDna($dna, $row->domain) === 'WaitingForIncomingTransfer') {
            $this->transferStarted($row);
            return;
        }
        $this->save($row, ['attempts' => ++$row->attempts], 30);

        $blocked = $this->oldNameserver($row);
        if ($blocked !== '') {
            $this->problem($row, $blocked === null
                ? 'The nameservers of the domain could not be read.'
                : 'The domain uses the nameserver ' . $blocked . ' of the old registrar.', false);
            return;
        }

        // Some registrars do not support one of the two; the transfer check below decides.
        $this->api('DomainUpdateLockingStatus', ['domainid' => $row->domain_id, 'lockstatus' => false]);
        if ($row->had_privacy) {
            $this->api('DomainToggleIdProtect', ['domainid' => $row->domain_id, 'idprotect' => false]);
        }

        $code = $row->code ? (string) ($this->api('DecryptPassword', ['password2' => $row->code])['password'] ?? '') : '';
        if ($code === '') {
            $answer = $this->api('DomainRequestEPP', ['domainid' => $row->domain_id]);
            $code   = trim(html_entity_decode((string) ($answer['eppcode'] ?? ''), ENT_QUOTES));
            if ($code === '') {
                $message = 'Enter the transfer code. ' . (self::error($answer) ?: $row->old_registrar . ' did not return it; it may have been sent by e-mail.');
                $this->save($row, ['status' => 'needs_code', 'message' => $message], self::DAY);
                $this->alert($row, $message);
                return;
            }
        }

        $check = $dna->checkTransfer($row->domain, $code);
        if (($check['result'] ?? '') !== 'OK') {
            if (isset($check['data']) && !$check['data']['AuthCodeIsValid'] && $check['data']['AuthCodeIsRequired'] && !$check['data']['TransferLock']) {
                $message = 'The transfer code is not valid. Enter the correct one.';
                $this->save($row, ['status' => 'needs_code', 'code' => null, 'message' => $message], self::DAY);
                $this->alert($row, $message);
                return;
            }
            // Turning the lock off can take a while to reach the registry.
            $this->save($row, ['status' => 'queued', 'message' => self::error($check)], 30);
            return;
        }

        // The registrar module of WHMCS starts the transfer, so the domain has to be on it.
        Capsule::table('tbldomains')->where('id', $row->domain_id)->update(['registrar' => 'domainnameapi']);
        $answer = $this->api('DomainTransfer', ['domainid' => $row->domain_id, 'eppcode' => $code]);
        if (($answer['result'] ?? '') === 'success' || $this->statusAtDna($dna, $row->domain) === 'WaitingForIncomingTransfer') {
            $this->transferStarted($row);
            return;
        }

        $this->restoreRegistrar($row);
        $this->save($row, ['status' => 'queued', 'message' => self::error($answer)], 60);
    }

    private function transferStarted($row)
    {
        Capsule::table('tbldomains')->where('id', $row->domain_id)
            ->update(['registrar' => 'domainnameapi', 'status' => 'Pending Transfer']);
        $this->save($row, [
            'status'           => 'transferring',
            'code'             => null,
            'attempts'         => 0,
            'message'          => 'Transfer started.',
            'transfer_started' => date('Y-m-d H:i:s'),
        ], 360);
        logActivity('DNA Extended: the transfer of ' . $row->domain . ' to Domain Name API has started.');
    }

    private function followTransfer($row)
    {
        $dna = $this->client();
        $dna->syncFromRegistry($row->domain);
        $details = $dna->getDetails($row->domain);
        $status  = ($details['result'] ?? '') === 'OK' ? (string) $details['data']['Status'] : '';

        if ($status === 'Active') {
            $update = ['registrar' => 'domainnameapi', 'status' => 'Active'];
            $expiry = strtotime((string) ($details['data']['Dates']['Expiration'] ?? ''));
            if ($expiry) {
                $update['expirydate'] = date('Y-m-d', $expiry);
            }
            Capsule::table('tbldomains')->where('id', $row->domain_id)->update($update);
            $this->protect($row);
            $this->save($row, ['status' => 'completed', 'message' => 'Moved to Domain Name API.']);
            logActivity('DNA Extended: ' . $row->domain . ' was moved to Domain Name API.');
            return;
        }

        if ($status !== '' && (stripos($status, 'TransferCancel') === 0 || in_array($status, ['TransferredOut', 'Deleted'], true))) {
            // Somebody may have cancelled it on purpose, so it is not started again by itself.
            $this->problem($row, 'The transfer did not complete (' . $status . ').', true, false);
            return;
        }

        $left = self::daysLeft($row->old_expiry);
        if (strtotime((string) $row->transfer_started) < time() - self::TRANSFER_DAYS * 86400 || ($left !== null && $left < 0)) {
            $this->alert($row, 'The transfer has not completed yet and needs your attention. Old expiry date: ' . $row->old_expiry . '.');
        }
        $this->save($row, ['message' => $status !== '' ? $status : self::error($details)], 360);
    }

    /**
     * Give the domain back to its old registrar and wait for an admin.
     */
    private function problem($row, $reason, $touched = true, $retry = true)
    {
        $this->restoreRegistrar($row);
        if ($touched) {
            $this->protect($row);
        }
        $reason = trim((string) $reason);
        $this->save($row, [
            'status' => 'problem', 'code' => null, 'attempts' => 0, 'auto_retry' => $retry ? 1 : 0, 'message' => $reason,
        ], self::DAY);
        $this->alert($row, 'Not moved, your decision is needed. ' . $reason);
    }

    private function renewAtOldRegistrar($row)
    {
        if ($row->renew_called) {
            // The last run ended before the answer arrived. Renewing again could charge twice.
            $this->save($row, ['status' => 'failed', 'message' => 'The renewal at ' . $row->old_registrar . ' has no known result. Check it by hand.']);
            $this->alert($row, 'The renewal at ' . $row->old_registrar . ' has no known result. Check it by hand.', true);
            return;
        }

        $reason = (string) $row->message;
        if ((int) $row->attempts === 0) {
            $this->restoreRegistrar($row);
            $this->protect($row);
        }
        $this->save($row, ['renew_called' => 1]);
        $answer = $this->api('DomainRenew', ['domainid' => $row->domain_id, 'regperiod' => 1]);

        if (($answer['result'] ?? '') === 'success') {
            $this->save($row, ['status' => 'renewed', 'renew_called' => 0]);
            logActivity('DNA Extended: ' . $row->domain . ' was renewed at ' . $row->old_registrar . ' instead of moving. ' . $reason);
            return;
        }

        $row->attempts++;
        $error = self::error($answer);
        if ($row->attempts < self::MAX_ATTEMPTS) {
            $this->save($row, ['renew_called' => 0, 'attempts' => $row->attempts, 'message' => $reason], 60);
            $this->alert($row, 'The renewal at ' . $row->old_registrar . ' failed and will be tried again: ' . $error);
            return;
        }
        $this->save($row, [
            'status' => 'problem', 'renew_called' => 0, 'attempts' => 0, 'auto_retry' => 0, 'message' => 'The renewal failed: ' . $error,
        ], self::DAY);
        $this->alert($row, 'The domain was paid for but could be neither moved nor renewed: ' . $error, true);
    }

    #region Admin actions. They only change the row; the cron does the work.

    public function enterCode($id, $code)
    {
        $code = trim((string) $code);
        if ($code === '') {
            return false;
        }
        $encrypted = $this->api('EncryptPassword', ['password2' => $code])['password'] ?? '';
        return $encrypted !== '' && Capsule::table(self::TABLE)->where('id', (int) $id)->where('status', 'needs_code')->update([
            'status' => 'queued', 'code' => $encrypted, 'attempts' => 0, 'alerted' => 0, 'auto_retry' => 1,
            'next_try' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]) > 0;
    }

    public function renewInstead($id)
    {
        return $this->decide($id, self::DECIDABLE, [
            'status' => 'renewing', 'code' => null, 'attempts' => 0, 'renew_called' => 0, 'alerted' => 0,
            'message' => 'Renewal was chosen by an admin.',
        ]);
    }

    public function retry($id)
    {
        return $this->decide($id, ['problem'], ['status' => 'queued', 'attempts' => 0, 'alerted' => 0, 'auto_retry' => 1]);
    }

    /** The admin took care of the domain by hand. */
    public function close($id)
    {
        $row    = Capsule::table(self::TABLE)->where('id', (int) $id)->first();
        $closed = $this->decide($id, self::DECIDABLE, ['status' => 'closed', 'code' => null, 'message' => 'Closed by an admin.']);
        if ($closed && $row->message === null) {
            // The cron has not seen it yet: take back the year WHMCS added.
            Capsule::table('tbldomains')->where('id', $row->domain_id)->update(['expirydate' => $row->old_expiry]);
        }
        return $closed;
    }

    /** Refused while the cron works on the domain; its result would overwrite the decision. */
    private function decide($id, array $from, array $values)
    {
        $now = date('Y-m-d H:i:s');
        return Capsule::table(self::TABLE)->where('id', (int) $id)->whereIn('status', $from)
            ->where(function ($q) use ($now) {
                $q->whereNull('claimed_until')->orWhere('claimed_until', '<', $now);
            })->update($values + ['next_try' => $now, 'updated_at' => $now]) > 0;
    }

    #endregion

    #region Helpers

    private function restoreRegistrar($row)
    {
        Capsule::table('tbldomains')->where('id', $row->domain_id)
            ->update(['registrar' => $row->old_registrar, 'status' => 'Active', 'expirydate' => $row->old_expiry]);
    }

    /** Lock, and ID protection if the customer had it, at the current registrar. */
    private function protect($row)
    {
        $this->api('DomainUpdateLockingStatus', ['domainid' => $row->domain_id, 'lockstatus' => true]);
        if ($row->had_privacy) {
            $this->api('DomainToggleIdProtect', ['domainid' => $row->domain_id, 'idprotect' => true]);
        }
    }

    /**
     * The old registrar may stop serving DNS for a domain that left it. Returns
     * the nameserver that belongs to it, '' when there is none, or null when
     * the nameservers could not be found out.
     */
    private function oldNameserver($row)
    {
        $answer = $this->api('DomainGetNameservers', ['domainid' => $row->domain_id]);
        $list   = array_filter(array_map(function ($i) use ($answer) {
            return strtolower(trim((string) ($answer['ns' . $i] ?? '')));
        }, range(1, 5)));
        if (!$list) {
            $list = $this->lookupNameservers($row->domain);
        }
        if (!$list) {
            return null;
        }
        foreach ($list as $ns) {
            foreach (array_merge($this->settings()['nameservers'], [strtolower($row->old_registrar)]) as $needle) {
                if (strpos($ns, $needle) !== false) {
                    return $ns;
                }
            }
        }
        return '';
    }

    protected function lookupNameservers($domain)
    {
        $records = @dns_get_record($domain, DNS_NS);
        return array_map('strtolower', array_column(is_array($records) ? $records : [], 'target'));
    }

    private function statusAtDna($dna, $domain)
    {
        $details = $dna->getDetails($domain);
        return ($details['result'] ?? '') === 'OK' ? (string) ($details['data']['Status'] ?? '') : '';
    }

    /** Client of the registrar module's own library copy, see the class comment. */
    protected function client()
    {
        if (!class_exists('\DomainNameApi\DomainNameAPI_PHPLibrary', false)) {
            $file = ROOTDIR . '/modules/registrars/domainnameapi/lib/dna.php';
            if (!is_file($file)) {
                throw new \Exception('The Domain Name API registrar module is not installed.');
            }
            require_once $file;
        }
        $p = [];
        foreach (Capsule::table('tblregistrars')->where('registrar', 'domainnameapi')->get() as $row) {
            $p[$row->setting] = $this->api('DecryptPassword', ['password2' => $row->value])['password'] ?? '';
        }
        if (empty($p['API_UserName']) || empty($p['API_Password'])) {
            throw new \Exception('The Domain Name API registrar module is not configured.');
        }
        return new \DomainNameApi\DomainNameAPI_PHPLibrary($p['API_UserName'], $p['API_Password'], $p['API_TestMode'] ?? false);
    }

    private function api($command, array $values)
    {
        $answer = localAPI($command, $values);
        return is_array($answer) ? $answer : [];
    }

    private static function error($answer)
    {
        $error = $answer['error'] ?? ($answer['message'] ?? '');
        if (is_array($error)) {
            $error = $error['Message'] ?? '';
        }
        return trim((string) $error);
    }

    private function save($row, array $values, $minutes = 0)
    {
        if (isset($values['message'])) {
            $values['message'] = mb_substr($values['message'], 0, 490);
        }
        $values['next_try']   = date('Y-m-d H:i:s', time() + $minutes * 60);
        $values['updated_at'] = date('Y-m-d H:i:s');
        Capsule::table(self::TABLE)->where('id', $row->id)->update($values);
    }

    /** Tells the admins once per problem; $force for a final failure. */
    private function alert($row, $text, $force = false)
    {
        logActivity('DNA Extended: ' . $row->domain . ': ' . $text);
        if (!$force && !Capsule::table(self::TABLE)->where('id', $row->id)->where('alerted', 0)->update(['alerted' => 1])) {
            return;
        }
        $this->api('SendAdminEmail', [
            'customsubject' => 'Domain move: ' . $row->domain,
            'custommessage' => htmlspecialchars($row->domain . ': ' . $text, ENT_QUOTES),
            'type'          => 'system',
        ]);
    }

    #endregion
}
