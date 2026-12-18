<?php
/**
 * Visitor count and the admin sign-in record.
 * Visitors: each person is counted once a day. No cookie is set and no address is kept: only a one-way code made from
 * the address, the browser name, the date and a secret, which cannot be turned back into a person and is deleted the next day.
 */
function visit_hit(): void
{
    $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '' || preg_match('/bot|crawl|spider|slurp|preview|monitor|headless|curl|wget|python|scrapy|lighthouse|vercel/i', $ua)) return;
    $salt = kv_all()['visit_salt'] ?? '';
    if ($salt === '') { $salt = bin2hex(random_bytes(16)); kv_set('visit_salt', $salt); }
    $day = date('Y-m-d');
    $key = hash('sha256', $day . '|' . client_ip() . '|' . $ua . '|' . $salt);
    db()->prepare('DELETE FROM visit_seen WHERE day < ?')->execute([$day]);
    $st = db()->prepare('INSERT INTO visit_seen (k, day) VALUES (?, ?) ON CONFLICT(k) DO NOTHING');
    $st->execute([$key, $day]);
    if ($st->rowCount() === 1)
        db()->prepare('INSERT INTO visits (day, n) VALUES (?, 1) ON CONFLICT(day) DO UPDATE SET n = visits.n + 1')->execute([$day]);
}

/** @return array{total:int, today:int, week:int, month:int} */
function visit_totals(): array
{
    $sum = fn(string $from) => (int)row('SELECT COALESCE(SUM(n), 0) s FROM visits WHERE day >= ?', [$from])['s'];
    return ['total' => $sum('0000-00-00'), 'today' => $sum(date('Y-m-d')), 'week' => $sum(date('Y-m-d', strtotime('-6 day'))), 'month' => $sum(date('Y-m-d', strtotime('-29 day')))];
}

function visit_total(): int
{
    static $n = null;
    return $n ??= (int)row('SELECT COALESCE(SUM(n), 0) s FROM visits')['s'];
}

/** Indian digit grouping: 12,34,567 */
function fmt_in(int $n): string
{
    $s = (string)$n;
    if (strlen($s) <= 3) return $s;
    return preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($s, 0, -3)) . ',' . substr($s, -3);
}

/** One line in the admin sign-in record */
function login_log(string $email, string $name, string $result): void
{
    db()->prepare('INSERT INTO admin_logins (at, email, name, result, ip, agent) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([date('Y-m-d H:i:s'), mb_substr($email, 0, 190), mb_substr($name, 0, 120), $result, client_ip(), mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250)]);
}

/** "Chrome on Windows" from a browser's user-agent text */
function agent_label(string $ua): string
{
    $b = match (true) {
        (bool)preg_match('/Edg\//', $ua) => 'Edge', (bool)preg_match('/OPR\/|Opera/', $ua) => 'Opera', (bool)preg_match('/SamsungBrowser/', $ua) => 'Samsung Internet',
        (bool)preg_match('/Firefox\//', $ua) => 'Firefox', (bool)preg_match('/Chrome\/|CriOS/', $ua) => 'Chrome', (bool)preg_match('/Safari\//', $ua) => 'Safari', default => 'Other browser' };
    $o = match (true) {
        (bool)preg_match('/Android/', $ua) => 'Android', (bool)preg_match('/iPhone|iPad|iPod/', $ua) => 'iPhone or iPad', (bool)preg_match('/Windows/', $ua) => 'Windows',
        (bool)preg_match('/Mac OS X|Macintosh/', $ua) => 'Mac', (bool)preg_match('/Linux/', $ua) => 'Linux', default => 'other device' };
    return $ua === '' ? '' : "$b on $o";
}
