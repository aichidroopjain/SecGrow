<?php
$more = rows("SELECT number, title, slug FROM articles WHERE status = 'published' AND id != ? ORDER BY number DESC LIMIT 5", [$a['id']]);
$tool = $a['related_tool'] ? row('SELECT * FROM tools WHERE slug = ? AND enabled = 1', [$a['related_tool']]) : null;
$url = rtrim(s('site_url'), '/') . '/secgrownomics/' . $a['slug'];
?>
<article class="section">
  <div class="wrap narrow">
    <p class="crumbs"><a href="/secgrownomics">SECGROWnomics</a> › <a href="/secgrownomics?topic=<?= urlencode($a['topic']) ?>"><?= e($a['topic']) ?></a></p>
    <?php if ($a['status'] !== 'published'): ?><p class="draft-flag">Draft: visible only to admins</p><?php endif ?>
    <p class="eyebrow">SECGROWNOMICS #<?= sprintf('%03d', (int)$a['number']) ?> &nbsp; <?= e(c('articles.tagline')) ?></p>
    <h1 class="article-title"><?= e($a['title']) ?></h1>
    <p class="meta"><?= (int)$a['read_time'] ?>-minute read · Published <?= e(fmt_date($a['published'])) ?><?= $a['reviewed'] ? ' · Reviewed ' . e(fmt_date($a['reviewed'])) : '' ?></p>
    <p class="share">Share: <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank" rel="noopener">LinkedIn</a> · <a href="https://wa.me/?text=<?= urlencode($a['title'] . ' ' . $url) ?>" target="_blank" rel="noopener">WhatsApp</a> · <a href="mailto:?subject=<?= rawurlencode($a['title']) ?>&amp;body=<?= rawurlencode($url) ?>">Email</a> · <button type="button" class="linkish copy-link" data-url="<?= e($url) ?>">Copy link</button></p>
    <?php if ($a['image']): ?><img class="article-img" src="<?= e($a['image']) ?>" alt=""><?php endif ?>
    <?php if ($tool): ?><p class="try"><strong>TRY IT YOURSELF</strong> <a href="/secgrownomics/tools/<?= e($tool['slug']) ?>"><?= e($tool['name']) ?>: <?= e($tool['question']) ?> →</a></p><?php endif ?>
    <div class="prose"><?= clean_html($a['body']) ?></div>
    <?php if ($a['pull_quote']): ?><blockquote class="pull">“<?= e($a['pull_quote']) ?>”</blockquote><?php endif ?>
    <p class="disclaimer"><?= e(c('articles.disclaimer')) ?></p>
    <?php if ($more): ?>
      <h2 class="h3">More SECGROWnomics</h2>
      <ul class="more-list"><?php foreach ($more as $m): ?><li><a href="/secgrownomics/<?= e($m['slug']) ?>">#<?= sprintf('%03d', (int)$m['number']) ?> &nbsp;<?= e($m['title']) ?></a></li><?php endforeach ?></ul>
    <?php endif ?>
    <div class="card cta-card inline"><h3><?= e(c('home.cta_title')) ?></h3><a class="btn btn-gold" href="/connect"><?= e(c('home.cta_btn')) ?></a></div>
  </div>
</article>
