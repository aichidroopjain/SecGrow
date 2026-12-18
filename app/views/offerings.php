<?php
$products = rows('SELECT * FROM products WHERE visible = 1 ORDER BY sort, id');
hero(c('offerings.eyebrow'), c('offerings.title'), c('offerings.intro'), image('hero_offerings', '/assets/img/band.jpg'));
?>
<section class="section">
  <div class="wrap">
    <div class="cards products">
      <?php foreach ($products as $p): ?>
        <div class="card product"><h3><?= e($p['name']) ?></h3><p><?= e($p['short']) ?></p><span class="tag"><?= e($p['regulator_tag']) ?></span><a class="text-link" href="#<?= e($p['slug']) ?>">Read more →</a></div>
      <?php endforeach ?>
    </div>
    <p class="small-note"><?= tokens(e(c('offerings.note'))) ?></p>
  </div>
</section>
<?php foreach ($products as $i => $p): ?>
<section class="section product-detail<?= $i % 2 ? '' : ' alt' ?>" id="<?= e($p['slug']) ?>">
  <div class="wrap split">
    <div>
      <p class="eyebrow"><?= e($p['eyebrow']) ?></p>
      <h2><?= e($p['name']) ?></h2>
      <p><?= e($p['description']) ?></p>
      <div class="min-box"><p class="eyebrow">Minimum investment · as on <?= e(s('min_asof')) ?></p><p><?= e($p['min_investment']) ?></p></div>
    </div>
    <div>
      <h3>Points to consider</h3>
      <ul class="ticks"><?php foreach (lines($p['points']) as $pt): ?><li><?= e($pt) ?></li><?php endforeach ?></ul>
      <p class="small-note"><?= e($p['footnote']) ?></p>
    </div>
  </div>
</section>
<?php endforeach ?>
<section class="section" id="risks">
  <div class="wrap">
    <p class="eyebrow"><?= e(c('offerings.risks_label')) ?></p>
    <h2><?= e(c('offerings.risks_title')) ?></h2>
    <div class="cards four">
      <?php foreach (pairs(c('offerings.risks')) as [$t, $d]): ?><div class="card mini"><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div><?php endforeach ?>
    </div>
  </div>
</section>
<section class="section alt" id="how-we-are-paid">
  <div class="wrap cards two">
    <div class="card note">
      <p class="eyebrow"><?= e(c('offerings.paid_label')) ?></p>
      <h2><?= e(c('offerings.paid_title')) ?></h2>
      <p><?= e(c('offerings.paid_text')) ?></p>
      <a class="text-link" href="/commission-disclosure"><?= e(c('offerings.paid_link')) ?></a>
    </div>
    <div class="card note">
      <p class="eyebrow"><?= e(c('offerings.read_label')) ?></p>
      <ul class="ticks"><?php foreach (lines(c('offerings.read_points')) as $pt): ?><li><?= e($pt) ?></li><?php endforeach ?></ul>
    </div>
  </div>
</section>
