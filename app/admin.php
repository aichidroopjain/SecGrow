<?php
/** Admin panel at /admin. Everything on the public site is edited from here. */

$IMAGE_SLOTS = [
    'logo_header' => ['Header logo (horizontal, Soft Gold, shown on the Deep Teal header)', '/assets/img/logo-header-gold.png'],
    'logo_light' => ['Logo for light backgrounds (horizontal, Deep Teal, used on calculator PDFs)', '/assets/img/logo-header.png'],
    'logo_footer' => ['Footer mark (symbol, Soft Gold)', '/assets/img/logo-symbol-gold.png'],
    'favicon' => ['Browser tab icon (square PNG)', '/assets/img/favicon.png'],
    'share' => ['Sharing image for WhatsApp and LinkedIn (1200 × 630)', '/assets/img/v_desert_stepwell.jpg'],
    'hero_home' => ['Home: hero photograph', '/assets/img/band.jpg'],
    'home_behaviour' => ['Home: behaviour band', '/assets/img/v_moss_water.jpg'],
    'home_edu' => ['Home: SECGROWnomics card', '/assets/img/v_water_light.jpg'],
    'home_about' => ['Home: About card', '/assets/img/carving.jpg'],
    'hero_approach' => ['Our Approach: hero', '/assets/img/band.jpg'],
    'hero_offerings' => ['Offerings: hero', '/assets/img/band.jpg'],
    'hero_articles' => ['SECGROWnomics: hero', '/assets/img/v_stepwell_above.jpg'],
    'hero_tools' => ['Time and Value tools: hero', '/assets/img/v_stepwell_above.jpg'],
    'hero_about' => ['About: hero', '/assets/img/band.jpg'],
    'about_stepwell' => ['About: stepwell card', '/assets/img/stepwell_strip.jpg'],
    'about_values' => ['About: values band', '/assets/img/values_band.jpg'],
    'hero_connect' => ['Connect: hero', '/assets/img/band.jpg'],
];

$path = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$route = substr($path, strlen('/admin')) ?: '/';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

/* ---------- auth ---------- */
$admin_count = (int)row('SELECT COUNT(*) n FROM admins')['n'];
if ($admin_count === 0 && $route !== '/setup') redirect('/admin/setup');

if ($route === '/setup') {
    if ($admin_count > 0) redirect('/admin/login');
    $err = '';
    $need_key = env('ADMIN_SETUP_KEY');
    if ($need_key === '' && ON_VERCEL) setup_problem('Before the first administrator can be created, add a setting named ADMIN_SETUP_KEY in Vercel (any long secret phrase of your choice) and redeploy. This stops a stranger from creating the first account.');
    if ($post) {
        csrf_check();
        if ($need_key !== '' && !hash_equals($need_key, (string)($_POST['setup_key'] ?? ''))) $err = 'The setup key is not correct.';
        else $err = save_admin_from_post(null);
        if (!$err) { $u = row('SELECT * FROM admins ORDER BY id LIMIT 1'); login_as($u); flash('Welcome. Your administrator account is ready.'); redirect('/admin'); }
    }
    admin_page('Create the first administrator', function () use ($err, $need_key) { ?>
        <p>No administrator exists yet. Create the first account. You can add a second administrator afterwards under <em>Administrators</em>.</p>
        <?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif ?>
        <form method="post" class="panel narrow"><?= csrf_field() ?>
        <?php if ($need_key !== ''): ?><label>Setup key (the ADMIN_SETUP_KEY value set in Vercel)<input type="password" name="setup_key" required autocomplete="off"></label><?php endif ?>
        <label>Name<input name="name" required></label><label>Email<input type="email" name="email" required></label>
        <label>Password (at least 10 characters)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
        <button class="btn">Create account</button></form>
    <?php }, false);
    exit;
}

if ($route === '/login') {
    $err = '';
    $ip = client_ip();
    db()->prepare('DELETE FROM login_attempts WHERE at < ?')->execute([time() - 900]);
    $tries = (int)row('SELECT COUNT(*) n FROM login_attempts WHERE ip = ?', [$ip])['n'];
    if ($post) {
        csrf_check();
        $try_email = strtolower(trim((string)($_POST['email'] ?? '')));
        if ($tries >= 8) {
            login_log($try_email, '', 'Blocked: too many attempts');
            $err = 'Too many attempts. Please wait 15 minutes and try again.';
        } else {
            $u = row('SELECT * FROM admins WHERE email = ?', [strtolower(trim((string)$_POST['email']))]);
            if ($u && password_verify((string)$_POST['password'], $u['password'])) {
                db()->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([$ip]);
                login_as($u);
                redirect('/admin');
            }
            db()->prepare('INSERT INTO login_attempts (ip, at) VALUES (?, ?)')->execute([$ip, time()]);
            login_log($try_email, $u['name'] ?? '', $u ? 'Failed: wrong password' : 'Failed: unknown email');
            $err = 'Email or password is incorrect.';
        }
    }
    admin_page('Sign in', function () use ($err) { ?>
        <?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif ?>
        <form method="post" class="panel narrow"><?= csrf_field() ?>
        <label>Email<input type="email" name="email" required autocomplete="username"></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn">Sign in</button></form>
    <?php }, false);
    exit;
}

if (!is_admin()) redirect('/admin/login');
if ($route === '/logout') { $me = row('SELECT email, name FROM admins WHERE id = ?', [(int)$_SESSION['admin_id']]); if ($me) login_log($me['email'], $me['name'], 'Signed out'); session_destroy(); redirect('/admin/login'); }
if ($post) csrf_check();

/* ---------- routes ---------- */
$cols = schema('collections');
$m = [];

