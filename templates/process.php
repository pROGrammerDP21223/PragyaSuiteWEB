<?php
/** @var array $page */
$process = $page['process'] ?? [];
if (empty($process)) { return; }
?>
<!-- ============= PROCESS ============= -->
<section id="process">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Process</span>
      <h2>A transparent path from idea to launch</h2>
      <p>Six clear stages, weekly demos and one shared source of truth — so you always know where things stand.</p>
    </div>
    <div class="process-track">
      <?php foreach ($process as $i => $step):
            $delay = $i > 0 ? ' data-delay="' . $i . '"' : '';
      ?>
        <div class="step reveal"<?= $delay ?>>
          <div class="step-num"><?= esc($step['num']) ?></div>
          <h3><?= esc($step['title']) ?></h3>
          <p><?= esc($step['description']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
