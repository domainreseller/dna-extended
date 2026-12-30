/**
 * Created by Bunyamin on 27.07.2017.
 * Project name kriweb
 * 27.07.2017 16:02
 * Bünyamin AKÇAY <bunyamin@bunyam.in>
 */
const modulename = $('#module-name').val();
const loadinghtml = `<div style="width: 100%; text-align: center; margin-top: 70px;">
    <span class="module-loader" style="line-height: 100px;">${window._lang.loading}</span>
</div>`;
const modules = ['domains', 'settings', 'migration'];
const dt_var = {
    dom: '<\'row\'<\'col-sm-6 actionbuttons\'><\'col-sm-6 actionbuttons2\'f>><\'row\'<\'col-sm-12\'r><\'col-sm-12\'t>><\'row\'<\'col-sm-4\'l><\'col-sm-4\'i><\'col-sm-4\'p>>',
    processing: true,
    serverSide: true,
    searching: true,
    info: true,
    ordering: true,
    lengthMenu: [[10, 20, 50, 100], [10, 20, 50, 100]],
};

$(document).ready(() => {
    if($("#modulebody").find("div").length < 1) {
        drawlayout('dashboard', {});
    }

    modules.forEach(module => {
        $('body').append(`<script src="../modules/addons/${modulename}/assets/module.${module}.js?v=${vvv}3"></script>`);
    });


    $(".moduleurl").click(function() {
        const target = $(this).attr("data-target");
        if (target && !$(this).parent("li").hasClass("active")) {
        $("ul.moduletopbarnav li").removeClass("active");
        $(this).parent("li").addClass("active");

        drawlayout(target, {});
        }
    });

    $("#whmcsdevbanner").remove();
});


function drawlayout(layout, parameters,conainer='modulebody',viewtype='html') {
    const containerSelector = `#${conainer}`;
    $(containerSelector).html(loadinghtml);

    if (conainer === 'modulebody') {
        checkStatus();
    }

    $.post(generateUrl(layout, viewtype), parameters, data => {
        $(containerSelector).html(data);

        if ($(containerSelector + ' .subnav').length > 0) {
            $('.module-actions').html(`<ul class="nav nav-tabs">${$(containerSelector + ' .subnav').html()}</li>`);
            $(containerSelector + ' .subnav').remove();
        }else{
            $('.module-actions').empty();
        }

        $(document).trigger(`event.${layout}`);
    }).fail(xhr => {
        $(containerSelector).html($('<div class="alert alert-danger"></div>').text(`${window._lang.band_page_failed} (HTTP ${xhr.status})`));
    });

}

let statusCheck = 0;

// Asks the server for problems (Domain Name API not reachable, moves waiting) and shows them above the page.
function checkStatus() {
    const check = ++statusCheck;

    $.ajax({url: generateUrl('status'), method: 'POST', dataType: 'json'}).done(answer => {
        if (check === statusCheck) {
            showBand(answer.problems || []);
        }
    }).fail(xhr => {
        if (check === statusCheck) {
            showBand([{level: 'danger', title: window._lang.something_went_wrong, text: `HTTP ${xhr.status}`}]);
        }
    });
}

function showBand(problems) {
    const band = $('#dna-band').empty();

    problems.forEach(problem => {
        const row = $('<div class="alert" role="alert"></div>').addClass(problem.level === 'warning' ? 'alert-warning' : 'alert-danger');
        row.append($('<strong></strong>').text(problem.title));
        if (problem.text) {
            row.append(document.createTextNode(` - ${problem.text}`));
        }
        if (problem.hint) {
            row.append($('<div></div>').text(problem.hint));
        }
        const link = $('<a href="#" class="alert-link"></a>').text(problem.target ? window._lang.band_open : window._lang.band_check_again);
        link.click(event => {
            event.preventDefault();
            if (problem.target) {
                $('ul.moduletopbarnav li').removeClass('active');
                $(`.moduleurl[data-target="${problem.target}"]`).parent('li').addClass('active');
                drawlayout(problem.target, {});
            } else {
                link.text(window._lang.loading);
                checkStatus();
            }
        });
        band.append(row.append($('<div></div>').append(link)));
    });
}

function generateUrl(controller,viewtype='json',extraparams={}){
    let _url = `${whmcsBaseUrl}${adminBaseRoutePath}/addonmodules.php?module=${modulename}&appcontroller=${controller}&viewtype=${viewtype}`;
    $.each(extraparams, (k, v) => {
        _url += `&${k}=${v}`;
    });
    return _url;
}


