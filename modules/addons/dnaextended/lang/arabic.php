<?php
/**
 * Created by PhpStorm.
 * User: bunyaminakcay
 * Project name: dna-extended
 * 19.06.2023 01:17
 * بونيامين أكتشاي <bunyamin@bunyam.in>
 */


$_ADDONLANG['nav_dashboard']                     = "لوحة التحكم";
$_ADDONLANG['nav_balance']                       = "الرصيد والمدفوعات";
$_ADDONLANG['nav_domains']                       = "جميع النطاقات";
$_ADDONLANG['nav_settings']                      = "الإعدادات";
$_ADDONLANG['dash_lastsync']                     = "آخر النطاقات المتزامنة";
$_ADDONLANG['dash_incoming']                     = "آخر عمليات النقل الواردة";
$_ADDONLANG['dash_outgoing']                     = "آخر عمليات النقل الصادرة";
$_ADDONLANG['dash_syscheck']                     = "آخر فحص للنظام";
$_ADDONLANG['balance_info']                      = "معلومات التاجر";
$_ADDONLANG['balance_info_id']                   = "المعرف";
$_ADDONLANG['balance_info_name']                 = "الاسم";
$_ADDONLANG['balance_info_status']               = "الحالة";
$_ADDONLANG['balance_status']                    = "حالة الرصيد";
$_ADDONLANG['balance_activity']                  = "نشاط الرصيد";
$_ADDONLANG['domains_list']                      = "قائمة النطاقات";
$_ADDONLANG['domains_list_domain']               = "النطاق";
$_ADDONLANG['domains_list_status']               = "الحالة";
$_ADDONLANG['domains_list_client']               = "العميل";
$_ADDONLANG['warning_assigned_to_domain']        = "لم يتم تعيين النطاق لأي سجل في WHMCS";
$_ADDONLANG['warning_assigned_to_domainnameapi'] = "مسجل النطاق ليس DomainNameApi";
$_ADDONLANG['warning_equal_expirydate']          = "وقت انتهاء النطاق ليس متساويًا مع WHMCS";
$_ADDONLANG['text_search_client']                = "البحث عن العميل...";
$_ADDONLANG['syncinfo']                          = "سيتم مزامنة النطاقات المعروضة بناءً على معايير الحالة وتاريخ الانتهاء ومسجل النطاق.";
$_ADDONLANG['loading']                           = "جارٍ التحميل...";
$_ADDONLANG['btn_import']                        = "استيراد";
$_ADDONLANG['btn_sync']                          = "مزامنة";
$_ADDONLANG['btn_contact']                       = "تعيين جهة الاتصال";
$_ADDONLANG['btn_ns']                            = "تعيين خادم الأسماء";
$_ADDONLANG['btn_lock']                          = "تعيين القفل";
$_ADDONLANG['btn_approve']                       = "الموافقة على عملية النقل الصادرة";
$_ADDONLANG['btn_reject']                        = "رفض عملية النقل الصادرة";
$_ADDONLANG['btn_cancel']                        = "إلغاء عملية النقل الواردة";
$_ADDONLANG['btn_filter_by_status']              = "تصفية حسب الحالة";
$_ADDONLANG['required_filters_error']            = "يجب ملء الحقول المطلوبة";
$_ADDONLANG['domains']                           = "النطاقات";
$_ADDONLANG['domain']                            = "النطاق";
$_ADDONLANG['values_with']                       = "القيم متطابقة مع \"المسجل\"";
$_ADDONLANG['client']                            = "العميل";
$_ADDONLANG['sync']                              = "مزامنة";
$_ADDONLANG['nstxt']                             = "NS";
$_ADDONLANG['type']                              = "النوع";
$_ADDONLANG['locktype']                          = "حالة القفل";
$_ADDONLANG['privacy_protection']                = "حماية الخصوصية";
$_ADDONLANG['thieft_protection']                 = "حماية السرقة";
$_ADDONLANG['enabled']                           = "مفعل";
$_ADDONLANG['disabled']                          = "معطل";
$_ADDONLANG['cancel_warning']                    = "سيتم إلغاء عمليات النقل الواردة هذه";
$_ADDONLANG['reject_warning']                    = "سيتم رفض عمليات النقل الصادرة هذه";
$_ADDONLANG['approve_warning']                   = "سيتم الموافقة على عمليات النقل الصادرة هذه";
$_ADDONLANG['manually_run_cron']                 = "تشغيل الكرون يدويًا";
$_ADDONLANG['cron_started']                      = "تم بدء تشغيل الكرون يدويًا";
$_ADDONLANG['automation_settings']               = "إعدادات التلقائي";
$_ADDONLANG['cron_settings']                     = "إعدادات الكرون";
$_ADDONLANG['cron_status']                       = "حالة الكرون";
$_ADDONLANG['cron_last_run']                     = "آخر تشغيل";
$_ADDONLANG['processing_record']                 = "تجهيز السجل";
$_ADDONLANG['exclude_deleted']                   = "استثناء السجلات المحذوفة";
$_ADDONLANG['records']                           = "سجلات";
$_ADDONLANG['save']                              = "حفظ";
$_ADDONLANG['something_went_wrong']              = "حدث خطأ";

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
