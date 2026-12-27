<form id="migrationform">
    <input type="hidden" name="migrationaction" value="save">
    <div class="portlet light bordered">
        <div class="portlet-body">
            <p>{$_lang.mig_intro}</p>
            <table class="table table-striped">
                <tbody>
                <tr>
                    <td style="width: 30%">{$_lang.mig_mode}</td>
                    <td>
                        <select name="mode" class="form-control" style="max-width: 300px">
                            <option value="off" {if $migration.mode eq 'off'}selected{/if}>{$_lang.mig_mode_off}</option>
                            <option value="test" {if $migration.mode eq 'test'}selected{/if}>{$_lang.mig_mode_test}</option>
                            <option value="live" {if $migration.mode eq 'live'}selected{/if}>{$_lang.mig_mode_live}</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>{$_lang.mig_registrars}</td>
                    <td>
                        <input name="registrars" class="form-control" value="{','|implode:$migration.registrars|escape}">
                        <small>{foreach from=$registrars_in_use item=r}{$r.registrar|escape} ({$r.total}) {/foreach}</small>
                    </td>
                </tr>
                <tr>
                    <td>{$_lang.mig_days}</td>
                    <td><input name="days" type="number" min="0" class="form-control" style="max-width: 120px" value="{$migration.days}"></td>
                </tr>
                <tr>
                    <td>{$_lang.mig_tlds}</td>
                    <td><input name="tlds" class="form-control" value="{','|implode:$migration.tlds|escape}"></td>
                </tr>
                <tr>
                    <td>{$_lang.mig_nameservers}</td>
                    <td><input name="nameservers" class="form-control" value="{','|implode:$migration.nameservers|escape}"></td>
                </tr>
                </tbody>
            </table>
            <div style="text-align: center; margin-bottom: 20px">
                <a href="javascript:void(0)" id="savemigration" class="btn btn-primary">{$_lang.save}</a>
            </div>
        </div>
    </div>
</form>

<div class="portlet light bordered">
    <div class="portlet-body">
        <table class="table table-striped">
            <thead>
            <tr>
                <th>{$_lang.mig_domain}</th>
                <th>{$_lang.mig_from}</th>
                <th>{$_lang.mig_expiry}</th>
                <th>{$_lang.mig_status}</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            {foreach from=$rows item=r}
                {assign var=statuskey value="mig_st_"|cat:$r.status}
                <tr>
                    <td><a href="clientsdomains.php?id={$r.domain_id}" target="_blank">{$r.domain|escape}</a></td>
                    <td>{$r.old_registrar|escape}</td>
                    <td>{$r.old_expiry|escape}</td>
                    <td>
                        <span class="label label-{if $r.status eq 'completed'}success{elseif $r.status eq 'failed' or $r.status eq 'needs_code' or $r.status eq 'problem'}danger{elseif $r.status eq 'skipped' or $r.status eq 'closed'}default{else}info{/if}">{$_lang.$statuskey}</span>
                        <br><small>{$r.message|escape} ({$r.updated_at|escape})</small>
                    </td>
                    <td style="white-space: nowrap">
                        {if $r.status eq 'needs_code'}
                            <input type="text" class="form-control input-sm mig-code" data-id="{$r.id}" placeholder="{$_lang.mig_code}" style="display: inline-block; width: 160px">
                            <a href="javascript:void(0)" class="btn btn-sm btn-primary mig-action" data-action="code" data-id="{$r.id}">{$_lang.save}</a>
                        {/if}
                        {if $r.status eq 'problem'}
                            <a href="javascript:void(0)" class="btn btn-sm btn-primary mig-action" data-action="retry" data-id="{$r.id}">{$_lang.mig_retry}</a>
                        {/if}
                        {if $r.status eq 'needs_code' or $r.status eq 'queued' or $r.status eq 'problem'}
                            <a href="javascript:void(0)" class="btn btn-sm btn-default mig-action" data-action="renew" data-id="{$r.id}">{$_lang.mig_renew}</a>
                            <a href="javascript:void(0)" class="btn btn-sm btn-default mig-action" data-action="close" data-id="{$r.id}">{$_lang.mig_close}</a>
                        {/if}
                    </td>
                </tr>
            {foreachelse}
                <tr><td colspan="5">{$_lang.mig_empty}</td></tr>
            {/foreach}
            </tbody>
        </table>
    </div>
</div>
