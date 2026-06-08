<?php
declare(strict_types=1);

class SmtpMailer
{
    /** @var resource|false */
    private $sock = false;

    public function __construct(
        private string $host,
        private int    $port,
        private string $user,
        private string $pass,
        private string $fromEmail,
        private string $fromName
    ) {}

    public function send(string $toEmail, string $subject, string $html): bool
    {
        try {
            $this->connect();
            $this->auth();
            $this->sendMessage($toEmail, $subject, $html);
            $this->cmd('QUIT');
            return true;
        } catch (\Throwable $e) {
            error_log('SmtpMailer error: ' . $e->getMessage());
            return false;
        } finally {
            if (is_resource($this->sock)) fclose($this->sock);
            $this->sock = false;
        }
    }

    private function connect(): void
    {
        $ctx = stream_context_create(['ssl' => [
            'verify_peer'       => true,
            'verify_peer_name'  => true,
            'allow_self_signed' => false,
        ]]);

        $prefix = ($this->port === 465) ? 'ssl' : 'tcp';
        $this->sock = stream_socket_client(
            "{$prefix}://{$this->host}:{$this->port}",
            $errno, $errstr, 15,
            STREAM_CLIENT_CONNECT, $ctx
        );

        if (!$this->sock) {
            throw new \RuntimeException("Cannot connect to SMTP: $errstr ($errno)");
        }
        stream_set_timeout($this->sock, 15);

        $this->read(); // 220 greeting

        $this->ehlo();

        if ($this->port === 587) {
            $r = $this->cmd('STARTTLS');
            if (!str_starts_with($r, '220')) {
                throw new \RuntimeException("STARTTLS failed: $r");
            }
            stream_socket_enable_crypto($this->sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $this->ehlo();
        }
    }

    private function ehlo(): void
    {
        $host = gethostname() ?: 'localhost';
        $r = $this->cmd("EHLO $host");
        if (!str_starts_with($r, '250')) {
            throw new \RuntimeException("EHLO failed: $r");
        }
    }

    private function auth(): void
    {
        $this->cmd('AUTH LOGIN');
        $this->cmd(base64_encode($this->user));
        $r = $this->cmd(base64_encode($this->pass));
        if (!str_starts_with($r, '235')) {
            throw new \RuntimeException("SMTP AUTH failed: $r");
        }
    }

    private function sendMessage(string $toEmail, string $subject, string $html): void
    {
        $r = $this->cmd("MAIL FROM:<{$this->fromEmail}>");
        if (!str_starts_with($r, '250')) throw new \RuntimeException("MAIL FROM failed: $r");

        $r = $this->cmd("RCPT TO:<{$toEmail}>");
        if (!str_starts_with($r, '250') && !str_starts_with($r, '251')) {
            throw new \RuntimeException("RCPT TO failed: $r");
        }

        $this->cmd('DATA');

        $boundary = bin2hex(random_bytes(12));
        $text     = strip_tags(preg_replace('/<br\s*\/?>/i', "\n", $html) ?? $html);

        $headers = implode("\r\n", [
            'From: ' . $this->encodeHeader($this->fromName) . " <{$this->fromEmail}>",
            "To: <{$toEmail}>",
            'Subject: ' . $this->encodeHeader($subject),
            'MIME-Version: 1.0',
            "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
            'X-Mailer: PHP/' . PHP_VERSION,
            'Date: ' . date('r'),
        ]);

        $body = implode("\r\n", [
            "--{$boundary}",
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            chunk_split(base64_encode($text)),
            "--{$boundary}",
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            chunk_split(base64_encode($html)),
            "--{$boundary}--",
        ]);

        fwrite($this->sock, $headers . "\r\n\r\n" . $body . "\r\n.\r\n");
        $r = $this->read();
        if (!str_starts_with($r, '250')) {
            throw new \RuntimeException("DATA failed: $r");
        }
    }

    private function cmd(string $c): string
    {
        fwrite($this->sock, $c . "\r\n");
        return $this->read();
    }

    private function read(): string
    {
        $out = '';
        while ($line = fgets($this->sock, 512)) {
            $out .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') break;
            if (strlen($line) < 4) break;
        }
        return $out;
    }

    private function encodeHeader(string $s): string
    {
        return '=?UTF-8?B?' . base64_encode($s) . '?=';
    }
}
