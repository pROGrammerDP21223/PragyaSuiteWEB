<?php
/**
 * Renders a "We also serve" city-links block on service pages.
 * Only shown when the current page has a matching city slug base.
 *
 * @var array $page
 * @var array $all_pages
 */

// Derive slug base from current page slug (works for service pages only)
$slug  = $page['slug'] ?? '';
$cities_for_service = city_pages_for_service($all_pages, $slug);

if (empty($cities_for_service)) { return; }
?>
<section class="city-links" aria-label="Locations we serve">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Locations</span>
      <h2>We serve businesses across India</h2>
      <p>Our team works remotely and on-site. Browse our <?= esc($page['title']) ?> services by city.</p>
    </div>
    <div class="city-grid reveal">
      <?php foreach ($cities_for_service as $cp): ?>
        <a href="<?= esc($cp['url'] ?? ('/' . $cp['slug'] . '/')) ?>" class="city-card">
          <span class="city-name"><?= esc($cp['hero']['eyebrow'] ?? $cp['title']) ?></span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
