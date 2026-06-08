<?php
/** @var array $page  @var array $all_pages */
$areas = area_pages_for_city($all_pages, $page);
if (empty($areas)) { return; }

$city_name = $page['geo']['name'] ?? 'this city';
?>
<!-- ============= AREA LINKS ============= -->
<section class="city-links" aria-label="Areas we serve in <?= esc($city_name) ?>">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Areas in <?= esc($city_name) ?></span>
      <h2>We serve every corner of <?= esc($city_name) ?></h2>
      <p>Our team covers all major business districts and IT corridors across <?= esc($city_name) ?>. Find your area below.</p>
    </div>
    <div class="city-grid reveal">
      <?php foreach ($areas as $area): ?>
        <a href="/<?= esc($area['slug']) ?>/" class="city-card">
          <span class="city-name"><?= esc($area['geo']['name'] ?? $area['title']) ?></span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
