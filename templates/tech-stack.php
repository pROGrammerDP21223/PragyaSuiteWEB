<?php
/** @var array $page */
$tech = $page['tech_stack'] ?? [];
if (empty($tech)) { return; }
?>
<!-- ============= TECH STACK ============= -->
<section class="tech" id="technology">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Technology</span>
      <h2>A modern, proven stack</h2>
      <p>We pick the right tool for the job and standardize on technologies that have stood the test of production.</p>
    </div>
    <div class="tech-cats">
      <?php foreach ($tech as $i => $cat):
            $delay = $i > 0 ? ' data-delay="' . $i . '"' : '';
      ?>
        <div class="tech-cat reveal"<?= $delay ?>>
          <h3><?= esc($cat['category']) ?></h3>
          <div class="tech-list">
            <?php foreach ($cat['items'] as $item): ?>
              <span class="tech-pill"><?= esc($item) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
