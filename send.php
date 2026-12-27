<?php
/**
 * Form relay: the contact and booking forms post here instead of straight
 * to Web3Forms, so the Web3Forms access keys never reach the browser.
 * This adds the key on the server and forwards the message.
 */
define('APP_ROOT', __DIR__);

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
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/form-keys.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$wants_json = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;

function reply(bool $ok, string $message, int $status = 200): void {
    global $wants_json;
    http_response_code($status);
    if ($wants_json) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => $ok, 'message' => $message]);
    } else {
        // Browsers without JavaScript: go back to the page the form was on
        $back = '/contact';
        $ref = parse_url($_SERVER['HTTP_REFERER'] ?? '');
        if (!empty($ref['path']) && ($ref['host'] ?? '') === ($_SERVER['HTTP_HOST'] ?? '')
            && preg_match('#^/[a-z0-9\-/]*$#i', $ref['path'])) {
            $back = $ref['path'];
        }
        header('Location: ' . $back . '?sent=' . ($ok ? '1' : '0'), true, 303);
    }
    exit;
}

// Only form posts
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    reply(false, 'Method not allowed.', 405);
}

// Only from this website's own pages
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$origin_host = parse_url($origin, PHP_URL_HOST) . (parse_url($origin, PHP_URL_PORT) ? ':' . parse_url($origin, PHP_URL_PORT) : '');
if ($origin !== '' && strcasecmp($origin_host, $_SERVER['HTTP_HOST'] ?? '') !== 0) {
    reply(false, 'Request not allowed.', 403);
}

// Session token from the page that showed the form
$submitted = $_POST['csrf_token'] ?? '';
$stored    = $_SESSION['csrf_token'] ?? '';
if (!is_string($submitted) || $submitted === '' || $stored === '' || !hash_equals($stored, $submitted)) {
    reply(false, 'Your session expired. Please refresh the page and try again.', 403);
}

// Hidden "botcheck" box: people never tick it, spam bots do. Pretend it worked.
if (!empty($_POST['botcheck'])) {
    reply(true, 'Message sent.');
}

// Limits: 5 messages per visitor per 15 minutes, 40 per hour for the whole site
$ip = get_visitor_ip();
if (!rate_limit('form_ip_' . md5($ip), 5, 900) || !rate_limit('form_all', 40, 3600)) {
    reply(false, 'Too many messages. Please try again later.', 429);
}

$form = is_string($_POST['form'] ?? null) ? $_POST['form'] : '';
$key = web3forms_key($form);
if ($key === '') {
    reply(false, 'Unknown form.', 400);
}

// Pass on the visitor's fields, with limits on count and length
$skip = ['csrf_token', 'form', 'access_key', 'botcheck'];
$payload = [];
foreach ($_POST as $name => $value) {
    if (in_array($name, $skip, true) || !is_string($name) || !is_string($value)) {
        continue;
    }
    if (!preg_match('/^[a-z0-9_]{1,40}$/i', $name) || count($payload) >= 25) {
        continue;
    }
    // Drop control characters except line breaks and tabs
    $payload[$name] = mb_substr(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '', 0, 5000);
}
if (empty($payload['email']) || !sanitize_email($payload['email'])) {
    reply(false, 'Please enter a valid email address.', 422);
}
if (empty(trim($payload['name'] ?? ''))) {
    reply(false, 'Please enter your name.', 422);
}
$payload['access_key'] = $key;

// Forward to Web3Forms
$ch = curl_init('https://api.web3forms.com/submit');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_CONNECTTIMEOUT => 8,
    CURLOPT_HTTPHEADER     => [
        'Accept: application/json',
        'Content-Type: application/x-www-form-urlencoded',
        'User-Agent: ' . mb_substr($_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0', 0, 300),
        'Origin: https://' . ($_SERVER['HTTP_HOST'] ?? ''),
        'Referer: ' . mb_substr($_SERVER['HTTP_REFERER'] ?? '', 0, 300),
    ],
]);
$body = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = is_string($body) ? json_decode($body, true) : null;
if (is_array($result) && !empty($result['success'])) {
    reply(true, 'Message sent.');
}

error_log('send.php: Web3Forms refused form "' . $form . '" (HTTP ' . $status . '): ' . mb_substr((string) $body, 0, 300));
reply(false, 'Sorry, the message could not be sent. Please try again later.', 502);