if ($route === '/') {
    $counts = [];
    foreach (['articles', 'products', 'faqs', 'pages', 'people'] as $t) $counts[$t] = (int)row("SELECT COUNT(*) n FROM $t")['n'];
    $new = rows("SELECT * FROM enquiries WHERE status = 'new' ORDER BY id DESC LIMIT 5");
    $checks = json_decode(kv_all()['launch_checks'] ?? '[]', true) ?: [];
    if ($post) { kv_set('launch_checks', json_encode(array_keys($_POST['chk'] ?? []))); flash('Checklist saved.'); redirect('/admin'); }
    $todo = [
        'Client Login web address (Wylth platform) set in Company and settings',
        'Logo SVG files and horizontal header version signed off; favicon',
        'Social media platforms and handles linked; profile bios carry the ARN',
        'GIFT City (IFSC) empanelment in place before that card is switched on',
        'Commission Disclosure wording, related-business text and transaction-charges status confirmed',
        'Commission PDFs uploaded for every fund house you work with; written consent taken where a fund house requires it for showing its name',
        'Client Life Cycle SOP read and approved',
        'Time and Value tools: default and maximum assumed rates signed off',
        'Minimum investment figures checked and "As on" date set (then every six months)',
        'FAQ answers and Investor Resources links checked',
        'Grievance timelines (2 working days / 21 days), second-level contact and SCORES / SMART ODR applicability confirmed',
        'Privacy Policy and Terms of Use: dates, jurisdiction, legal and DPDP Act review',
        'ARN and APRN validity dates filled in on Regulatory Disclosures',
        'First four to six SECGROWnomics articles reviewed and published (sample drafts replaced)',
        'Founder and Director photographs uploaded; stepwell image usage rights confirmed',
        'CFP® mark use checked against FPSB India guidelines',
        'Second administrator account created',
        'SSL installed and "Redirect to HTTPS" switched on',
        'Google Workspace app password entered and a test email received',
        'Call slot working days and hours checked',
        'Website address updated in AMFI records after launch',
    ];
    admin_page('Dashboard', function () use ($counts, $new, $checks, $todo) { ?>
        <?php
        $col = schema('collections');
        $go = rows("SELECT due FROM grievances WHERE status IN ('Received', 'In progress', 'Waiting for client')");
        $gl = count(array_filter($go, fn($r) => $r['due'] < date('Y-m-d')));
        $eq = array_column(rows('SELECT status, COUNT(*) n FROM enquiries GROUP BY status'), 'n', 'status');
        $gq = array_column(rows('SELECT status, COUNT(*) n FROM grievances GROUP BY status'), 'n', 'status');
        $v = visit_totals();
        $days = rows('SELECT day, n FROM visits ORDER BY day DESC LIMIT 14');
        ?>
        <div class="dg-two flows">
          <section class="panel dg-panel"><h2>Enquiries: where they stand</h2>
            <?php dash_flow(['New' => (int)($eq['new'] ?? 0), 'Responded' => (int)($eq['responded'] ?? 0), 'Closed' => (int)($eq['closed'] ?? 0)], 'Enquiries by stage'); ?>
            <p class="hint"><?= (int)($eq['cancelled'] ?? 0) ?> cancelled. <a href="/admin/enquiries">Open Enquiries</a></p></section>
          <section class="panel dg-panel"><h2>Grievances: where they stand</h2>
            <?php dash_flow(array_combine(GRIEVANCE_STATUSES, array_map(fn($st) => (int)($gq[$st] ?? 0), GRIEVANCE_STATUSES)), 'Grievances by stage'); ?>
            <p class="hint"><?= count($go) ?> open<?= $gl ? ', <span class="no">' . $gl . ' overdue</span>' : ', none overdue' ?>. <a href="/admin/grievances">Open the Grievance register</a></p></section>
        </div>
        <h2>Website visitors</h2>
        <div class="dg-two wide-left">
          <section class="panel dg-panel"><?php dash_bars($days); ?></section>
          <div class="stats dg-vstats">
            <div class="stat"><strong><?= fmt_in($v['today']) ?></strong>Today</div>
            <div class="stat"><strong><?= fmt_in($v['week']) ?></strong>Last 7 days</div>
            <div class="stat"><strong><?= fmt_in($v['month']) ?></strong>Last 30 days</div>
            <div class="stat"><strong><?= fmt_in($v['total']) ?></strong>Total since counting began</div>
          </div>
        </div>
        <p class="hint">Each person is counted once a day. Search engines and other automatic programs are left out. No cookie is set and no personal data is kept. <?= s('visitor_count') === '1' ? '' : '<strong>Counting is switched off in Company and settings, Site switches.</strong>' ?></p>
        <?php if ($days): ?><details class="panel"><summary>Day-by-day count (latest 14 days)</summary><table class="list"><thead><tr><th>Day</th><th>Visitors</th></tr></thead><tbody><?php foreach ($days as $d): ?><tr><td><?= e(date('D, j M Y', strtotime($d['day']))) ?></td><td><?= fmt_in((int)$d['n']) ?></td></tr><?php endforeach ?></tbody></table></details><?php endif ?>
        <h2>Website content</h2>
        <?php dash_tiles([
            ['articles', $counts['articles'], 'SECGROWnomics articles', '/admin/c/articles'],
            ['social_posts', (int)row('SELECT COUNT(*) n FROM social_posts')['n'], 'Social media updates', '/admin/c/social_posts'],
            ['tools', (int)row('SELECT COUNT(*) n FROM tools WHERE enabled = 1')['n'], 'Calculators switched on', '/admin/c/tools'],
            ['products', $counts['products'], $col['products']['label'], '/admin/c/products'],
            ['faqs', $counts['faqs'], $col['faqs']['label'], '/admin/c/faqs'],
            ['pages', $counts['pages'], $col['pages']['label'], '/admin/c/pages'],
            ['people', $counts['people'], $col['people']['label'], '/admin/c/people'],
            ['amcs', (int)row("SELECT COUNT(*) n FROM amcs WHERE file IS NOT NULL AND file != ''")['n'], 'Commission files uploaded', '/admin/commission'],
        ]); ?>
        <?php if ($new): ?><h2>Latest enquiries</h2><table class="list"><?php foreach ($new as $q): ?><tr><td><?= e($q['created']) ?></td><td><?= e($q['name']) ?></td><td><?= e($q['topic']) ?></td><td><?= e($q['phone'] ?: $q['contact']) ?></td><td><?= e(!empty($q['pref_date']) ? date('D, j M', strtotime($q['pref_date'])) . ', ' . slot_label($q['pref_time']) : 'No preferred time') ?></td></tr><?php endforeach ?></table><?php endif ?>
        <h2>Before launch</h2>
        <?php dash_ring(count(array_intersect(array_map('strval', array_keys($todo)), array_map('strval', $checks))), count($todo), 'launch checks done'); ?>
        <p class="help">From the "To confirm before launch" list in the page-content deck. Tick items as they are done.</p>
        <form method="post" class="panel"><?= csrf_field() ?>
          <?php foreach ($todo as $i => $t): ?><label class="chk"><input type="checkbox" name="chk[<?= $i ?>]" <?= in_array((string)$i, array_map('strval', $checks), true) ? 'checked' : '' ?>> <?= e($t) ?></label><?php endforeach ?>
          <button class="btn">Save checklist</button>
        </form>
    <?php });
    exit;
}

if ($route === '/settings' || $route === '/content') {
    $which = $route === '/settings' ? 'settings' : 'content';
    $prefix = $which === 'settings' ? 'set:' : 'txt:';
    $groups = schema($which);
    $g = (string)($_GET['g'] ?? array_key_first($groups));
    if (!isset($groups[$g])) $g = array_key_first($groups);
    if ($post) {
        foreach ($groups[$g]['fields'] as $k => $f) {
            $val = $f[1] === 'checkbox' ? (isset($_POST['f'][$k]) ? '1' : '0') : (string)($_POST['f'][$k] ?? '');
            if ($f[1] === 'password') { if (trim($val) === '') continue; $val = trim($val); }
            if ($f[1] === 'html') $val = clean_html($val);
            if ($f[1] === 'color' && !preg_match('/^#[0-9a-fA-F]{6}$/', $val)) $val = $f[2];
            kv_set($prefix . $k, $val);
        }
        if (!empty($_POST['reset'])) foreach ($groups[$g]['fields'] as $k => $f) db()->prepare('DELETE FROM kv WHERE k = ?')->execute([$prefix . $k]);
        flash(!empty($_POST['reset']) ? 'Restored the original text for this section.' : 'Saved.');
        redirect("/admin$route?g=$g");
    }
    $title = $which === 'settings' ? 'Company and settings' : 'Page text';
    admin_page($title, function () use ($groups, $g, $prefix, $route, $which) { ?>
        <nav class="tabs"><?php foreach ($groups as $k => $grp): ?><a href="/admin<?= $route ?>?g=<?= $k ?>"<?= $k === $g ? ' class="on"' : '' ?>><?= e($grp['label']) ?></a><?php endforeach ?></nav>
        <?php if ($which === 'settings' && $g === 'regulatory'): ?><p class="help">Tagline wording follows the AMFI Master Circular for MFDs (14 January 2026): the SIF distributor tagline is "AMFI Registered Mutual Fund Distributor &amp; SIF Distributor" with the ARN. Avoid "Adviser", "Wealth Manager" and similar terms anywhere on the site.</p><?php endif ?>
        <?php if ($which === 'settings' && $g === 'email'): $le = kv_all()['mail_last_error'] ?? ''; ?>
          <div class="help"><strong>How to send through Google Workspace (Gmail)</strong><ol>
            <li>Sign in to the Google account of the mailbox that should send, for example contact@secgrow.com.</li>
            <li>Turn on 2-Step Verification: Google Account › Security › 2-Step Verification.</li>
            <li>Open <a href="https://myaccount.google.com/apppasswords" target="_blank" rel="noopener">myaccount.google.com/apppasswords</a>, create an app password named "Website", and copy the 16 letters.</li>
            <li>Tick the first box below, enter the mailbox address and paste the app password. Keep server smtp.gmail.com, port 465, encryption ssl. Save.</li>
            <li>Use "Send a test email" at the bottom of this page.</li></ol>
            If the app password page is missing, your Google Workspace administrator has to allow 2-Step Verification for users. The app password is stored on this website's server and is never shown again. It is also inside the "Download backup" file, so keep backups private.</div>
          <?php if ($le): ?><p class="err">Last email problem: <?= e($le) ?></p><?php endif ?>
        <?php endif ?>
        <?php if ($which === 'content' && $g === 'emails'): ?><p class="help">These emails go out when someone sends the enquiry form. Words in braces are filled in automatically: {name}, {topic}, {day}, {date}, {time}, {phone}, {email}, {message}. A calendar entry (.ics) for the chosen slot is attached to the email, which Gmail, Outlook and phone calendars can add in one tap.</p><?php endif ?>
        <?php if ($which === 'content'): ?><p class="help">In text fields, the words to avoid listed in the deck still apply: no "advice", "planning", "guaranteed", "best", "top" or return claims.</p><?php endif ?>
        <form method="post" class="panel"><?= csrf_field() ?>
          <?php $kv = kv_all(); foreach ($groups[$g]['fields'] as $k => $f) field_html("f[$k]", $f[0], $f[1], $f[1] === 'password' ? (($kv[$prefix . $k] ?? '') !== '' ? 'saved' : '') : ($kv[$prefix . $k] ?? $f[2])); ?>
          <div class="actions"><button class="btn">Save</button><?php if ($which === 'content'): ?> <button class="btn ghost" name="reset" value="1" data-confirm="Restore the original deck text for every field in this section?">Restore original text</button><?php endif ?></div>
        </form>
        <?php if ($which === 'settings' && $g === 'email'): ?>
          <form method="post" action="/admin/mailtest" class="panel narrow"><?= csrf_field() ?><h2>Send a test email</h2><p class="hint">Save your settings first. The test uses the client confirmation template with a sample slot and calendar entry.</p>
            <label>Send the test to<input type="email" name="to" required placeholder="you@example.com"></label><button class="btn">Send test email</button></form>
        <?php endif ?>
    <?php });
    exit;
}

