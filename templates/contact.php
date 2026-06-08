<?php
/** @var array $page */
$csrf = csrf_token();
$recap_key = defined('RECAPTCHA_SITE_KEY') ? RECAPTCHA_SITE_KEY : '';
?>
<!-- ============= CONTACT ============= -->
<section class="hero" id="contact-hero" style="padding-bottom:96px">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Get in touch</span>
      <h1>Let's Talk About Your Project</h1>
      <p class="lead">Tell us what you're building. We'll get back within one business day — no pressure, no jargon.</p>
    </div>

    <div class="contact-grid reveal">

      <!-- ── Contact details ── -->
      <div class="contact-options">
        <a href="mailto:<?= esc(SITE_EMAIL) ?>" class="contact-option">
          <span class="contact-option-ic">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          </span>
          <div><strong>Email us</strong><span><?= esc(SITE_EMAIL) ?></span></div>
        </a>
        <a href="tel:<?= esc(preg_replace('/[^+\d]/', '', SITE_PHONE)) ?>" class="contact-option">
          <span class="contact-option-ic">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.7.7 2.5a2 2 0 0 1-.5 2.1L8.1 9.5a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.6.6 2.5.7a2 2 0 0 1 1.7 2z"/></svg>
          </span>
          <div><strong>Call us</strong><span><?= esc(SITE_PHONE) ?></span></div>
        </a>
        <div class="contact-option contact-option--addr">
          <span class="contact-option-ic">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </span>
          <div>
            <strong>Head office</strong>
            <address style="font-style:normal;color:var(--muted);font-size:.93rem">
              <?= esc(SITE_STREET) ?><br />
              <?= esc(SITE_CITY) ?>, <?= esc(SITE_STATE) ?> <?= esc(SITE_ZIP) ?>, India
            </address>
          </div>
        </div>
        <div class="contact-hours">
          <strong>Office hours</strong>
          <p>Monday – Friday, 9:00 AM – 6:00 PM IST</p>
          <p style="margin:0">We typically respond within 4 hours during business hours.</p>
        </div>
      </div>

      <!-- ── Contact form ── -->
      <div class="contact-form-wrap reveal">
        <form id="contact-form" novalidate>
          <input type="hidden" name="csrf_token" value="<?= esc($csrf) ?>">
          <input type="hidden" name="recaptcha_token" id="recaptcha_token">
          <!-- Honeypot — hidden from real users, filled by bots -->
          <div style="display:none" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
          </div>

          <div class="cf-grid">
            <div class="cf-field">
              <label for="cf-name">Name <span aria-hidden="true">*</span></label>
              <input type="text" id="cf-name" name="name" required maxlength="100" autocomplete="name" placeholder="Your full name">
              <span class="cf-error" role="alert"></span>
            </div>
            <div class="cf-field">
              <label for="cf-email">Email <span aria-hidden="true">*</span></label>
              <input type="email" id="cf-email" name="email" required maxlength="254" autocomplete="email" placeholder="you@company.com">
              <span class="cf-error" role="alert"></span>
            </div>
            <div class="cf-field">
              <label for="cf-phone">Phone <span class="cf-optional">(optional)</span></label>
              <input type="tel" id="cf-phone" name="phone" maxlength="20" autocomplete="tel" placeholder="+91 98765 43210">
            </div>
            <div class="cf-field">
              <label for="cf-company">Company <span class="cf-optional">(optional)</span></label>
              <input type="text" id="cf-company" name="company" maxlength="120" autocomplete="organization" placeholder="Your company name">
            </div>
            <div class="cf-field">
              <label for="cf-service">Service interested in</label>
              <select id="cf-service" name="service">
                <option value="">Select a service…</option>
                <option>Custom Software</option>
                <option>Web Application</option>
                <option>Mobile App</option>
                <option>Cloud / DevOps</option>
                <option>AI Integration</option>
                <option>E-commerce</option>
                <option>Other</option>
              </select>
            </div>
            <div class="cf-field">
              <label for="cf-budget">Approximate budget</label>
              <select id="cf-budget" name="budget">
                <option value="">Select a range…</option>
                <option>Under ₹5L</option>
                <option>₹5L – ₹15L</option>
                <option>₹15L – ₹50L</option>
                <option>₹50L+</option>
                <option>Not sure yet</option>
              </select>
            </div>
          </div>

          <div class="cf-field">
            <label for="cf-message">Tell us about your project <span aria-hidden="true">*</span></label>
            <textarea id="cf-message" name="message" required minlength="10" maxlength="3000" rows="5" placeholder="What are you building? What's the main challenge you want to solve?"></textarea>
            <span class="cf-error" role="alert"></span>
          </div>

          <div class="cf-footer">
            <p class="cf-privacy">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              Your data is used only to respond to your enquiry and never shared with third parties.
            </p>
            <button type="submit" class="btn btn-primary cf-submit" id="cf-submit">
              <span class="cf-btn-text">Send Message</span>
              <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </button>
          </div>

          <div id="cf-result" role="alert" aria-live="polite" style="display:none"></div>
        </form>
      </div>

    </div>

    <!-- Google Maps -->
    <?php if (defined('MAPS_EMBED_URL') && MAPS_EMBED_URL !== 'REPLACE_MAPS_EMBED_URL'): ?>
    <div class="maps-wrap reveal" style="margin-top:48px;border-radius:16px;overflow:hidden;border:1px solid var(--border)">
      <iframe
        src="<?= esc(MAPS_EMBED_URL) ?>"
        width="100%" height="360"
        style="border:0;display:block"
        allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="<?= esc(SITE_NAME) ?> office location"
      ></iframe>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php if ($recap_key && $recap_key !== 'REPLACE_RECAPTCHA_SITE_KEY'): ?>
<script src="https://www.google.com/recaptcha/api.js?render=<?= esc($recap_key) ?>"></script>
<script>
window.__recaptchaSiteKey = <?= json_encode($recap_key) ?>;
</script>
<?php endif; ?>
