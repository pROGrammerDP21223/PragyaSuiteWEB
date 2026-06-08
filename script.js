// Pragyasuite — vanilla JS interactions
(function(){
  'use strict';
  const nav = document.querySelector('.nav');
  const hamburger = document.querySelector('.hamburger');
  const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 12);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  hamburger?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    hamburger.setAttribute('aria-expanded', open ? 'true' : 'false');
  });

  // close mobile menu when a link is clicked
  document.querySelectorAll('.nav-links a').forEach(a => {
    a.addEventListener('click', () => {
      if (nav.classList.contains('open')) {
        nav.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // Reveal on scroll
  const io = ('IntersectionObserver' in window)
    ? new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in-view'); io.unobserve(e.target); } });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' })
    : null;
  document.querySelectorAll('.reveal').forEach(el => io ? io.observe(el) : el.classList.add('in-view'));

  // year
  const y = document.getElementById('year'); if (y) y.textContent = new Date().getFullYear();
})();

// ── Contact form ──────────────────────────────────────────────────────────────
(function () {
  const form = document.getElementById('contact-form');
  if (!form) return;

  const result  = document.getElementById('cf-result');
  const submit  = document.getElementById('cf-submit');
  const btnText = submit.querySelector('.cf-btn-text');

  function fieldErr(input, msg) {
    input.classList.add('cf-invalid');
    const err = input.closest('.cf-field')?.querySelector('.cf-error');
    if (err) err.textContent = msg;
  }
  function fieldOk(input) {
    input.classList.remove('cf-invalid');
    const err = input.closest('.cf-field')?.querySelector('.cf-error');
    if (err) err.textContent = '';
  }
  function validate() {
    let ok = true;
    const name = form.querySelector('#cf-name');
    const email = form.querySelector('#cf-email');
    const msg = form.querySelector('#cf-message');
    if (!name.value.trim() || name.value.trim().length < 2) { fieldErr(name, 'Please enter your name.'); ok = false; } else fieldOk(name);
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) { fieldErr(email, 'Please enter a valid email address.'); ok = false; } else fieldOk(email);
    if (msg.value.trim().length < 10) { fieldErr(msg, 'Please enter at least 10 characters.'); ok = false; } else fieldOk(msg);
    return ok;
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!validate()) return;

    submit.disabled = true;
    btnText.textContent = 'Sending…';
    result.style.display = 'none';
    result.className = '';

    // reCAPTCHA v3
    const siteKey = window.__recaptchaSiteKey;
    if (siteKey && window.grecaptcha) {
      try {
        const token = await new Promise((res, rej) =>
          grecaptcha.ready(() => grecaptcha.execute(siteKey, { action: 'contact' }).then(res).catch(rej))
        );
        form.querySelector('#recaptcha_token').value = token;
      } catch (_) {}
    }

    const data = new FormData(form);
    try {
      const resp = await fetch('/contact-handler.php', { method: 'POST', body: data, credentials: 'same-origin' });
      const json = await resp.json();
      result.textContent = json.message;
      result.className = json.ok ? 'cf-success' : 'cf-error-msg';
      result.style.display = 'block';
      if (json.ok) form.reset();
    } catch (_) {
      result.textContent = 'Something went wrong. Please email us directly.';
      result.className = 'cf-error-msg';
      result.style.display = 'block';
    } finally {
      submit.disabled = false;
      btnText.textContent = 'Send Message';
    }
  });
})();
