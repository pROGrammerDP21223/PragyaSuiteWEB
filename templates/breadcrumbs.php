<?php
/** @var array $page */
$crumbs = $page['breadcrumbs'] ?? [];
if (count($crumbs) <= 1) { return; }
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container">
    <ol class="breadcrumb-list">
      <?php foreach ($crumbs as $i => $crumb):
            $is_last = ($i === count($crumbs) - 1);
      ?>
        <li class="breadcrumb-item<?= $is_last ? ' breadcrumb-current' : '' ?>">
          <?php if (!$is_last): ?>
            <a href="<?= esc($crumb['url']) ?>"><?= esc($crumb['label']) ?></a>
            <span class="breadcrumb-sep" aria-hidden="true">›</span>
          <?php else: ?>
            <span aria-current="page"><?= esc($crumb['label']) ?></span>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</nav>
