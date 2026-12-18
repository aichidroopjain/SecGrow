<?php
/** Preferred day and time for a call: slot settings, open / blocked / booked status. All times are India time. */

function booking_on(): bool { return s('book_enabled') === '1'; }

/** Slot start times for one day, e.g. ['10:00', '11:00', ...] */
function slot_times(): array
{
    $len = max(15, (int)s('book_slot_minutes') ?: 60);
    $start = strtotime('2000-01-01 ' . (preg_match('/^\d{1,2}:\d{2}$/', s('book_start')) ? s('book_start') : '10:00'));
    $end = strtotime('2000-01-01 ' . (preg_match('/^\d{1,2}:\d{2}$/', s('book_end')) ? s('book_end') : '18:00'));
    $out = [];
    for ($t = $start; $t + $len * 60 <= $end && count($out) < 48; $t += $len * 60) $out[] = date('H:i', $t);
    return $out;
}

function slot_label(string $time): string
{
    $len = max(15, (int)s('book_slot_minutes') ?: 60);
    $t = strtotime('2000-01-01 ' . $time);
    return date('g:i A', $t) . ' to ' . date('g:i A', $t + $len * 60);
}

/**
 * Every slot for the coming days with its status: open, blocked, booked or past.
 * @return array<string, array<string, array{status:string, who:string}>>  [date => [time => info]]
 */
function slot_grid(?int $days = null): array
{
    $days = $days ?? max(1, min(120, (int)s('book_days_ahead') ?: 30));
    $work = array_map('strtolower', array_map('trim', explode(',', s('book_days'))));
    $closed = array_map('trim', explode(',', s('book_closed_times')));
    $cap = max(1, (int)s('book_capacity') ?: 1);
    $notice = time() + max(0, (float)s('book_notice_hours')) * 3600;
    $blocks = [];
    foreach (rows('SELECT day, time FROM slot_blocks WHERE day >= ?', [date('Y-m-d')]) as $b) $blocks[$b['day']][$b['time'] ?? '*'] = true;
    $booked = [];
    foreach (rows("SELECT pref_date, pref_time, name FROM enquiries WHERE pref_date >= ? AND pref_time != '' AND status != 'cancelled'", [date('Y-m-d')]) as $q) $booked[$q['pref_date']][$q['pref_time']][] = $q['name'];
    $grid = [];
    $times = slot_times();
    for ($i = 0; $i < $days; $i++) {
        $ts = strtotime("+$i day");
        $d = date('Y-m-d', $ts);
        $is_work = in_array(strtolower(date('D', $ts)), $work, true);
        foreach ($times as $t) {
            $who = $booked[$d][$t] ?? [];
            if (!$is_work || isset($blocks[$d]['*'])) $st = 'closed';
            elseif (strtotime("$d $t") < $notice) $st = 'past';
            elseif (count($who) >= $cap) $st = 'booked';
            elseif (isset($blocks[$d][$t]) || in_array($t, $closed, true)) $st = 'blocked';
            else $st = 'open';
            $grid[$d][$t] = ['status' => $st, 'who' => implode(', ', $who), 'manual' => isset($blocks[$d][$t])];
        }
    }
    return $grid;
}

/** Only what the public form needs: [date => [open times]] */
function open_slots(): array
{
    $out = [];
    foreach (slot_grid() as $d => $slots) {
        $open = array_keys(array_filter($slots, fn($x) => $x['status'] === 'open'));
        if ($open) $out[$d] = $open;
    }
    return $out;
}

/** Calendar invite (.ics) for a preferred slot */
function slot_ics(string $date, string $time, string $name): string
{
    $len = max(15, (int)s('book_slot_minutes') ?: 60);
    $start = new DateTime("$date $time", new DateTimeZone('Asia/Kolkata'));
    $end = (clone $start)->modify("+$len minutes");
    $utc = new DateTimeZone('UTC');
    $esc = fn($x) => addcslashes(str_replace(["\r", "\n"], [' ', ' '], $x), ',;\\');
    $uid = md5($date . $time . $name . s('site_url')) . '@' . (parse_url(s('site_url'), PHP_URL_HOST) ?: 'secgrow.com');
    return implode("\r\n", [
        'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//SECGROW Wealth//Website//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH',
        'BEGIN:VEVENT', 'UID:' . $uid, 'DTSTAMP:' . gmdate('Ymd\THis\Z'),
        'DTSTART:' . $start->setTimezone($utc)->format('Ymd\THis\Z'), 'DTEND:' . $end->setTimezone($utc)->format('Ymd\THis\Z'),
        'SUMMARY:' . $esc(tokens_plain(c('email.ics_title'), ['name' => $name, 'phone_company' => s('phone'), 'email_company' => s('email')])),
        'DESCRIPTION:' . $esc(tokens_plain(c('email.ics_note'), ['name' => $name, 'phone_company' => s('phone'), 'email_company' => s('email')])),
        'STATUS:TENTATIVE', 'END:VEVENT', 'END:VCALENDAR', '',
    ]);
}

/** Fill {name}, {date} and company settings into a plain-text template */
function tokens_plain(string $text, array $vars): string
{
    return preg_replace_callback('/\{([a-z_0-9]+)\}/', function ($m) use ($vars) {
        if (array_key_exists($m[1], $vars)) return (string)$vars[$m[1]];
        $d = defaults('settings');
        if ($m[1] === 'year') return date('Y');
        return array_key_exists($m[1], $d) && !str_starts_with($m[1], 'smtp_') ? s($m[1]) : $m[0];
    }, $text);
}
