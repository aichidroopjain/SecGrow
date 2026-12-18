<?php
$products = rows('SELECT * FROM products WHERE visible = 1 ORDER BY sort, id');
$extra = '<p class="eyebrow gold mt">' . e(c('home.philosophy_label')) . '</p>'
    . '<p class="philosophy"><strong>' . e(c('home.philosophy_strong')) . '</strong> <span class="arrow">→</span> <span class="soft">' . e(c('home.philosophy_soft')) . '</span></p>'
    . '<p class="lead">' . e(c('home.intro')) . '</p>';
hero(c('home.eyebrow'), c('home.hero_title'), '', image('hero_home', '/assets/img/band.jpg'), $extra);
echo reg_strip();
?>
<section class="section">
  <div class="wrap split">
    <div>
      <div class="btn-row">
        <a class="btn btn-teal" href="/approach"><?= e(c('home.btn_approach')) ?></a>
        <a class="btn btn-outline" href="/connect"><?= e(c('home.btn_connect')) ?></a>
        <?php if (onboarding_url() !== ''): ?><a class="btn btn-gold" href="<?= e(onboarding_url()) ?>" rel="noopener"><?= e(s('onboarding_label')) ?> →</a><?php endif ?>
      </div>
      <p class="eyebrow"><?= e(c('home.approach_label')) ?></p>
      <h2><?= e(c('home.approach_title')) ?></h2>
      <a class="text-link" href="/approach"><?= e(c('home.approach_link')) ?></a>
    </div>
    <div class="cards three">
      <?php for ($i = 1; $i <= 3; $i++): ?>
        <div class="card step"><span class="num">0<?= $i ?></span><h3><?= e(c("step$i.title")) ?></h3><p><?= e(c("step$i.lead")) ?></p></div>
      <?php endfor ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <div class="sec-head">
      <div><p class="eyebrow"><?= e(c('home.offer_label')) ?></p><h2><?= e(c('home.offer_title')) ?></h2></div>
      <p><?= e(c('home.offer_intro')) ?></p>
      <a class="text-link" href="/offerings"><?= e(c('home.offer_link')) ?></a>
    </div>
    <div class="cards products">
      <?php foreach ($products as $p): ?>
        <a class="card product" href="/offerings#<?= e($p['slug']) ?>"><h3><?= e($p['name']) ?></h3><span class="tag"><?= e($p['regulator_tag']) ?></span></a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="band-img">
  <div class="band-photo" style="background-image:url('<?= e(image('home_behaviour', '/assets/img/v_moss_water.jpg')) ?>')" role="img" aria-label="Stone steps and water in a stepwell"></div>
  <div class="band-text">
    <h2 class="serif-i"><?= e(c('home.behaviour_title')) ?></h2>
    <p><?= e(c('home.behaviour_text')) ?></p>
    <a class="btn btn-teal" href="/approach"><?= e(c('home.behaviour_link')) ?></a>
  </div>
</section>

<section class="section">
  <div class="wrap cards teasers">
    <div class="card teaser">
      <div class="teaser-img" style="background-image:url('<?= e(image('home_edu', '/assets/img/v_water_light.jpg')) ?>')" role="img" aria-label="Light on water in a stepwell"></div>
      <div><p class="eyebrow"><?= e(c('home.edu_label')) ?></p><h3 class="stack">SECGROWnomics<span><?= e(c('articles.tagline')) ?></span></h3><p><?= e(c('home.edu_text')) ?></p>
      <a class="text-link" href="/secgrownomics"><?= e(c('home.edu_link1')) ?></a><br><a class="text-link" href="/secgrownomics/tools"><?= e(c('home.edu_link2')) ?></a></div>
    </div>
    <div class="card teaser">
      <div class="teaser-img" style="background-image:url('<?= e(image('home_about', '/assets/img/carving.jpg')) ?>')" role="img" aria-label="Carved stone detail from a stepwell"></div>
      <div><p class="eyebrow"><?= e(c('home.about_label')) ?></p><h3><?= e(c('home.about_title')) ?></h3><p><?= e(c('home.about_text')) ?></p><a class="text-link" href="/about"><?= e(c('home.about_link')) ?></a></div>
    </div>
    <div class="card cta-card">
      <h3><?= e(c('home.cta_title')) ?></h3>
      <a class="btn btn-gold" href="/connect"><?= e(c('home.cta_btn')) ?></a>
    </div>
  </div>
</section>
