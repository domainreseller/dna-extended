<?php
/**
 * Created by PhpStorm.
 * User: bunyaminakcay
 * Project name: dna-extended
 * 17.04.2023 01:17
 * Bünyamin AKÇAY <bunyamin@bunyam.in>
 */


$_ADDONLANG['nav_dashboard']                     = "Dashboard";
$_ADDONLANG['nav_balance']                       = "Kontostand & Zahlungen";
$_ADDONLANG['nav_domains']                       = "Alle Domains";
$_ADDONLANG['nav_settings']                      = "Einstellungen";
$_ADDONLANG['dash_lastsync']                     = "Zuletzt synchronisierte Domains";
$_ADDONLANG['dash_incoming']                     = "Neueste eingehende Transfers";
$_ADDONLANG['dash_outgoing']                     = "Neueste ausgehende Transfers";
$_ADDONLANG['dash_syscheck']                     = "Neueste Systemprüfung";
$_ADDONLANG['balance_info']                      = "Reseller-Info";
$_ADDONLANG['balance_info_id']                   = "ID";
$_ADDONLANG['balance_info_name']                 = "Name";
$_ADDONLANG['balance_info_status']               = "Status";
$_ADDONLANG['balance_status']                    = "Kontostand-Status";
$_ADDONLANG['balance_activity']                  = "Kontostand-Aktivität";
$_ADDONLANG['domains_list']                      = "Domainliste";
$_ADDONLANG['domains_list_domain']               = "Domain";
$_ADDONLANG['domains_list_status']               = "Status";
$_ADDONLANG['domains_list_client']               = "Kunde";
$_ADDONLANG['warning_assigned_to_domain']        = "Domain hat keine WHMCS-Einträge";
$_ADDONLANG['warning_assigned_to_domainnameapi'] = "Domain-Registrar ist nicht DomainNameApi";
$_ADDONLANG['warning_equal_expirydate']          = "Ablaufzeit der Domain stimmt nicht mit WHMCS überein";
$_ADDONLANG['text_search_client']                = "Nach Kunde suchen...";
$_ADDONLANG['syncinfo']                          = "Angezeigte Domain(s) werden nach Status, Ablaufdatum und Registrar synchronisiert.";
$_ADDONLANG['loading']                           = "Laden...";
$_ADDONLANG['btn_import']                        = "Importieren";
$_ADDONLANG['btn_sync']                          = "Synchronisieren";
$_ADDONLANG['btn_contact']                       = "Kontakt festlegen";
$_ADDONLANG['btn_ns']                            = "Nameserver festlegen";
$_ADDONLANG['btn_lock']                          = "Sperre festlegen";
$_ADDONLANG['btn_approve']                       = "Genehmigen (Ausgehender Transfer)";
$_ADDONLANG['btn_reject']                        = "Ablehnen (Ausgehender Transfer)";
$_ADDONLANG['btn_cancel']                        = "Abbrechen (Eingehender Transfer)";
$_ADDONLANG['btn_filter_by_status']              = "Nach Status filtern";
$_ADDONLANG['required_filters_error']            = "Pflichtfelder müssen ausgefüllt werden";
$_ADDONLANG['domains']                           = "Domain(s)";
$_ADDONLANG['domain']                            = "Domain";
$_ADDONLANG['values_with']                       = "Werte entsprechen denen des \"Registranten\"";
$_ADDONLANG['client']                            = "Kunde";
$_ADDONLANG['sync']                              = "Synchronisieren";
$_ADDONLANG['nstxt']                             = "NS";
$_ADDONLANG['type']                              = "Typ";
$_ADDONLANG['locktype']                          = "Sperrstatus";
$_ADDONLANG['privacy_protection']                = "Datenschutz";
$_ADDONLANG['thieft_protection']                 = "Diebstahlschutz";
$_ADDONLANG['enabled']                           = "Aktiviert";
$_ADDONLANG['disabled']                          = "Deaktiviert";
$_ADDONLANG['cancel_warning']                    = "Diese eingehenden Transfers werden abgebrochen";
$_ADDONLANG['reject_warning']                    = "Diese ausgehenden Transfers werden abgelehnt";
$_ADDONLANG['approve_warning']                   = "Diese ausgehenden Transfers werden genehmigt";
$_ADDONLANG['manually_run_cron']                 = "Cron manuell ausführen";
$_ADDONLANG['cron_started']                      = "Manuelles Cron-Lauf gestartet";
$_ADDONLANG['automation_settings']               = "Automatisierungseinstellungen";
$_ADDONLANG['cron_settings']                     = "Cron-Einstellungen";
$_ADDONLANG['cron_status']                       = "Cron-Status";
$_ADDONLANG['cron_last_run']                     = "Letzte Ausführung";
$_ADDONLANG['processing_record']                 = "Verarbeite Eintrag";
$_ADDONLANG['exclude_deleted']                   = "Gelöschte Einträge ausschließen";
$_ADDONLANG['records']                           = "Einträge";
$_ADDONLANG['save']                              = "Speichern";
$_ADDONLANG['something_went_wrong']              = "Etwas ist schiefgegangen";

