<?php
declare(strict_types=1);

// ── Session ───────────────────────────────────────────────────────────────────

function form_session_start(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

// ── CSRF (stateless HMAC — no session needed, works on all hosts) ─────────────

function _csrf_secret(): string
{
    // Derives a secret from constants available in config.php
    return hash('sha256', (defined('RECAPTCHA_SECRET_KEY') ? RECAPTCHA_SECRET_KEY : '') . __FILE__);
}

function csrf_token(): string
{
    $ts    = (string) time();
    $hmac  = hash_hmac('sha256', $ts, _csrf_secret());
    return $ts . ':' . $hmac;
}

function csrf_verify(string $token): bool
{
    $parts = explode(':', $token, 2);
    if (count($parts) !== 2) return false;
    [$ts, $hmac] = $parts;
    // Token must be a valid timestamp and no older than 4 hours
    if (!ctype_digit($ts) || abs(time() - (int)$ts) > 14400) return false;
    $expected = hash_hmac('sha256', $ts, _csrf_secret());
    return hash_equals($expected, $hmac);
}

// ── Rate limit (1 submission per 60 s per IP via temp file) ──────────────────

function rate_limit_check(): bool
{
    $ip   = preg_replace('/[^0-9a-f.:]/i', '', $_SERVER['REMOTE_ADDR'] ?? '');
    $file = sys_get_temp_dir() . '/rl_' . hash('sha256', $ip) . '.txt';
    $last = (int)(@file_get_contents($file) ?: 0);
    if (time() - $last < 60) return false;
    @file_put_contents($file, time());
    return true;
}

// ── reCAPTCHA v3 verify ───────────────────────────────────────────────────────

function recaptcha_verify(string $token, float $minScore = 0.5): bool
{
    if (!defined('RECAPTCHA_SECRET_KEY') || RECAPTCHA_SECRET_KEY === 'REPLACE_RECAPTCHA_SECRET_KEY') {
        return true; // skip verification if not configured
    }

    $ctx  = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query([
            'secret'   => RECAPTCHA_SECRET_KEY,
            'response' => $token,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]),
        'timeout' => 5,
    ]]);

    $raw = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $ctx);
    if (!$raw) return true; // fail open if Google unreachable

    $data = json_decode($raw, true);
    return ($data['success'] ?? false) && ($data['score'] ?? 0) >= $minScore;
}
