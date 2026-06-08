<?php
/** @var array $page */
$hero = $page['hero'] ?? [];
if (empty($hero)) { return; }
?>
<!-- ============= HERO ============= -->
<section class="hero" id="home">
  <div class="container hero-grid">
    <div class="reveal">
      <?php if (!empty($hero['eyebrow'])): ?>
        <span class="eyebrow"><?= esc($hero['eyebrow']) ?></span>
      <?php endif; ?>
      <h1><?= $hero['title'] /* intentional: allows <span> for gradient text */ ?></h1>
      <?php if (!empty($hero['description'])): ?>
        <p class="lead"><?= esc($hero['description']) ?></p>
      <?php endif; ?>
      <div class="hero-ctas">
        <?php if (!empty($hero['cta_primary'])): ?>
          <a href="<?= esc($hero['cta_primary']['url']) ?>" class="btn btn-primary">
            <?= esc($hero['cta_primary']['label']) ?>
            <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </a>
        <?php endif; ?>
        <?php if (!empty($hero['cta_secondary'])): ?>
          <a href="<?= esc($hero['cta_secondary']['url']) ?>" class="btn btn-secondary"><?= esc($hero['cta_secondary']['label']) ?></a>
        <?php endif; ?>
      </div>
      <?php if (!empty($hero['trust_text'])): ?>
        <div class="hero-meta">
          <div class="avatars" aria-hidden="true"><span></span><span></span><span></span></div>
          <span><?= esc($hero['trust_text']) ?></span>
        </div>
      <?php endif; ?>
    </div>
    <?php if (!empty($hero['image'])): ?>
      <div class="hero-art reveal" data-delay="1">
        <img
          src="<?= esc($hero['image']) ?>"
          alt="<?= esc($hero['image_alt'] ?? '') ?>"
          width="720" height="560"
          loading="eager"
          decoding="sync"
          fetchpriority="high"
        />
      </div>
    <?php endif; ?>
  </div>
</section>
