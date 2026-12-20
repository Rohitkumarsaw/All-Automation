<?php
/**
 * Send email from hello@allautomation.in
 * Uses SMTP if configured in site_settings, otherwise falls back to PHP mail().
 */
function send_agency_email(string $toEmail, string $toName, string $subject, string $htmlBody): bool {
    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $fromEmail = function_exists('get_setting') ? get_setting('smtp_from_email', 'hello@allautomation.in') : 'hello@allautomation.in';
    $fromName  = function_exists('get_setting') ? get_setting('smtp_from_name', 'ALL AUTOMATION') : 'ALL AUTOMATION';
    $host      = function_exists('get_setting') ? get_setting('smtp_host', '') : '';
    $port      = (int)(function_exists('get_setting') ? get_setting('smtp_port', '465') : 465);
    $user      = function_exists('get_setting') ? get_setting('smtp_user', '') : '';
    $pass      = function_exists('get_setting') ? get_setting('smtp_pass', '') : '';

    // 1) Pure PHP SMTP if host + user + pass are configured
    if ($host !== '' && $user !== '' && $pass !== '') {
        $protocol = ($port === 465) ? 'ssl://' : '';
        $fp = @fsockopen($protocol . $host, $port, $errno, $errstr, 10);
        if ($fp) {
            $read = fn() => fgets($fp, 515);
            $send = function($cmd) use ($fp, $read) {
                fwrite($fp, $cmd . "\r\n");
                $resp = '';
                while (($line = $read()) !== false) {
                    $resp .= $line;
                    if (isset($line[3]) && $line[3] === ' ') break;
                }
                return $resp;
            };

            $read(); // greeting
            $send('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'allautomation.in'));
            if ($port === 587) {
                $send('STARTTLS');
                @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                $send('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'allautomation.in'));
            }
            $send('AUTH LOGIN');
            $send(base64_encode($user));
            $send(base64_encode($pass));
            $send("MAIL FROM:<{$fromEmail}>");
            $send("RCPT TO:<{$toEmail}>");
            $send('DATA');

            $headers  = "From: {$fromName} <{$fromEmail}>\r\n";
            $headers .= "Reply-To: {$fromEmail}\r\n";
            $headers .= "To: {$toName} <{$toEmail}>\r\n";
            $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

            $res = $send($headers . "\r\n" . $htmlBody . "\r\n.");
            $send('QUIT');
            fclose($fp);

            if (strpos($res, '250') === 0) {
                return true;
            }
        }
    }

    // 2) Fallback to native PHP mail() (works on most live cPanel/Hostinger servers)
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: {$fromName} <{$fromEmail}>\r\n";
    $headers .= "Reply-To: {$fromEmail}\r\n";

    return @mail($toEmail, $subject, $htmlBody, $headers);
}
