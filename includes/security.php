<?php
// Prevent direct HTTP access — this file may only be included, not accessed directly
if (!defined('APP_ROOT')) { http_response_code(403); die('Direct access forbidden.'); }

/**
 * Security Helper — Manuj Mittal Website
 * Provides CSRF protection, rate limiting, and input sanitisation.
 */

// ─── 1. CSRF PROTECTION ───────────────────────────────────────────────────────

/**
 * Generate (or retrieve existing) CSRF token for the current session.
 */
function generate_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Return a hidden HTML input field with the CSRF token.
 */
function csrf_input(): string {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Verify the submitted CSRF token against the session token.
 * Dies with 403 if invalid.
 */
function verify_csrf_token(): void {
    $submitted = $_POST['csrf_token'] ?? '';
    $stored    = $_SESSION['csrf_token'] ?? '';

    if (empty($submitted) || empty($stored) || !hash_equals($stored, $submitted)) {
        http_response_code(403);
        die('Invalid CSRF token. Please go back and try again.');
    }
    // Regenerate token after successful verification to prevent reuse
    unset($_SESSION['csrf_token']);
}

// ─── 2. INPUT SANITISATION ────────────────────────────────────────────────────

/**
 * Sanitise a single string input: trim, strip tags, convert special chars.
 */
function sanitize_input(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate and sanitise an email address.
 * Returns the clean email or false if invalid.
 */
function sanitize_email(string $email): string|false {
    $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    return $email;
}

// ─── 3. RATE LIMITING ─────────────────────────────────────────────────────────

/**
 * Simple file-based rate limiter.
 *
 * @param string $key    Unique identifier (e.g. 'contact_' . md5($ip))
 * @param int    $max    Max attempts allowed in window
 * @param int    $window Time window in seconds
 * @return bool  true = allowed, false = rate limited
 */
function rate_limit(string $key, int $max = 3, int $window = 900): bool {
    $dir  = sys_get_temp_dir() . '/mm_rate_limits';
    if (!is_dir($dir)) {
        mkdir($dir, 0700, true);
    }

    $file = $dir . '/' . preg_replace('/[^a-zA-Z0-9_]/', '_', $key) . '.json';
    $now  = time();
    $data = [];

    if (file_exists($file)) {
        $raw = file_get_contents($file);
        $data = json_decode($raw, true) ?? [];
    }

    // Remove expired timestamps
    $data = array_filter($data, fn($t) => ($now - $t) < $window);

    if (count($data) >= $max) {
        return false; // Rate limited
    }

    $data[] = $now;
    file_put_contents($file, json_encode(array_values($data)), LOCK_EX);
    return true;
}

/**
 * Get the visitor's real IP address (handles proxies).
 */
function get_visitor_ip(): string {
    // Client-IP can be set to anything by the visitor, so it isn't used
    $keys = ['HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}
