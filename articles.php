<?php
defined('APP_ROOT') || define('APP_ROOT', __DIR__);
require_once 'includes/data.php';
$page_title = "Published Articles | Manuj Mittal";
include 'components/header.php';

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function article_date($d) { $t = strtotime($d); return $t ? date('M j, Y', $t) : $d; }
// The publication's logo and name, for the top of an article card.
// A wide logo (a wordmark) replaces the written name; a square logo sits
// beside it; with no logo file, a badge with the initials sits beside it.
function article_publication($a) {
    $name = '<span class="article-category">' . e($a['publication']) . '</span>';
    $file = !empty($a['logo']) ? __DIR__ . '/' . $a['logo'] : '';
    if ($file && is_file($file)) {
        $size = @getimagesize($file);
        $w = $size[0] ?? 1; $h = $size[1] ?? 1;
        if ($w / $h > 1.6) {
            // Stacked logos (several short lines) get more height to stay readable
            $class = $w / $h < 5 ? 'pub-wordmark pub-wordmark--stacked' : 'pub-wordmark';
            return '<img class="' . $class . '" src="' . e($a['logo']) . '" width="' . $w . '" height="' . $h
                . '" alt="' . e($a['publication']) . '" loading="lazy">';
        }
        return '<img class="pub-logo" src="' . e($a['logo']) . '" alt="" loading="lazy">' . $name;
    }
    $words = preg_split('/[\s&]+/', preg_replace('/^The\s+/i', '', $a['publication']), -1, PREG_SPLIT_NO_EMPTY);
    $initials = '';
    foreach (array_slice($words, 0, 2) as $w) { $initials .= mb_strtoupper(mb_substr($w, 0, 1)); }
    return '<span class="pub-logo pub-logo--initials" aria-hidden="true">' . e($initials) . '</span>' . $name;
}

usort($articles, function ($a, $b) { return strcmp($b['date'], $a['date']); });
$featured = $articles[0] ?? null;
$rest = array_slice($articles, 1);
?>

