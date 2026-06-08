<?php
/** @var array $page */
$faqs = $page['faqs'] ?? [];
if (empty($faqs)) { return; }
?>
<!-- ============= FAQ ============= -->
<section class="faq-section" id="faq">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">FAQ</span>
      <h2>Frequently asked questions</h2>
      <p>Straight answers to the questions we hear most from clients and prospects.</p>
    </div>
    <div class="faq-list reveal">
      <?php foreach ($faqs as $i => $faq): ?>
        <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
          <summary class="faq-question">
            <span><?= esc($faq['question']) ?></span>
            <span class="faq-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </summary>
          <div class="faq-answer">
            <p><?= esc($faq['answer']) ?></p>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
