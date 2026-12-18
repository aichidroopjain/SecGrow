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
      <?php if (!empty($gv) && $gv['ref'] === ''): ?><p><a class="btn btn-teal" href="#register"><?= e(c('grievance.form_title')) ?></a></p><?php endif ?>
      <div class="prose"><?= $body ?></div>
      <?php foreach ($sops as $r): $sub = str_contains((string)$r['number'], '.'); ?>
        <section class="sop<?= $sub ? ' sop-sub' : '' ?>" id="<?= e($sop_id($r)) ?>">
          <<?= $sub ? 'h3' : 'h2' ?> class="sop-h"><span class="sop-num"><?= e($r['number']) ?></span> <?= e($r['title']) ?></<?= $sub ? 'h3' : 'h2' ?>>
          <?php if ($r['summary']): ?><p class="sop-sum"><?= e($r['summary']) ?></p><?php endif ?>
          <div class="prose"><?= tokens(clean_html((string)$r['body'])) ?></div>
        </section>
      <?php endforeach ?>
      <?php if (!empty($gv)): $old = $gv['old']; ?>
        <div class="card form-card griev-form" id="register">
          <?php if ($gv['ref'] !== ''): ?>
            <div class="thanks" role="status"><h2><?= e(c('grievance.thanks_title')) ?></h2>
              <p class="griev-ref">Your reference number<strong><?= e($gv['ref']) ?></strong></p>
              <?php if (empty($gv['mailed'])): ?><p><strong>We could not send the confirmation email just now, so please note the reference number above.</strong> Your grievance has been recorded and our Grievance Officer will contact you.</p><?php else: ?><p><?= e(tokens_plain(c('grievance.thanks'), [])) ?></p><?php endif ?></div>
          <?php else: ?>
          <h2><?= e(c('grievance.form_title')) ?></h2>
          <p><?= e(c('grievance.form_intro')) ?></p>
          <p class="small-note">* Required field</p>
          <?php if ($gv['errors']): ?><div class="errors" role="alert"><p>Please check the following:</p><ul><?php foreach ($gv['errors'] as $er): ?><li><?= e($er) ?></li><?php endforeach ?></ul></div><?php endif ?>
          <form method="post" action="/grievance-redressal#register" class="enquiry">
            <?= csrf_field() ?>
            <input type="hidden" name="ts" value="<?= time() ?>">
            <div class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <label>Name *<input type="text" name="name" required maxlength="100" autocomplete="name" placeholder="Enter your name" value="<?= e($old['name'] ?? '') ?>"></label>
            <div class="phone-field"><span class="lbl" id="lbl-gphone">Mobile number *</span>
              <div class="phone-group">
                <select name="isd" aria-label="Country code" autocomplete="tel-country-code"><?php $isdOld = $old['isd'] ?? 'India:91'; foreach (isd_codes() as [$cn, $cc]): ?><option value="<?= e($cn . ':' . $cc) ?>"<?= $isdOld === $cn . ':' . $cc ? ' selected' : '' ?>>+<?= e($cc) ?> <?= e($cn) ?></option><?php endforeach ?></select>
                <input type="text" name="phone" required maxlength="20" inputmode="tel" autocomplete="tel-national" aria-labelledby="lbl-gphone" placeholder="Mobile number" value="<?= e($old['phone_raw'] ?? '') ?>">
              </div></div>
            <label>Email *<input type="text" name="email" required maxlength="120" inputmode="email" autocomplete="email" placeholder="name@example.com" value="<?= e($old['email'] ?? '') ?>"></label>
            <label><?= e(c('grievance.folio_label')) ?><input type="text" name="folio" maxlength="60" value="<?= e($old['folio'] ?? '') ?>"></label>
            <label>Grievance about *<select name="category" required><option value="">Select an option</option><?php foreach (lines(c('grievance.categories')) as $t): ?><option<?= ($old['category'] ?? '') === $t ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach ?></select></label>
            <label><?= e(c('grievance.details_label')) ?> *<textarea name="details" rows="6" required minlength="20" maxlength="3000" placeholder="Type here…"><?= e($old['details'] ?? '') ?></textarea><span class="hint"><?= e(c('grievance.details_hint')) ?></span></label>
            <label class="check"><input type="checkbox" name="consent" value="1" required> <span><?= e(c('grievance.consent')) ?> *</span></label>
            <button class="btn btn-teal" type="submit"><?= e(c('grievance.button')) ?></button>
            <p class="small-note"><?= e(c('grievance.note')) ?> Read our <a href="/privacy">Privacy Policy</a>.</p>
          </form>
          <?php endif ?>
        </div>
      <?php endif ?>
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
