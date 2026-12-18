<?php
/** SECGROW Wealth: single entry point for the website and the admin panel (/admin). */
require __DIR__ . '/../app/bootstrap.php';

$path = '/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');

// Built-in PHP server: serve static files directly
if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(ROOT . '/public' . $path)) return false;

// Uploaded photographs and PDFs are served from the database
if (str_starts_with($path, '/uploads/')) file_serve($path);

// Visitor count: the page asks for this once per browser session. Nothing is stored about the person.
if ($path === '/hit') {
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    $site = (string)($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $site === 'same-origin' && s('visitor_count') === '1') visit_hit();
    echo json_encode(['total' => fmt_in(visit_total())]);
    exit;
}

// A session is needed only for the admin panel, the enquiry form and visitors who already have one
$is_admin_path = ($path === '/admin' || str_starts_with($path, '/admin/'));
$has_session = $is_admin_path || $path === '/connect' || $path === '/grievance-redressal' || isset($_COOKIE['sgw']);
if ($has_session) start_session();

if (s('force_https') === '1' && !is_https()) {
    redirect('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'; form-action 'self'; frame-ancestors 'self'; base-uri 'self'");

if ($is_admin_path) {
    require __DIR__ . '/../app/admin.php';
    exit;
}

// Public pages without a session can be kept by Vercel's network for a minute, so most visits do not touch the database
if (!$has_session && $_SERVER['REQUEST_METHOD'] === 'GET') header('Cache-Control: public, max-age=0, s-maxage=60, stale-while-revalidate=600');
else header('Cache-Control: private, no-store');

require __DIR__ . '/../app/views/layout.php';

if (s('maintenance') === '1' && !is_admin()) {
    http_response_code(503);
    page('maintenance', ['title' => s('brand_name')]);
    exit;
}

$m = [];
switch (true) {
    case $path === '/':
        page('home', ['title' => c('seo.home.title'), 'desc' => c('seo.home.desc'), 'nav' => 'home']);
        break;
    case $path === '/approach':
        page('approach', ['title' => c('seo.approach.title'), 'desc' => c('seo.approach.desc'), 'nav' => 'approach']);
        break;
    case $path === '/offerings':
        page('offerings', ['title' => c('seo.offerings.title'), 'desc' => c('seo.offerings.desc'), 'nav' => 'offerings']);
        break;
    case $path === '/secgrownomics':
        page('articles', ['title' => c('seo.articles.title'), 'desc' => c('seo.articles.desc'), 'nav' => 'articles']);
        break;
    case $path === '/secgrownomics/tools':
        page('tools', ['title' => c('seo.tools.title'), 'desc' => c('seo.tools.desc'), 'nav' => 'articles', 'tool' => null]);
        break;
    case (bool)preg_match('#^/secgrownomics/tools/([a-z0-9-]+)$#', $path, $m):
        $tool = row('SELECT * FROM tools WHERE slug = ? AND enabled = 1', [$m[1]]);
        if (!$tool) { not_found(); break; }
        page('tools', ['title' => $tool['page_title'], 'desc' => $tool['meta_desc'], 'nav' => 'articles', 'tool' => $tool]);
        break;
    case (bool)preg_match('#^/secgrownomics/([a-z0-9-]+)$#', $path, $m):
        $a = row('SELECT * FROM articles WHERE slug = ?', [$m[1]]);
        if (!$a || ($a['status'] !== 'published' && !is_admin())) { not_found(); break; }
        page('article', ['title' => $a['title'] . ' · SECGROWnomics', 'desc' => $a['summary'], 'nav' => 'articles', 'a' => $a, 'og_image' => $a['image'] ?: null]);
        break;
    case $path === '/about':
        page('about', ['title' => c('seo.about.title'), 'desc' => c('seo.about.desc'), 'nav' => 'about']);
        break;
    case $path === '/connect':
        require __DIR__ . '/../app/connect.php';
        break;
    case $path === '/faqs':
        page('faqs', ['title' => c('seo.faqs.title'), 'desc' => c('seo.faqs.desc')]);
        break;
    case $path === '/investor-resources':
        page('resources', ['title' => c('seo.resources.title'), 'desc' => c('seo.resources.desc')]);
        break;
    case $path === '/client-login':
        if (s('login_url') !== '') redirect(s('login_url'));
        page('simple', ['title' => 'Client Login · ' . s('brand_name'), 'heading' => 'Client Login', 'text' => 'Online access for clients is being set up. In the meantime, please contact us for statements or service requests.']);
        break;
    case $path === '/sitemap':
        page('sitemap_page', ['title' => 'Sitemap · ' . s('brand_name'), 'desc' => 'A list of every page on the ' . s('brand_name') . ' website.']);
        break;
    case $path === '/robots.txt':
        header('Content-Type: text/plain');
        echo "User-agent: *\nDisallow: /admin\nSitemap: " . rtrim(s('site_url'), '/') . "/sitemap.xml\n";
        break;
    case $path === '/sitemap.xml':
        require __DIR__ . '/../app/sitemap.php';
        break;
    default:
        $p = row('SELECT * FROM pages WHERE slug = ?', [ltrim($path, '/')]);
        if ($p && ($p['visible'] || is_admin())) {
            $gv = ($p['slug'] === 'grievance-redressal' && s('griev_form') === '1') ? grievance_submit() : null;
            page('policy', ['title' => $p['title'] . ' · ' . s('brand_name'), 'desc' => $p['meta_desc'], 'p' => $p, 'gv' => $gv]);
        } else {
            not_found();
        }
}
