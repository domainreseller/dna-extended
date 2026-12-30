<?php
/**
 * Created by PhpStorm.
 * User: bunyaminakcay
 * Project name dna-extended
 * 17.04.2023 01:17
 * Bünyamin AKÇAY <bunyamin@bunyam.in>
 */


$_ADDONLANG['nav_dashboard']                     = "Dashboard";
$_ADDONLANG['nav_balance']                       = "Balance & Payments";
$_ADDONLANG['nav_domains']                       = "All Domains";
$_ADDONLANG['nav_settings']                      = "Settings";
$_ADDONLANG['dash_lastsync']                     = "Latest Synced Domains";
$_ADDONLANG['dash_incoming']                     = "Latest Incoming Transfers";
$_ADDONLANG['dash_outgoing']                     = "Latest Outgoing Transfers";
$_ADDONLANG['dash_syscheck']                     = "Latest System Check";
$_ADDONLANG['balance_info']                      = "Reseller Info";
$_ADDONLANG['balance_info_id']                   = "ID";
$_ADDONLANG['balance_info_name']                 = "Name";
$_ADDONLANG['balance_info_status']               = "Status";
$_ADDONLANG['balance_status']                    = "Balance Status";
$_ADDONLANG['balance_activity']                  = "Balance Activity";
$_ADDONLANG['domains_list']                      = "Domain List";
$_ADDONLANG['domains_list_domain']               = "Domain";
$_ADDONLANG['domains_list_status']               = "Status";
$_ADDONLANG['domains_list_client']               = "Client";
$_ADDONLANG['warning_assigned_to_domain']        = "Domain not set any WHMCS records";
$_ADDONLANG['warning_assigned_to_domainnameapi'] = "Domain registrar is not DomainNameApi";
$_ADDONLANG['warning_equal_expirydate']          = "Domain expiry time not equal with WHMCS";
$_ADDONLANG['text_search_client']                = "Search for client...";
$_ADDONLANG['syncinfo']                          = "Displayed domain(s) will be synced on Status , Expriydate , Registrar criterieas. ";
$_ADDONLANG['loading']                           = "Loading...";
$_ADDONLANG['btn_import']                        = "Import";
$_ADDONLANG['btn_sync']                          = "Sync";
$_ADDONLANG['btn_contact']                       = "Set Contact";
$_ADDONLANG['btn_ns']                            = "Set Nameserver";
$_ADDONLANG['btn_lock']                          = "Set Lock";
$_ADDONLANG['btn_approve']                       = "Approve Out. Tr.";
$_ADDONLANG['btn_reject']                        = "Reject Out. Tr.";
$_ADDONLANG['btn_cancel']                        = "Cancel In. Tr.";
$_ADDONLANG['btn_filter_by_status']              = "Filter By Status ";
$_ADDONLANG['required_filters_error']            = "Required fields must be filled";
$_ADDONLANG['domains']                           = "Domain(s)";
$_ADDONLANG['domain']                            = "Domain";
$_ADDONLANG['values_with']                       = " values same with \"Registrant\"";
$_ADDONLANG['client']                            = "Client";
$_ADDONLANG['sync']                              = "Sync";
$_ADDONLANG['nstxt']                             = "NS";
$_ADDONLANG['type']                              = "Type";
$_ADDONLANG['locktype']                          = "Lock Status";
$_ADDONLANG['privacy_protection']                = "Privacy Protection";
$_ADDONLANG['thieft_protection']                 = "Thieft Protection";
$_ADDONLANG['enabled']                           = "Enabled";
$_ADDONLANG['disabled']                          = "Disabled";
$_ADDONLANG['cancel_warning']                    = "These incoming transfers will be cancelled";
$_ADDONLANG['reject_warning']                    = "These outgoing transfers will be rejected";
$_ADDONLANG['approve_warning']                   = "These outgoing transfers will be approved";
$_ADDONLANG['manually_run_cron']                 = "Cron Manual Run";
$_ADDONLANG['cron_started']                      = "Manual Run Cron started";
$_ADDONLANG['automation_settings']               = "Automation settings";
$_ADDONLANG['cron_settings']                     = "Cron settings";
$_ADDONLANG['cron_status']                       = "Cron status";
$_ADDONLANG['cron_last_run']                     = "Last Run";
$_ADDONLANG['processing_record']                 = "Processing Record";
$_ADDONLANG['exclude_deleted']                   = "Exclude Deleted records";
$_ADDONLANG['records']                           = "records";
$_ADDONLANG['save']                              = "Save";
$_ADDONLANG['something_went_wrong']              = "Something went wrong";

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
