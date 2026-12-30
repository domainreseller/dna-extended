<?php
/**
 * Created by PhpStorm.
 * User: bunyaminakcay
 * Project name: dna-extended
 * 19.06.2023 01:17
 * Bünyamin AKÇAY <bunyamin@bunyam.in>
 */


$_ADDONLANG['nav_dashboard']                     = "Tableau de bord";
$_ADDONLANG['nav_balance']                       = "Solde et paiements";
$_ADDONLANG['nav_domains']                       = "Toutes les domaines";
$_ADDONLANG['nav_settings']                      = "Paramètres";
$_ADDONLANG['dash_lastsync']                     = "Dernières domaines synchronisées";
$_ADDONLANG['dash_incoming']                     = "Derniers transferts entrants";
$_ADDONLANG['dash_outgoing']                     = "Derniers transferts sortants";
$_ADDONLANG['dash_syscheck']                     = "Dernière vérification système";
$_ADDONLANG['balance_info']                      = "Informations revendeur";
$_ADDONLANG['balance_info_id']                   = "ID";
$_ADDONLANG['balance_info_name']                 = "Nom";
$_ADDONLANG['balance_info_status']               = "Statut";
$_ADDONLANG['balance_status']                    = "Statut du solde";
$_ADDONLANG['balance_activity']                  = "Activité du solde";
$_ADDONLANG['domains_list']                      = "Liste des domaines";
$_ADDONLANG['domains_list_domain']               = "Domaine";
$_ADDONLANG['domains_list_status']               = "Statut";
$_ADDONLANG['domains_list_client']               = "Client";
$_ADDONLANG['warning_assigned_to_domain']        = "Aucun enregistrement WHMCS n'est associé à ce domaine";
$_ADDONLANG['warning_assigned_to_domainnameapi'] = "Le registrar du domaine n'est pas DomainNameApi";
$_ADDONLANG['warning_equal_expirydate']          = "L'expiration du domaine ne correspond pas à celle de WHMCS";
$_ADDONLANG['text_search_client']                = "Rechercher un client...";
$_ADDONLANG['syncinfo']                          = "Les domaines affichés seront synchronisés en fonction du statut, de la date d'expiration et du registrar.";
$_ADDONLANG['loading']                           = "Chargement...";
$_ADDONLANG['btn_import']                        = "Importer";
$_ADDONLANG['btn_sync']                          = "Synchroniser";
$_ADDONLANG['btn_contact']                       = "Définir les contacts";
$_ADDONLANG['btn_ns']                            = "Définir les serveurs de noms";
$_ADDONLANG['btn_lock']                          = "Définir le verrouillage";
$_ADDONLANG['btn_approve']                       = "Approuver le transfert sortant";
$_ADDONLANG['btn_reject']                        = "Rejeter le transfert sortant";
$_ADDONLANG['btn_cancel']                        = "Annuler le transfert entrant";
$_ADDONLANG['btn_filter_by_status']              = "Filtrer par statut";
$_ADDONLANG['required_filters_error']            = "Les champs obligatoires doivent être remplis";
$_ADDONLANG['domains']                           = "Domaine(s)";
$_ADDONLANG['domain']                            = "Domaine";
$_ADDONLANG['values_with']                       = "valeurs identiques à \"Titulaire\"";
$_ADDONLANG['client']                            = "Client";
$_ADDONLANG['sync']                              = "Synchronisation";
$_ADDONLANG['nstxt']                             = "NS";
$_ADDONLANG['type']                              = "Type";
$_ADDONLANG['locktype']                          = "Statut du verrouillage";
$_ADDONLANG['privacy_protection']                = "Protection de la vie privée";
$_ADDONLANG['thieft_protection']                 = "Protection contre le vol";
$_ADDONLANG['enabled']                           = "Activé";
$_ADDONLANG['disabled']                          = "Désactivé";
$_ADDONLANG['cancel_warning']                    = "Ces transferts entrants seront annulés";
$_ADDONLANG['reject_warning']                    = "Ces transferts sortants seront rejetés";
$_ADDONLANG['approve_warning']                   = "Ces transferts sortants seront approuvés";
$_ADDONLANG['manually_run_cron']                 = "Exécution manuelle de la tâche Cron";
$_ADDONLANG['cron_started']                      = "Exécution manuelle de la tâche Cron démarrée";
$_ADDONLANG['automation_settings']               = "Paramètres d'automatisation";
$_ADDONLANG['cron_settings']                     = "Paramètres de la tâche Cron";
$_ADDONLANG['cron_status']                       = "Statut de la tâche Cron";
$_ADDONLANG['cron_last_run']                     = "Dernière exécution";
$_ADDONLANG['processing_record']                 = "Enregistrement en cours de traitement";
$_ADDONLANG['exclude_deleted']                   = "Exclure les enregistrements supprimés";
$_ADDONLANG['records']                           = "enregistrements";
$_ADDONLANG['save']                              = "Enregistrer";
$_ADDONLANG['something_went_wrong']              = "Quelque chose s'est mal passé";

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
