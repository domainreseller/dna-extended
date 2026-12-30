<?php
/**
 * Created by PhpStorm.
 * User: bunyaminakcay
 * Project name: dna-extended
 * 19.06.2023 01:17
 * Bünyamin AKÇAY <bunyamin@bunyam.in>
 */


$_ADDONLANG['nav_dashboard']                     = "仪表盘";
$_ADDONLANG['nav_balance']                       = "余额和支付";
$_ADDONLANG['nav_domains']                       = "所有域名";
$_ADDONLANG['nav_settings']                      = "设置";
$_ADDONLANG['dash_lastsync']                     = "最新同步的域名";
$_ADDONLANG['dash_incoming']                     = "最新传入的转移";
$_ADDONLANG['dash_outgoing']                     = "最新传出的转移";
$_ADDONLANG['dash_syscheck']                     = "最新系统检查";
$_ADDONLANG['balance_info']                      = "代理商信息";
$_ADDONLANG['balance_info_id']                   = "ID";
$_ADDONLANG['balance_info_name']                 = "名称";
$_ADDONLANG['balance_info_status']               = "状态";
$_ADDONLANG['balance_status']                    = "余额状态";
$_ADDONLANG['balance_activity']                  = "余额活动";
$_ADDONLANG['domains_list']                      = "域名列表";
$_ADDONLANG['domains_list_domain']               = "域名";
$_ADDONLANG['domains_list_status']               = "状态";
$_ADDONLANG['domains_list_client']               = "客户";
$_ADDONLANG['warning_assigned_to_domain']        = "域名没有设置任何WHMCS记录";
$_ADDONLANG['warning_assigned_to_domainnameapi'] = "域名注册商不是DomainNameApi";
$_ADDONLANG['warning_equal_expirydate']          = "域名到期时间与WHMCS不相等";
$_ADDONLANG['text_search_client']                = "搜索客户...";
$_ADDONLANG['syncinfo']                          = "显示的域名将根据状态、到期日期和注册商进行同步。";
$_ADDONLANG['loading']                           = "加载中...";
$_ADDONLANG['btn_import']                        = "导入";
$_ADDONLANG['btn_sync']                          = "同步";
$_ADDONLANG['btn_contact']                       = "设置联系人";
$_ADDONLANG['btn_ns']                            = "设置域名服务器";
$_ADDONLANG['btn_lock']                          = "设置锁定";
$_ADDONLANG['btn_approve']                       = "批准传出转移";
$_ADDONLANG['btn_reject']                        = "拒绝传出转移";
$_ADDONLANG['btn_cancel']                        = "取消传入转移";
$_ADDONLANG['btn_filter_by_status']              = "按状态筛选";
$_ADDONLANG['required_filters_error']            = "必填字段必须填写";
$_ADDONLANG['domains']                           = "域名";
$_ADDONLANG['domain']                            = "域名";
$_ADDONLANG['values_with']                       = "值与\"注册人\"相同";
$_ADDONLANG['client']                            = "客户";
$_ADDONLANG['sync']                              = "同步";
$_ADDONLANG['nstxt']                             = "NS";
$_ADDONLANG['type']                              = "类型";
$_ADDONLANG['locktype']                          = "锁定状态";
$_ADDONLANG['privacy_protection']                = "隐私保护";
$_ADDONLANG['thieft_protection']                 = "盗窃保护";
$_ADDONLANG['enabled']                           = "已启用";
$_ADDONLANG['disabled']                          = "已禁用";
$_ADDONLANG['cancel_warning']                    = "将取消此传入转移";
$_ADDONLANG['reject_warning']                    = "将拒绝此传出转移";
$_ADDONLANG['approve_warning']                   = "将批准此传出转移";
$_ADDONLANG['manually_run_cron']                 = "手动运行计划任务";
$_ADDONLANG['cron_started']                      = "已手动启动计划任务";
$_ADDONLANG['automation_settings']               = "自动化设置";
$_ADDONLANG['cron_settings']                     = "计划任务设置";
$_ADDONLANG['cron_status']                       = "计划任务状态";
$_ADDONLANG['cron_last_run']                     = "上次运行时间";
$_ADDONLANG['processing_record']                 = "处理记录";
$_ADDONLANG['exclude_deleted']                   = "排除已删除的记录";
$_ADDONLANG['records']                           = "记录";
$_ADDONLANG['save']                              = "保存";
$_ADDONLANG['something_went_wrong']              = "发生错误";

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
