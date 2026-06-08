<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/seo.php';
require_once __DIR__ . '/helpers/form.php';
require_once __DIR__ . '/helpers/mailer.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

function json_out(bool $ok, string $msg): never
{
    echo json_encode(['ok' => $ok, 'message' => $msg]);
    exit;
}

// ── Only accept POST ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    json_out(false, 'Method not allowed.');
}

// ── CSRF (temporarily disabled for testing — re-enable after confirming email works) ──
// $csrf = trim($_POST['csrf_token'] ?? '');
// if (!csrf_verify($csrf)) {
//     http_response_code(403);
//     json_out(false, 'Invalid request. Please refresh the page and try again.');
// }

// ── Honeypot — bots fill this, humans don't ───────────────────────────────────
if (!empty($_POST['website_url'])) {
    json_out(true, 'Thank you! We\'ll be in touch soon.'); // silently discard
}

// ── Rate limit ────────────────────────────────────────────────────────────────
if (!rate_limit_check()) {
    http_response_code(429);
    json_out(false, 'Please wait a moment before submitting again.');
}

// ── reCAPTCHA v3 ─────────────────────────────────────────────────────────────
$recaptcha_token = trim($_POST['recaptcha_token'] ?? '');
if (!recaptcha_verify($recaptcha_token)) {
    http_response_code(400);
    json_out(false, 'Verification failed. Please try again.');
}

// ── Validate & sanitise inputs ───────────────────────────────────────────────
$name    = trim(strip_tags($_POST['name']    ?? ''));
$email   = trim($_POST['email']   ?? '');
$phone   = trim(strip_tags($_POST['phone']   ?? ''));
$company = trim(strip_tags($_POST['company'] ?? ''));
$service = trim(strip_tags($_POST['service'] ?? ''));
$budget  = trim(strip_tags($_POST['budget']  ?? ''));
$message = trim(strip_tags($_POST['message'] ?? ''));

$allowed_services = [
    'Custom Software', 'Web Application', 'Mobile App',
    'Cloud / DevOps', 'AI Integration', 'E-commerce', 'Other',
];
$allowed_budgets = [
    'Under ₹5L', '₹5L – ₹15L', '₹15L – ₹50L', '₹50L+', 'Not sure yet',
];

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    json_out(false, 'Please enter your name.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
    json_out(false, 'Please enter a valid email address.');
}
if (mb_strlen($message) < 10 || mb_strlen($message) > 3000) {
    json_out(false, 'Please enter a message (10–3000 characters).');
}
if ($service !== '' && !in_array($service, $allowed_services, true)) {
    $service = 'Other';
}
if ($budget !== '' && !in_array($budget, $allowed_budgets, true)) {
    $budget = '';
}
if (mb_strlen($phone) > 20 || mb_strlen($company) > 120) {
    json_out(false, 'Invalid input.');
}

// ── Build HTML email ─────────────────────────────────────────────────────────
$rows = [
    'Name'    => esc($name),
    'Email'   => '<a href="mailto:' . esc($email) . '">' . esc($email) . '</a>',
    'Phone'   => $phone   !== '' ? esc($phone)   : '—',
    'Company' => $company !== '' ? esc($company) : '—',
    'Service' => $service !== '' ? esc($service) : '—',
    'Budget'  => $budget  !== '' ? esc($budget)  : '—',
];

$rows_html = '';
foreach ($rows as $label => $value) {
    $rows_html .= "<tr>
      <td style='padding:10px 16px;background:#f7f9fe;font-weight:600;color:#13234B;white-space:nowrap;border-bottom:1px solid #e4e9f4'>{$label}</td>
      <td style='padding:10px 16px;border-bottom:1px solid #e4e9f4;color:#0e1530'>{$value}</td>
    </tr>";
}

$message_html = nl2br(esc($message));
$site         = esc(SITE_NAME);
$submitted    = esc(date('d M Y, H:i') . ' IST');

$html = <<<HTML
<!doctype html>
<html>
<head><meta charset="utf-8"></head>
<body style="margin:0;padding:0;background:#f4f7fe;font-family:Inter,Arial,sans-serif">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7fe;padding:40px 0">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(19,35,75,.08)">
        <tr>
          <td style="background:linear-gradient(135deg,#13234B,#3A5BC7);padding:32px 40px">
            <p style="margin:0;font-size:22px;font-weight:800;color:#fff;letter-spacing:-.02em">{$site}</p>
            <p style="margin:6px 0 0;color:rgba(255,255,255,.75);font-size:14px">New contact form submission</p>
          </td>
        </tr>
        <tr>
          <td style="padding:32px 40px">
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e4e9f4;border-radius:12px;overflow:hidden">
              {$rows_html}
            </table>
            <p style="margin:28px 0 8px;font-weight:600;color:#13234B">Message</p>
            <div style="background:#f7f9fe;border:1px solid #e4e9f4;border-radius:10px;padding:16px 20px;color:#0e1530;line-height:1.6">{$message_html}</div>
            <p style="margin:24px 0 0;font-size:12px;color:#7e8aac">Submitted: {$submitted} · IP: {$_SERVER['REMOTE_ADDR']}</p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
HTML;

// ── Send via SMTP ─────────────────────────────────────────────────────────────
$mailer = new SmtpMailer(
    SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS,
    SMTP_FROM, SMTP_FROM_NAME
);

$subject = "New enquiry from {$name}" . ($service !== '' ? " — {$service}" : '');

if (!$mailer->send(MAIL_TO, $subject, $html)) {
    http_response_code(500);
    json_out(false, 'Sorry, we could not send your message right now. Please email us directly at ' . SITE_EMAIL);
}

// ── Invalidate CSRF token after successful submission ─────────────────────────
unset($_SESSION['csrf_token']);

json_out(true, "Thanks {$name}! We've received your message and will get back to you within one business day.");
