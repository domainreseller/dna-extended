<?php

use Illuminate\Database\Capsule\Manager as Capsule;

require_once __DIR__ . '/../migration.php';

$migration = new \DNA_Extended\migration();
\DNA_Extended\migration::install();

$action = $_SERVER['REQUEST_METHOD'] === 'POST' ? (string) ($_POST['migrationaction'] ?? '') : '';

if ($action !== '') {
    $ok = false;
    if ($action === 'save') {
        $migration->saveSettings($_POST);
        $ok = true;
    }
    if ($action === 'code') {
        $ok = $migration->enterCode($_POST['id'] ?? 0, $_POST['code'] ?? '');
    }
    if ($action === 'renew') {
        $ok = $migration->renewInstead($_POST['id'] ?? 0);
    }
    if ($action === 'retry') {
        $ok = $migration->retry($_POST['id'] ?? 0);
    }
    if ($action === 'close') {
        $ok = $migration->close($_POST['id'] ?? 0);
    }
    $controlleroutput['status'] = $ok ? 'success' : 'error';
} else {
    $controlleroutput['migration'] = $migration->settings();
    $controlleroutput['registrars_in_use'] = Capsule::table('tbldomains')
        ->where('status', 'Active')->where('registrar', '!=', '')->where('registrar', '!=', 'domainnameapi')
        ->selectRaw('registrar, COUNT(*) AS total')->groupBy('registrar')->orderBy('total', 'desc')->get();
    // The transfer code never leaves the server.
    $controlleroutput['rows'] = Capsule::table(\DNA_Extended\migration::TABLE)
        ->select('id', 'domain_id', 'domain', 'old_registrar', 'old_expiry', 'status', 'message', 'updated_at')
        
        // Domains that wait for a decision come first.
        ->orderByRaw("CASE WHEN status IN ('problem', 'needs_code') THEN 0 ELSE 1 END")->orderBy('updated_at', 'desc')->limit(200)->get();
}
