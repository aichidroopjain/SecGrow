<?php
/**
 * Online grievance (complaint) form on the Grievance Redressal page.
 * Each grievance gets a reference number, is kept in the grievance register (admin) and is confirmed to the client by email.
 */
const GRIEVANCE_STATUSES = ['Received', 'In progress', 'Waiting for client', 'Resolved', 'Closed'];
const GRIEVANCE_OPEN = ['Received', 'In progress', 'Waiting for client'];

/** Words that fill the {…} places in grievance emails */
function grievance_vars(array $g, array $extra = []): array
{
    return $extra + [
        'ref' => $g['ref'], 'name' => $g['name'], 'email' => $g['email'], 'phone' => $g['phone'], 'folio' => $g['folio'] !== '' ? $g['folio'] : '(not given)',
        'category' => $g['category'], 'details' => $g['details'], 'status' => $g['status'],
        'received' => date('j F Y, g:i A', strtotime($g['created'])), 'due' => date('j F Y', strtotime($g['due'])),
        'page' => rtrim(s('site_url'), '/') . '/grievance-redressal',
    ];
}

/** Handles the form. Returns what the page needs to show: errors, earlier answers, and the reference number once saved. */
function grievance_submit(): array
{
    $out = ['errors' => [], 'old' => [], 'ref' => ''];
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return $out;
    csrf_check();
    $old = [
        'name' => trim((string)($_POST['name'] ?? '')), 'email' => trim((string)($_POST['email'] ?? '')),
        'phone_raw' => trim((string)($_POST['phone'] ?? '')), 'isd' => (string)($_POST['isd'] ?? 'India:91'),
        'folio' => trim((string)($_POST['folio'] ?? '')), 'category' => trim((string)($_POST['category'] ?? '')),
        'details' => trim((string)($_POST['details'] ?? '')),
    ];
    $e = [];
    $bot = trim((string)($_POST['website'] ?? '')) !== '' || (time() - (int)($_POST['ts'] ?? 0)) < 3;
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) $e[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 120) $e[] = 'Please enter a valid email address, so that we can send you the reference number.';
    $isd = '';
    foreach (isd_codes() as [$cn, $cc]) if ($old['isd'] === $cn . ':' . $cc) $isd = $cc;
    $digits = ltrim(preg_replace('/\D+/', '', $old['phone_raw']), '0');
    if ($isd === '') $e[] = 'Please choose your country code.';
    if (!preg_match('/^[0-9 ()+.-]{4,20}$/', $old['phone_raw']) || strlen($digits) < 4 || strlen($digits) > 14) $e[] = 'Please enter a valid mobile number.';
    if (mb_strlen($old['folio']) > 60) $e[] = 'Please keep the folio or account number under 60 characters.';
    if (!in_array($old['category'], lines(c('grievance.categories')), true)) $e[] = 'Please choose what your grievance is about.';
    if (mb_strlen($old['details']) < 20) $e[] = 'Please describe what happened in a few sentences (at least 20 characters).';
    if (mb_strlen($old['details']) > 3000) $e[] = 'Please keep the description under 3,000 characters.';
    if (preg_match('/\b[A-Z]{5}[0-9]{4}[A-Z]\b/i', $old['details'] . ' ' . $old['folio']) || preg_match('/\b\d{4}\s?\d{4}\s?\d{4}\b/', $old['details']))
        $e[] = 'Your message seems to include a PAN or Aadhaar number. Please remove it; we will ask for documents securely if needed.';
    if (empty($_POST['consent'])) $e[] = 'Please tick the consent box so that we can look into your grievance.';
    $ip = client_ip();
    if ((int)row('SELECT COUNT(*) n FROM grievances WHERE ip = ? AND created > ?', [$ip, date('Y-m-d H:i:s', time() - 3600)])['n'] >= 3)
        $e[] = 'We have received several grievances from you in the last hour. Please email ' . s('griev_email') . ' instead.';
    if ($e) return ['errors' => $e, 'old' => $old, 'ref' => ''];
    if ($bot) return ['errors' => [], 'old' => [], 'ref' => 'GR-' . date('Y') . '-0000', 'mailed' => true];

    $now = date('Y-m-d H:i:s');
    $due = date('Y-m-d', strtotime('+' . max(1, (int)s('griev_resolve_days') ?: 21) . ' day'));
    $pdo = db();
    $pdo->prepare('INSERT INTO grievances (ref, created, updated, name, email, phone, folio, category, details, status, due, ip) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute(['', $now, $now, $old['name'], $old['email'], '+' . $isd . ' ' . $digits, $old['folio'], $old['category'], $old['details'], 'Received', $due, $ip]);
    $id = (int)$pdo->lastInsertId(is_pg() ? 'grievances_id_seq' : null);
    $ref = 'GR-' . date('Y') . '-' . str_pad((string)$id, 4, '0', STR_PAD_LEFT);
    $pdo->prepare('UPDATE grievances SET ref = ? WHERE id = ?')->execute([$ref, $id]);
    $g = row('SELECT * FROM grievances WHERE id = ?', [$id]);
    $vars = grievance_vars($g);
    send_mail(s('griev_email'), tokens_plain(c('email.griev_company_subject'), $vars), tokens_plain(c('email.griev_company_body'), $vars), null, $g['email']);
    $ok = send_mail($g['email'], tokens_plain(c('email.griev_client_subject'), $vars), tokens_plain(c('email.griev_client_body'), $vars), null, s('griev_email'));
    grievance_note($id, 'Website', 'Received', 'Grievance received through the website form.' . ($ok ? ' Acknowledgement emailed to the client.' : ' The acknowledgement email could not be sent; please contact the client.'), $ok);
    return ['errors' => [], 'old' => [], 'ref' => $ref, 'mailed' => $ok];
}

/** One line in a grievance's history */
function grievance_note(int $id, string $by, string $status, string $note, bool $emailed): void
{
    db()->prepare('INSERT INTO grievance_notes (grievance_id, at, by_name, status, note, emailed) VALUES (?,?,?,?,?,?)')->execute([$id, date('Y-m-d H:i:s'), $by, $status, $note, $emailed ? 1 : 0]);
}

/** "5 days left", "Due today", "3 days overdue" */
function grievance_due_label(array $g): array
{
    if (!in_array($g['status'], GRIEVANCE_OPEN, true)) return ['', false];
    $d = (int)round((strtotime($g['due']) - strtotime(date('Y-m-d'))) / 86400);
    if ($d < 0) return [abs($d) . (abs($d) === 1 ? ' day' : ' days') . ' overdue', true];
    return [$d === 0 ? 'Due today' : $d . ($d === 1 ? ' day left' : ' days left'), false];
}
