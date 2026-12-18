<?php
/** Enquiry form: validates, stores in the database, emails the company and sends the client a confirmation with a calendar entry. */
$errors = [];
$old = [];
$sent = false;
$open = booking_on() ? open_slots() : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = [
        'name' => trim((string)($_POST['name'] ?? '')),
        'topic' => trim((string)($_POST['topic'] ?? '')),
        'email' => trim((string)($_POST['email'] ?? '')),
        'phone_raw' => trim((string)($_POST['phone'] ?? '')),
        'isd' => (string)($_POST['isd'] ?? 'India:91'),
        'message' => trim((string)($_POST['message'] ?? '')),
        'pref' => (string)($_POST['pref'] ?? ''),
        'pref_date' => trim((string)($_POST['pref_date'] ?? '')),
        'pref_time' => trim((string)($_POST['pref_time'] ?? '')),
    ];
    $bot = trim((string)($_POST['website'] ?? '')) !== '' || (time() - (int)($_POST['ts'] ?? 0)) < 3;

    if ($old['name'] === '' || mb_strlen($old['name']) > 100) $errors[] = 'Please enter your name.';
    if (!in_array($old['topic'], lines(c('connect.topics')), true)) $errors[] = 'Please choose what your enquiry is about.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 120) $errors[] = 'Please enter a valid email address.';
    $isd = '';
    foreach (isd_codes() as [$cn, $cc]) if ($old['isd'] === $cn . ':' . $cc) $isd = $cc;
    $digits = ltrim(preg_replace('/\D+/', '', $old['phone_raw']), '0');
    if ($isd === '') $errors[] = 'Please choose your country code.';
    if (!preg_match('/^[0-9 ()+.-]{4,20}$/', $old['phone_raw']) || strlen($digits) < 4 || strlen($digits) > 14) $errors[] = 'Please enter a valid mobile number.';
    $old['phone'] = '+' . $isd . ' ' . $digits;
    if (empty($_POST['consent'])) $errors[] = 'Please tick the consent box so that we can respond.';
    if (mb_strlen($old['message']) > 2000) $errors[] = 'Please keep your message under 2,000 characters.';
    if (preg_match('/\b[A-Z]{5}[0-9]{4}[A-Z]\b/i', $old['message']) || preg_match('/\b\d{4}\s?\d{4}\s?\d{4}\b/', $old['message'])) {
        $errors[] = 'Your message seems to include a PAN or Aadhaar number. Please remove it; we will ask for documents securely if needed.';
    }

    $date = $time = '';
    if (booking_on() && $old['pref'] !== 'none') {
        if ($old['pref_date'] === '' || $old['pref_time'] === '') {
            $errors[] = 'Please pick a day and a time slot, or choose "' . c('connect.slot_none') . '".';
        } elseif (!in_array($old['pref_time'], $open[$old['pref_date']] ?? [], true)) {
            $errors[] = 'Sorry, that time slot has just been taken or is no longer open. Please pick another.';
            $old['pref_time'] = '';
        } else {
            [$date, $time] = [$old['pref_date'], $old['pref_time']];
        }
    }

    // simple rate limit: 5 enquiries per IP per hour
    $ip = client_ip();
    $recent = (int)(row("SELECT COUNT(*) n FROM enquiries WHERE ip = ? AND created > ?", [$ip, date('Y-m-d H:i:s', time() - 3600)])['n'] ?? 0);
    if ($recent >= 5) $errors[] = 'We have received several enquiries from you recently. Please email us directly instead.';

    if (!$errors) {
        if (!$bot) {
            $marketing = empty($_POST['marketing']) ? 0 : 1;
            db()->prepare('INSERT INTO enquiries (created, name, topic, method, contact, email, phone, pref_date, pref_time, message, consent, marketing, ip) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([date('Y-m-d H:i:s'), $old['name'], $old['topic'], '', $old['phone'], $old['email'], $old['phone'], $date, $time, $old['message'], 1, $marketing, $ip]);
            $vars = [
                'name' => $old['name'], 'topic' => $old['topic'], 'email' => $old['email'], 'phone' => $old['phone'], 'message' => $old['message'] !== '' ? $old['message'] : '(none)',
                'date' => $date ? date('j F Y', strtotime($date)) : '', 'day' => $date ? date('l', strtotime($date)) : '', 'time' => $time ? slot_label($time) : '',
                'slot' => $date ? date('l, j F Y', strtotime($date)) . ', ' . slot_label($time) . ' (India time)' : 'No preferred day or time',
                'marketing' => $marketing ? 'Yes' : 'No', 'phone_company' => s('phone'), 'email_company' => s('email'),
            ];
            $ics = $date ? slot_ics($date, $time, $old['name']) : null;
            send_mail(s('form_to'), tokens_plain(c('email.company_subject'), $vars), tokens_plain(c('email.company_body'), $vars), $ics, $old['email']);
            if (s('send_autoreply') === '1') {
                send_mail($old['email'], tokens_plain(c('email.client_subject'), $vars), tokens_plain(c($date ? 'email.client_body' : 'email.client_body_nopref'), $vars), $ics, s('email'));
            }
        }
        $sent = true;
        $booked = $date ? date('l, j F Y', strtotime($date)) . ', ' . slot_label($time) : '';
        $old = [];
    }
}

page('connect_view', ['title' => c('seo.connect.title'), 'desc' => c('seo.connect.desc'), 'errors' => $errors, 'old' => $old, 'sent' => $sent, 'open' => $open, 'booked' => $booked ?? '']);
