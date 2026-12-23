<?php
defined('APP_ROOT') || define('APP_ROOT', __DIR__);
include 'includes/data.php';
$page_title = "Cookie Policy | " . $author_name;
include 'components/header.php';
?>

<main style="font-family: var(--font-sans); padding-top: 120px; min-height: 80vh; max-width: 800px; margin: 0 auto; padding-left: 2rem; padding-right: 2rem;">
    <h1 style="font-family: var(--font-serif); font-size: 3rem; margin-bottom: 2rem;">Cookie Policy</h1>
    <p style="color: var(--muted); line-height: 1.8; margin-bottom: 1.5rem;">
        Last updated: <?php echo date("F d, Y"); ?>
    </p>
    
    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; margin-top: 2rem; margin-bottom: 1rem;">1. What Are Cookies</h3>
    <p style="color: var(--text); line-height: 1.8; margin-bottom: 1.5rem;">
        Cookies are small pieces of data stored on your device (computer or mobile device) when you visit a website. They are widely used to make websites work more efficiently and to provide information to the owners of the site.
    </p>

    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; margin-top: 2rem; margin-bottom: 1rem;">2. How We Use Cookies</h3>
    <p style="color: var(--text); line-height: 1.8; margin-bottom: 1.5rem;">
        <strong>Essential cookies</strong> are always on. We use one session cookie (<code>PHPSESSID</code>) to keep our contact form secure. It is deleted when you close your browser.
    </p>
    <p style="color: var(--text); line-height: 1.8; margin-bottom: 1.5rem;">
        <strong>Analytics cookies</strong> are only used if you click <em>Accept</em> on our cookie banner. We use Google Analytics (cookies named <code>_ga</code> and <code>_ga_&hellip;</code>, kept for up to two years) to understand how visitors use the site, such as which pages are read most. We do not use advertising cookies.
    </p>

    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; margin-top: 2rem; margin-bottom: 1rem;">3. Managing Cookies</h3>
    <p style="color: var(--text); line-height: 1.8; margin-bottom: 1.5rem;">
        If you click <em>Decline</em>, no analytics cookies are set, and any set earlier are removed. You can change your choice at any time:
    </p>
    <p style="margin-bottom: 1.5rem;">
        <a href="#" data-cookie-settings style="display: inline-block; background: #000; color: #fff; padding: 0.9rem 1.8rem; font-size: 0.75rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; text-decoration: none;">Cookie settings</a>
    </p>
    <p style="color: var(--text); line-height: 1.8; margin-bottom: 1.5rem;">
        You can also set your browser to refuse or delete cookies. Blocking essential cookies may stop the contact form from working.
    </p>
</main>

<?php include 'components/footer.php'; ?>
