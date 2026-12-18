<?php
/** Sitemap for visitors: every public page in one list. Search engines use /sitemap.xml. */
$products = rows('SELECT name, slug FROM products WHERE visible = 1 ORDER BY sort, id');
$articles = rows("SELECT number, title, slug FROM articles WHERE status = 'published' ORDER BY number DESC");
$tools = rows('SELECT name, slug FROM tools WHERE enabled = 1 ORDER BY sort, id');
$policies = rows('SELECT title, slug FROM pages WHERE visible = 1 ORDER BY sort, id');
?>
<section class="section"><div class="wrap">
  <p class="eyebrow">Sitemap</p>
  <h1>All pages on this website</h1>
  <div class="sitemap">
    <div><h2>Main pages</h2><ul>
      <li><a href="/"><?= e(c('nav.home')) ?></a></li>
      <li><a href="/approach"><?= e(c('nav.approach')) ?></a></li>
      <li><a href="/offerings"><?= e(c('nav.offerings')) ?></a>
        <?php if ($products): ?><ul><?php foreach ($products as $p): ?><li><a href="/offerings#<?= e($p['slug']) ?>"><?= e($p['name']) ?></a></li><?php endforeach ?></ul><?php endif ?></li>
      <li><a href="/about"><?= e(c('nav.about')) ?></a></li>
      <li><a href="/connect"><?= e(c('nav.connect')) ?></a></li>
      <li><a href="/faqs">FAQs</a></li>
      <li><a href="/investor-resources">Investor Resources</a></li>
      <li><a href="<?= e(login_url()) ?>" rel="noopener">Client Login</a></li>
      <?php if (onboarding_url() !== ''): ?><li><a href="<?= e(onboarding_url()) ?>" rel="noopener"><?= e(s('onboarding_label')) ?></a></li><?php endif ?>
    </ul></div>
    <div><h2><?= e(c('nav.articles')) ?></h2><ul>
      <li><a href="/secgrownomics">All articles</a>
        <?php if ($articles): ?><ul><?php foreach ($articles as $a): ?><li><a href="/secgrownomics/<?= e($a['slug']) ?>"><?= e($a['title']) ?></a></li><?php endforeach ?></ul><?php endif ?></li>
    </ul></div>
    <div><h2>Time and Value tools</h2><ul>
      <li><a href="/secgrownomics/tools">All calculators</a>
        <?php if ($tools): ?><ul><?php foreach ($tools as $t): ?><li><a href="/secgrownomics/tools/<?= e($t['slug']) ?>"><?= e($t['name']) ?></a></li><?php endforeach ?></ul><?php endif ?></li>
    </ul></div>
    <div><h2>Disclosures and policies</h2><ul>
      <?php foreach ($policies as $p): ?><li><a href="/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></li><?php endforeach ?>
    </ul></div>
  </div>
</div></section>
