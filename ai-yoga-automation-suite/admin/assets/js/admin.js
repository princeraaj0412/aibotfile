(function ($) {
  'use strict';

  $('#aiyas-event-generator').on('submit', function (e) {
    e.preventDefault();
    const data = $(this).serializeArray();
    data.push({ name: 'action', value: 'aiyas_generate_event' });
    data.push({ name: 'nonce', value: AIYAS_ADMIN.nonce });

    $.post(AIYAS_ADMIN.ajaxUrl, data).done(function (res) {
      if (res.success) {
        $('#aiyas-event-result').html(`<p>Draft created: <a href="${res.data.edit_link}" target="_blank">Edit Event Page</a></p>`);
      } else {
        $('#aiyas-event-result').text(res.data.message || 'Generation failed');
      }
    });
  });

  $('#aiyas-blog-generator').on('submit', function (e) {
    e.preventDefault();
    const data = $(this).serializeArray();
    data.push({ name: 'action', value: 'aiyas_generate_blog' });
    data.push({ name: 'nonce', value: AIYAS_ADMIN.nonce });

    $.post(AIYAS_ADMIN.ajaxUrl, data).done(function (res) {
      if (res.success) {
        $('#aiyas-blog-result').html(`<p>Draft created: <a href="${res.data.edit_link}" target="_blank">Edit Blog Post</a></p>`);
      } else {
        $('#aiyas-blog-result').text(res.data.message || 'Generation failed');
      }
    });
  });
})(jQuery);
