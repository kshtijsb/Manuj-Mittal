<?php
// Only for include from send.php; never served (includes/ is blocked in .htaccess)
if (!defined('APP_ROOT')) { http_response_code(403); die('Direct access forbidden.'); }

/**
 * Web3Forms access keys, used only on the server by send.php.
 *
 * The keys below are the ones the forms have always used. Keep this
 * repository private so they aren't readable on GitHub.
 *
 * Optional: to change a key without editing code, set an environment
 * variable on Render (Environment tab); it takes priority over the key here.
 *   WEB3FORMS_KEY_CONTACT  - contact page: "Write a Message" and "Schedule a Meeting"
 *   WEB3FORMS_KEY_BOOKING  - book-meeting page
 */
function web3forms_key(string $form): string {
    $env = [
        'contact'  => 'WEB3FORMS_KEY_CONTACT',
        'schedule' => 'WEB3FORMS_KEY_CONTACT',
        'booking'  => 'WEB3FORMS_KEY_BOOKING',
    ];
    $fallback = [
        'WEB3FORMS_KEY_CONTACT' => '768f4eff-35e7-4e1a-b6ec-d84d0862a4a0',
        'WEB3FORMS_KEY_BOOKING' => '64485f2f-6a99-4da8-8e58-ce77d9357983',
    ];
    if (!isset($env[$form])) {
        return '';
    }
    $name = $env[$form];
    $value = getenv($name);
    return ($value !== false && $value !== '') ? $value : $fallback[$name];
}
