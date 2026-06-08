<?php
/** @var array $page */
$testimonials = $page['testimonials'] ?? [];
if (empty($testimonials)) { return; }
?>
<!-- ============= TESTIMONIALS ============= -->
<section id="testimonials">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Testimonials</span>
      <h2>What partners say</h2>
      <p>A few words from the founders and product leaders we've shipped alongside.</p>
    </div>
    <div class="t-grid">
      <?php foreach ($testimonials as $i => $t):
            $delay = $i > 0 ? ' data-delay="' . $i . '"' : '';
      ?>
        <article class="t-card reveal"<?= $delay ?>>
          <span class="t-quote-mark" aria-hidden="true">"</span>
          <p class="t-quote"><?= esc($t['quote']) ?></p>
          <div class="t-author">
            <img
              src="<?= esc($t['image']) ?>"
              alt=""
              width="48" height="48"
              loading="lazy"
              decoding="async"
            />
            <div>
              <b><?= esc($t['author']) ?></b>
              <span><?= esc($t['role']) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