if (preg_match('#^/c/([a-z_]+)(/edit|/delete)?$#', $route, $m) && isset($cols[$m[1]])) {
    $name = $m[1];
    $def = $cols[$name];
    $action = $m[2] ?? '';
    if ($action === '/delete' && $post && empty($def['no_delete'])) {
        db()->prepare("DELETE FROM $name WHERE id = ?")->execute([(int)$_POST['id']]);
        flash('Deleted.');
        redirect("/admin/c/$name");
    }
    if ($action === '/edit') {
        $id = (int)($_GET['id'] ?? 0);
        $item = $id ? row("SELECT * FROM $name WHERE id = ?", [$id]) : [];
        if ($id && !$item) redirect("/admin/c/$name");
        if (!$id && !empty($def['no_add'])) redirect("/admin/c/$name");
        if ($post) {
            $data = [];
            foreach ($def['fields'] as $k => $f) {
                if (($f[3] ?? '') === 'readonly' && $id) continue;
                $type = $f[1];
                if ($type === 'checkbox') $v = isset($_POST['f'][$k]) ? 1 : 0;
                elseif ($type === 'image') {
                    $v = $item[$k] ?? '';
                    if (!empty($_POST['remove'][$k])) $v = '';
                    $up = handle_upload("img_$k");
                    if ($up) $v = $up;
                } elseif ($type === 'html') $v = clean_html((string)($_POST['f'][$k] ?? ''));
                elseif ($type === 'number') $v = ($_POST['f'][$k] ?? '') === '' ? null : 0 + $_POST['f'][$k];
                else $v = trim((string)($_POST['f'][$k] ?? ''));
                $data[$k] = $v;
            }
            if (array_key_exists('slug', $data)) {
                $base = $data['slug'] !== '' ? slugify($data['slug']) : slugify(($name === 'articles' ? sprintf('%03d-', (int)$data['number']) : '') . ($data['title'] ?? $data['name'] ?? 'item'));
                $data['slug'] = $base;
                if (in_array($name, ['pages']) && in_array($base, ['admin', 'approach', 'offerings', 'secgrownomics', 'about', 'connect', 'faqs', 'investor-resources', 'client-login', 'assets', 'uploads', 'sitemap-xml'], true)) $data['slug'] = $base . '-page';
            }
            if ($name === 'people' && !empty($data['is_founder'])) db()->exec('UPDATE people SET is_founder = 0');
            try {
                if ($id) {
                    $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
                    db()->prepare("UPDATE $name SET $set WHERE id = ?")->execute([...array_values($data), $id]);
                } else {
                    db()->prepare("INSERT INTO $name (" . implode(',', array_keys($data)) . ') VALUES (' . implode(',', array_fill(0, count($data), '?')) . ')')->execute(array_values($data));
                    $id = (int)db()->lastInsertId();
                }
                flash('Saved.');
                redirect("/admin/c/$name/edit?id=$id");
            } catch (PDOException $ex) {
                flash('Could not save: that address (slug) is already used. Please choose another.', 'err');
                redirect("/admin/c/$name/edit" . ($id ? "?id=$id" : ''));
            }
        }
        admin_page(($id ? 'Edit ' : 'Add ') . $def['singular'], function () use ($def, $item, $name, $id) {
            $view = public_url($name, $item);
            ?>
            <p><a href="/admin/c/<?= $name ?>">← <?= e($def['label']) ?></a><?php if ($id && $view): ?> · <a href="<?= e($view) ?>" target="_blank">View on site ↗</a><?php endif ?></p>
            <form method="post" enctype="multipart/form-data" class="panel"><?= csrf_field() ?>
              <?php foreach ($def['fields'] as $k => $f) {
                  $opts = $f[2] ?? null;
                  if ($opts === 'topics') $opts = array_combine(lines(c('articles.topics')), lines(c('articles.topics')));
                  if ($opts === 'tools') { $opts = ['' => '— none —']; foreach (rows('SELECT slug, name FROM tools ORDER BY sort') as $t) $opts[$t['slug']] = $t['name']; }
                  field_html("f[$k]", $f[0], $f[1], $item[$k] ?? ($f[1] === 'checkbox' ? 1 : ''), $opts, ($f[3] ?? '') === 'readonly' && $id, $k);
              } ?>
              <div class="actions"><button class="btn">Save</button></div>
            </form>
            <?php if ($id && empty($def['no_delete'])): ?>
              <form method="post" action="/admin/c/<?= $name ?>/delete" class="del"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><button class="btn danger" data-confirm="Delete this <?= e($def['singular']) ?>? This cannot be undone.">Delete</button></form>
            <?php endif;
        });
        exit;
    }
    $list = rows("SELECT * FROM $name ORDER BY {$def['order']}");
    admin_page($def['label'], function () use ($def, $list, $name) { ?>
        <?php if (!empty($def['help'])): ?><p class="help"><?= e($def['help']) ?></p><?php endif ?>
        <?php if (empty($def['no_add'])): ?><p><a class="btn" href="/admin/c/<?= $name ?>/edit">+ Add <?= e($def['singular']) ?></a></p><?php endif ?>
        <table class="list"><thead><tr><?php foreach ($def['list'] as $k): ?><th><?= e(explode(' (', $def['fields'][$k][0])[0]) ?></th><?php endforeach ?><th></th></tr></thead><tbody>
        <?php foreach ($list as $r): ?><tr>
          <?php foreach ($def['list'] as $i => $k): $v = $r[$k]; $t = $def['fields'][$k][1]; ?>
            <td><?php if ($i === 0): ?><a href="/admin/c/<?= $name ?>/edit?id=<?= $r['id'] ?>"><?php endif ?><?= $t === 'checkbox' ? ($v ? '<span class="yes">Yes</span>' : '<span class="no">No</span>') : e(mb_strimwidth((string)$v, 0, 70, '…')) ?><?php if ($i === 0): ?></a><?php endif ?></td>
          <?php endforeach ?>
          <td><a href="/admin/c/<?= $name ?>/edit?id=<?= $r['id'] ?>">Edit</a></td>
        </tr><?php endforeach ?>
        </tbody></table>
    <?php });
    exit;
}

