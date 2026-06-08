<?php
/** @var array $page */
$cases = $page['case_studies'] ?? [];
if (empty($cases)) { return; }
?>
<!-- ============= CASE STUDIES ============= -->
<section class="cases" id="projects">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Case Studies</span>
      <h2>Software that moved the numbers</h2>
      <p>Selected work across fintech, logistics and healthcare — measurable outcomes, not vanity metrics.</p>
    </div>
    <div class="cards-3">
      <?php foreach ($cases as $i => $case):
            $delay = $i > 0 ? ' data-delay="' . $i . '"' : '';
      ?>
        <article class="case-card reveal"<?= $delay ?>>
          <div class="case-art">
            <img
              src="<?= esc($case['image']) ?>"
              alt="<?= esc($case['image_alt']) ?>"
              width="480" height="280"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="case-body">
            <span class="case-tag"><?= esc($case['tag']) ?></span>
            <h3><?= esc($case['title']) ?></h3>
            <div class="case-row"><b>Challenge</b><span><?= esc($case['challenge']) ?></span></div>
            <div class="case-row"><b>Solution</b><span><?= esc($case['solution']) ?></span></div>
            <div class="case-result">
              <strong><?= esc($case['result']['metric']) ?></strong>
              <em><?= esc($case['result']['label']) ?></em>
            </div>
            <?php if (!empty($case['slug'])): ?>
              <a href="/<?= esc($case['slug']) ?>/" class="btn btn-secondary" style="align-self:flex-start;margin-top:auto">
                Read case study
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
