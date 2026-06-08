<?php
/** @var array $page */
/** @var array $all_pages */
$related = related_pages($all_pages, $page, 3);
if (empty($related)) { return; }
?>
<!-- ============= RELATED PAGES ============= -->
<section class="related-pages" aria-label="Related services">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Explore More</span>
      <h2>Related services</h2>
      <p>Other ways we help businesses build and scale great software.</p>
    </div>
    <div class="cards-3">
      <?php foreach ($related as $i => $rel):
            $delay  = $i > 0 ? ' data-delay="' . $i . '"' : '';
            $url    = esc($rel['url'] ?? ('/' . $rel['slug'] . '/'));
            $title  = esc($rel['title']);
            $desc   = esc($rel['meta_description'] ?? '');
      ?>
        <article class="svc-card reveal"<?= $delay ?>>
          <h3><a href="<?= $url ?>"><?= $title ?></a></h3>
          <?php if ($desc): ?>
            <p><?= $desc ?></p>
          <?php endif; ?>
          <a href="<?= $url ?>" class="btn btn-secondary" style="margin-top:auto">Learn more</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
