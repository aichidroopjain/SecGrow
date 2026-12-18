<?php
function not_found(): void
{
    http_response_code(404);
    page('simple', ['title' => 'Page not found · ' . s('brand_name'), 'heading' => 'Page not found', 'text' => 'The page you are looking for is not here. Please use the menu to continue.']);
}

function page(string $view, array $vars = []): void
{
    extract($vars);
    ob_start();
    require __DIR__ . "/$view.php";
    $body = ob_get_clean();
    $nav = $vars['nav'] ?? '';
    $title = $vars['title'] ?? s('brand_name');
    $desc = $vars['desc'] ?? '';
    $site = rtrim(s('site_url'), '/');
    $og = $vars['og_image'] ?? image('share', '/assets/img/v_desert_stepwell.jpg');
    $canon = $site . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $links = [
        'home' => ['/', c('nav.home')],
        'approach' => ['/approach', c('nav.approach')],
        'offerings' => ['/offerings', c('nav.offerings')],
        'articles' => ['/secgrownomics', c('nav.articles')],
        'about' => ['/about', c('nav.about')],
    ];
    $footer_pages = rows("SELECT slug, title, footer_group FROM pages WHERE visible = 1 AND in_footer = 1 ORDER BY sort, id");
    $fp = fn($g) => array_filter($footer_pages, fn($p) => $p['footer_group'] === $g);
    ?><!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= e($desc) ?>"><?php endif ?>
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>">
<?php if ($desc): ?><meta property="og:description" content="<?= e($desc) ?>"><?php endif ?>
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e(str_starts_with($og, 'http') ? $og : $site . $og) ?>">
<link rel="icon" type="image/png" href="<?= e(image('favicon', '/assets/img/favicon.png')) ?>">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="stylesheet" href="/assets/css/site.css?v=21">
<meta name="theme-color" content="<?= e(s('color_teal')) ?>">
<style>:root{--teal:<?= e(s('color_teal')) ?>;--gold:<?= e(s('color_gold')) ?>;--btn-gold:<?= e(s('color_button')) ?>;--terra:<?= e(s('color_terra')) ?>;--ivory:<?= e(s('color_ivory')) ?>;--ink:<?= e(s('color_ink')) ?>}</style>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap hdr">
    <a class="logo" href="/"><img src="<?= e(image('logo_header', '/assets/img/logo-header-gold.png')) ?>" alt="<?= e(s('brand_name')) ?>" width="220" height="40"></a>
    <button class="menu-btn" aria-expanded="false" aria-controls="menu" aria-label="Open menu"><span></span><span></span><span></span></button>
    <nav id="menu" class="menu" aria-label="Main">
      <ul>
        <?php foreach ($links as $k => [$href, $label]): ?>
          <li><a href="<?= $href ?>"<?= $nav === $k ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach ?>
      </ul>
      <div class="hdr-btns">
        <a class="btn btn-gold" href="/connect"><?= e(c('nav.connect')) ?></a>
        <?php if (onboarding_url() !== ''): ?><a class="btn btn-teal btn-onboard" href="<?= e(onboarding_url()) ?>" rel="noopener"><?= e(s('onboarding_label')) ?></a><?php endif ?>
        <a class="btn btn-teal" href="<?= e(login_url()) ?>" rel="noopener"><?= e(c('nav.login')) ?></a>
      </div>
    </nav>
  </div>
</header>
<main id="main">
<?= $body ?>
</main>
<a class="float-connect" href="/connect"><?= e(c('nav.float')) ?></a>
<footer class="site-footer">
  <div class="wrap">
    <div class="f-top">
      <div class="f-brand">
        <img src="<?= e(image('logo_footer', '/assets/img/logo-symbol-gold.png')) ?>" alt="" class="f-mark" width="56" height="54">
        <p class="f-tag"><?= e(s('brand_tagline')) ?></p>
        <p class="f-co"><strong><?= e(s('company_name')) ?></strong><br>
        Registered Office: <?= e(s('address')) ?><br>
        CIN: <?= e(s('cin')) ?> &nbsp;|&nbsp; GSTIN: <?= e(s('gstin')) ?><br>
        Email: <a href="mailto:<?= e(s('email')) ?>"><?= e(s('email')) ?></a> &nbsp;|&nbsp; Mobile: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', s('phone'))) ?>"><?= e(s('phone')) ?></a><br>
        Website: <a href="<?= e(s('website_main')) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://#', '', s('website_main'))) ?></a></p>
        <?php if ($icons = social_icons()): ?><p class="f-follow">Follow SECGROW®</p><?= $icons ?><?php endif ?>
      </div>
      <div class="f-cols">
        <div><h3>Explore</h3><ul>
          <li><a href="/approach"><?= e(c('nav.approach')) ?></a></li><li><a href="/offerings"><?= e(c('nav.offerings')) ?></a></li><li><a href="/about"><?= e(c('nav.about')) ?></a></li>
          <?php foreach ($fp('explore') as $p): ?><li><a href="/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></li><?php endforeach ?>
          <li><a href="/sitemap">Sitemap</a></li>
        </ul></div>
        <div><h3>Learn</h3><ul>
          <li><a href="/secgrownomics">SECGROWnomics</a></li><li><a href="/secgrownomics/tools">Time and Value tools</a></li><li><a href="/investor-resources">Investor Resources</a></li><li><a href="/faqs">FAQs</a></li>
          <?php foreach ($fp('learn') as $p): ?><li><a href="/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></li><?php endforeach ?>
        </ul></div>
        <div><h3>Help and legal</h3><ul>
          <li><a href="/connect"><?= e(c('nav.connect')) ?></a></li>
          <?php foreach ($fp('legal') as $p): ?><li><a href="/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></li><?php endforeach ?>
        </ul></div>
      </div>
    </div>
    <div class="f-reg">
      <div>
        <h3>Regulatory information</h3>
        <?php foreach (['reg_line_1', 'reg_line_2', 'reg_line_3'] as $r): if (s($r) !== ''): ?><p><strong><?= e(s($r)) ?></strong></p><?php endif; endforeach ?>
        <p><?= e(s('distributor_disclosure')) ?></p>
      </div>
      <div>
        <h3>Risk disclosures</h3>
        <?php foreach (lines(s('risk_lines')) as $l): ?><p><?= e($l) ?></p><?php endforeach ?>
      </div>
    </div>
    <div class="f-bottom">
      <div class="f-copy">
        <p><?= tokens(e(s('copyright'))) ?></p>
        <?php if (s('visitor_count') === '1' && s('visitor_show') === '1'): ?><p class="f-visitors"><?= e(s('visitor_label')) ?>: <strong id="visitor-count"><?= fmt_in(visit_total()) ?></strong></p><?php endif ?>
      </div>
      <div class="f-explore">
        <p>Explore SECGROW®: <a href="<?= e(s('website_main')) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://#', '', s('website_main'))) ?></a><?php if (s('legacy_live') === '1'): ?> · <a href="<?= e(s('legacy_url')) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://#', '', s('legacy_url'))) ?></a><?php endif ?></p>
        <?php if (trim(s('credit_text')) !== ''): $cu = s('credit_url'); ?><p class="f-credit"><?php if (str_starts_with($cu, 'https://')): ?><a href="<?= e($cu) ?>" target="_blank" rel="noopener"><?= e(s('credit_text')) ?></a><?php else: ?><?= e(s('credit_text')) ?><?php endif ?></p><?php endif ?>
      </div>
    </div>
  </div>
</footer>
<?php if (s('visitor_count') === '1'): ?><span id="visit-ping" hidden></span><?php endif ?>
<script src="/assets/js/site.js?v=8"></script>
<script src="/assets/js/calc-pdf.js?v=7"></script>
<script src="/assets/js/slots.js?v=9"></script>
</body>
</html>
<?php
}

