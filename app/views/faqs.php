<?php $faqs = rows('SELECT * FROM faqs WHERE visible = 1 ORDER BY sort, id'); ?>
<section class="section">
  <div class="wrap narrow">
    <h1><?= e(c('faqs.title')) ?></h1>
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
        <details name="faq"<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['question']) ?></summary><div class="prose"><?= tokens(clean_html($f['answer'])) ?></div></details>
      <?php endforeach ?>
    </div>
    <p class="small-note">Answers are general information only.</p>
  </div>
</section>
