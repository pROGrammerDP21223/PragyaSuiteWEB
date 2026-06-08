<?php
/** @var array $page */
$benefits = $page['why_us'] ?? [];
if (empty($benefits)) { return; }

$icons = [
    'shield'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2 4 6v6c0 5 3.5 9 8 10 4.5-1 8-5 8-10V6z"/></svg>',
    'clock'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>',
    'team'    => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.4"/><circle cx="17" cy="9" r="2.8"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M14 20c0-2.4 2-4.4 4.5-4.4S23 17.6 23 20"/></svg>',
    'chart'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l5-5 4 4 8-9"/><polyline points="14 7 21 7 21 14"/></svg>',
    'support' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.4 8.4 0 0 1-8-8.4A8.4 8.4 0 0 1 12 3a8.4 8.4 0 0 1 9 8.5z"/><path d="M8 11h.01M12 11h.01M16 11h.01"/></svg>',
];
?>
<!-- ============= WHY US ============= -->
<section id="why">
  <div class="container">
    <div class="why-grid">
      <div class="why-art reveal">
        <img
          src="/assets/illustrations/why-us.svg"
          alt="Illustration of a cross-functional engineering team collaborating"
          width="560" height="480"
          loading="lazy"
          decoding="async"
        />
      </div>
      <div class="reveal" data-delay="1">
        <span class="eyebrow">Why <?= esc(SITE_NAME) ?></span>
        <h2>Engineering partners, not just vendors</h2>
        <p class="lead">We embed with your team, communicate in plain language, and own outcomes from architecture decisions to production support.</p>
        <ul class="benefits">
          <?php foreach ($benefits as $b): ?>
            <li class="benefit">
              <span class="benefit-ic"><?= $icons[$b['icon']] ?? '' ?></span>
              <div>
                <h3><?= esc($b['title']) ?></h3>
                <p><?= esc($b['body']) ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
