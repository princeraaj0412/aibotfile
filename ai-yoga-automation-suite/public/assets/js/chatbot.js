(function ($) {
  'use strict';

  const root = $('#aiyas-chatbot');
  if (!root.length) return;

  const panel = root.find('.aiyas-chatbot__panel');
  const messages = $('#aiyas-chat-messages');

  function addMessage(text, role) {
    messages.append(`<div class="msg msg-${role}">${text}</div>`);
    messages.scrollTop(messages[0].scrollHeight);
  }

  root.find('.aiyas-chatbot__toggle').on('click', function () {
    panel.attr('hidden', !panel.attr('hidden') ? 'hidden' : null);
  });

  $('#aiyas-chat-form').on('submit', async function (e) {
    e.preventDefault();
    const message = $(this).find('input[name="message"]').val().trim();
    if (!message) return;

    addMessage(message, 'user');
    $(this).trigger('reset');

    const res = await fetch(AIYAS_CHATBOT.restUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': AIYAS_CHATBOT.nonce,
      },
      body: JSON.stringify({ message }),
    });

    const json = await res.json();
    addMessage(json.reply || json.error || 'Sorry, no response.', 'bot');
  });

  $('#aiyas-lead-form').on('submit', async function (e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(this).entries());
    const endpoint = AIYAS_CHATBOT.restUrl.replace('/chat', '/lead');

    const res = await fetch(endpoint, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': AIYAS_CHATBOT.nonce,
      },
      body: JSON.stringify(data),
    });

    const json = await res.json();
    if (json.success) {
      addMessage('Thanks! Our team will connect shortly.', 'bot');
      this.reset();
    } else {
      addMessage(json.error || 'Unable to save details.', 'bot');
    }
  });
})(jQuery);