$_ADDONLANG['nav_migration']                  = "Domain Move";
$_ADDONLANG['mig_intro']                     = "When a customer pays the renewal of a domain that is at one of the selected registrars, the domain is not renewed there but moved to Domain Name API. If there is a problem, the domain waits here for your decision and is tried again every day. Domains that do not meet the criteria are renewed at their registrar and listed here with the reason.";
$_ADDONLANG['mig_mode']                       = "Mode";
$_ADDONLANG['mig_mode_off']                   = "Off";
$_ADDONLANG['mig_mode_test']                  = "Test: only write to the activity log";
$_ADDONLANG['mig_mode_live']                  = "On";
$_ADDONLANG['mig_registrars']                 = "Move from these registrar modules (comma separated)";
$_ADDONLANG['mig_days']                       = "Move only if at least this many days are left until expiry";
$_ADDONLANG['mig_tlds']                       = "Extensions";
$_ADDONLANG['mig_nameservers']                = "Do not move domains whose nameserver contains (comma separated)";
$_ADDONLANG['mig_domain']                     = "Domain";
$_ADDONLANG['mig_from']                       = "From";
$_ADDONLANG['mig_expiry']                     = "Old expiry date";
$_ADDONLANG['mig_status']                     = "Status";
$_ADDONLANG['mig_code']                       = "Transfer code";
$_ADDONLANG['mig_renew']                     = "Renew at old registrar";
$_ADDONLANG['mig_empty']                      = "No domains yet.";
$_ADDONLANG['mig_confirm_live']               = "From now on renewals of the selected registrars will be moved to Domain Name API. Continue?";
$_ADDONLANG['mig_st_queued']                  = "Queued";
$_ADDONLANG['mig_st_needs_code']              = "Transfer code needed";
$_ADDONLANG['mig_st_transferring']            = "Transfer in progress";
$_ADDONLANG['mig_st_renewing']                = "Being renewed";
$_ADDONLANG['mig_st_completed']               = "Moved";
$_ADDONLANG['mig_st_renewed']                 = "Renewed at old registrar";
$_ADDONLANG['mig_st_failed']                  = "Failed";
$_ADDONLANG['mig_retry']                     = "Try the move again";
$_ADDONLANG['mig_close']                     = "Close";
$_ADDONLANG['mig_confirm_close']             = "The domain will be neither moved nor renewed. Close it only if you took care of it by hand. Continue?";
$_ADDONLANG['mig_st_problem']                = "Problem, your decision is needed";
$_ADDONLANG['mig_st_skipped']                = "Not within the criteria, not moved";
$_ADDONLANG['mig_st_closed']                 = "Closed by hand";

$_ADDONLANG['band_connection']                 = "Cannot connect to Domain Name API";
$_ADDONLANG['band_check_again']                = "Check again";
$_ADDONLANG['band_open']                       = "Open";
$_ADDONLANG['band_page_failed']                = "The page could not be loaded.";
$_ADDONLANG['band_no_balance']                 = "The account details could not be read from Domain Name API.";
$_ADDONLANG['band_moves_waiting']              = "%d domain(s) are waiting for your decision.";
$_ADDONLANG['band_hint_config']                = "Enter the Reseller ID and the API Key in the Domain Name API registrar module settings.";
$_ADDONLANG['band_hint_ip']                    = "Add the IP address of this server to the allowed IP list in your Domain Name API reseller panel.";
$_ADDONLANG['band_hint_credentials']           = "Check the Reseller ID, the API Key and the test mode in the Domain Name API registrar module settings.";
$_ADDONLANG['band_hint_network']               = "This server cannot reach Domain Name API. Check the firewall, DNS and outgoing connections, or try again later.";
$_ADDONLANG['band_hint_other']                 = "If this continues, send this message to Domain Name API support.";
$_ADDONLANG['band_sync_failed']                = "The domain list could not be refreshed: %s";
$_ADDONLANG['band_sync_old']                   = "The domain list is not up to date, last refresh: %s";
$_ADDONLANG['band_hint_sync']                  = "Domains are listed after a refresh. Set up the cron command shown on the Settings page, or click Cron Manual Run there.";
$_ADDONLANG['activity_date']                   = "Date";
$_ADDONLANG['activity_description']            = "Description";
$_ADDONLANG['activity_amount']                 = "Amount";
$_ADDONLANG['activity_balance']                = "Balance";
$_ADDONLANG['activity_empty']                  = "No balance activity yet.";
$_ADDONLANG['activity_failed']                 = "The balance activity could not be read:";
$_ADDONLANG['activity_newer']                  = "Newer";
$_ADDONLANG['activity_older']                  = "Older";
