{if $result != 'OK'}
    <p class="text-muted">{$_lang.band_no_balance}</p>
{else}
    <div class="row">
        <div class="col-md-6">
            <div class="col-md-8">

                <div class="portlet light bordered">
                    <div class="portlet-body">
                        <div class="table-container">
                            <!-- generate table -->
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th colspan="2">{$_lang.balance_info}</th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr>
                                    <td>{$_lang.balance_info_id}</td>
                                    <td>{$id}</td>
                                </tr>
                                <tr>
                                    <td>{$_lang.balance_info_name}</td>
                                    <td>{$name}</td>
                                </tr>
                                <tr>
                                    <td>{$_lang.balance_info_status}</td>
                                    <td>{$active}</td>
                                </tr>

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>

            </div>
            <div class="col-md-4">

                <div class="portlet light bordered">
                    <div class="portlet-body">
                        <div class="table-container">

                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th colspan="2">{$_lang.balance_status}</th>
                                </tr>
                                </thead>
                                <tbody>

                                {foreach from=$balances key=k item=v name=ind}
                                    <tr>
                                        <td>{$v.currency}</td>
                                        <td class="text-right">{$v.balance}{$v.symbol}</td>
                                    </tr>
                                {/foreach}



                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <div class="col-md-6">

            <div class="portlet light bordered">
                <div class="portlet-body">
                    <div class="table-container">

                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th colspan="4">{$_lang.balance_activity}</th>
                            </tr>
                            <tr>
                                <th>{$_lang.activity_date}</th>
                                <th>{$_lang.activity_description}</th>
                                <th class="text-right">{$_lang.activity_amount}</th>
                                <th class="text-right">{$_lang.activity_balance}</th>
                            </tr>
                            </thead>
                            <tbody>
                            {foreach from=$activity item=v}
                                <tr>
                                    <td style="white-space: nowrap">{$v.Date|replace:'T':' '|escape}</td>
                                    <td style="word-break: break-word">{$v.Description|escape}</td>
                                    <td class="text-right {if $v.Balance < $v.OldBalance}text-danger{elseif $v.Balance > $v.OldBalance}text-success{/if}" style="white-space: nowrap">{$v.Amount|escape} {$v.Currency|escape}</td>
                                    <td class="text-right" style="white-space: nowrap">{$v.Balance|escape}</td>
                                </tr>
                            {foreachelse}
                                <tr>
                                    <td colspan="4">{if $activity_error}{$_lang.activity_failed} {$activity_error|escape}{else}{$_lang.activity_empty}{/if}</td>
                                </tr>
                            {/foreach}
                            </tbody>
                        </table>
                        {if $activity_page > 0 or $activity_pages > 1}
                            <div class="text-right" style="margin: 10px">
                                <a href="javascript:void(0)" class="btn btn-default btn-sm" {if $activity_page > 0}onclick="drawlayout('balance', { page: {$activity_page - 1} })"{else}disabled{/if}>{$_lang.activity_newer}</a>
                                <span style="margin: 0 8px">{$activity_page + 1} / {$activity_pages}</span>
                                <a href="javascript:void(0)" class="btn btn-default btn-sm" {if $activity_page + 1 < $activity_pages}onclick="drawlayout('balance', { page: {$activity_page + 1} })"{else}disabled{/if}>{$_lang.activity_older}</a>
                            </div>
                        {/if}
                    </div>
                </div>
            </div>

        </div>

    </div>
{/if}
