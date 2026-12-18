<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('DATA_DIR', ROOT . '/data');
define('SOP_PAGE_BODY', '<p>{distributor_disclosure} The steps on this page are part of our distribution service. They are not a separate, paid advisory or planning service.</p>
<p>Each section below sets out why the step exists, who is responsible, the steps we follow, our timelines, the records we keep and what we do not do. Questions about this procedure: <a href="mailto:{email}">{email}</a> · {phone}. Complaints: see <a href="/grievance-redressal">Grievance Redressal</a>.</p>');
define('ON_VERCEL', getenv('VERCEL') !== false && getenv('VERCEL') !== '');
define('SCHEMA_VERSION', '12');

ini_set('display_errors', '0');
error_reporting(E_ALL);
date_default_timezone_set('Asia/Kolkata');

function env(string $k): string { $v = getenv($k); return $v === false ? '' : trim((string)$v); }
function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}
function client_ip(): string
{
    foreach (['HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR'] as $h) {
        $v = trim(explode(',', (string)($_SERVER[$h] ?? ''))[0]);
        if (ON_VERCEL && filter_var($v, FILTER_VALIDATE_IP)) return $v;
    }
    return (string)($_SERVER['REMOTE_ADDR'] ?? '');
}

/* ---------- database: Postgres when DATABASE_URL (or POSTGRES_URL) is set, otherwise a local SQLite file for development ---------- */
function db_url(): string
{
    foreach (['DATABASE_URL', 'POSTGRES_URL', 'POSTGRES_URL_NON_POOLING'] as $k) if (env($k) !== '') return env($k);
    return '';
}
function is_pg(): bool { return db_url() !== ''; }
function setup_problem(string $msg): never
{
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup needed</title><body style="font-family:system-ui,sans-serif;max-width:640px;margin:12vh auto;padding:0 20px;line-height:1.6;color:#1E2B2A"><h1 style="color:#1F5752">Website setup is not finished</h1><p>' . htmlspecialchars($msg) . '</p><p>See the README file in the repository for the steps.</p></body>';
    exit;
}
function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    if (is_pg()) {
        $u = parse_url(db_url());
        if (!$u || empty($u['host'])) setup_problem('The DATABASE_URL setting is not a valid Postgres address.');
        $dsn = 'pgsql:host=' . $u['host'] . ';port=' . ($u['port'] ?? 5432) . ';dbname=' . ltrim($u['path'] ?? '/postgres', '/') . ';sslmode=' . (in_array($u['host'], ['127.0.0.1', 'localhost'], true) ? 'prefer' : 'require');
        try {
            // emulated prepares so that connection poolers in transaction mode (Supabase port 6543) work
            $pdo = new PDO($dsn, urldecode($u['user'] ?? ''), urldecode($u['pass'] ?? ''), $opt + [PDO::ATTR_EMULATE_PREPARES => true, PDO::ATTR_TIMEOUT => 8]);
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            setup_problem('The website could not connect to its database. Please check the DATABASE_URL setting in Vercel.');
        }
        $pdo->exec("SET TIME ZONE 'Asia/Kolkata'");
    } else {
        if (ON_VERCEL) setup_problem('No database is connected. Add the DATABASE_URL setting in Vercel (Project, Settings, Environment Variables) and redeploy.');
        if (!is_dir(DATA_DIR)) mkdir(DATA_DIR, 0750, true);
        $pdo = new PDO('sqlite:' . DATA_DIR . '/site.sqlite', null, null, $opt);
        $pdo->exec('PRAGMA foreign_keys = ON; PRAGMA journal_mode = WAL;');
    }
    migrate($pdo);
    return $pdo;
}
/** Table definitions are written once in SQLite style and adjusted for Postgres here */
function ddl(string $sql): string
{
    return is_pg() ? str_replace('INTEGER PRIMARY KEY', 'SERIAL PRIMARY KEY', $sql) : $sql;
}
function migrate(PDO $pdo): void
{
    try {
        $v = $pdo->query("SELECT v FROM kv WHERE k = 'schema'")->fetchColumn();
    } catch (PDOException $e) {
        $v = null;
    }
    if ($v === SCHEMA_VERSION) return;
    $fresh = ($v === null || $v === false);
    if ($fresh) {
        try { $fresh = !$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(); } catch (PDOException $e) { $fresh = true; }
    }
    if ($fresh) install($pdo);
    // version 2: fund houses (AMCs) with their commission PDF
    $pdo->exec(ddl('CREATE TABLE IF NOT EXISTS amcs (id INTEGER PRIMARY KEY, name TEXT, file TEXT, as_on TEXT, uploaded TEXT, sort INTEGER DEFAULT 0)'));
    if (!$pdo->query('SELECT COUNT(*) FROM amcs')->fetchColumn()) {
        $st = $pdo->prepare('INSERT INTO amcs (name, sort) VALUES (?, ?)');
        foreach ((require __DIR__ . '/seed.php')['amcs'] as $i => $n) $st->execute([$n, $i + 1]);
    }
    // version 3: preferred day and time for a call
    $pdo->exec('CREATE TABLE IF NOT EXISTS slot_blocks (day TEXT, time TEXT)');
    $have = is_pg()
        ? $pdo->query("SELECT column_name FROM information_schema.columns WHERE table_name = 'enquiries' AND table_schema = current_schema()")->fetchAll(PDO::FETCH_COLUMN)
        : array_column($pdo->query('PRAGMA table_info(enquiries)')->fetchAll(), 'name');
    foreach (['email' => 'TEXT', 'phone' => 'TEXT', 'pref_date' => "TEXT DEFAULT ''", 'pref_time' => "TEXT DEFAULT ''"] as $col => $type)
        if (!in_array($col, $have, true)) $pdo->exec("ALTER TABLE enquiries ADD COLUMN $col $type");
    // version 4: sign-in sessions and uploaded files are kept in the database, so the site runs on hosts without a writable disk (Vercel)
    $pdo->exec('CREATE TABLE IF NOT EXISTS sessions (id TEXT PRIMARY KEY, data TEXT, at INTEGER)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS files (path TEXT PRIMARY KEY, mime TEXT, data TEXT, size INTEGER, created TEXT)');
    // version 12: scheme information and risk text on the Disclaimer, document links on Regulatory Disclosures, Client Login address
    $add = require __DIR__ . '/seed_disclosures.php';
    foreach (['disclaimer' => 'scheme-information-and-risk', 'regulatory-disclosures' => 'documents-and-links'] as $slug => $mark) {
        $st = $pdo->prepare('SELECT id, body FROM pages WHERE slug = ?');
        $st->execute([$slug]);
        $pg = $st->fetch();
        if ($pg && !str_contains((string)$pg['body'], 'id="' . $mark . '"')) $pdo->prepare('UPDATE pages SET body = ? WHERE id = ?')->execute([$pg['body'] . "\n" . $add[$slug], $pg['id']]);
    }
    $pdo->exec("DELETE FROM kv WHERE k = 'set:login_url' AND (v IS NULL OR v = '')");
    // version 11: online grievance form, with a register and a history for each grievance
    $pdo->exec(ddl("CREATE TABLE IF NOT EXISTS grievances (id INTEGER PRIMARY KEY, ref TEXT, created TEXT, updated TEXT, name TEXT, email TEXT, phone TEXT, folio TEXT DEFAULT '', category TEXT, details TEXT, status TEXT DEFAULT 'Received', due TEXT, closed_at TEXT DEFAULT '', ip TEXT)"));
    $pdo->exec(ddl('CREATE TABLE IF NOT EXISTS grievance_notes (id INTEGER PRIMARY KEY, grievance_id INTEGER, at TEXT, by_name TEXT, status TEXT, note TEXT, emailed INTEGER DEFAULT 0)'));
    // version 10: visitor count (one row a day, no personal data) and the admin sign-in record
    $pdo->exec('CREATE TABLE IF NOT EXISTS visits (day TEXT PRIMARY KEY, n INTEGER DEFAULT 0)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS visit_seen (k TEXT PRIMARY KEY, day TEXT)');
    $pdo->exec(ddl('CREATE TABLE IF NOT EXISTS admin_logins (id INTEGER PRIMARY KEY, at TEXT, email TEXT, name TEXT, result TEXT, ip TEXT, agent TEXT)'));
    // version 9: social media updates shown on SECGROWnomics
    $pdo->exec(ddl("CREATE TABLE IF NOT EXISTS social_posts (id INTEGER PRIMARY KEY, platform TEXT, title TEXT, caption TEXT, url TEXT, image TEXT, posted TEXT, visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 0)"));
    // version 8: an icon for each Time and Value tool. Empty means the icon that goes with the tool.
    if (is_pg()) $pdo->exec("ALTER TABLE tools ADD COLUMN IF NOT EXISTS icon TEXT DEFAULT ''");
    else { try { $pdo->exec("ALTER TABLE tools ADD COLUMN icon TEXT DEFAULT ''"); } catch (PDOException $e) { /* already there */ } }
    // version 7: colours from the page-content deck v33. Saved colours that still hold the earlier defaults are cleared so the new ones apply.
    $old = ['set:color_teal' => '#1F5752', 'set:color_gold' => '#EED6A5', 'set:color_ivory' => '#FAF6EE', 'set:color_ink' => '#1E2B2A'];
    $del = $pdo->prepare('DELETE FROM kv WHERE k = ? AND UPPER(v) = ?');
    foreach ($old as $k => $v) $del->execute([$k, $v]);
    // version 6: Client Life Cycle SOP as separate sections, each editable in admin
    $pdo->exec(ddl('CREATE TABLE IF NOT EXISTS sops (id INTEGER PRIMARY KEY, number TEXT, title TEXT, summary TEXT, body TEXT, visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 0)'));
    if (!$pdo->query('SELECT COUNT(*) FROM sops')->fetchColumn()) {
        $st = $pdo->prepare('INSERT INTO sops (number, title, summary, body, visible, sort) VALUES (?, ?, ?, ?, 1, ?)');
        foreach (require __DIR__ . '/seed_sops.php' as $i => $r) $st->execute([$r['number'], $r['title'], $r['summary'], $r['body'], ($i + 1) * 10]);
        // the page itself keeps only its opening text; the old single-block procedure is replaced by the sections
        $pg = $pdo->query("SELECT id, body FROM pages WHERE slug = 'client-life-cycle-sop'")->fetch();
        if ($pg && str_contains((string)$pg['body'], '<h2>1. Onboarding and KYC</h2>'))
            $pdo->prepare('UPDATE pages SET body = ? WHERE id = ?')->execute([SOP_PAGE_BODY, $pg['id']]);
    }
    // version 5: on Postgres, switch on row level security with no policies, so that Supabase's public Data API cannot read or change any table.
    // The website connects as the table owner, which is not affected.
    if (is_pg()) foreach (['kv', 'admins', 'login_attempts', 'products', 'articles', 'tools', 'people', 'faqs', 'resources', 'pages', 'enquiries', 'images', 'amcs', 'slot_blocks', 'sessions', 'files', 'sops', 'social_posts', 'visits', 'visit_seen', 'admin_logins', 'grievances', 'grievance_notes'] as $t)
        $pdo->exec("ALTER TABLE $t ENABLE ROW LEVEL SECURITY");
    $pdo->prepare('INSERT INTO kv (k, v) VALUES (?, ?) ON CONFLICT(k) DO UPDATE SET v = excluded.v')->execute(['schema', SCHEMA_VERSION]);
}

