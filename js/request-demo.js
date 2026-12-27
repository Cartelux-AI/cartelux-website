(function () {
  var ENDPOINT = 'https://demo-mailer.cartelux.ai/';

  var form = document.getElementById('demo-form');
  if (!form) return;

  // Translated messages on /fr and /de (set by lang/build.php).
  var T = window.CX_I18N || {};

  var submitButton = form.querySelector('.demo-form-submit');
  var submitLabel = form.querySelector('.demo-form-submit-label');
  var message = document.querySelector('.demo-form-message');
  var turnstileContainer = form.querySelector('.cf-turnstile');

  form.addEventListener('submit', function (event) {
    event.preventDefault();

    var turnstileField = form.querySelector('[name="cf-turnstile-response"]');

    var payload = {
      firstName: form.firstName.value.trim(),
      lastName: form.lastName.value.trim(),
      companyEmail: form.companyEmail.value.trim(),
      phone: form.phone.value.trim(),
      company: form.company.value.trim(),
      role: form.role.value.trim(),
      networkSize: form.networkSize.value,
      country: form.country.value.trim(),
      turnstileToken: turnstileField ? turnstileField.value : '',
    };

    submitButton.disabled = true;
    submitLabel.textContent = T.sending || 'SENDING…';
    message.hidden = true;

    var controller = new AbortController();
    var timeout = setTimeout(function () { controller.abort(); }, 15000);

    fetch(ENDPOINT, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
      signal: controller.signal,
    })
      .then(function (response) {
        clearTimeout(timeout);
        return response.json().catch(function () { return {}; }).then(function (body) {
          if (!response.ok) {
            var detail = Array.isArray(body.detail) ? ' (' + body.detail.join(', ') + ')' : (body.detail ? ' (' + body.detail + ')' : '');
            throw new Error((body.error || 'Request failed') + detail);
          }

          submitLabel.textContent = T.sent || 'SENT';
          form.querySelectorAll('input, select').forEach(function (input) { input.disabled = true; });
          message.hidden = false;
          message.classList.remove('demo-form-message--error');
          message.textContent = T.demoThanks || "Thanks! Our team will be in touch shortly to schedule your demo.";
        });
      })
      .catch(function (err) {
        clearTimeout(timeout);
        submitButton.disabled = false;
        submitLabel.textContent = T.book || 'BOOK A DEMO';
        message.hidden = false;
        message.classList.add('demo-form-message--error');
        message.textContent = T.demoError || (err && err.message) || 'Something went wrong sending your request. Please try again or email us directly.';
        if (window.turnstile && turnstileContainer) window.turnstile.reset(turnstileContainer);
      });
  });
})();
