<?php
/**
 * Created by PhpStorm.
 * User: bunyaminakcay
 * Project name dna-extended
 * 28.04.2023 02:17
 * Bünyamin AKÇAY <bunyamin@bunyam.in>
 */

use Illuminate\Database\Capsule\Manager as Capsule;
use \DomainNameApi\DomainNameAPI_PHPLibrary as DNA;


$a = new DNA($dnasettings['API_UserName'], $dnasettings['API_Password'], $dnasettings['API_TestMode'] ?? false);
if (method_exists($a, 'setClientInfo')) { $a->setClientInfo('dnaextended', function_exists('dnaextended_config') ? (string) (dnaextended_config()['version'] ?? '') : ''); }

$reseller_details = $a->GetResellerDetails();

$controlleroutput = $reseller_details;


$per_page = 10;
$page     = max(0, (int) ($_POST['page'] ?? 0));

$controlleroutput['activity']       = [];
$controlleroutput['activity_error'] = '';
$controlleroutput['activity_page']  = $page;
$controlleroutput['activity_pages'] = 1;

if ($reseller_details['result'] === 'OK') {
    try {
        $activity = $a->getTransactions($per_page, $page);
    } catch (\Throwable $e) {
        $activity = ['result' => 'ERROR', 'error' => ['Message' => $e->getMessage()]];
    }
    if ($activity['result'] === 'OK') {
        $controlleroutput['activity']       = $activity['data']['Transactions'];
        $controlleroutput['activity_pages'] = max(1, (int) ceil($activity['TotalCount'] / $per_page));
    } else {
        $controlleroutput['activity_error'] = $module::errorText($activity);
    }
}
