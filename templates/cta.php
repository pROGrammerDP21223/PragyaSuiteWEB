<?php
/** @var array $page */
$cta = $page['cta'] ?? [
    'title'       => 'Ready to Build Your Next Software Solution?',
    'description' => "Tell us about your project. We'll come back within one business day with a clear next step — no pressure, no jargon.",
    'primary'     => ['label' => 'Book a Consultation', 'url' => '/contact/'],
    'secondary'   => ['label' => 'Contact Us',         'url' => '/contact/'],
];
?>
<!-- ============= CTA BAND ============= -->
<section id="contact" aria-label="Contact">
  <div class="container">
    <div class="cta-band reveal">
      <h2><?= esc($cta['title']) ?></h2>
      <p><?= esc($cta['description']) ?></p>
      <div class="cta-actions">
        <a href="<?= esc($cta['primary']['url']) ?>" class="btn btn-light"><?= esc($cta['primary']['label']) ?></a>
        <a href="<?= esc($cta['secondary']['url']) ?>" class="btn btn-ghost-light"><?= esc($cta['secondary']['label']) ?></a>
      </div>
    </div>
  </div>
</section>
