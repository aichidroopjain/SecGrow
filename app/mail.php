<?php
/**
 * Email sending. If "Send through Google Workspace / SMTP" is on in admin, mail goes through that mailbox
 * (smtp.gmail.com with an app password). Otherwise PHP mail() is used.
 */

function send_mail(string $to, string $subject, string $text, ?string $ics = null, ?string $reply_to = null): bool
{
    $smtp = s('smtp_enabled') === '1' && s('smtp_user') !== '' && s('smtp_pass') !== '';
    $from = $smtp ? (s('smtp_from') ?: s('smtp_user')) : s('form_from');
    $from_name = s('smtp_from_name') ?: s('brand_name');
    $enc = fn($x) => '=?UTF-8?B?' . base64_encode($x) . '?=';
    $b1 = 'mix_' . bin2hex(random_bytes(8));
    $b2 = 'alt_' . bin2hex(random_bytes(8));
    $html = mail_html($text);
    $headers = [
        'From: ' . $enc($from_name) . " <$from>",
        'MIME-Version: 1.0',
        'Date: ' . date('r'),
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . (substr(strrchr($from, '@'), 1) ?: 'localhost') . '>',
    ];
    if ($reply_to && filter_var($reply_to, FILTER_VALIDATE_EMAIL)) $headers[] = "Reply-To: $reply_to";
    $headers[] = "Content-Type: multipart/mixed; boundary=\"$b1\"";
    $body = "--$b1\r\nContent-Type: multipart/alternative; boundary=\"$b2\"\r\n\r\n"
        . "--$b2\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($text))
        . "--$b2\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html))
        . "--$b2--\r\n";
    if ($ics) {
        $body .= "--$b1\r\nContent-Type: text/calendar; charset=UTF-8; method=PUBLISH; name=\"invite.ics\"\r\nContent-Disposition: attachment; filename=\"invite.ics\"\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($ics));
    }
    $body .= "--$b1--\r\n";

    try {
        if ($smtp) {
            smtp_send($from, $to, array_merge(["To: <$to>", 'Subject: ' . $enc($subject)], $headers), $body);
        } elseif (!@mail($to, $enc($subject), $body, implode("\r\n", $headers))) {
            throw new RuntimeException('The server\'s mail() function refused the message.');
        }
        kv_set('mail_last_error', '');
        return true;
    } catch (Throwable $e) {
        kv_set('mail_last_error', date('j M Y, g:i A') . ': ' . $e->getMessage());
        return false;
    }
}

/** Simple branded HTML version of a plain-text email */
function mail_html(string $text): string
{
    $safe = nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8'));
    $teal = htmlspecialchars(s('color_teal'));
    $gold = htmlspecialchars(s('color_gold'));
    $foot = htmlspecialchars(s('company_name') . ' | ' . s('reg_line_1') . ' | ' . s('reg_line_2'));
    return "<!doctype html><html><body style=\"margin:0;background:#FEFDF9;font-family:Arial,Helvetica,sans-serif;color:#1F2A27\">"
        . "<div style=\"max-width:600px;margin:0 auto;background:#ffffff\"><div style=\"background:$teal;color:$gold;padding:18px 24px;font-size:20px;letter-spacing:1px\">" . htmlspecialchars(s('brand_name')) . "</div>"
        . "<div style=\"padding:24px;font-size:15px;line-height:1.6\">$safe</div>"
        . (str_contains($text, s('reg_line_1')) ? "<div style=\"border-top:3px solid $gold\"></div>" : "<div style=\"border-top:3px solid $gold;padding:14px 24px;font-size:11px;line-height:1.5;color:#55625F\">$foot<br>" . htmlspecialchars(lines(s('risk_lines'))[0] ?? '') . "</div>")
        . "</div></body></html>";
}

/** Minimal SMTP client: SSL (port 465), STARTTLS (port 587) or no encryption, with AUTH LOGIN. */
function smtp_send(string $from, string $to, array $headers, string $body): void
{
    $host = s('smtp_host') ?: 'smtp.gmail.com';
    $port = (int)s('smtp_port') ?: 465;
    $mode = s('smtp_secure') ?: 'ssl';
    $fp = @stream_socket_client(($mode === 'ssl' ? 'ssl://' : 'tcp://') . "$host:$port", $errno, $errstr, 15);
    if (!$fp) throw new RuntimeException("Could not connect to $host:$port ($errstr). Check the host and port, and that your web host allows outgoing email connections.");
    stream_set_timeout($fp, 20);
    $read = function () use ($fp) {
        $data = '';
        while (($line = fgets($fp, 600)) !== false) { $data .= $line; if (strlen($line) < 4 || $line[3] === ' ') break; }
        return $data;
    };
    $cmd = function (string $c, array $ok, string $what) use ($fp, $read) {
        if ($c !== '') fwrite($fp, $c . "\r\n");
        $r = $read();
        if (!in_array((int)substr($r, 0, 3), $ok, true)) throw new RuntimeException("$what failed. The mail server said: " . trim($r ?: 'no answer'));
        return $r;
    };
    try {
        $me = parse_url(s('site_url'), PHP_URL_HOST) ?: 'localhost';
        $cmd('', [220], 'Connecting');
        $cmd("EHLO $me", [250], 'Greeting');
        if ($mode === 'tls') {
            $cmd('STARTTLS', [220], 'Starting encryption');
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('Could not start encryption (STARTTLS).');
            $cmd("EHLO $me", [250], 'Greeting');
        }
        $cmd('AUTH LOGIN', [334], 'Sign-in');
        $cmd(base64_encode(s('smtp_user')), [334], 'Sign-in (user name)');
        $cmd(base64_encode(str_replace(' ', '', s('smtp_pass'))), [235], 'Sign-in (check the email address and the 16-letter app password)');
        $cmd("MAIL FROM:<$from>", [250], 'Sender address');
        $cmd("RCPT TO:<$to>", [250, 251], 'Recipient address');
        $cmd('DATA', [354], 'Sending');
        $msg = implode("\r\n", $headers) . "\r\n\r\n" . $body;
        $msg = preg_replace('/^\./m', '..', str_replace(["\r\n", "\r", "\n"], ["\n", "\n", "\r\n"], $msg));
        fwrite($fp, $msg . "\r\n.\r\n");
        $cmd('', [250], 'Sending the message');
        fwrite($fp, "QUIT\r\n");
    } finally {
        fclose($fp);
    }
}