if ($route === '/commission') {
    if ($post) {
        $do = (string)($_POST['do'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
        $amc = $id ? row('SELECT * FROM amcs WHERE id = ?', [$id]) : null;
        if ($do === 'add') {
            $name = trim((string)($_POST['name'] ?? ''));
            if ($name !== '') { db()->prepare('INSERT INTO amcs (name, sort) VALUES (?, (SELECT COALESCE(MAX(sort),0)+1 FROM amcs))')->execute([$name]); flash('Fund house added.'); }
        } elseif ($amc && $do === 'upload') {
            $name = trim((string)($_POST['name'] ?? '')) ?: $amc['name'];
            $as_on = trim((string)($_POST['as_on'] ?? ''));
            $file = $amc['file'];
            $up = handle_pdf_upload('pdf', $amc['name']);
            if ($up) { remove_upload($amc['file']); $file = $up; }
            db()->prepare('UPDATE amcs SET name = ?, as_on = ?, file = ?, uploaded = ? WHERE id = ?')->execute([$name, $as_on, $file, $up ? date('Y-m-d H:i') : $amc['uploaded'], $id]);
            if (empty($_SESSION['flash'])) flash($up ? 'PDF uploaded. ' . $name . ' now shows on the Commission Disclosure page.' : 'Saved.');
        } elseif ($amc && $do === 'remove_file') {
            remove_upload($amc['file']);
            db()->prepare('UPDATE amcs SET file = NULL, uploaded = NULL WHERE id = ?')->execute([$id]);
            flash('PDF removed. ' . $amc['name'] . ' no longer shows on the website.');
        } elseif ($amc && $do === 'delete') {
            remove_upload($amc['file']);
            db()->prepare('DELETE FROM amcs WHERE id = ?')->execute([$id]);
            flash('Fund house deleted.');
        }
        redirect('/admin/commission');
    }
    $list = rows('SELECT * FROM amcs ORDER BY LOWER(name)');
    $with = count(array_filter($list, fn($a) => !empty($a['file'])));
    admin_page('Commission files (fund house wise)', function () use ($list, $with) { ?>
        <p class="help">Upload the commission structure PDF received from each fund house (AMC). Only fund houses with a PDF are shown on the website’s <a href="/commission-disclosure" target="_blank">Commission Disclosure</a> page; the rest stay hidden. Currently shown on the website: <strong><?= $with ?> of <?= count($list) ?></strong>. PDF only, up to 10 MB. Uploading a new PDF replaces the old one.</p>
        <table class="list comm"><thead><tr><th>Fund house (AMC)</th><th>Commission PDF</th><th>Rates as on</th><th>Upload or replace PDF</th><th></th></tr></thead><tbody>
        <?php foreach ($list as $a): $fid = 'amc' . $a['id']; ?><tr>
          <td><input form="<?= $fid ?>" name="name" value="<?= e($a['name']) ?>" aria-label="Fund house name"></td>
          <td><?php if ($a['file']): ?><a href="<?= e($a['file']) ?>" target="_blank"><span class="yes">On website</span> · View PDF</a><br><span class="hint">Uploaded <?= e($a['uploaded']) ?></span><?php else: ?><span class="no">No PDF · hidden</span><?php endif ?></td>
          <td><input form="<?= $fid ?>" type="date" name="as_on" value="<?= e($a['as_on']) ?>" aria-label="Rates as on"></td>
          <td><input form="<?= $fid ?>" type="file" name="pdf" accept="application/pdf,.pdf" aria-label="Commission PDF for <?= e($a['name']) ?>"></td>
          <td class="nowrap"><form id="<?= $fid ?>" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $a['id'] ?>">
            <button class="btn sm" name="do" value="upload">Upload / Save</button>
            <?php if ($a['file']): ?><button class="linkbtn" name="do" value="remove_file" data-confirm="Remove the PDF for <?= e($a['name']) ?>? It will no longer show on the website.">Remove PDF</button><?php endif ?>
            <button class="linkbtn" name="do" value="delete" data-confirm="Delete <?= e($a['name']) ?> from the list?">Delete</button></form></td>
        </tr><?php endforeach ?></tbody></table>
        <form method="post" class="panel narrow"><?= csrf_field() ?><h2>Add a fund house or product provider</h2>
          <label>Name<input name="name" required placeholder="e.g. ABC Mutual Fund, or a PMS / AIF provider"></label><button class="btn" name="do" value="add">Add</button></form>
    <?php });
    exit;
}

if ($route === '/slots') {
    if ($post) {
        $day = (string)($_POST['day'] ?? '');
        $time = (string)($_POST['time'] ?? '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $day)) {
            $do = (string)($_POST['do'] ?? '');
            if ($do === 'block' && preg_match('/^\d{2}:\d{2}$/', $time)) db()->prepare('INSERT INTO slot_blocks (day, time) VALUES (?, ?)')->execute([$day, $time]);
            if ($do === 'open') db()->prepare('DELETE FROM slot_blocks WHERE day = ? AND time = ?')->execute([$day, $time]);
            if ($do === 'block_day') { db()->prepare('DELETE FROM slot_blocks WHERE day = ?')->execute([$day]); db()->prepare('INSERT INTO slot_blocks (day, time) VALUES (?, NULL)')->execute([$day]); }
            if ($do === 'open_day') db()->prepare('DELETE FROM slot_blocks WHERE day = ?')->execute([$day]);
        }
        $do = (string)($_POST['do'] ?? '');
        if (($do === 'block_time' || $do === 'open_time') && preg_match('/^\d{2}:\d{2}$/', $time)) {
            $grid = slot_grid();
            if ($do === 'open_time') db()->prepare('DELETE FROM slot_blocks WHERE time = ? AND day >= ?')->execute([$time, date('Y-m-d')]);
            else {
                $days = array_keys(array_filter($grid, fn($slots) => ($slots[$time]['status'] ?? '') === 'open'));
                foreach (array_chunk($days, 100) as $part) {
                    $args = [];
                    foreach ($part as $d) { $args[] = $d; $args[] = $time; }
                    db()->prepare('INSERT INTO slot_blocks (day, time) VALUES ' . implode(',', array_fill(0, count($part), '(?, ?)')))->execute($args);
                }
            }
            flash(($do === 'block_time' ? 'Blocked ' : 'Opened ') . date('g:i A', strtotime("2000-01-01 $time")) . ' on all ' . count($grid) . ' days.');
            redirect('/admin/slots');
        }
        if ($do === 'days') {
            $n = max(1, min(366, (int)($_POST['days_ahead'] ?? 30)));
            kv_set('set:book_days_ahead', (string)$n);
            flash("Visitors can now pick a slot in the next $n days.");
            redirect('/admin/slots');
        }
        db()->prepare('DELETE FROM slot_blocks WHERE day < ?')->execute([date('Y-m-d', strtotime('-7 day'))]);
        redirect('/admin/slots?m=' . substr($day, 0, 7) . '#d' . $day);
    }
    $grid = slot_grid();
    $days_ahead = count($grid);
    $months = array_values(array_unique(array_map(fn($d) => substr($d, 0, 7), array_keys($grid))));
    $month = in_array($_GET['m'] ?? '', $months, true) ? $_GET['m'] : $months[0];
    $grid = array_filter($grid, fn($d) => str_starts_with($d, $month), ARRAY_FILTER_USE_KEY);
    $day_blocks = array_column(rows('SELECT day FROM slot_blocks WHERE time IS NULL'), 'day');
    admin_page('Call slots', function () use ($grid, $day_blocks, $days_ahead, $months, $month) { ?>
        <p class="help">Each box is one slot of <?= (int)(s('book_slot_minutes') ?: 60) ?> minutes (India time). Every open slot has a <strong>Block</strong> button, and every slot you blocked has an <strong>Open again</strong> button. <strong>Booked</strong> slots are taken by an enquiry and free up if you mark that enquiry "cancelled". Working days, hours, slot length and the daily closed time are set under <a href="/admin/settings?g=booking">Company and settings › Call slots</a>.</p>
        <p class="legend"><span class="sl open">Open</span> <span class="sl blocked">Blocked by you</span> <span class="sl booked">Booked</span> <span class="sl past">Closed / past</span></p>
        <?php if (s('book_enabled') !== '1'): ?><p class="err">The day and time question is switched off, so visitors do not see these slots.</p><?php endif ?>
        <form method="post" class="panel slot-all"><?= csrf_field() ?>
          <label>Block or open one time on all <?= $days_ahead ?> days
            <select name="time"><?php foreach (slot_times() as $t): ?><option value="<?= e($t) ?>"><?= e(slot_label($t)) ?></option><?php endforeach ?></select></label>
          <button class="btn" name="do" value="block_time">Block this time on all days</button>
          <button class="btn ghost" name="do" value="open_time">Open it again</button>
        </form>
        <form method="post" class="panel slot-all"><?= csrf_field() ?>
          <label for="days_ahead">Show slots to visitors for the next
            <span class="days-in"><input type="number" id="days_ahead" name="days_ahead" min="1" max="366" value="<?= $days_ahead ?>" required> days</span></label>
          <button class="btn" name="do" value="days">Save</button>
          <p class="hint">Enter any number from 1 to 366. For a whole year, enter 365.</p>
        </form>
        <?php if (count($months) > 1): ?><nav class="tabs" aria-label="Month"><?php foreach ($months as $m): ?><a href="/admin/slots?m=<?= $m ?>"<?= $m === $month ? ' class="on" aria-current="true"' : '' ?>><?= date('M Y', strtotime($m . '-01')) ?></a><?php endforeach ?></nav><?php endif ?>
        <div class="slot-days">
        <?php foreach ($grid as $d => $slots): $ts = strtotime($d); $closed = !array_filter($slots, fn($x) => $x['status'] !== 'closed'); $whole = in_array($d, $day_blocks, true); ?>
          <div class="slot-day" id="d<?= $d ?>">
            <div class="slot-day-head"><strong><?= date('D, j M Y', $ts) ?></strong>
              <?php if ($whole): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="day" value="<?= $d ?>"><button class="linkbtn" name="do" value="open_day">Open this day</button></form>
              <?php elseif (!$closed): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="day" value="<?= $d ?>"><button class="linkbtn" name="do" value="block_day">Block whole day</button></form><?php endif ?>
            </div>
            <?php if ($closed): ?><p class="hint"><?= $whole ? 'Blocked by you' : 'Not a working day' ?></p><?php else: ?>
            <div class="slot-row">
              <?php foreach ($slots as $t => $x): $label = date('g:i A', strtotime("2000-01-01 $t")); ?>
                <?php if ($x['status'] === 'open'): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="day" value="<?= $d ?>"><input type="hidden" name="time" value="<?= $t ?>"><button class="sl open" name="do" value="block" title="Open. Click to block."><?= $label ?><small class="act">Block</small></button></form>
                <?php elseif ($x['status'] === 'blocked' && $x['manual']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="day" value="<?= $d ?>"><input type="hidden" name="time" value="<?= $t ?>"><button class="sl blocked" name="do" value="open" title="Blocked. Click to open."><?= $label ?><small class="act">Open again</small></button></form>
                <?php elseif ($x['status'] === 'blocked'): ?><span class="sl blocked" title="Closed every day in settings"><?= $label ?></span>
                <?php elseif ($x['status'] === 'booked'): ?><span class="sl booked" title="Booked by <?= e($x['who']) ?>"><?= $label ?><small><?= e(mb_strimwidth($x['who'], 0, 18, '…')) ?></small></span>
                <?php else: ?><span class="sl past"><?= $label ?></span><?php endif ?>
              <?php endforeach ?>
            </div><?php endif ?>
          </div>
        <?php endforeach ?></div>
    <?php });
    exit;
}

if ($route === '/mailtest' && $post) {
    $to = trim((string)($_POST['to'] ?? ''));
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) flash('Please enter a valid email address for the test.', 'err');
    else {
        $date = date('Y-m-d', strtotime('+1 day'));
        $vars = ['name' => 'Test Client', 'topic' => 'Mutual Funds', 'email' => $to, 'phone' => '+91 90000 00000', 'message' => 'This is a test.', 'date' => date('j F Y', strtotime($date)), 'day' => date('l', strtotime($date)), 'time' => slot_label('11:00'), 'slot' => '', 'marketing' => 'No', 'phone_company' => s('phone'), 'email_company' => s('email')];
        $ok = send_mail($to, '[Test] ' . tokens_plain(c('email.client_subject'), $vars), tokens_plain(c('email.client_body'), $vars), slot_ics($date, '11:00', 'Test Client'));
        flash($ok ? "Test email sent to $to. Please check the inbox (and the spam folder)." : 'The test email could not be sent. ' . (kv_all()['mail_last_error'] ?? ''), $ok ? 'ok' : 'err');
    }
    redirect('/admin/settings?g=email');
}

if ($route === '/images') {
    if ($post) {
        $slot = (string)($_POST['slot'] ?? '');
        if (isset($IMAGE_SLOTS[$slot])) {
            if (!empty($_POST['reset'])) { db()->prepare('DELETE FROM kv WHERE k = ?')->execute(['img:' . $slot]); flash('Restored the original image.'); }
            elseif ($up = handle_upload('file')) { kv_set('img:' . $slot, $up); flash('Image updated.'); }
        }
        redirect('/admin/images');
    }
    admin_page('Logo and images', function () use ($IMAGE_SLOTS) { ?>
        <p class="help">Use stepwell photography only, with confirmed usage rights. Avoid rising arrows, currency, handshakes, lifestyle images and photographs of people (founder and director photos go under People). JPG, PNG or WebP up to 5 MB.</p>
        <div class="img-grid">
        <?php foreach ($IMAGE_SLOTS as $slot => [$label, $def]): $cur = image($slot, $def); ?>
          <form method="post" enctype="multipart/form-data" class="img-card"><?= csrf_field() ?><input type="hidden" name="slot" value="<?= $slot ?>">
            <div class="thumb"><img src="<?= e($cur) ?>" alt=""></div><strong><?= e($label) ?></strong>
            <input type="file" name="file" accept="image/jpeg,image/png,image/webp" required>
            <div class="actions"><button class="btn sm">Upload</button><?php if ($cur !== $def): ?> <button class="btn ghost sm" name="reset" value="1" formnovalidate>Restore original</button><?php endif ?></div>
          </form>
        <?php endforeach ?></div>
    <?php });
    exit;
}

if ($route === '/grievances') {
    $id = (int)($_GET['id'] ?? 0);
    if ($post) {
        $id = (int)($_POST['id'] ?? 0);
        $g = row('SELECT * FROM grievances WHERE id = ?', [$id]);
        if (!$g) redirect('/admin/grievances');
        $status = in_array($_POST['status'] ?? '', GRIEVANCE_STATUSES, true) ? (string)$_POST['status'] : $g['status'];
        $note = trim((string)($_POST['note'] ?? ''));
        $mail = !empty($_POST['email_client']);
        if ($note === '' && $status === $g['status']) { flash('Nothing was changed. Choose a new status or write a note.', 'err'); redirect("/admin/grievances?id=$id"); }
        if ($mail && $note === '') { flash('Please write the note that should go to the client.', 'err'); redirect("/admin/grievances?id=$id"); }
        $closed = in_array($status, GRIEVANCE_OPEN, true) ? '' : ($g['closed_at'] ?: date('Y-m-d H:i:s'));
        db()->prepare('UPDATE grievances SET status = ?, updated = ?, closed_at = ? WHERE id = ?')->execute([$status, date('Y-m-d H:i:s'), $closed, $id]);
        $sent = false;
        if ($mail) {
            $g['status'] = $status;
            $vars = grievance_vars($g, ['note' => $note]);
            $sent = send_mail($g['email'], tokens_plain(c('email.griev_update_subject'), $vars), tokens_plain(c('email.griev_update_body'), $vars), null, s('griev_email'));
        }
        grievance_note($id, (string)($_SESSION['admin_name'] ?? 'Admin'), $status, $note !== '' ? $note : 'Status changed.', $sent);
        flash($mail ? ($sent ? 'Saved, and the update was emailed to the client.' : 'Saved, but the email could not be sent. ' . (kv_all()['mail_last_error'] ?? '')) : 'Saved.', ($mail && !$sent) ? 'err' : 'ok');
        redirect("/admin/grievances?id=$id");
    }
    if (isset($_GET['csv'])) {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="grievance-register-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Reference', 'Received (India time)', 'Name', 'Mobile', 'Email', 'Folio or account number', 'About', 'Details', 'Status', 'Reply due by', 'Resolved or closed on', 'Days taken', 'History']);
        foreach (rows('SELECT * FROM grievances ORDER BY id DESC') as $r) {
            $hist = array_map(fn($n) => $n['at'] . ' ' . $n['by_name'] . ' [' . $n['status'] . '] ' . $n['note'] . ($n['emailed'] ? ' (emailed to client)' : ''), rows('SELECT * FROM grievance_notes WHERE grievance_id = ? ORDER BY id', [$r['id']]));
            $days = $r['closed_at'] ? (string)max(0, (int)floor((strtotime($r['closed_at']) - strtotime($r['created'])) / 86400)) : '';
            fputcsv($out, [$r['ref'], $r['created'], $r['name'], $r['phone'], $r['email'], $r['folio'], $r['category'], $r['details'], $r['status'], $r['due'], $r['closed_at'], $days, implode("\n", $hist)]);
        }
        exit;
    }
    if ($id && ($g = row('SELECT * FROM grievances WHERE id = ?', [$id]))) {
        $notes = rows('SELECT * FROM grievance_notes WHERE grievance_id = ? ORDER BY id DESC', [$id]);
        admin_page('Grievance ' . $g['ref'], function () use ($g, $notes) { [$due, $late] = grievance_due_label($g); ?>
            <p><a href="/admin/grievances">← Grievance register</a></p>
            <div class="two-col">
              <div class="panel"><h2>Details</h2>
                <dl class="facts">
                  <dt>Status</dt><dd><span class="pill <?= in_array($g['status'], GRIEVANCE_OPEN, true) ? 'open' : 'done' ?>"><?= e($g['status']) ?></span></dd>
                  <dt>Received</dt><dd><?= e(date('j M Y, g:i A', strtotime($g['created']))) ?></dd>
                  <dt>Reply due by</dt><dd><?= e(date('j M Y', strtotime($g['due']))) ?><?php if ($due): ?> <span class="<?= $late ? 'no' : 'yes' ?>">(<?= e($due) ?>)</span><?php endif ?></dd>
                  <?php if ($g['closed_at']): ?><dt>Resolved or closed</dt><dd><?= e(date('j M Y, g:i A', strtotime($g['closed_at']))) ?></dd><?php endif ?>
                  <dt>Name</dt><dd><?= e($g['name']) ?></dd>
                  <dt>Mobile</dt><dd><?= e($g['phone']) ?></dd>
                  <dt>Email</dt><dd><a href="mailto:<?= e($g['email']) ?>"><?= e($g['email']) ?></a></dd>
                  <dt>Folio or account number</dt><dd><?= e($g['folio'] !== '' ? $g['folio'] : 'Not given') ?></dd>
                  <dt>About</dt><dd><?= e($g['category']) ?></dd>
                </dl>
                <h2>What the client wrote</h2><p class="quote"><?= nl2br(e($g['details'])) ?></p>
              </div>
              <form method="post" class="panel"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><h2>Record an action</h2>
                <label>Status<select name="status"><?php foreach (GRIEVANCE_STATUSES as $st): ?><option<?= $g['status'] === $st ? ' selected' : '' ?>><?= e($st) ?></option><?php endforeach ?></select></label>
                <label>Note: what was done, or the reply to the client<textarea name="note" rows="7" maxlength="4000"></textarea></label>
                <label class="chk"><input type="checkbox" name="email_client" value="1"> Email this note and the status to the client (<?= e($g['email']) ?>)</label>
                <p class="hint">Every action is added to the history below with your name and the time. Entries cannot be edited or deleted.</p>
                <button class="btn">Save</button></form>
            </div>
            <h2>History</h2>
            <table class="list"><thead><tr><th>Date and time</th><th>By</th><th>Status</th><th>Note</th><th>Emailed to client</th></tr></thead><tbody>
            <?php foreach ($notes as $n): ?><tr><td><?= e(date('j M Y, g:i A', strtotime($n['at']))) ?></td><td><?= e($n['by_name']) ?></td><td><?= e($n['status']) ?></td><td class="msg"><?= nl2br(e($n['note'])) ?></td><td><?= $n['emailed'] ? '<span class="yes">Yes</span>' : 'No' ?></td></tr><?php endforeach ?>
            </tbody></table>
        <?php });
        exit;
    }
    $all = rows('SELECT * FROM grievances ORDER BY id DESC LIMIT 1000');
    $is_open = fn($r) => in_array($r['status'], GRIEVANCE_OPEN, true);
    $views = [
        'open' => ['Open', array_filter($all, $is_open)],
        'overdue' => ['Overdue', array_filter($all, fn($r) => $is_open($r) && $r['due'] < date('Y-m-d'))],
        'done' => ['Resolved and closed', array_filter($all, fn($r) => !$is_open($r))],
        'all' => ['All', $all],
    ];
    $view = isset($views[$_GET['v'] ?? '']) ? $_GET['v'] : 'open';
    admin_page('Grievance register', function () use ($views, $view) { $list = $views[$view][1]; ?>
        <p class="help">Every grievance sent through the website form is listed here with its reference number. The client gets an acknowledgement by email at once. Open a grievance to change its status, record what was done and email the client. Reply due dates use the "aim to resolve" days set in Company and settings, Grievance officer (now <?= e(s('griev_resolve_days')) ?> days). Grievances cannot be deleted, so the register stays complete.</p>
        <p><a class="btn ghost" href="/admin/grievances?csv=1">Download the full register (CSV)</a></p>
        <nav class="tabs" aria-label="Show"><?php foreach ($views as $k => [$label, $rows]): ?><a href="/admin/grievances?v=<?= $k ?>"<?= $k === $view ? ' class="on" aria-current="true"' : '' ?>><?= e($label) ?> (<?= count($rows) ?>)</a><?php endforeach ?></nav>
        <?php if (!$list): ?><p>No grievances in this list.</p><?php else: ?>
        <table class="list"><thead><tr><th>Reference</th><th>Received</th><th>Name and contact</th><th>About</th><th>Status</th><th>Reply due</th><th></th></tr></thead><tbody>
        <?php foreach ($list as $r): [$due, $late] = grievance_due_label($r); ?><tr>
          <td><a href="/admin/grievances?id=<?= (int)$r['id'] ?>"><strong><?= e($r['ref']) ?></strong></a></td><td><?= e(date('j M Y', strtotime($r['created']))) ?></td>
          <td><?= e($r['name']) ?><br><?= e($r['phone']) ?><br><?= e($r['email']) ?></td><td><?= e($r['category']) ?></td>
          <td><span class="pill <?= in_array($r['status'], GRIEVANCE_OPEN, true) ? 'open' : 'done' ?>"><?= e($r['status']) ?></span></td>
          <td><?= e(date('j M Y', strtotime($r['due']))) ?><?php if ($due): ?><br><span class="<?= $late ? 'no' : 'yes' ?>"><?= e($due) ?></span><?php endif ?></td>
          <td><a href="/admin/grievances?id=<?= (int)$r['id'] ?>">Open</a></td></tr><?php endforeach ?>
        </tbody></table><?php endif ?>
    <?php });
    exit;
}

if ($route === '/enquiries') {
    $statuses = ['new', 'responded', 'closed', 'cancelled'];
    if ($post) {
        $id = (int)($_POST['id'] ?? 0);
        if (($_POST['do'] ?? '') === 'delete') db()->prepare('DELETE FROM enquiries WHERE id = ?')->execute([$id]);
        else db()->prepare('UPDATE enquiries SET status = ? WHERE id = ?')->execute([in_array($_POST['status'] ?? '', $statuses, true) ? $_POST['status'] : 'new', $id]);
        flash('Updated.');
        redirect('/admin/enquiries');
    }
    $slot = fn($r) => !empty($r['pref_date']) ? date('D, j M Y', strtotime($r['pref_date'])) . ', ' . slot_label($r['pref_time']) : 'No preference';
    if (isset($_GET['csv'])) {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Received', 'Name', 'Enquiry about', 'Mobile', 'Email', 'Preferred day', 'Preferred time', 'Message', 'Marketing consent', 'Status']);
        foreach (rows('SELECT * FROM enquiries ORDER BY id DESC') as $r) fputcsv($out, [$r['created'], $r['name'], $r['topic'], $r['phone'] ?: $r['contact'], $r['email'], $r['pref_date'], $r['pref_time'] ? slot_label($r['pref_time']) : '', $r['message'], $r['marketing'] ? 'Yes' : 'No', $r['status']]);
        exit;
    }
    $list = rows('SELECT * FROM enquiries ORDER BY id DESC LIMIT 500');
    admin_page('Enquiries', function () use ($list, $slot, $statuses) { ?>
        <p><a class="btn ghost" href="/admin/enquiries?csv=1">Download all as CSV</a> <a class="btn ghost" href="/admin/slots">View call slots</a></p>
        <p class="help">Marking an enquiry "cancelled" frees its time slot. Keep enquiry records only as long as needed (see Privacy Policy, Retention) and delete old records periodically.</p>
        <table class="list"><thead><tr><th>Received</th><th>Name</th><th>About</th><th>Mobile and email</th><th>Preferred call time</th><th>Message</th><th>Updates?</th><th>Status</th><th></th></tr></thead><tbody>
        <?php foreach ($list as $r): ?><tr>
          <td><?= e($r['created']) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['topic']) ?></td><td><?= e($r['phone'] ?: $r['contact']) ?><br><?= e($r['email']) ?></td><td><?= e($slot($r)) ?></td><td class="msg"><?= nl2br(e($r['message'])) ?></td><td><?= $r['marketing'] ? 'Yes' : 'No' ?></td>
          <td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="status" data-autosubmit><?php foreach ($statuses as $st): ?><option<?= $r['status'] === $st ? ' selected' : '' ?>><?= $st ?></option><?php endforeach ?></select></form></td>
          <td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="linkbtn" name="do" value="delete" data-confirm="Delete this enquiry?">Delete</button></form></td>
        </tr><?php endforeach ?></tbody></table>
        <?php if (!$list): ?><p>No enquiries yet.</p><?php endif ?>
    <?php });
    exit;
}

if ($route === '/users') {
    $err = '';
    if ($post) {
        if (($_POST['do'] ?? '') === 'delete') {
            $id = (int)$_POST['id'];
            if ($id === (int)$_SESSION['admin_id']) $err = 'You cannot delete your own account.';
            else { db()->prepare('DELETE FROM admins WHERE id = ?')->execute([$id]); flash('Administrator removed.'); redirect('/admin/users'); }
        } elseif (($_POST['do'] ?? '') === 'password') {
            $p = (string)$_POST['password'];
            if (strlen($p) < 10) $err = 'Password must be at least 10 characters.';
            else { db()->prepare('UPDATE admins SET password = ? WHERE id = ?')->execute([password_hash($p, PASSWORD_DEFAULT), $_SESSION['admin_id']]); flash('Password changed.'); redirect('/admin/users'); }
        } else {
            $err = save_admin_from_post(null);
            if (!$err) { flash('Administrator added.'); redirect('/admin/users'); }
        }
    }
    if (($_GET['trail'] ?? '') === 'csv') {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="admin-sign-in-record-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Date and time (India)', 'Name', 'Email', 'Event', 'Internet address', 'Browser and device', 'Browser details']);
        foreach (rows('SELECT * FROM admin_logins ORDER BY id DESC') as $r) fputcsv($out, [$r['at'], $r['name'], $r['email'], $r['result'], $r['ip'], agent_label((string)$r['agent']), $r['agent']]);
        exit;
    }
    $list = rows('SELECT id, name, email, created, last_login FROM admins ORDER BY id');
    $trail = rows('SELECT * FROM admin_logins ORDER BY id DESC LIMIT 100');
    $trail_n = (int)row('SELECT COUNT(*) n FROM admin_logins')['n'];
    admin_page('Administrators', function () use ($list, $err, $trail, $trail_n) { ?>
        <?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif ?>
        <p class="help">The deck asks for at least two administrators, with accounts in the company’s name.</p>
        <table class="list"><thead><tr><th>Name</th><th>Email</th><th>Created</th><th>Last sign-in</th><th></th></tr></thead><tbody>
        <?php foreach ($list as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['created']) ?></td><td><?= e($u['last_login']) ?></td>
          <td><?php if ($u['id'] != $_SESSION['admin_id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="linkbtn" name="do" value="delete" data-confirm="Remove this administrator?">Remove</button></form><?php else: ?>(you)<?php endif ?></td></tr><?php endforeach ?>
        </tbody></table>
        <div class="two-col">
          <form method="post" class="panel"><?= csrf_field() ?><h2>Add administrator</h2>
            <label>Name<input name="name" required></label><label>Email<input type="email" name="email" required></label>
            <label>Password (at least 10 characters)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label><button class="btn">Add</button></form>
          <form method="post" class="panel"><?= csrf_field() ?><h2>Change my password</h2><input type="hidden" name="do" value="password">
            <label>New password<input type="password" name="password" required minlength="10" autocomplete="new-password"></label><button class="btn">Change password</button></form>
        </div>
        <h2 id="trail">Sign-in record</h2>
        <p class="help">Every sign-in, sign-out and failed attempt on this admin panel is recorded here with the date and time (India time), the internet address and the device. The record cannot be edited or deleted from the panel. The latest <?= min(3, count($trail)) ?> of <?= $trail_n ?> are shown<?= count($trail) > 3 ? '; open "Earlier entries" below for the rest' : '' ?>.
          <?php if ($trail_n): ?><a href="/admin/users?trail=csv">Download the full record (CSV)</a><?php endif ?></p>
        <?php if (!$trail): ?><p>No sign-ins recorded yet. The record starts from today.</p><?php else: ?>
        <?php // the latest three entries are always on view; the earlier ones open on request
        $trail_table = function (array $rows) { ?>
        <table class="list"><thead><tr><th>Date and time</th><th>Name</th><th>Email</th><th>Event</th><th>Internet address</th><th>Browser and device</th></tr></thead><tbody>
        <?php foreach ($rows as $r): $bad = !str_starts_with($r['result'], 'Signed'); ?><tr><td><?= e(date('j M Y, g:i:s A', strtotime($r['at']))) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td>
          <td><span class="<?= $bad ? 'no' : 'yes' ?>"><?= e($r['result']) ?></span></td><td><?= e($r['ip']) ?></td><td><?= e(agent_label((string)$r['agent'])) ?></td></tr><?php endforeach ?>
        </tbody></table><?php };
        $trail_table(array_slice($trail, 0, 3));
        $older = array_slice($trail, 3);
        if ($older): ?><details class="panel trail-more"><summary>Earlier entries (<?= count($older) ?><?= $trail_n > count($trail) ? ' of ' . ($trail_n - 3) . '; the full record is in the CSV' : '' ?>)</summary><?php $trail_table($older) ?></details><?php endif ?>
        <?php endif ?>
    <?php });
    exit;
}

if ($route === '/backup') {
    // One JSON file with every table except sign-in sessions. Uploaded files are included.
    $out = ['made' => date('c'), 'schema' => SCHEMA_VERSION, 'tables' => []];
    foreach (['kv', 'admins', 'products', 'articles', 'tools', 'people', 'faqs', 'resources', 'pages', 'enquiries', 'images', 'amcs', 'slot_blocks', 'sops', 'social_posts', 'visits', 'admin_logins', 'grievances', 'grievance_notes', 'files'] as $t) $out['tables'][$t] = rows("SELECT * FROM $t");
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="secgrow-wealth-backup-' . date('Y-m-d') . '.json"');
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

http_response_code(404);
admin_page('Not found', fn() => print('<p>This admin page does not exist.</p>'));

/* ================= helpers ================= */

function login_as(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$u['id'];
    $_SESSION['admin_name'] = $u['name'];
    db()->prepare('UPDATE admins SET last_login = ? WHERE id = ?')->execute([date('Y-m-d H:i'), $u['id']]);
    login_log((string)$u['email'], (string)$u['name'], 'Signed in');
}

function save_admin_from_post(?int $id): string
{
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pw = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) return 'Please enter a name and a valid email.';
    if (strlen($pw) < 10) return 'Password must be at least 10 characters.';
    if (row('SELECT id FROM admins WHERE email = ?', [$email])) return 'An administrator with that email already exists.';
    db()->prepare('INSERT INTO admins (name, email, password, created) VALUES (?,?,?,?)')->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT), date('Y-m-d H:i')]);
    return '';
}

