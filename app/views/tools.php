<?php $all = rows('SELECT * FROM tools WHERE enabled = 1 ORDER BY sort, id'); ?>
<section class="hero" style="--hero:url('<?= e(image('hero_tools', '/assets/img/v_stepwell_above.jpg')) ?>')">
  <div class="wrap hero-in">
    <p class="eyebrow gold"><?= e(c('tools.eyebrow')) ?></p>
    <h1><?= e(c('tools.title')) ?></h1>
    <p class="lead"><?= e(c('tools.intro')) ?></p>
  </div>
</section>
<nav class="subnav wrap" aria-label="SECGROWnomics"><a href="/secgrownomics">Articles · SECGROWnomics</a><a href="/secgrownomics/tools" aria-current="page">Time and Value tools</a></nav>
<section class="section">
  <div class="wrap<?= $tool ? ' tools-layout' : '' ?>">
    <?php if (!$tool): ?>
      <div class="cards three">
        <?php foreach ($all as $t): ?>
          <a class="card tool-card" href="/secgrownomics/tools/<?= e($t['slug']) ?>"><?= tool_icon($t) ?><h2 class="h3"><?= e($t['name']) ?></h2><p><?= e($t['question']) ?></p><span class="tag"><?= e($t['common_name']) ?></span></a>
        <?php endforeach ?>
      </div>
      <p class="small-note"><?= e(c('tools.disclaimer')) ?></p>
    <?php else: ?>
      <nav class="tool-nav" aria-label="Tools">
        <?php foreach ($all as $t): ?>
          <a href="/secgrownomics/tools/<?= e($t['slug']) ?>"<?= $t['slug'] === $tool['slug'] ? ' aria-current="page"' : '' ?>><?= tool_icon($t, 'sm') ?><strong><?= e($t['name']) ?></strong><span><?= e($t['question']) ?></span></a>
        <?php endforeach ?>
      </nav>
      <div class="card tool" id="tool"
           data-tool="<?= e($tool['slug']) ?>"
           data-rate="<?= e((string)(float)$tool['default_rate']) ?>"
           data-max="<?= e((string)(float)$tool['max_rate']) ?>"
           data-inflation="<?= e((string)(float)$tool['default_inflation']) ?>">
        <div class="tool-head"><?= tool_icon($tool, 'lg') ?><h1 class="h2"><?= e($tool['name']) ?></h1></div>
        <p class="common"><?= e($tool['common_name']) ?></p>
        <p><?= e($tool['intro']) ?></p>
        <div class="tool-grid">
          <form class="tool-form" novalidate></form>
          <div class="tool-result" aria-live="polite"><noscript>Please turn on JavaScript to use this tool.</noscript></div>
        </div>
        <details class="tool-table"><summary>Year-by-year illustration</summary><div class="tbl"></div></details>
        <?php if (s('pdf_enabled') === '1'): ?><p class="pdf-row"><button type="button" class="btn btn-outline pdf-btn"><?= e(c('tools.pdf_button')) ?></button></p><?php endif ?>
        <p class="disclaimer"><?= e(c('tools.disclaimer')) ?></p>
      </div>
    <?php endif ?>
  </div>
</section>
<?php if ($tool && s('pdf_enabled') === '1'):
  $pdf = ['brand' => s('brand_name'), 'company' => s('company_name'), 'reg' => array_values(array_filter([s('reg_line_1'), s('reg_line_2'), s('reg_line_3')])),
          'address' => s('address'), 'cin' => s('cin'), 'email' => s('email'), 'phone' => s('phone'), 'site' => preg_replace('#^https?://#', '', s('site_url')),
          'disclosure' => s('distributor_disclosure'), 'risks' => lines(s('risk_lines')), 'disclaimer' => c('tools.disclaimer'), 'note' => c('tools.pdf_note'),
          'teal' => s('color_teal'), 'gold' => s('color_gold'), 'date' => date('j F Y')]; ?>
<dialog id="pdf-dialog" class="pdf-dialog" aria-labelledby="pdf-dialog-title" data-assets="/assets/" data-logo="<?= e(image('logo_light', '/assets/img/logo-header.png')) ?>" data-pdf="<?= e(json_encode($pdf, JSON_UNESCAPED_UNICODE)) ?>">
  <form method="dialog" novalidate>
    <h2 id="pdf-dialog-title" class="h3"><?= e(c('tools.pdf_title')) ?></h2>
    <label for="pdf-client-name"><?= e(c('tools.pdf_name_label')) ?></label>
    <input type="text" id="pdf-client-name" maxlength="80" autocomplete="name" required>
    <p class="small-note"><?= e(c('tools.pdf_privacy')) ?></p>
    <p class="pdf-msg" role="status" aria-live="polite"></p>
    <div class="btn-row"><button type="submit" class="btn btn-teal pdf-go"><?= e(c('tools.pdf_go')) ?></button><button type="button" class="btn btn-outline pdf-cancel">Cancel</button></div>
  </form>
</dialog>
<?php endif ?>
