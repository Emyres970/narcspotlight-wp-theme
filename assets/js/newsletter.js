(function () {
  function renderConfirmation(form, title, message) {
    var box = document.createElement('div');
    box.className = 'sagely-newsletter-success';
    box.setAttribute('role', 'status');
    box.setAttribute('aria-live', 'polite');

    var heading = document.createElement('h3');
    heading.className = 'sagely-newsletter-success__title';
    heading.textContent = title || 'Thank you!';

    var body = document.createElement('p');
    body.className = 'sagely-newsletter-success__text';
    body.textContent = message || 'You have successfully joined our subscriber list.';

    box.appendChild(heading);
    box.appendChild(body);

    form.replaceWith(box);
    requestAnimationFrame(function () {
      box.classList.add('is-visible');
    });
  }

  document.addEventListener('submit', async function (event) {
    var form = event.target;
    if (!form || !form.classList.contains('sagely-newsletter-form')) {
      return;
    }

    event.preventDefault();

    var statusEl = form.querySelector('.sagely-newsletter-form__status');
    var nameInput = form.querySelector('input[name="name"]');
    var emailInput = form.querySelector('input[name="email"]');
    var submitBtn = form.querySelector('button[type="submit"]');

    var name = nameInput ? nameInput.value.trim() : '';
    var email = emailInput ? emailInput.value.trim() : '';

    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      if (statusEl) {
        statusEl.textContent = 'Please enter a valid email address.';
      }
      if (emailInput) {
        emailInput.focus();
      }
      return;
    }

    if (submitBtn) {
      submitBtn.disabled = true;
    }
    if (statusEl) {
      statusEl.textContent = 'Subscribing...';
    }

    try {
      var endpoint =
        (window.sagelyChicNewsletter && window.sagelyChicNewsletter.restUrl) ||
        '/wp-json/sagely-chic/v1/subscribe';

      var headers = { 'Content-Type': 'application/json' };
      if (window.sagelyChicNewsletter && window.sagelyChicNewsletter.nonce) {
        headers['X-WP-Nonce'] = window.sagelyChicNewsletter.nonce;
      }

      var response = await fetch(endpoint, {
        method: 'POST',
        headers: headers,
        body: JSON.stringify({ name: name, email: email }),
      });

      var data = null;
      try {
        data = await response.json();
      } catch (parseErr) {
        data = null;
      }

      if (response.ok && (!data || data.success !== false)) {
        renderConfirmation(
          form,
          (data && data.title) || 'Thank you!',
          (data && data.message) || 'You have successfully joined our subscriber list.'
        );
        return;
      }

      if (statusEl) {
        statusEl.textContent =
          (data && data.message) || 'Unable to subscribe right now. Please try again.';
      }
    } catch (err) {
      if (statusEl) {
        statusEl.textContent = 'Connection error. Please check your internet and try again.';
      }
    } finally {
      if (submitBtn && document.body.contains(submitBtn)) {
        submitBtn.disabled = false;
      }
    }
  });
})();
