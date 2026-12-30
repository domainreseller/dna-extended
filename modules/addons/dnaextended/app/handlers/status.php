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
