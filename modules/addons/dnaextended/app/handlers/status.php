<?php

use Illuminate\Database\Capsule\Manager as Capsule;

require_once __DIR__ . '/../migration.php';

// Problems shown in the band above every page, see checkStatus() in module.js.
$lang = $module->getLanguage();

// The API may be slow or unreachable; do not keep the other pages waiting for the session.
session_write_close();
\DomainNameApi\DNARest::$DEFAULT_TIMEOUT = 15;

$controlleroutput['problems'] = [];

$problem = $module->connectionProblem($dnasettings);
if ($problem !== null) {
    $controlleroutput['problems'][] = [
        'level'  => 'danger',
        'title'  => $lang['band_connection'],
        'text'   => $problem['message'],
        'hint'   => $lang['band_hint_' . $problem['type']],
        'target' => '',
    ];
}

if (Capsule::schema()->hasTable(\DNA_Extended\migration::TABLE)) {
    $waiting = Capsule::table(\DNA_Extended\migration::TABLE)->whereIn('status', ['problem', 'needs_code'])->count();
    if ($waiting > 0) {
        $controlleroutput['problems'][] = [
            'level'  => 'warning',
            'title'  => $lang['nav_migration'],
            'text'   => sprintf($lang['band_moves_waiting'], $waiting),
            'hint'   => '',
            'target' => 'migration',
        ];
    }
}

// The domain list is a local copy: say so when it could not be refreshed or nothing refreshes it.
if ($problem === null) {
    $last = Capsule::table('tblconfiguration')->where('setting', 'DNADomainSyncLastPage')->value('updated_at');
    $text = $hint = '';
    if (!empty($dnasettings['DNADomainSyncError'])) {
        $text = sprintf($lang['band_sync_failed'], $dnasettings['DNADomainSyncError']);
    } elseif (empty($last) || strtotime($last) < strtotime('-2 days')) {
        $text = sprintf($lang['band_sync_old'], $last ?: '-');
        $hint = $lang['band_hint_sync'];
    }
    if ($text !== '') {
        $controlleroutput['problems'][] = [
            'level'  => 'warning',
            'title'  => $lang['nav_domains'],
            'text'   => $text,
            'hint'   => $hint,
            'target' => 'settings',
        ];
    }
}
