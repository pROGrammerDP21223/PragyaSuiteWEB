<?php
/** @var array $page */
$lc      = $page['local_content'] ?? null;
if (empty($lc)) { return; }

$city    = $page['geo']['name']   ?? ($page['hero']['eyebrow'] ?? 'this city');
$service = $page['hero']['eyebrow'] ?? '';
?>

<!-- ============= LOCAL INTRO ============= -->
<section class="lc-intro">
  <div class="container">
    <div class="lc-intro-grid reveal">
      <div class="lc-intro-text">
        <?php foreach (($lc['intro'] ?? []) as $para): ?>
          <p><?= esc($para) ?></p>
        <?php endforeach; ?>

        <?php if (!empty($lc['why_local'])): ?>
          <div class="lc-why reveal">
            <h3>Why choose Pragyasuite in <?= esc($city) ?>?</h3>
            <p><?= esc($lc['why_local']) ?></p>
          </div>
        <?php endif; ?>
      </div>

      <?php if (!empty($lc['stats'])): ?>
      <div class="lc-stats reveal">
        <?php foreach ($lc['stats'] as $stat): ?>
          <div class="lc-stat">
            <span class="lc-stat-num"><?= esc($stat['number']) ?></span>
            <span class="lc-stat-label"><?= esc($stat['label']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============= LOCAL INDUSTRIES ============= -->
<?php if (!empty($lc['industries'])): ?>
<section class="lc-industries">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Industries we serve in <?= esc($city) ?></span>
      <h2>Built for <?= esc($city) ?>'s business ecosystem</h2>
    </div>
    <div class="lc-ind-grid reveal">
      <?php foreach ($lc['industries'] as $ind): ?>
        <div class="lc-ind-card">
          <h4><?= esc($ind['name']) ?></h4>
          <p><?= esc($ind['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============= LOCAL PROJECTS ============= -->
<?php if (!empty($lc['projects'])): ?>
<section class="lc-projects">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Work in <?= esc($city) ?></span>
      <h2>Projects delivered for <?= esc($city) ?> businesses</h2>
      <p>Real problems solved for real companies operating in the <?= esc($city) ?> market.</p>
    </div>
    <div class="lc-proj-grid">
      <?php foreach ($lc['projects'] as $i => $proj): ?>
        <div class="lc-proj-card reveal" <?= $i > 0 ? 'data-delay="1"' : '' ?>>
          <span class="case-tag"><?= esc($proj['tag']) ?></span>
          <h3><?= esc($proj['title']) ?></h3>
          <p><?= esc($proj['desc']) ?></p>
          <div class="lc-proj-result">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            <?= esc($proj['result']) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============= LOCAL FAQs ============= -->
<?php if (!empty($lc['faqs'])): ?>
<section class="lc-faqs">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Common questions</span>
      <h2><?= esc($service ? $service . ' in ' . $city : $city) ?> — FAQs</h2>
    </div>
    <div class="faq-list lc-faq-list reveal">
      <?php foreach ($lc['faqs'] as $faq): ?>
        <details class="faq-item">
          <summary class="faq-q">
            <?= esc($faq['q']) ?>
            <svg class="faq-ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a"><p><?= esc($faq['a']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