/* ---------- sign-in sessions, stored in the database ---------- */
final class DbSessions implements SessionHandlerInterface
{
    private const TTL = 43200; // 12 hours without activity
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function read(string $id): string|false
    {
        $r = row('SELECT data FROM sessions WHERE id = ? AND at > ?', [$id, time() - self::TTL]);
        return $r ? (string)$r['data'] : '';
    }
    public function write(string $id, string $data): bool
    {
        db()->prepare('INSERT INTO sessions (id, data, at) VALUES (?, ?, ?) ON CONFLICT(id) DO UPDATE SET data = excluded.data, at = excluded.at')->execute([$id, $data, time()]);
        return true;
    }
    public function destroy(string $id): bool { db()->prepare('DELETE FROM sessions WHERE id = ?')->execute([$id]); return true; }
    public function gc(int $max): int|false { $st = db()->prepare('DELETE FROM sessions WHERE at < ?'); $st->execute([time() - self::TTL]); return $st->rowCount(); }
}
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('sgw');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https()]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_probability', '1');
    ini_set('session.gc_divisor', '50');
    session_set_save_handler(new DbSessions(), true);
    session_start();
}

/* ---------- uploaded files (photographs, commission PDFs), stored in the database and served at /uploads/... ---------- */
function file_store(string $path, string $mime, string $bytes): void
{
    db()->prepare('INSERT INTO files (path, mime, data, size, created) VALUES (?, ?, ?, ?, ?) ON CONFLICT(path) DO UPDATE SET mime = excluded.mime, data = excluded.data, size = excluded.size, created = excluded.created')
        ->execute([$path, $mime, base64_encode($bytes), strlen($bytes), date('Y-m-d H:i:s')]);
}
function file_remove(string $path): void { db()->prepare('DELETE FROM files WHERE path = ?')->execute([$path]); }
function file_serve(string $path): never
{
    $f = row('SELECT mime, data FROM files WHERE path = ?', [$path]);
    if (!$f) { http_response_code(404); header('Content-Type: text/plain'); exit('Not found'); }
    $bytes = base64_decode((string)$f['data']);
    header('Content-Type: ' . $f['mime']);
    header('Content-Length: ' . strlen($bytes));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=31536000, immutable');
    if ($f['mime'] === 'application/pdf') header('Content-Disposition: inline; filename="' . basename($path) . '"');
    echo $bytes;
    exit;
}