<style>
    .articles-hero {
        position: relative;
        text-align: center;
        padding: 6vh 1.5rem 4vh;
        overflow: hidden;
    }

    .articles-hero::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(197, 160, 89, 0.08) 0%, transparent 70%);
        filter: blur(40px);
        z-index: 0;
    }

    .articles-hero > * { position: relative; z-index: 1; }

    .articles-eyebrow {
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #8a6a2f;
        margin: 0 0 1rem;
    }

    .articles-hero h1 {
        font-family: 'Times New Roman', Times, serif;
        /* Shrinks on narrow screens so the heading stays on one line.
           !important beats the site-wide phone h1 sizes in style.css. */
        font-size: min(clamp(2.5rem, 5vw, 4rem), calc((100vw - 3rem) / 11.6)) !important;
        white-space: nowrap !important;
        color: #000;
        margin: 0 0 1rem;
        line-height: 1.1;
        /* Same underline as the BOOKS page heading */
        text-decoration: underline;
        text-underline-offset: 6px;
        text-decoration-thickness: 3px;
    }

    @media (max-width: 768px) {
        .articles-hero h1 {
            text-underline-offset: 4px;
            text-decoration-thickness: 2px;
        }
    }

    .articles-hero .articles-intro {
        font-family: var(--font-sans);
        color: #555;
        font-size: 1.05rem;
        line-height: 1.7;
        max-width: 620px;
        margin: 0 auto;
    }

    .articles-wrap {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 1.5rem 15vh;
    }

    /* Featured (newest) article */
    .article-featured {
        display: block;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.04);
        padding: clamp(2rem, 5vw, 4.5rem);
        text-decoration: none;
        color: inherit;
        transition: 0.8s cubic-bezier(0.19, 1, 0.22, 1);
        margin-bottom: 3rem;
    }

    .article-featured:hover,
    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.08);
    }

    .article-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.3rem 0.7rem;
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #777;
    }

    .article-meta .article-category { color: #8a6a2f; }

    .article-meta .sep { color: #bbb; }

    /* Publication logo (or initials badge) next to the publication name */
    .pub-logo {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 10px;
        object-fit: contain;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, 0.08);
        margin-right: 0.3rem;
    }

    .pub-logo--initials {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #000;
        border-color: #000;
        color: var(--color-gold);
        font-family: 'Times New Roman', Times, serif;
        font-size: 0.95rem;
        font-weight: 700;
        letter-spacing: 1px;
    }

    /* Keep the logo beside the name; a long name wraps next to it */
    .article-meta:has(.pub-logo) { flex-wrap: nowrap; }
    .article-meta:has(.pub-logo) .article-category { min-width: 0; line-height: 1.5; }

    /* Wordmark logos stand in for the written name */
    .pub-wordmark {
        display: block;
        height: 26px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        object-position: left center;
    }

    .pub-wordmark { margin-bottom: 0.35rem; }
    .pub-wordmark--stacked { height: 38px; }
    .article-featured .pub-wordmark { height: 34px; }
    .article-featured .pub-wordmark--stacked { height: 48px; }

    .article-featured .pub-logo {
        width: 48px;
        height: 48px;
    }

    .article-featured h2 {
        font-family: 'Times New Roman', Times, serif;
        font-size: clamp(1.8rem, 3.5vw, 2.8rem);
        line-height: 1.15;
        color: #000;
        margin: 1.2rem 0 1rem;
        max-width: 820px;
    }

    .article-excerpt {
        font-family: var(--font-sans);
        font-size: 1.05rem;
        line-height: 1.8;
        color: #555;
        max-width: 720px;
        margin: 0;
    }

    .article-read {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 2rem;
        background: #000;
        color: #fff;
        padding: 1rem 2rem;
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    /* Grid of the rest */
    .article-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .article-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.04);
        padding: 2.2rem;
        text-decoration: none;
        color: inherit;
        transition: 0.8s cubic-bezier(0.19, 1, 0.22, 1);
    }

    .article-card h3 {
        font-family: 'Times New Roman', Times, serif;
        font-size: 1.4rem;
        line-height: 1.3;
        color: #000;
        margin: 0.9rem 0 0.8rem;
    }

    .article-card .article-excerpt { font-size: 0.95rem; flex: 1; }

    .article-excerpt { padding: 0 !important; }

    .article-card-link {
        margin-top: 1.5rem;
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #000;
        border-bottom: 1px solid #000;
        align-self: flex-start;
        padding-bottom: 3px;
    }

    .article-latest {
        display: inline-block;
        margin-bottom: 1.2rem;
        font-family: var(--font-sans);
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        background: #000;
        color: var(--color-gold);
        padding: 0.35rem 0.8rem;
        border-radius: 999px;
        letter-spacing: 2px;
    }

    .article-date {
        display: block;
        margin-top: 0.4rem;
        font-family: var(--font-sans);
        font-size: 0.8rem;
        color: #777;
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
        white-space: nowrap;
    }

    .articles-empty {
        text-align: center;
        font-family: var(--font-sans);
        color: #555;
        padding: 4rem 0;
    }

    /* the site's phone styles centre headings; keep article cards left-aligned */
    .article-featured, .article-card, .article-featured h2, .article-card h3 { text-align: left; }

    @media (max-width: 768px) {
        .articles-hero { padding: 3vh 1.5rem 3vh; }
        .article-featured { margin-bottom: 2rem; border-radius: 12px; }
        .article-card { padding: 1.8rem; border-radius: 12px; }
        .article-read { display: flex; justify-content: center; }
    }
</style>

<section class="articles-hero">
    <h1>PUBLISHED ARTICLES</h1>
</section>

<div class="articles-wrap">
    <?php if (!$featured): ?>
        <p class="articles-empty">New articles are coming soon.</p>
    <?php else: ?>
        <a class="article-featured" href="<?php echo e($featured['url']); ?>" target="_blank" rel="noopener">
            <span class="article-latest">Latest</span>
            <div class="article-meta">
                <?php echo article_publication($featured); ?>
            </div>
            <span class="article-date"><?php echo e(article_date($featured['date'])); ?></span>
            <h2><?php echo e($featured['title']); ?></h2>
            <p class="article-excerpt"><?php echo e($featured['summary']); ?></p>
            <span class="article-read">Read the article <span aria-hidden="true">&#8599;</span><span class="sr-only"> on <?php echo e($featured['publication']); ?> (opens in a new tab)</span></span>
        </a>

        <?php if ($rest): ?>
            <div class="article-grid">
                <?php foreach ($rest as $a): ?>
                    <a class="article-card" href="<?php echo e($a['url']); ?>" target="_blank" rel="noopener">
                        <div class="article-meta">
                            <?php echo article_publication($a); ?>
                        </div>
                        <span class="article-date"><?php echo e(article_date($a['date'])); ?></span>
                        <h3><?php echo e($a['title']); ?></h3>
                        <p class="article-excerpt"><?php echo e($a['summary']); ?></p>
                        <span class="article-card-link">Read article <span aria-hidden="true">&#8599;</span><span class="sr-only"> on <?php echo e($a['publication']); ?> (opens in a new tab)</span></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'components/footer.php'; ?>
