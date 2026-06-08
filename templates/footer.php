</main>

<!-- ============= FOOTER ============= -->
<footer>
  <div class="container">
    <div class="f-top">
      <div class="f-brand">
        <a href="/" class="brand">
          <img src="/assets/images/logo.png" alt="" width="34" height="34" />
          <span><?= esc(SITE_NAME) ?></span>
        </a>
        <p>Custom software development for startups, SMEs and enterprise teams. Built to scale, designed to last.</p>
        <div class="socials" aria-label="Social links">
          <a href="<?= esc(SOCIAL_LINKEDIN) ?>" aria-label="LinkedIn" rel="noopener noreferrer" target="_blank">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM10 9h3.8v1.7h.1c.5-1 1.9-2 4-2 4.3 0 5.1 2.8 5.1 6.5V21h-4v-5.2c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9V21h-4z"/></svg>
          </a>
          <a href="<?= esc(SOCIAL_TWITTER) ?>" aria-label="X / Twitter" rel="noopener noreferrer" target="_blank">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2H21l-6.52 7.45L22 22h-6.36l-4.98-6.52L4.9 22H2l7-8L2 2h6.5l4.5 5.96L18.244 2z"/></svg>
          </a>
          <a href="<?= esc(SOCIAL_GITHUB) ?>" aria-label="GitHub" rel="noopener noreferrer" target="_blank">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.3-3.4-1.3-.5-1.1-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.7.4-1.1.6-1.4-2.2-.3-4.6-1.1-4.6-5a4 4 0 0 1 1-2.7c-.1-.3-.5-1.4.1-2.8 0 0 .9-.3 2.8 1a9.6 9.6 0 0 1 5 0c1.9-1.3 2.8-1 2.8-1 .6 1.4.2 2.5.1 2.8a4 4 0 0 1 1 2.7c0 3.9-2.4 4.7-4.6 5 .4.3.7.9.7 1.9v2.8c0 .3.2.6.7.5A10 10 0 0 0 12 2z"/></svg>
          </a>
        </div>
      </div>
      <div class="f-col">
        <h4>Company</h4>
        <ul>
          <li><a href="/">Home</a></li>
          <li><a href="/about/">About</a></li>
          <li><a href="/case-studies/">Case Studies</a></li>
          <li><a href="/contact/">Contact</a></li>
        </ul>
      </div>
      <div class="f-col">
        <h4>Services</h4>
        <ul>
          <li><a href="/custom-software-development/">Custom Software</a></li>
          <li><a href="/web-application-development/">Web Applications</a></li>
          <li><a href="/mobile-app-development/">Mobile Apps</a></li>
          <li><a href="/cloud-solutions/">Cloud &amp; DevOps</a></li>
          <li><a href="/ai-software-solutions/">AI Integration</a></li>
        </ul>
      </div>
      <div class="f-col">
        <h4>Case Studies</h4>
        <ul>
          <li><a href="/case-studies/fintech-real-time-payments/">Fintech Payments</a></li>
          <li><a href="/case-studies/logistics-fleet-intelligence/">Logistics Fleet</a></li>
          <li><a href="/case-studies/healthcare-remote-patient-monitoring/">Healthcare RPM</a></li>
          <li><a href="/case-studies/">View all</a></li>
        </ul>
      </div>
      <div class="f-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="mailto:<?= esc(SITE_EMAIL) ?>"><?= esc(SITE_EMAIL) ?></a></li>
          <li><a href="/contact/">Book Consultation</a></li>
          <li><a href="#">Privacy</a></li>
          <li><a href="#">Terms</a></li>
        </ul>
      </div>
    </div>
    <!-- Location links — on every page for fast indexing -->
    <div class="f-locations">
      <span class="f-loc-label">We serve:</span>
      <div class="f-loc-links">
        <a href="/custom-software-development-mumbai/">Mumbai</a>
        <a href="/custom-software-development-bkc/">BKC</a>
        <a href="/custom-software-development-andheri/">Andheri</a>
        <a href="/custom-software-development-lower-parel/">Lower Parel</a>
        <a href="/custom-software-development-powai/">Powai</a>
        <a href="/custom-software-development-navi-mumbai/">Navi Mumbai</a>
        <a href="/custom-software-development-thane/">Thane</a>
        <a href="/custom-software-development-pune/">Pune</a>
        <a href="/custom-software-development-hinjewadi/">Hinjewadi</a>
        <a href="/custom-software-development-kharadi/">Kharadi</a>
        <a href="/custom-software-development-baner/">Baner</a>
        <a href="/custom-software-development-bangalore/">Bangalore</a>
        <a href="/custom-software-development-delhi/">Delhi</a>
        <a href="/custom-software-development-hyderabad/">Hyderabad</a>
      </div>
    </div>
    <div class="f-bottom">
      <span>&copy; <span id="year"></span> <?= esc(SITE_NAME) ?>. All rights reserved.</span>
      <span>Built with care. Engineered to last.</span>
    </div>
  </div>
</footer>

<!-- WhatsApp floating button — replace WHATSAPP_NUMBER in config.php -->
<a
  href="https://wa.me/<?= esc(WHATSAPP_NUMBER) ?>?text=Hi%2C%20I%27d%20like%20to%20discuss%20a%20project"
  class="wa-float"
  target="_blank"
  rel="noopener noreferrer"
  aria-label="Chat on WhatsApp"
>
  <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.29-.15-1.7-.84-1.96-.93-.27-.1-.46-.15-.65.15-.2.29-.75.93-.92 1.12-.17.2-.34.22-.63.07-.29-.14-1.22-.45-2.33-1.43-.86-.77-1.44-1.72-1.61-2.01-.17-.29-.02-.45.13-.6.13-.13.29-.34.43-.51.15-.17.2-.29.29-.49.1-.2.05-.37-.02-.51-.07-.15-.65-1.56-.89-2.14-.23-.56-.47-.48-.65-.49H8.2c-.17 0-.46.07-.7.34-.24.27-.92.9-.92 2.19s.94 2.54 1.07 2.72c.14.17 1.85 2.82 4.48 3.96.63.27 1.12.43 1.5.55.63.2 1.2.17 1.65.1.5-.07 1.55-.63 1.77-1.24.22-.61.22-1.13.15-1.24-.07-.1-.27-.17-.56-.31zM12.04 21.5h-.02a9.44 9.44 0 0 1-4.8-1.32l-.35-.2-3.6.94.96-3.5-.22-.36a9.44 9.44 0 0 1-1.45-5.02c0-5.22 4.25-9.46 9.48-9.46a9.41 9.41 0 0 1 6.7 2.78 9.39 9.39 0 0 1 2.77 6.69c0 5.22-4.25 9.45-9.47 9.45zm8.05-17.5A11.38 11.38 0 0 0 12.04 1C5.93 1 1 5.93 1 12.04a11.04 11.04 0 0 0 1.48 5.53L1 23l5.57-1.46a11.06 11.06 0 0 0 5.46 1.44h.01C18.15 23 23 18.07 23 11.96A11.32 11.32 0 0 0 20.09 4z"/></svg>
</a>

<script src="/script.js" defer></script>
</body>
</html>