function install(PDO $pdo): void
{
    $pdo->exec(ddl(<<<SQL
CREATE TABLE IF NOT EXISTS kv (k TEXT PRIMARY KEY, v TEXT);
CREATE TABLE IF NOT EXISTS admins (id INTEGER PRIMARY KEY, name TEXT, email TEXT UNIQUE, password TEXT, created TEXT, last_login TEXT);
CREATE TABLE IF NOT EXISTS login_attempts (ip TEXT, at INTEGER);
CREATE TABLE IF NOT EXISTS products (id INTEGER PRIMARY KEY, name TEXT, slug TEXT, eyebrow TEXT, short TEXT, regulator_tag TEXT, description TEXT, min_investment TEXT, points TEXT, footnote TEXT, visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS articles (id INTEGER PRIMARY KEY, number INTEGER, title TEXT, slug TEXT UNIQUE, topic TEXT, summary TEXT, image TEXT, body TEXT, pull_quote TEXT, related_tool TEXT, read_time INTEGER DEFAULT 4, published TEXT, reviewed TEXT, status TEXT DEFAULT 'draft');
CREATE TABLE IF NOT EXISTS tools (id INTEGER PRIMARY KEY, slug TEXT UNIQUE, name TEXT, common_name TEXT, question TEXT, intro TEXT, default_rate REAL DEFAULT 10, max_rate REAL DEFAULT 12, default_inflation REAL DEFAULT 6, page_title TEXT, meta_desc TEXT, enabled INTEGER DEFAULT 1, sort INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS people (id INTEGER PRIMARY KEY, name TEXT, role TEXT, credentials TEXT, photo TEXT, bio TEXT, din TEXT, is_founder INTEGER DEFAULT 0, visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS faqs (id INTEGER PRIMARY KEY, question TEXT, answer TEXT, visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS resources (id INTEGER PRIMARY KEY, title TEXT, description TEXT, link_label TEXT, url TEXT, visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS pages (id INTEGER PRIMARY KEY, slug TEXT UNIQUE, title TEXT, eyebrow TEXT, intro TEXT, body TEXT, updated_label TEXT, meta_desc TEXT, in_footer INTEGER DEFAULT 1, footer_group TEXT DEFAULT 'legal', visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS enquiries (id INTEGER PRIMARY KEY, created TEXT, name TEXT, topic TEXT, method TEXT, contact TEXT, message TEXT, consent INTEGER, marketing INTEGER, ip TEXT, status TEXT DEFAULT 'new');
CREATE TABLE IF NOT EXISTS images (slot TEXT PRIMARY KEY, path TEXT, alt TEXT);
SQL));
    $seed = require __DIR__ . '/seed.php';
    $ins = function (string $table, array $row) use ($pdo) {
        $cols = array_keys($row);
        $st = $pdo->prepare("INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')');
        $st->execute(array_values($row));
    };
    foreach ($seed['products'] as $r) $ins('products', $r);
    foreach ($seed['tools'] as $r) {
        $r += ['default_rate' => 10, 'max_rate' => 12, 'default_inflation' => 6, 'enabled' => 1];
        $ins('tools', $r);
    }
    foreach ($seed['people'] as $r) $ins('people', $r);
    foreach ($seed['faqs'] as $i => $r) $ins('faqs', ['question' => $r[0], 'answer' => $r[1], 'visible' => 1, 'sort' => $i + 1]);
    foreach ($seed['resources'] as $i => $r) $ins('resources', ['title' => $r[0], 'description' => $r[1], 'link_label' => $r[2], 'url' => $r[3], 'visible' => 1, 'sort' => $i + 1]);
    foreach ($seed['articles'] as $r) $ins('articles', $r + ['status' => 'published', 'published' => date('Y-m-d'), 'reviewed' => date('Y-m-d')]);
    foreach ($seed['pages'] as $r) $ins('pages', $r + ['in_footer' => 1, 'visible' => 1]);
}

/* ---------- key/value: settings and page text ---------- */
function kv_all(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT k, v FROM kv') as $r) $cache[$r['k']] = $r['v'];
    }
    return $cache;
}
function kv_set(string $k, ?string $v): void
{
    db()->prepare('INSERT INTO kv (k, v) VALUES (?, ?) ON CONFLICT(k) DO UPDATE SET v = excluded.v')->execute([$k, $v]);
}
function schema(string $which): array
{
    static $s = [];
    return $s[$which] ??= require __DIR__ . "/$which.php";
}
function defaults(string $which): array
{
    $out = [];
    foreach (schema($which) as $g) foreach ($g['fields'] as $k => $f) $out[$k] = $f[2];
    return $out;
}
/** Company setting */
function s(string $k): string
{
    static $d = null;
    $d ??= defaults('settings');
    $kv = kv_all();
    return (string)($kv['set:' . $k] ?? $d[$k] ?? '');
}
/** Page text */
function c(string $k): string
{
    static $d = null;
    $d ??= defaults('content');
    $kv = kv_all();
    return (string)($kv['txt:' . $k] ?? $d[$k] ?? '');
}
function lines(string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', $text)), 'strlen'));
}
function pairs(string $text): array
{
    return array_map(fn($l) => array_map('trim', explode('|', $l, 2)) + [1 => ''], lines($text));
}
/** Replace {setting} tokens in admin-written HTML with current company settings */
function tokens(string $html): string
{
    return preg_replace_callback('/\{([a-z_0-9]+)\}/', function ($m) {
        if ($m[1] === 'year') return date('Y');
        if ($m[1] === 'asof') return e(s('min_asof'));
        $d = defaults('settings');
        return array_key_exists($m[1], $d) && !str_starts_with($m[1], 'smtp_') ? e(s($m[1])) : $m[0];
    }, $html);
}
function image(string $slot, string $default): string
{
    $kv = kv_all();
    $p = $kv['img:' . $slot] ?? '';
    return $p !== '' ? $p : $default;
}

require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/visits.php';
require_once __DIR__ . '/dashboard_gfx.php';
require_once __DIR__ . '/grievance.php';
require_once __DIR__ . '/booking.php';
require_once __DIR__ . '/isd.php';
require_once __DIR__ . '/mail.php';

/* ---------- helpers ---------- */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function rows(string $sql, array $p = []): array { $st = db()->prepare($sql); $st->execute($p); return $st->fetchAll(); }
function row(string $sql, array $p = []): ?array { $st = db()->prepare($sql); $st->execute($p); return $st->fetch() ?: null; }
function slugify(string $s): string { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-'); }
function redirect(string $to): never { header('Location: ' . $to); exit; }
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf() . '">'; }
function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_csrf'] ?? ''))) { http_response_code(400); exit('Your session expired. Please go back, reload the page and try again.'); }
}
function ext_attrs(string $url): string
{
    return preg_match('#^https?://#', $url) ? ' target="_blank" rel="noopener"' : '';
}
function login_url(): string { return s('login_url') !== '' ? s('login_url') : '/client-login'; }
/** Online onboarding (new client sign-up) on the client platform; empty when not set */
function onboarding_url(): string { return str_starts_with(s('onboarding_url'), 'https://') ? s('onboarding_url') : ''; }
function socials(): array
{
    $out = [];
    foreach (['linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'x' => 'X', 'facebook' => 'Facebook', 'whatsapp' => 'WhatsApp', 'telegram' => 'Telegram'] as $k => $label)
        if (preg_match('#^https://#', s('social_' . $k))) $out[$label] = s('social_' . $k);
    return $out;
}
/** Social media links as round icon buttons (plain links, no platform scripts) */
/** Brand marks for social platforms, drawn on a 24 px grid */
function social_svg(): array
{
    return [
        'LinkedIn' => '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4V21H3zM9.5 9.75h3.8v1.6h.05c.53-1 1.83-1.9 3.75-1.9 4 0 4.4 2.6 4.4 6V21h-4v-5.1c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4z"/>',
        'Instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17" cy="7" r="1.3"/>',
        'YouTube' => '<path d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5a2.7 2.7 0 0 0-1.9 1.9C2 8.9 2 12 2 12s0 3.1.4 4.8a2.7 2.7 0 0 0 1.9 1.9c1.700.5 7.700.5 7.700.5s6 0 7.700-.5a2.700 2.700 0 0 0 1.900-1.900c.4-1.700.4-4.800.4-4.800s0-3.100-.4-4.800zM10 15.200V8.800l5.200 3.200z"/>',
        'X' => '<path d="M17.75 3h3.07l-6.700 7.660L22 21h-6.170l-4.830-6.320L5.470 21H2.400l7.170-8.190L2 3h6.330l4.370 5.770zm-1.080 16.170h1.700L7.400 4.740H5.580z"/>',
        'Facebook' => '<path d="M13.5 21v-7.500h2.500l.4-3h-2.900V8.600c0-.9.300-1.500 1.600-1.500h1.500V4.400c-.3 0-1.200-.1-2.200-.1-2.200 0-3.700 1.300-3.700 3.800v2.400H8v3h2.700V21z"/>',
        'WhatsApp' => '<path d="M3.200 20.800l1.500-4.500A8.600 8.600 0 1 1 8 19.400z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M9.300 7.900c-.4 0-.8.400-.8 1.100 0 2.700 3.400 6 6.100 6 .700 0 1.100-.4 1.100-.8v-1.100l-1.900-.7-.8.9c-1.100-.5-2.300-1.700-2.800-2.800l.9-.8-.7-1.800z"/>',
        'Telegram' => '<path d="M21.500 3.600L2.600 10.900c-.6.2-.6 1 0 1.200l4.600 1.500 1.800 5.500c.2.500.8.600 1.200.2l2.500-2.500 4.500 3.300c.5.300 1.100.1 1.200-.5l3.100-15c.1-.7-.5-1.200-1-1zM9.600 14.300l7.200-6-5.600 6.900-.3 2.800z"/>',
    ];
}
function social_icons(string $cls = ''): string
{
    $svg = social_svg();
    $h = '';
    foreach (socials() as $label => $url)
        $h .= '<a class="soc" href="' . e($url) . '" target="_blank" rel="noopener" aria-label="SECGROW on ' . e($label) . '" title="' . e($label) . '"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">' . $svg[$label] . '</svg></a>';
    return $h === '' ? '' : '<div class="socials ' . e($cls) . '">' . $h . '</div>';
}
/** Allow only safe HTML from the admin rich-text editor */
function clean_html(string $html): string
{
    $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|link|meta)[^>]*>.*?</\1>#is', '', $html);
    $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|link|meta)[^>]*/?>#is', '', $html);
    $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $html);
    return strip_tags($html, '<p><br><strong><b><em><i><u><a><ul><ol><li><h2><h3><h4><blockquote><table><thead><tbody><tr><th><td><span><hr><img>');
}
function fmt_date(?string $d): string
{
    if (!$d) return '';
    $t = strtotime($d);
    return $t ? date('j F Y', $t) : $d;
}
