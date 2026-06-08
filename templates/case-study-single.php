<?php
/** @var array $page */
$cs = $page['case_study'] ?? [];
if (empty($cs)) { return; }
?>
<!-- ============= CASE STUDY HERO ============= -->
<section class="hero" id="home" style="padding-bottom:56px">
  <div class="container">
    <div class="reveal" style="max-width:800px">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap">
        <span class="case-tag"><?= esc($cs['tag']) ?></span>
        <?php if (!empty($cs['industry'])): ?>
          <span class="eyebrow" style="margin:0"><?= esc($cs['industry']) ?></span>
        <?php endif; ?>
      </div>
      <h1><?= esc($cs['title']) ?></h1>
      <p class="lead"><?= esc($cs['challenge']) ?></p>

      <!-- Key stats strip -->
      <div class="cs-single-meta">
        <?php if (!empty($cs['client'])): ?>
          <div class="cs-meta-item">
            <span class="cs-meta-label">Client</span>
            <span class="cs-meta-val"><?= esc($cs['client']) ?></span>
          </div>
        <?php endif; ?>
        <?php if (!empty($cs['timeline'])): ?>
          <div class="cs-meta-item">
            <span class="cs-meta-label">Timeline</span>
            <span class="cs-meta-val"><?= esc($cs['timeline']) ?></span>
          </div>
        <?php endif; ?>
        <?php if (!empty($cs['team_size'])): ?>
          <div class="cs-meta-item">
            <span class="cs-meta-label">Team</span>
            <span class="cs-meta-val"><?= esc($cs['team_size']) ?></span>
          </div>
        <?php endif; ?>
        <?php if (!empty($cs['services_used'])): ?>
          <div class="cs-meta-item">
            <span class="cs-meta-label">Services</span>
            <span class="cs-meta-val"><?= esc(implode(', ', $cs['services_used'])) ?></span>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ============= CASE STUDY BODY ============= -->
<section style="padding-top:0;padding-bottom:clamp(64px,10vw,112px)">
  <div class="container">
    <div class="cs-single-grid">

      <!-- Main content -->
      <div class="cs-single-content">

        <!-- Challenge -->
        <div class="cs-section reveal">
          <h2>The Challenge</h2>
          <?php foreach (explode("\n\n", trim($cs['challenge_full'] ?? $cs['challenge'])) as $para): ?>
            <p><?= esc(trim($para)) ?></p>
          <?php endforeach; ?>
        </div>

        <!-- Solution -->
        <div class="cs-section reveal">
          <h2>Our Approach</h2>
          <?php foreach (explode("\n\n", trim($cs['solution_full'] ?? $cs['solution'])) as $para): ?>
            <p><?= esc(trim($para)) ?></p>
          <?php endforeach; ?>
        </div>

        <!-- Approach steps -->
        <?php if (!empty($cs['approach'])): ?>
          <div class="cs-section reveal">
            <h2>How We Built It</h2>
            <div class="cs-steps">
              <?php foreach ($cs['approach'] as $idx => $step): ?>
                <div class="cs-step">
                  <div class="cs-step-num"><?= $idx + 1 ?></div>
                  <div class="cs-step-body">
                    <h3><?= esc($step['step']) ?></h3>
                    <p><?= esc($step['body']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Image -->
        <div class="cs-single-art reveal">
          <img
            src="<?= esc($cs['image']) ?>"
            alt="<?= esc($cs['image_alt']) ?>"
            width="760" height="420"
            loading="lazy"
            decoding="async"
          />
        </div>

      </div>

      <!-- Sidebar -->
      <aside class="cs-single-aside">

        <!-- Results -->
        <?php if (!empty($cs['results'])): ?>
          <div class="cs-aside-box reveal">
            <h3>Results</h3>
            <div class="cs-aside-results">
              <?php foreach ($cs['results'] as $r): ?>
                <div class="cs-aside-result">
                  <strong><?= esc($r['metric']) ?></strong>
                  <span><?= esc($r['label']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Tech stack -->
        <?php if (!empty($cs['tech'])): ?>
          <div class="cs-aside-box reveal">
            <h3>Technologies Used</h3>
            <div class="tech-pills">
              <?php foreach ($cs['tech'] as $t): ?>
                <span class="tech-pill"><?= esc($t) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Testimonial -->
        <?php if (!empty($cs['testimonial'])): $t = $cs['testimonial']; ?>
          <div class="cs-aside-box cs-aside-testimonial reveal">
            <blockquote>
              <p>"<?= esc($t['quote']) ?>"</p>
            </blockquote>
            <div class="testi-author">
              <?php if (!empty($t['image'])): ?>
                <img src="<?= esc($t['image']) ?>" alt="" width="44" height="44" loading="lazy" decoding="async" />
              <?php endif; ?>
              <div>
                <strong><?= esc($t['author']) ?></strong>
                <span><?= esc($t['role']) ?></span>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- CTA -->
        <div class="cs-aside-box cs-aside-cta reveal">
          <h3>Have a similar challenge?</h3>
          <p>Tell us about your project and we'll come back with a clear plan within one business day.</p>
          <a href="/contact/" class="btn btn-primary" style="width:100%;justify-content:center">
            Book a Free Discovery Call
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </a>
        </div>

      </aside>
    </div>
  </div>
</section>
