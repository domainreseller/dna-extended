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
 * does not work out, the domain is renewed at its old registrar as usual: the
 * customer has paid, so the domain has to be extended one way or the other.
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
    // renewing     being renewed at the old registrar instead
    const OPEN = ['queued', 'needs_code', 'transferring', 'renewing'];

    // Days before expiry at which a transfer that has not started is given up.
    const LAST_START_DAYS = 5;
    const MAX_ATTEMPTS    = 8;
    const CODE_WAIT_DAYS  = 3;
    const TRANSFER_DAYS   = 14;

    /** @var array|null */
    private $settings = null;

    public static function install()
    {
        if (Capsule::schema()->hasTable(self::TABLE)) {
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
                'days'        => max(self::LAST_START_DAYS + 5, (int) ($raw['DNAmigrationDays'] ?? 15)),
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
            'DNAmigrationDays'        => (string) max(self::LAST_START_DAYS + 5, (int) ($input['days'] ?? 15)),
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
        if ($this->settings()['mode'] === 'off') {
            return null;
        }

        $domain = Capsule::table('tbldomains')->where('id', (int) ($params['domainid'] ?? 0))->first();
        if (!$domain) {
            return null;
        }

        self::install();

        $open = Capsule::table(self::TABLE)->where('domain_id', $domain->id)->whereIn('status', self::OPEN)->first();
        if ($open) {
            // Our own fallback renewal comes through this hook as well.
            return $open->status === 'renewing'
                ? null
                : ['abortWithError' => 'The domain is being moved to Domain Name API. Renew it after the transfer.'];
        }

        $reason = $this->ineligible($domain, (int) ($params['regperiod'] ?? $domain->registrationperiod));

        if ($this->settings()['mode'] === 'test') {
            logActivity('DNA Extended (test mode): ' . $domain->domain . ($reason === null
                ? ' would be moved from ' . $domain->registrar . ' to Domain Name API. Renewed as usual.'
                : ' would not be moved: ' . $reason), $domain->userid);
            return null;
        }
        if ($reason !== null) {
            return null;
        }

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
        logActivity('DNA Extended: ' . $domain->domain . ' was queued to move from ' . $domain->registrar . ' to Domain Name API.', $domain->userid);

        return ['abortWithSuccess' => true];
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
            return 'only ' . $left . ' days until expiry';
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
                $this->step($row);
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
        if ($row->status === 'renewing') {
            $this->renewAtOldRegistrar($row);
        } elseif ($row->status === 'transferring') {
            $this->followTransfer($row, $domain);
        } else {
            $this->startTransfer($row);
        }
    }

    private function startTransfer($row)
    {
        $left = self::daysLeft($row->old_expiry);
        if ($left === null || $left <= self::LAST_START_DAYS) {
            $this->fallback($row, 'Too close to the expiry date. ' . $row->message);
            return;
        }
        if ($row->status === 'needs_code' && !$row->code) {
            if (strtotime($row->created_at) < time() - self::CODE_WAIT_DAYS * 86400) {
                $this->fallback($row, 'No transfer code was entered.');
            } else {
                $this->save($row, [], 60);
            }
            return;
        }
        if ($row->attempts >= self::MAX_ATTEMPTS) {
            $this->fallback($row, $row->message);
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
            $this->fallback($row, $blocked === null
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
                $this->save($row, ['status' => 'needs_code', 'message' => $message], 60);
                $this->alert($row, $message);
                return;
            }
        }

        $check = $dna->checkTransfer($row->domain, $code);
        if (($check['result'] ?? '') !== 'OK') {
            if (isset($check['data']) && !$check['data']['AuthCodeIsValid'] && $check['data']['AuthCodeIsRequired'] && !$check['data']['TransferLock']) {
                $message = 'The transfer code is not valid. Enter the correct one.';
                $this->save($row, ['status' => 'needs_code', 'code' => null, 'message' => $message], 60);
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

    private function followTransfer($row, $domain)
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
            $this->fallback($row, 'The transfer did not complete (' . $status . ').');
            return;
        }

        // Renewing at the old registrar during a running transfer could cost twice or be
        // refused, so a transfer that hangs is a decision for a person.
        $left = self::daysLeft($row->old_expiry);
        if (strtotime((string) $row->transfer_started) < time() - self::TRANSFER_DAYS * 86400 || $left <= 3) {
            $this->alert($row, 'The transfer has not completed yet and needs your attention. ' . $left . ' days until the old expiry date.');
        }
        $this->save($row, ['message' => $status !== '' ? $status : self::error($details)], 360);
    }

    /**
     * Give the domain back to its old registrar and renew it there.
     */
    public function fallback($row, $reason, $touched = true)
    {
        $this->restoreRegistrar($row);
        if ($touched) {
            $this->protect($row);
        }
        $row->status   = 'renewing';
        $row->attempts = 0;
        $this->save($row, ['status' => 'renewing', 'code' => null, 'attempts' => 0, 'message' => trim($reason)]);
        $this->renewAtOldRegistrar($row);
    }

    private function renewAtOldRegistrar($row)
    {
        if ($row->renew_called) {
            // The last run ended before the answer arrived. Renewing again could charge twice.
            $this->save($row, ['status' => 'failed', 'message' => 'The renewal at ' . $row->old_registrar . ' has no known result. Check it by hand.']);
            $this->alert($row, 'The renewal at ' . $row->old_registrar . ' has no known result. Check it by hand.', true);
            return;
        }

        $reason = (string) Capsule::table(self::TABLE)->where('id', $row->id)->value('message');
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
        $this->save($row, ['status' => 'failed', 'renew_called' => 0, 'message' => 'Not moved and not renewed: ' . $error]);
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
            'status' => 'queued', 'code' => $encrypted, 'attempts' => 0, 'alerted' => 0,
            'next_try' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]) > 0;
    }

    public function renewInstead($id)
    {
        $row = Capsule::table(self::TABLE)->where('id', (int) $id)->whereIn('status', ['queued', 'needs_code'])->first();
        if (!$row) {
            return false;
        }
        // The next cron run sees no attempts left and renews at the old registrar.
        return Capsule::table(self::TABLE)->where('id', $row->id)->where('status', $row->status)->update([
            'status' => 'queued', 'attempts' => self::MAX_ATTEMPTS, 'message' => 'Renewal was chosen by an admin.',
            'next_try' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]) > 0;
    }

    #endregion

    #region Helpers

    private function restoreRegistrar($row)
    {
        Capsule::table('tbldomains')->where('id', $row->domain_id)
            ->update(['registrar' => $row->old_registrar, 'status' => 'Active']);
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
