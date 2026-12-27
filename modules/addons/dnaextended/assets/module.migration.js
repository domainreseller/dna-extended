function migrationRequest(data, $button) {
  $button.button('loading');
  $.ajax({
    url     : generateUrl('migration', 'json'),
    type    : 'POST',
    data    : data,
    dataType: 'json',
    success : function (answer) {
      if (answer.status !== 'success') {
        alert(window._lang.something_went_wrong);
      }
      drawlayout('migration', {});
    },
    error   : function () {
      $button.button('reset');
      alert(window._lang.something_went_wrong);
    }
  });
}

$(document).on('click', '#savemigration', function () {
  if ($('#migrationform [name=mode]').val() === 'live' && !confirm(window._lang.mig_confirm_live)) {
    return;
  }
  migrationRequest($('#migrationform').serialize(), $(this));
});

$(document).on('click', '.mig-action', function () {
  const id = $(this).attr('data-id');
  if ($(this).attr('data-action') === 'close' && !confirm(window._lang.mig_confirm_close)) {
    return;
  }
  migrationRequest({
    migrationaction: $(this).attr('data-action'),
    id             : id,
    code           : $('.mig-code[data-id="' + id + '"]').val() || ''
  }, $(this));
});
