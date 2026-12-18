<?php
$topic = (string)($_GET['topic'] ?? '');
$sql = "SELECT * FROM articles WHERE status = 'published'" . ($topic !== '' ? ' AND topic = ?' : '') . ' ORDER BY number DESC, id DESC';
$list = rows($sql, $topic !== '' ? [$topic] : []);
$social = array_values(array_filter(rows('SELECT * FROM social_posts WHERE visible = 1 ORDER BY posted DESC, sort ASC, id DESC LIMIT 12'), fn($p) => str_starts_with((string)$p['url'], 'https://')));
$social_verb = ['YouTube' => 'Watch on YouTube', 'LinkedIn' => 'View on LinkedIn', 'Instagram' => 'View on Instagram', 'Facebook' => 'View on Facebook', 'X' => 'View on X'];
$social_svg = social_svg();
?>
<section class="hero" style="--hero:url('<?= e(image('hero_articles', '/assets/img/v_stepwell_above.jpg')) ?>')">
  <div class="wrap hero-in">
    <h1 class="stack"><?= e(c('articles.title')) ?><span><?= e(c('articles.tagline')) ?></span></h1>
    <p class="lead"><?= e(c('articles.intro')) ?></p>
  </div>
</section>
<nav class="subnav wrap" aria-label="SECGROWnomics"><a href="/secgrownomics" aria-current="page">Articles · SECGROWnomics</a><a href="/secgrownomics/tools">Time and Value tools</a><?php if ($social): ?><a href="#social-updates"><?= e(c('articles.social_title')) ?></a><?php endif ?></nav>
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
<?php if ($social): ?>
<section class="section alt" id="social-updates">
  <div class="wrap">
    <p class="eyebrow">SECGROWnomics</p>
    <h2><?= e(c('articles.social_title')) ?></h2>
    <p class="lead-sm"><?= e(c('articles.social_intro')) ?></p>
    <div class="cards three social-list">
      <?php foreach ($social as $p): $pf = isset($social_svg[$p['platform']]) ? $p['platform'] : 'YouTube'; ?>
        <a class="card social-card" href="<?= e($p['url']) ?>" target="_blank" rel="noopener">
          <span class="social-media<?= $p['image'] ? '' : ' no-img' ?>"><?php if ($p['image']): ?><img src="<?= e($p['image']) ?>" alt="" loading="lazy"><?php endif ?>
            <span class="social-badge"><svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><?= $social_svg[$pf] ?></svg></span><?php if ($pf === 'YouTube'): ?><span class="social-play" aria-hidden="true"></span><?php endif ?></span>
          <span class="social-body"><span class="tag"><?= e($pf) ?><?= $p['posted'] ? ' · ' . e(fmt_date($p['posted'])) : '' ?></span>
            <strong class="social-title"><?= e($p['title']) ?></strong>
            <?php if (trim((string)$p['caption']) !== ''): ?><span class="social-cap"><?= e($p['caption']) ?></span><?php endif ?>
            <span class="text-link"><?= e($social_verb[$pf]) ?> ↗<span class="sr-only"> (opens in a new tab)</span></span></span>
        </a>
      <?php endforeach ?>
    </div>
    <p class="small-note"><?= e(c('articles.social_note')) ?></p>
  </div>
</section>
<?php endif ?>
