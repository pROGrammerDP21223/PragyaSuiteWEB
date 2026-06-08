<?php
/** @var array $page */
$cases = $page['case_studies'] ?? [];
if (empty($cases)) { return; }
?>
<!-- ============= CASE STUDIES HUB ============= -->
<section class="hero" id="home" style="padding-bottom:64px">
  <div class="container">
    <div class="section-head reveal" style="margin-bottom:16px">
      <span class="eyebrow">Case Studies</span>
      <h1>Software That Moved <span>Real Numbers</span></h1>
      <p class="lead">Three deep-dives into the work we're proud of — specific problems, specific solutions, specific outcomes. No vanity metrics, no vague "digital transformation" language.</p>
    </div>
  </div>
</section>

<section style="padding-top:0;padding-bottom:clamp(64px,10vw,112px)">
  <div class="container">
    <div class="cs-hub-list">
      <?php foreach ($cases as $i => $cs): ?>
        <article class="cs-hub-card reveal<?= $i > 0 ? ' data-delay="' . min($i,2) . '"' : '' ?>">

          <div class="cs-hub-art">
            <img
              src="<?= esc($cs['image']) ?>"
              alt="<?= esc($cs['image_alt']) ?>"
              width="560" height="320"
              loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
              decoding="<?= $i === 0 ? 'sync' : 'async' ?>"
            />
          </div>

          <div class="cs-hub-body">
            <div class="cs-hub-meta">
              <span class="case-tag"><?= esc($cs['tag']) ?></span>
              <?php if (!empty($cs['industry'])): ?>
                <span class="cs-hub-industry"><?= esc($cs['industry']) ?></span>
              <?php endif; ?>
            </div>

            <h2 class="cs-hub-title"><?= esc($cs['title']) ?></h2>

            <div class="cs-hub-row"><b>Challenge</b><span><?= esc($cs['challenge']) ?></span></div>
            <div class="cs-hub-row"><b>Solution</b><span><?= esc($cs['solution']) ?></span></div>

            <?php if (!empty($cs['results'])): ?>
              <div class="cs-hub-results">
                <?php foreach (array_slice($cs['results'], 0, 3) as $r): ?>
                  <div class="cs-result-pill">
                    <strong><?= esc($r['metric']) ?></strong>
                    <span><?= esc($r['label']) ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="cs-hub-results">
                <div class="cs-result-pill">
                  <strong><?= esc($cs['result']['metric']) ?></strong>
                  <span><?= esc($cs['result']['label']) ?></span>
                </div>
              </div>
            <?php endif; ?>

            <?php if (!empty($cs['tech'])): ?>
              <div class="tech-pills" style="margin-top:16px">
                <?php foreach ($cs['tech'] as $t): ?>
                  <span class="tech-pill"><?= esc($t) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if (!empty($cs['slug'])): ?>
              <a href="/<?= esc($cs['slug']) ?>/" class="btn btn-primary" style="margin-top:24px;align-self:flex-start">
                Read full case study
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
              </a>
            <?php endif; ?>
          </div>

        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
