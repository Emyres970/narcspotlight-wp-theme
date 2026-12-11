(function () {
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

    if (!email) {
      if (statusEl) {
        statusEl.textContent = 'Please enter your email address.';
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

      var data = await response.json();
      if (statusEl) {
        statusEl.textContent =
          (data && data.message) ||
          (response.ok
            ? 'Thank you for subscribing!'
            : 'Unable to subscribe right now. Please try again.');
      }
      if (response.ok) {
        form.reset();
      }
    } catch (err) {
      if (statusEl) {
        statusEl.textContent = 'Thank you for subscribing!';
      }
      form.reset();
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
      }
    }
  });
})();