function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'] = [$type, $msg]; }

function handle_upload(string $field): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 3 * 1024 * 1024) { flash('Upload failed: the file must be an image under 3 MB.', 'err'); return null; }
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
    if (!$ext) { flash('Upload failed: please use a JPG, PNG or WebP image.', 'err'); return null; }
    $path = '/uploads/' . date('Y') . '/' . bin2hex(random_bytes(8)) . '.' . $ext;
    file_store($path, ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][$ext], (string)file_get_contents($f['tmp_name']));
    return $path;
}

function handle_pdf_upload(string $field, string $label): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 4 * 1024 * 1024) { flash('Upload failed: the file must be a PDF under 4 MB.', 'err'); return null; }
    $head = (string)file_get_contents($f['tmp_name'], false, null, 0, 5);
    if ($head !== '%PDF-' || strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) !== 'pdf') { flash('Upload failed: please choose a PDF file.', 'err'); return null; }
    $path = '/uploads/commission/' . slugify($label) . '-commission-' . bin2hex(random_bytes(3)) . '.pdf';
    file_store($path, 'application/pdf', (string)file_get_contents($f['tmp_name']));
    return $path;
}

function remove_upload(?string $path): void
{
    if (!$path || !str_starts_with($path, '/uploads/') || str_contains($path, '..')) return;
    file_remove($path);
}

