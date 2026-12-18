<?php
$topic = (string)($_GET['topic'] ?? '');
$sql = "SELECT * FROM articles WHERE status = 'published'" . ($topic !== '' ? ' AND topic = ?' : '') . ' ORDER BY number DESC, id DESC';
$list = rows($sql, $topic !== '' ? [$topic] : []);
?>
<section class="hero" style="--hero:url('<?= e(image('hero_articles', '/assets/img/v_stepwell_above.jpg')) ?>')">
  <div class="wrap hero-in">
    <h1 class="stack"><?= e(c('articles.title')) ?><span><?= e(c('articles.tagline')) ?></span></h1>
    <p class="lead"><?= e(c('articles.intro')) ?></p>
  </div>
</section>
<nav class="subnav wrap" aria-label="SECGROWnomics"><a href="/secgrownomics" aria-current="page">Articles · SECGROWnomics</a><a href="/secgrownomics/tools">Time and Value tools</a></nav>
<section class="section">
  <div class="wrap with-side">
    <div>
      <h2><?= e(c('articles.latest')) ?><?= $topic !== '' ? ': ' . e($topic) : '' ?></h2>
      <?php if (!$list): ?><p>New articles will appear here soon.</p><?php endif ?>
      <div class="article-list">
        <?php foreach ($list as $a): ?>
          <a class="card article-card" href="/secgrownomics/<?= e($a['slug']) ?>">
            <?php if ($a['image']): ?><img src="<?= e($a['image']) ?>" alt="" loading="lazy"><?php endif ?>
            <div><p class="eyebrow">#<?= sprintf('%03d', (int)$a['number']) ?> &nbsp; <?= e($a['topic']) ?></p>
            <h3><?= e($a['title']) ?></h3><p><?= e($a['summary']) ?></p>
            <p class="meta"><?= (int)$a['read_time'] ?>-minute read · <?= e(fmt_date($a['published'])) ?></p></div>
          </a>
        <?php endforeach ?>
      </div>
    </div>
    <aside>
      <h3><?= e(c('articles.topics_label')) ?></h3>
      <ul class="topic-list">
        <li><a href="/secgrownomics"<?= $topic === '' ? ' aria-current="page"' : '' ?>>All topics</a></li>
        <?php foreach (lines(c('articles.topics')) as $t): ?><li><a href="/secgrownomics?topic=<?= urlencode($t) ?>"<?= $topic === $t ? ' aria-current="page"' : '' ?>><?= e($t) ?></a></li><?php endforeach ?>
      </ul>
    </aside>
  </div>
  <p class="wrap small-note"><?= e(c('articles.footnote')) ?></p>
</section>
