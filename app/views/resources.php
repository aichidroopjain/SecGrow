<?php $res = rows('SELECT * FROM resources WHERE visible = 1 ORDER BY sort, id'); ?>
<section class="section">
  <div class="wrap">
    <p class="eyebrow"><?= e(c('resources.eyebrow')) ?></p>
    <h1><?= e(c('resources.title')) ?></h1>
    <p class="lead dark"><?= e(c('resources.intro')) ?></p>
    <div class="cards three">
      <?php foreach ($res as $r): ?>
        <a class="card resource" href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><h2 class="h3"><?= e($r['title']) ?></h2><p><?= e($r['description']) ?></p><span class="text-link"><?= e($r['link_label']) ?></span></a>
      <?php endforeach ?>
    </div>
    <div class="card note warn mt"><p class="eyebrow"><?= e(c('resources.safe_label')) ?></p><p><?= e(c('resources.safe_text')) ?></p></div>
    <p class="small-note"><?= e(c('resources.external')) ?></p>
  </div>
</section>