function public_url(string $col, array $item): ?string
{
    if (!$item) return null;
    return match ($col) {
        'articles' => '/secgrownomics/' . $item['slug'],
        'tools' => '/secgrownomics/tools/' . $item['slug'],
        'pages' => '/' . $item['slug'],
        'products' => '/offerings#' . $item['slug'],
        'people' => '/about#directors',
        'faqs' => '/faqs',
        'resources' => '/investor-resources',
        default => null,
    };
}

function field_html(string $name, string $label, string $type, $value, $opts = null, bool $readonly = false, string $key = ''): void
{
    $id = 'fld_' . preg_replace('/[^a-z0-9_]/i', '_', $name);
    $ro = $readonly ? ' readonly' : '';
    echo '<div class="field field-' . $type . '">';
    switch ($type) {
        case 'checkbox':
            echo '<label class="chk"><input type="checkbox" name="' . e($name) . '" value="1"' . ($value ? ' checked' : '') . '> ' . e($label) . '</label>';
            break;
        case 'textarea':
        case 'lines':
            $rows = max(3, min(14, substr_count((string)$value, "\n") + 2, (int)ceil(strlen((string)$value) / 90) + 1));
            echo '<label for="' . $id . '">' . e($label) . '</label><textarea id="' . $id . '" name="' . e($name) . '" rows="' . $rows . '"' . $ro . '>' . e((string)$value) . '</textarea>';
            break;
        case 'html':
            echo '<label for="' . $id . '">' . e($label) . '</label><div class="rte" data-for="' . $id . '"></div><textarea class="rte-src" id="' . $id . '" name="' . e($name) . '" rows="12">' . e((string)$value) . '</textarea>';
            echo '<p class="hint">Tip: {arn}, {email}, {phone}, {address}, {griev_email} and other company settings can be typed in braces and are filled in automatically.</p>';
            break;
        case 'select':
            echo '<label for="' . $id . '">' . e($label) . '</label><select id="' . $id . '" name="' . e($name) . '">';
            foreach ((array)$opts as $k => $v) echo '<option value="' . e((string)$k) . '"' . ((string)$k === (string)$value ? ' selected' : '') . '>' . e((string)$v) . '</option>';
            echo '</select>';
            break;
        case 'image':
            echo '<label>' . e($label) . '</label>';
            if ($value) echo '<div class="thumb small"><img src="' . e((string)$value) . '" alt=""></div><label class="chk"><input type="checkbox" name="remove[' . e($key) . ']" value="1"> Remove this image</label>';
            echo '<input type="file" name="img_' . e($key) . '" accept="image/jpeg,image/png,image/webp">';
            break;
        case 'password':
            echo '<label for="' . $id . '">' . e($label) . '</label><input type="password" id="' . $id . '" name="' . e($name) . '" value="" autocomplete="new-password" placeholder="' . ($value ? 'Saved. Type a new one only to change it.' : 'Not set yet') . '">';
            break;
        case 'color':
            echo '<label for="' . $id . '">' . e($label) . '</label><input type="color" id="' . $id . '" name="' . e($name) . '" value="' . e((string)$value) . '">';
            break;
        default:
            $t = ['number' => 'number" step="any', 'date' => 'date', 'email' => 'email', 'url' => 'url'][$type] ?? 'text';
            echo '<label for="' . $id . '">' . e($label) . '</label><input type="' . $t . '" id="' . $id . '" name="' . e($name) . '" value="' . e((string)$value) . '"' . $ro . '>';
    }
    echo '</div>';
}

