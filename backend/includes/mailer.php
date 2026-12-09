<?php
/**
 * Minimal SMTP client (no Composer needed).
 * Supports: TLS (STARTTLS, port 587), SSL (port 465), none (port 25), AUTH LOGIN.
 */
class SmtpMailer {
    private $sock;
    private array $log = [];

    public function __construct(
        private string $host,
        private int $port,
        private string $secure,   // tls | ssl | none
        private string $user,
        private string $pass,
        private int $timeout = 15
    ) {}

    public function getLog(): string { return implode("\n", $this->log); }

    private function read(): string {
        $data = '';
        while (($line = fgets($this->sock, 515)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') break;
        }
        $this->log[] = 'S: ' . trim($data);
        return $data;
    }

    private function cmd(string $c, array $expect, bool $hide = false): string {
        fwrite($this->sock, $c . "\r\n");
        $this->log[] = 'C: ' . ($hide ? '********' : $c);
        $r = $this->read();
        if (!in_array((int)substr($r, 0, 3), $expect, true)) {
            throw new RuntimeException('SMTP error after "' . ($hide ? 'AUTH' : $c) . '": ' . trim($r));
        }
        return $r;
    }

    /**
     * @param array $to list of email addresses
     */
    public function send(string $fromEmail, string $fromName, array $to, string $subject, string $html, string $replyTo = ''): void {
        $remote = ($this->secure === 'ssl' ? 'ssl://' : 'tcp://') . $this->host . ':' . $this->port;
        $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
        $this->sock = @stream_socket_client($remote, $errno, $errstr, $this->timeout, STREAM_CLIENT_CONNECT, $ctx);
        if (!$this->sock) throw new RuntimeException("Could not connect to SMTP server {$this->host}:{$this->port} ($errstr)");
        stream_set_timeout($this->sock, $this->timeout);

        try {
            $r = $this->read();
            if ((int)substr($r, 0, 3) !== 220) throw new RuntimeException('SMTP greeting failed: ' . trim($r));
            $ehlo = gethostname() ?: 'localhost';
            $this->cmd("EHLO $ehlo", [250]);
            if ($this->secure === 'tls') {
                $this->cmd('STARTTLS', [220]);
                if (!stream_socket_enable_crypto($this->sock, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                    throw new RuntimeException('Could not start TLS encryption');
                }
                $this->cmd("EHLO $ehlo", [250]);
            }
            if ($this->user !== '') {
                $this->cmd('AUTH LOGIN', [334]);
                $this->cmd(base64_encode($this->user), [334], true);
                $this->cmd(base64_encode($this->pass), [235], true);
            }
            $this->cmd('MAIL FROM:<' . $fromEmail . '>', [250]);
            foreach ($to as $addr) $this->cmd('RCPT TO:<' . $addr . '>', [250, 251]);
            $this->cmd('DATA', [354]);

            $enc = fn($s) => '=?UTF-8?B?' . base64_encode($s) . '?=';
            $headers = [
                'Date: ' . date('r'),
                'From: ' . $enc($fromName) . ' <' . $fromEmail . '>',
                'To: ' . implode(', ', $to),
                'Subject: ' . $enc($subject),
                'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . (explode('@', $fromEmail)[1] ?? 'localhost') . '>',
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            if ($replyTo) $headers[] = 'Reply-To: ' . $replyTo;
            $body = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($html));
            fwrite($this->sock, $body . "\r\n.\r\n");
            $r = $this->read();
            if ((int)substr($r, 0, 3) !== 250) throw new RuntimeException('Message rejected: ' . trim($r));
            $this->cmd('QUIT', [221]);
        } finally {
            if (is_resource($this->sock)) fclose($this->sock);
        }
    }
}

/** Build a mailer from admin SMTP settings. */
function make_mailer(): SmtpMailer {
    return new SmtpMailer(
        setting('smtp_host'),
        (int)setting('smtp_port', '587'),
        setting('smtp_secure', 'tls'),
        setting('smtp_user'),
        setting('smtp_pass')
    );
}

function mail_from(): array {
    $from = setting('smtp_from_email') ?: setting('smtp_user');
    return [$from, setting('smtp_from_name', 'Website')];
}

function smtp_configured(): bool {
    return setting('smtp_host') !== ''
        && (setting('smtp_from_email') !== '' || setting('smtp_user') !== '')
        && (setting('smtp_user') === '' || setting('smtp_pass') !== ''); // username needs a password
}

/** Branded HTML email wrapper. */
function email_template(string $title, string $inner): string {
    $site = htmlspecialchars(setting('site_name', 'NEPL'));
    return '<!doctype html><html><body style="margin:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#071830">'
        . '<table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0"><tr><td align="center">'
        . '<table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:14px;overflow:hidden;max-width:600px">'
        . '<tr><td style="background:#071830;padding:22px 28px;color:#fff;font-size:18px;font-weight:bold">' . $site
        . '<div style="font-size:12px;color:#38bdf8;font-weight:normal;margin-top:4px;letter-spacing:1px">' . htmlspecialchars($title) . '</div></td></tr>'
        . '<tr><td style="padding:26px 28px;font-size:14px;line-height:1.6;color:#475569">' . $inner . '</td></tr>'
        . '<tr><td style="background:#f8fafc;padding:14px 28px;font-size:12px;color:#94a3b8">' . htmlspecialchars(setting('contact_address')) . '</td></tr>'
        . '</table></td></tr></table></body></html>';
}
