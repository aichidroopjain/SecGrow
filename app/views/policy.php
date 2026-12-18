<?php
$body = tokens(clean_html($p['body']));
preg_match_all('#<h2 id="(s\d+)"><span class="num">\d+</span>\s*(.*?)</h2>#', $body, $toc, PREG_SET_ORDER);
$sops = $p['slug'] === 'client-life-cycle-sop' ? rows('SELECT * FROM sops WHERE visible = 1 ORDER BY sort, id') : [];
$sop_id = fn($r) => 'sop-' . trim(preg_replace('/[^0-9a-z]+/', '-', strtolower((string)$r['number'])), '-') . '-' . $r['id'];
?>
<section class="section">
  <div class="wrap<?= ($toc || $sops) ? ' with-side policy' : ' narrow' ?>">
    <?php if ($toc): ?>
      <aside><details open class="toc"><summary>In this policy</summary><ol><?php foreach ($toc as $t): ?><li><a href="#<?= $t[1] ?>"><?= $t[2] ?></a></li><?php endforeach ?></ol></details></aside>
    <?php elseif ($sops): ?>
      <aside><details open class="toc"><summary>In this procedure</summary><ul class="toc-sop"><?php foreach ($sops as $r): ?><li class="<?= str_contains((string)$r['number'], '.') ? 'sub' : '' ?>"><a href="#<?= e($sop_id($r)) ?>"><?= e($r['number']) ?>. <?= e($r['title']) ?></a></li><?php endforeach ?></ul></details></aside>
    <?php endif ?>
    <div>
      <?php if (!$p['visible']): ?><p class="draft-flag">Hidden page: visible only to admins</p><?php endif ?>
      <?php if ($p['eyebrow']): ?><p class="eyebrow"><?= e($p['eyebrow']) ?></p><?php endif ?>
      <h1><?= e($p['title']) ?></h1>
      <?php if ($p['intro']): ?><p class="lead dark"><?= e($p['intro']) ?></p><?php endif ?>
      <?php if ($p['updated_label']): ?><p class="meta">Last updated: <?= e($p['updated_label']) ?></p><?php endif ?>
      <div class="prose"><?= $body ?></div>
      <?php foreach ($sops as $r): $sub = str_contains((string)$r['number'], '.'); ?>
        <section class="sop<?= $sub ? ' sop-sub' : '' ?>" id="<?= e($sop_id($r)) ?>">
          <<?= $sub ? 'h3' : 'h2' ?> class="sop-h"><span class="sop-num"><?= e($r['number']) ?></span> <?= e($r['title']) ?></<?= $sub ? 'h3' : 'h2' ?>>
          <?php if ($r['summary']): ?><p class="sop-sum"><?= e($r['summary']) ?></p><?php endif ?>
          <div class="prose"><?= tokens(clean_html((string)$r['body'])) ?></div>
        </section>
      <?php endforeach ?>
      <?php if ($p['slug'] === 'commission-disclosure'): $amcs = rows("SELECT * FROM amcs WHERE file IS NOT NULL AND file != '' ORDER BY LOWER(name)"); ?>
        <div class="prose" id="commission-rates">
          <h2>Commission rates, fund house by fund house</h2>
          <p>Each document below is the commission rate sheet we have received from that fund house. It shows what the fund house pays us on its schemes.</p>
          <?php if ($amcs): ?>
            <ul class="pdf-list">
              <?php foreach ($amcs as $a): ?>
                <li><a href="<?= e($a['file']) ?>" target="_blank" rel="noopener"><span class="pdf-ic" aria-hidden="true">PDF</span><span><strong><?= e($a['name']) ?></strong><small><?= $a['as_on'] ? 'Rates as on ' . e(fmt_date($a['as_on'])) : 'Commission rate sheet' ?></small></span><span class="pdf-open">View</span></a></li>
              <?php endforeach ?>
            </ul>
          <?php else: ?>
            <p><em>Rate sheets will be listed here. Until then, commission details for any scheme are available on request.</em></p>
          <?php endif ?>
        </div>
      <?php endif ?>
    </div>
  </div>
</section>
