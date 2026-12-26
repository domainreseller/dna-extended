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


$a = new DNA($dnasettings['API_UserName'], $dnasettings['API_Password']);
$dnaConfig = function_exists('dnaextended_config') ? dnaextended_config() : [];
if (method_exists($a, 'setClientInfo')) { $a->setClientInfo('dnaextended', isset($dnaConfig['version']) ? (string) $dnaConfig['version'] : ''); }

$reseller_details = $a->GetResellerDetails();

$controlleroutput = $reseller_details;

