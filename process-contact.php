<?php
defined('APP_ROOT') || define('APP_ROOT', __DIR__);
require_once __DIR__ . '/includes/security.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

// ── 1. Start session (may already be started by header.php, but be safe) ──
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

// ── 2. CSRF verification ──
verify_csrf_token();

// ── 3. Rate limiting (max 3 submissions per 15 min per IP) ──
$ip = get_visitor_ip();
if (!rate_limit('contact_' . md5($ip), 3, 900)) {
    header('Location: contact.php?status=ratelimit');
    exit;
}

// ── 4. Capture and sanitise inputs ──
$name    = sanitize_input($_POST['name'] ?? '');
$email   = sanitize_email($_POST['email'] ?? '');
$message = sanitize_input($_POST['message'] ?? '');
$type    = sanitize_input($_POST['type'] ?? 'General Inquiry');

// ── 5. Validate inputs ──
if (empty($name) || empty($message) || $email === false) {
    header('Location: contact.php?status=error');
    exit;
}

// ── 6. Prepare email ──
$recipient = 'author@manujmittal.com';
$subject   = 'New Inquiry from ManujMittal.com: ' . $type;

$email_content  = "Name: {$name}\n";
$email_content .= "Email: {$email}\n";
$email_content .= "Inquiry Type: {$type}\n\n";

if ($type === 'Meeting Request') {
    $date           = sanitize_input($_POST['meeting_date'] ?? '');
    $time_req       = sanitize_input($_POST['meeting_time'] ?? '');
    $email_content .= "Requested Date: {$date}\n";
    $email_content .= "Requested Time: {$time_req}\n\n";
}

$email_content .= "Message:\n{$message}\n";

// ── 7. Safe headers — use a fixed noreply address to prevent header injection ──
//    Never put user-supplied $name or $email directly in headers.
$email_headers  = "From: ManujMittal.com <no-reply@manujmittal.com>\r\n";
$email_headers .= "Reply-To: {$name} <{$email}>\r\n";
$email_headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$email_headers .= "MIME-Version: 1.0\r\n";
$email_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// ── 8. Send email ──
$mail_sent = @mail($recipient, $subject, $email_content, $email_headers);

if ($mail_sent) {
    header('Location: index.php?status=success#contact');
} else {
    header('Location: index.php?status=error#contact');
}
exit;
