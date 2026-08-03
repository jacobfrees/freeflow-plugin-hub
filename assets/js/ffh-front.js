/* FreeFlow Plugin Hub - email gate */
(function ($) {
  'use strict';

  $(document).on('click', '.ffh-btn--gate', function () {
    $(this).closest('.ffh-card, .ffh-gate-wrap, .ffh-single__actions').find('.ffh-gate').prop('hidden', false);
  });

  $(document).on('submit', '.ffh-gate', function (e) { e.preventDefault(); });

  $(document).on('click', '.ffh-gate__go', function () {
    var $gate = $(this).closest('.ffh-gate');
    var $btn = $gate.siblings('.ffh-btn--gate').first();
    var slug = $btn.data('slug') || $gate.data('slug');
    var email = $gate.find('.ffh-gate__email').val().trim();
    var $msg = $gate.find('.ffh-gate__msg').removeClass('is-ok is-error').text('');

    if (!email) { $msg.addClass('is-error').text('Please enter your email.'); return; }

    $.post(FFH.ajax_url, { action: 'ffh_get_link', nonce: FFH.nonce, slug: slug, email: email }, function (res) {
      if (res && res.success && res.data && res.data.url) {
        $msg.addClass('is-ok').text('Check your request. Opening download...');
        window.location.href = res.data.url;
      } else {
        $msg.addClass('is-error').text((res && res.data && res.data.message) || 'Something went wrong.');
      }
    }).fail(function () { $msg.addClass('is-error').text('Something went wrong.'); });
  });
})(jQuery);