/** Shared registration strip */
function reg_strip(): string
{
    $parts = array_filter([s('reg_line_1'), s('reg_line_2'), s('reg_line_3')]);
    return '<div class="reg-strip"><div class="wrap">' . implode('<span class="dot" aria-hidden="true">·</span>', array_map(fn($x) => '<span>' . e($x) . '</span>', $parts)) . '</div></div>';
}

function hero(string $eyebrow, string $title, string $intro = '', string $img = '/assets/img/band.jpg', string $extra = ''): void
{ ?>
  <section class="hero" style="--hero:url('<?= e($img) ?>')">
    <div class="wrap hero-in">
      <?php if ($eyebrow): ?><p class="eyebrow gold"><?= e($eyebrow) ?></p><?php endif ?>
      <h1><?= e($title) ?></h1>
      <?php if ($intro): ?><p class="lead"><?= e($intro) ?></p><?php endif ?>
      <?= $extra ?>
    </div>
  </section>
<?php }

function person_photo(array $p, string $cls = ''): string
{
    if (!empty($p['photo'])) return '<img class="photo ' . $cls . '" src="' . e($p['photo']) . '" alt="Photograph of ' . e($p['name']) . '">';
    return '<div class="photo placeholder ' . $cls . '" role="img" aria-label="Photograph of ' . e($p['name']) . ' to be added"><svg viewBox="0 0 80 80" aria-hidden="true"><circle cx="40" cy="30" r="14"/><path d="M12 72c3-16 15-24 28-24s25 8 28 24z"/></svg><span>Photo to be added</span></div>';
}
