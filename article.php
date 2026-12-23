<?php
defined('APP_ROOT') || define('APP_ROOT', __DIR__);
require_once 'includes/data.php';

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

$slug = isset($_GET['slug']) ? (string) $_GET['slug'] : '';
$article = null;
$index = -1;
foreach ($articles as $i => $a) {
    if ($a['slug'] === $slug) { $article = $a; $index = $i; break; }
}

if (!$article) {
    http_response_code(404);
}

$page_title = ($article ? strip_tags($article['title']) . ' | ' : 'Article not found | ') . 'Manuj Mittal';
include 'components/header.php';

// "Next" = the next article in the list, wrapping to the first
$next = null;
if ($article && count($articles) > 1) {
    $next = $articles[($index + 1) % count($articles)];
}
?>

<style>
    .article-page {
        max-width: 760px;
        margin: 0 auto;
        padding: 6vh 1.5rem 12vh;
    }

    .article-back {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #555;
        text-decoration: none;
    }

    .article-back:hover { color: #000; }

    .article-page .article-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.3rem 0.7rem;
        margin-top: 3rem;
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #777;
    }

    .article-page .article-category { color: #8a6a2f; }

    .article-page .sep { color: #bbb; }

    .article-page h1 {
        font-family: 'Times New Roman', Times, serif;
        font-size: clamp(2.2rem, 5vw, 3.6rem);
        line-height: 1.1;
        color: #000;
        margin: 1.2rem 0 0;
        text-transform: none;
    }

    .article-byline {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        margin: 2rem 0 0;
        padding-bottom: 2rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        font-family: var(--font-sans);
        font-size: 0.95rem;
        color: #333;
    }

    .article-byline img {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        object-position: top center;
        border: 2px solid var(--color-gold);
    }

    .article-byline strong { display: block; color: #000; }
    .article-byline span { color: #777; font-size: 0.85rem; }

    .article-hero-img {
        display: block;
        width: 100%;
        border-radius: 12px;
        margin-top: 2.5rem;
    }

    .article-body {
        margin-top: 2.5rem;
    }

    .article-body p {
        font-family: var(--font-sans);
        font-size: 1.1rem;
        line-height: 1.9;
        color: #333;
        margin: 0 0 1.6rem;
        padding: 0 !important;
    }

    .article-next {
        display: block;
        margin-top: 4rem;
        padding: 2.2rem;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.04);
        text-decoration: none;
        color: inherit;
        transition: 0.8s cubic-bezier(0.19, 1, 0.22, 1);
    }

    .article-next:hover {
        transform: translateY(-5px);
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.08);
    }

    .article-next-label {
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #8a6a2f;
    }

    .article-next-title {
        display: block;
        margin-top: 0.8rem;
        font-family: 'Times New Roman', Times, serif;
        font-size: 1.6rem;
        line-height: 1.25;
        color: #000;
    }

    .article-cta {
        margin-top: 2rem;
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .article-cta a {
        flex: 1 1 220px;
        text-align: center;
        padding: 1rem 1.5rem;
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-decoration: none;
        border: 1px solid #000;
    }

    .article-cta .cta-primary { background: #000; color: #fff; }
    .article-cta .cta-secondary { background: transparent; color: #000; }

    .article-missing {
        text-align: center;
        font-family: var(--font-sans);
        color: #555;
        padding: 10vh 0;
    }

    .article-missing h1 { margin-bottom: 1rem; }

    .article-page, .article-page h1, .article-next { text-align: left; }

    @media (max-width: 768px) {
        .article-page { padding: 3vh 1.5rem 10vh; }
        .article-page .article-meta { margin-top: 2rem; }
        .article-body p { font-size: 1rem; }
    }
</style>

<main class="article-page">
    <a class="article-back" href="articles"><span aria-hidden="true">&larr;</span> All articles</a>

    <?php if (!$article): ?>
        <div class="article-missing">
            <h1>Article not found</h1>
            <p>This article may have moved. See all of Manuj Mittal's articles instead.</p>
        </div>
    <?php else: ?>
        <article>
            <div class="article-meta">
                <span class="article-category"><?php echo e($article['category']); ?></span>
                <span class="sep" aria-hidden="true">·</span>
                <span><?php echo e($article['date']); ?></span>
                <span class="sep" aria-hidden="true">·</span>
                <span><?php echo e($article['read_time']); ?></span>
            </div>

            <h1><?php echo e($article['title']); ?></h1>

            <div class="article-byline">
                <img src="assets/author_main_web.jpg" alt="" class="no-reveal">
                <div>
                    <strong>Manuj Mittal (MJ)</strong>
                    <span>Author · Doctorate researcher · Community builder</span>
                </div>
            </div>

            <?php if (!empty($article['image'])): ?>
                <img class="article-hero-img" src="<?php echo e($article['image']); ?>" alt="<?php echo e($article['image_alt'] ?? ''); ?>">
            <?php endif; ?>

            <div class="article-body">
                <?php foreach ($article['body'] as $para): ?>
                    <p><?php echo e($para); ?></p>
                <?php endforeach; ?>
            </div>
        </article>

        <?php if ($next): ?>
            <a class="article-next" href="article?slug=<?php echo urlencode($next['slug']); ?>">
                <span class="article-next-label">Read next</span>
                <span class="article-next-title"><?php echo e($next['title']); ?></span>
            </a>
        <?php endif; ?>

        <div class="article-cta">
            <a class="cta-primary" href="store">Explore the library</a>
            <a class="cta-secondary" href="contact">Book a meeting</a>
        </div>
    <?php endif; ?>
</main>

<?php include 'components/footer.php'; ?>
