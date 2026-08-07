/* Freer Plugin Hub - email gate */
(function ($) {
  'use strict';

  $(document).on('click', '.freer-hub-btn--gate', function () {
    $(this).closest('.freer-hub-card, .freer-hub-gate-wrap, .freer-hub-single__actions').find('.freer-hub-gate').prop('hidden', false);
  });

  $(document).on('submit', '.freer-hub-gate', function (e) { e.preventDefault(); });

  $(document).on('click', '.freer-hub-gate__go', function () {
    var $gate = $(this).closest('.freer-hub-gate');
    var $btn = $gate.siblings('.freer-hub-btn--gate').first();
    var slug = $btn.data('slug') || $gate.data('slug');
    var email = $gate.find('.freer-hub-gate__email').val().trim();
    var $msg = $gate.find('.freer-hub-gate__msg').removeClass('is-ok is-error').text('');

    if (!email) { $msg.addClass('is-error').text('Please enter your email.'); return; }

    $.post(FreerHub.ajax_url, { action: 'freer_hub_get_link', nonce: FreerHub.nonce, slug: slug, email: email }, function (res) {
      if (res && res.success && res.data && res.data.url) {
        $msg.addClass('is-ok').text('Check your request. Opening download...');
        window.location.href = res.data.url;
      } else {
        $msg.addClass('is-error').text((res && res.data && res.data.message) || 'Something went wrong.');
      }
    }).fail(function () { $msg.addClass('is-error').text('Something went wrong.'); });
  });
})(jQuery);