function admin_page(string $title, callable $body, bool $nav = true): void
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    $cur = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $col = schema('collections');
    $c = fn(string $k) => '/admin/c/' . $k;
    // The side menu, section by section
    $menu = [
        'Overview' => ['/admin' => 'Dashboard'],
        'Company and brand' => ['/admin/settings' => 'Company and settings', '/admin/images' => 'Logo and images', $c('people') => $col['people']['label']],
        'Website pages' => ['/admin/content' => 'Page text', $c('products') => $col['products']['label'], $c('faqs') => $col['faqs']['label'], $c('resources') => $col['resources']['label']],
        'SECGROWnomics' => [$c('articles') => 'Articles', $c('social_posts') => $col['social_posts']['label'], $c('tools') => $col['tools']['label']],
        'Compliance' => [$c('pages') => $col['pages']['label'], $c('sops') => $col['sops']['label'], '/admin/commission' => 'Commission files (AMC)'],
        'Enquiries, grievances and calls' => ['/admin/enquiries' => 'Enquiries', '/admin/grievances' => 'Grievance register', '/admin/slots' => 'Call slots'],
        'Access and records' => ['/admin/users' => 'Administrators and sign-in record', '/admin/backup' => 'Download backup'],
    ];
    $placed = array_merge(...array_values(array_map('array_keys', $menu)));
    foreach ($col as $k => $def) if (!in_array($c($k), $placed, true)) $menu['Other'][$c($k)] = $def['label'];
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title><?= e($title) ?> · Admin · <?= e(s('brand_name')) ?></title><link rel="icon" href="/assets/img/favicon.png"><link rel="stylesheet" href="/assets/css/admin.css?v=16"></head>
    <body class="<?= $nav ? 'has-nav' : 'bare' ?>">
    <?php if ($nav): ?>
    <aside class="side"><a class="brand" href="/admin"><img src="<?= e(image('logo_header', '/assets/img/logo-header-gold.png')) ?>" alt="<?= e(s('brand_name')) ?>"><span>Website admin</span></a>
      <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Show or hide the menu"><label for="nav-toggle" class="nav-btn"><span class="open">Menu</span><span class="close">Close menu</span></label>
      <nav aria-label="Admin menu"><?php $i = 0; foreach ($menu as $section => $items): $i++; ?>
        <div class="nav-sec"><p class="nav-head" id="nav-sec-<?= $i ?>"><?= e($section) ?></p>
          <ul aria-labelledby="nav-sec-<?= $i ?>"><?php foreach ($items as $href => $label): $on = $href === '/admin' ? $cur === '/admin' : ($cur === $href || str_starts_with($cur, $href . '/')); ?><li><a href="<?= $href ?>"<?= $on ? ' class="on" aria-current="page"' : '' ?>><?= e($label) ?></a></li><?php endforeach ?></ul></div>
      <?php endforeach ?></nav>
      <div class="me">Signed in as <?= e($_SESSION['admin_name'] ?? '') ?><br><a href="/" target="_blank">View website ↗</a> · <a href="/admin/logout">Sign out</a></div>
    </aside>
    <?php endif ?>
    <main class="main"><?php if (!$nav): ?><img class="login-logo" src="<?= e(image('logo_header', '/assets/img/logo-header-gold.png')) ?>" alt="<?= e(s('brand_name')) ?>"><?php endif ?>
      <h1><?= e($title) ?></h1>
      <?php if ($flash): ?><p class="<?= $flash[0] === 'err' ? 'err' : 'ok' ?>"><?= e($flash[1]) ?></p><?php endif ?>
      <?php $body(); ?>
    </main>
    <script src="/assets/js/admin.js?v=3"></script></body></html><?php
}
