<?php
$people = rows('SELECT * FROM people WHERE visible = 1 ORDER BY sort, id');
$founder = null;
foreach ($people as $p) if ($p['is_founder']) { $founder = $p; break; }
hero(c('about.eyebrow'), c('about.title'), c('about.intro'), image('hero_about', '/assets/img/band.jpg'));
?>
<nav class="subnav wrap" aria-label="On this page"><span>ON THIS PAGE</span><a href="#brand">About</a><a href="#values">Values</a><?php if (s('show_directors') === '1'): ?><a href="#directors">Directors</a><?php endif ?><a href="#founder">Founder</a></nav>
<section class="section" id="brand">
  <div class="wrap split">
    <div>
      <p class="eyebrow"><?= e(c('about.brand_label')) ?></p>
      <h2><?= e(c('about.brand_title')) ?></h2>
      <p class="philosophy dark"><strong><?= e(c('home.philosophy_strong')) ?></strong> <span class="arrow">→</span> <span class="soft"><?= e(c('home.philosophy_soft')) ?></span></p>
      <p><?= e(c('about.brand_text')) ?><?php if (s('legacy_live') === '1'): ?> <a href="<?= e(s('legacy_url')) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://#', '', s('legacy_url'))) ?> →</a><?php endif ?></p>
      <p class="eyebrow mt"><?= e(c('about.promise_label')) ?></p>
      <p><?= e(c('about.promise_text')) ?></p>
      <a class="text-link" href="<?= e(s('website_main')) ?>" target="_blank" rel="noopener"><?= e(c('about.promise_link')) ?></a>
    </div>
    <div class="card teaser vertical">
      <div class="teaser-img tall" style="background-image:url('<?= e(image('about_stepwell', '/assets/img/stepwell_strip.jpg')) ?>')" role="img" aria-label="Stepwell detail"></div>
      <h3><?= e(c('about.stepwell_title')) ?></h3>
      <p><?= e(c('about.stepwell_text')) ?></p>
      <a class="text-link" href="<?= e(c('about.stepwell_url')) ?>"<?= ext_attrs(c('about.stepwell_url')) ?>><?= e(c('about.stepwell_link')) ?></a>
    </div>
  </div>
</section>
<section class="section alt" id="values">
  <div class="wrap">
    <div class="values-band" style="background-image:url('<?= e(image('about_values', '/assets/img/values_band.jpg')) ?>')" role="img" aria-label="Stepwell colonnade"></div>
    <p class="eyebrow"><?= e(c('about.values_label')) ?></p>
    <h2><?= e(c('about.values_title')) ?></h2>
    <div class="cards four">
      <?php foreach (pairs(c('about.values')) as $i => [$t, $d]): ?><div class="card step"><span class="num">0<?= $i + 1 ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div><?php endforeach ?>
    </div>
    <p class="eyebrow mt"><?= e(c('about.uphold_label')) ?></p>
    <div class="cards two">
      <?php foreach (pairs(c('about.uphold')) as [$t, $d]): ?><div class="card mini"><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div><?php endforeach ?>
    </div>
  </div>
</section>
<?php if (s('show_directors') === '1' && $people): ?>
<section class="section" id="directors">
  <div class="wrap">
    <p class="eyebrow"><?= e(c('about.directors_label')) ?></p>
    <h2><?= e(c('about.directors_title')) ?></h2>
    <div class="people">
      <?php foreach ($people as $p): ?>
        <div class="person card">
          <?= person_photo($p) ?>
          <h3><?= e($p['name']) ?></h3>
          <p class="role"><?= e($p['role']) ?><?= $p['credentials'] ? '<br><span>' . e($p['credentials']) . '</span>' : '' ?></p>
          <?php if ($p['din']): ?><p class="meta">DIN: <?= e($p['din']) ?></p><?php endif ?>
          <?php if ($p['bio']): ?><p><?= nl2br(e($p['bio'])) ?></p><?php endif ?>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>
<section class="section alt" id="founder">
  <div class="wrap founder">
    <div class="founder-photo"><?= $founder ? person_photo($founder, 'large') : '' ?></div>
    <div>
      <h2><?= e(c('about.founder_title')) ?></h2>
      <div class="prose"><?= clean_html(c('about.founder_message')) ?></div>
      <?php if ($founder): ?>
        <p class="signoff"><?= e(c('about.founder_signoff')) ?><br><strong><?= e($founder['name']) ?></strong><br><?= e($founder['credentials']) ?><br><?= e(str_contains($founder['role'], 'Founder') ? 'Founder, SECGROW®' : $founder['role']) ?></p>
      <?php endif ?>
    </div>
  </div>
</section>
