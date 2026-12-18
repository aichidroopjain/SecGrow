<?php hero(c('approach.eyebrow'), c('approach.title'), c('approach.intro'), image('hero_approach', '/assets/img/band.jpg')); ?>
<section class="section">
  <div class="wrap cards three">
    <?php for ($i = 1; $i <= 3; $i++): ?>
      <div class="card step big">
        <span class="num">0<?= $i ?></span><h2><?= e(c("step$i.title")) ?></h2>
        <p class="lead-line"><?= e(c("step$i.lead")) ?></p>
        <ul class="ticks"><?php foreach (lines(c("step$i.points")) as $pt): ?><li><?= e($pt) ?></li><?php endforeach ?></ul>
      </div>
    <?php endfor ?>
  </div>
</section>
<section class="section alt">
  <div class="wrap split">
    <div>
      <p class="eyebrow"><?= e(c('approach.beh_label')) ?></p>
      <h2><?= e(c('approach.beh_title')) ?></h2>
      <p><?= e(c('approach.beh_text')) ?></p>
      <div class="chips"><?php foreach (lines(c('approach.beh_words')) as $w): ?><span class="chip"><?= e($w) ?></span><?php endforeach ?></div>
    </div>
    <div>
      <p class="eyebrow"><?= e(c('approach.svc_label')) ?></p>
      <h2><?= e(c('approach.svc_title')) ?></h2>
      <p><?= e(c('approach.svc_text')) ?></p>
      <ul class="ticks"><?php foreach (lines(c('approach.svc_points')) as $pt): ?><li><?= e($pt) ?></li><?php endforeach ?></ul>
    </div>
  </div>
</section>
<section class="section" id="step-by-step">
  <div class="wrap">
    <p class="eyebrow"><?= e(c('approach.sop_label')) ?></p>
    <h2><?= e(c('approach.sop_title')) ?></h2>
    <ol class="steps-list">
      <?php foreach (pairs(c('approach.sop_steps')) as $i => [$t, $d]): ?><li><span class="num"><?= $i + 1 ?></span><div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div></li><?php endforeach ?>
    </ol>
    <a class="text-link" href="/client-life-cycle-sop"><?= e(c('approach.sop_link')) ?></a>
  </div>
</section>
<section class="section alt">
  <div class="wrap cards two">
    <div class="card note">
      <p class="eyebrow"><?= e(c('approach.role_label')) ?></p>
      <p><?= e(c('approach.role_text')) ?></p>
      <a class="text-link" href="/offerings#how-we-are-paid"><?= e(c('approach.role_link')) ?></a>
    </div>
    <div class="card note">
      <p class="eyebrow"><?= e(c('approach.legacy_label')) ?></p>
      <p><?= e(c('approach.legacy_text')) ?> <a href="/commission-disclosure">Commission Disclosure</a></p>
      <?php if (s('legacy_live') === '1'): ?><a class="text-link" href="<?= e(s('legacy_url')) ?>" target="_blank" rel="noopener"><?= e(c('approach.legacy_link')) ?></a><?php endif ?>
    </div>
  </div>
</section>
