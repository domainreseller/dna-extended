<?php

/**
 * Created by PhpStorm.
 * User: Bunyamin
 * Project name kriweb
 * 12.04.2017 00:34
 * Bünyamin AKÇAY <bunyamin@bunyam.in>
 */

use Illuminate\Database\Capsule\Manager as Capsule;

// Domains at other registrars: move them here instead of renewing (off by default).
add_hook('PreRegistrarRenewDomain', 1, function ($vars) {
    require_once __DIR__ . '/app/migration.php';
    try {
        $answer = (new \DNA_Extended\migration())->onRenew((array) ($vars['params'] ?? $vars));
    } catch (\Throwable $e) {
        logActivity('DNA Extended: ' . $e->getMessage());
        $answer = null;
    }
    if ($answer !== null) {
        return $answer;
    }
});

add_hook('AfterCronJob', 1, function () {
    require_once __DIR__ . '/app/migration.php';
    try {
        (new \DNA_Extended\migration())->process();
    } catch (\Throwable $e) {
        logActivity('DNA Extended: ' . $e->getMessage());
    }
});

foreach (['SaveRegistrarLock', 'IDProtectToggle', 'GetEPPCode', 'RenewDomain', 'TransferDomain'] as $function) {
    // Depending on the caller WHMCS adds "Failed" to the name when the call did not work.
    foreach (['', 'Failed'] as $suffix) {
        add_hook('AfterRegistrar' . $function . $suffix, 1, function ($vars) use ($function) {
            require_once __DIR__ . '/app/migration.php';
            try {
                (new \DNA_Extended\migration())->logCall($function, (array) $vars);
            } catch (\Throwable $e) {
                logActivity('DNA Extended: ' . $e->getMessage());
            }
        });
    }
}
