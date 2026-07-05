<?php
defined('APP_ROOT') || define('APP_ROOT', __DIR__);
require_once __DIR__ . '/includes/security.php';

// ── 1. Ensure session is active ──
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

// ── 2. Only allow POST ──
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ── 3. CSRF verification ──
verify_csrf_token();

// ── 4. Rate limiting (max 3 subscriptions per 10 min per IP) ──
$ip = get_visitor_ip();
if (!rate_limit('subscribe_' . md5($ip), 3, 600)) {
    header('Location: index.php?status=ratelimit#newsletter');
    exit;
}

// ── 5. Validate email ──
$email = sanitize_email($_POST['email'] ?? '');
if ($email === false) {
    header('Location: index.php?status=error#newsletter');
    exit;
}

// ── 6. Store subscriber outside the web root ──
// Path: one level up from web root (e.g. /home/user/data/subscribers.csv)
// Falls back to a tmp directory if the parent is not writable.
$data_dir = dirname(__DIR__) . '/data';

// On local dev the above might not exist — fall back gracefully
if (!is_dir($data_dir)) {
    if (!@mkdir($data_dir, 0700, true)) {
        // Last resort: use system temp
        $data_dir = sys_get_temp_dir() . '/mm_data';
        @mkdir($data_dir, 0700, true);
    }
}

$file = $data_dir . '/subscribers.csv';

// ── 7. Duplicate email check ──
if (file_exists($file)) {
    $existing = file_get_contents($file);
    if (strpos($existing, $email) !== false) {
        // Already subscribed — silently redirect to success (don't reveal data)
        header('Location: index.php?status=success#newsletter');
        exit;
    }
}

// ── 8. Append to CSV ──
$timestamp = date('Y-m-d H:i:s');
$line = $timestamp . ',' . $email . PHP_EOL;
file_put_contents($file, $line, FILE_APPEND | LOCK_EX);

header('Location: index.php?status=success#newsletter');
exit;
