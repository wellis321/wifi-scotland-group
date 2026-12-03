<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/news_art.php';

$slug    = isset($_GET['slug']) ? (string) $_GET['slug'] : '';
$article = null;

if ($slug !== '' && db_available()) {
    try {
        $stmt = db()->prepare(
            'SELECT title, slug, summary, body, published_at, image_filename, image_alt FROM news_items WHERE slug = :slug LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $article = $stmt->fetch() ?: null;
    } catch (Throwable) {}
}

if (!$article) {
    http_response_code(404);
    $pageTitle       = 'Article not found';
    $pageDescription = 'That news item could not be loaded.';
    $currentNav      = 'news';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <header class="page-header">
        <div class="wrap">
            <h1>Not found</h1>
            <p>We could not find that article. It may have been removed, or the database may not be connected.</p>
        </div>
    </header>
    <div class="section">
        <div class="wrap prose">
            <p><a href="/news">&larr; Back to news</a></p>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    return;
}

/* Fetch other recent articles — used in the sidebar list and the end-of-article card grid */
$otherArticles = [];
if (db_available()) {
    try {
        $s = db()->prepare(
            'SELECT title, slug, summary, published_at, image_filename FROM news_items
             WHERE slug != :slug ORDER BY published_at DESC, id DESC LIMIT 4'
        );
        $s->execute(['slug' => $slug]);
        $otherArticles = $s->fetchAll();
    } catch (Throwable) {}
}
$moreArticles = array_slice($otherArticles, 0, 3);

$pageTitle       = (string) $article['title'];
$pageDescription = (string) ($article['summary'] ?? $pageTitle);
$currentNav      = 'news';
$pageOgType      = 'article';

/* Only use a specific uploaded image — never fall back to a generic stock photo */
$hasImage    = !empty($article['image_filename']);
$imageFile   = $hasImage ? (string) $article['image_filename'] : null;
$imageAltText = $hasImage
    ? (!empty($article['image_alt']) ? (string) $article['image_alt'] : 'Image for: ' . (string) $article['title'])
    : null;
$pageOgImage = $hasImage ? image_asset($imageFile) : null; // null = the default share card
$pageOgImageAlt = $hasImage
    ? $imageAltText
    : 'WIRES — Web Infrastructure Rights for Everyone in Scotland';

$articleJsonLd = json_encode([
    '@context'      => 'https://schema.org',
    '@type'         => 'Article',
    'headline'      => $article['title'],
    'description'   => $article['summary'] ?? '',
    'datePublished' => $article['published_at'],
    'image'         => $hasImage ? absolute_url_for_path($pageOgImage) : null,
    'publisher'     => [
        '@type' => 'Organization',
        'name'  => SITE_BRAND,
        'url'   => page_url(),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$pageExtraHead = '<script type="application/ld+json">' . $articleJsonLd . '</script>';

require_once __DIR__ . '/includes/header.php';
?>
<?php
[$topicLabel, $topicArt] = news_topic((string) $article['slug'], (string) $article['title']);
$topicPhoto = $hasImage ? null : (news_photos()[(string) $article['slug']] ?? null);
?>
<header class="page-header">
    <div class="wrap article-header<?= $topicPhoto === null && !$hasImage ? ' article-header--art' : '' ?>">
        <div>
            <p class="meta article-header__meta">
                <a href="/news">&larr; News</a>
                <span aria-hidden="true"> &middot; </span>
                <span class="article-header__topic"><?= e($topicLabel) ?></span>
                <span aria-hidden="true"> &middot; </span>
                <time datetime="<?= e((string) $article['published_at']) ?>"><?= e(format_date((string) $article['published_at'])) ?></time>
            </p>
            <h1><?= e((string) $article['title']) ?></h1>
            <?php if (!empty($article['summary'])): ?>
                <p><?= e((string) $article['summary']) ?></p>
            <?php endif; ?>
        </div>
        <?php if ($topicPhoto === null && !$hasImage): ?>
            <?= line_art($topicArt, 'article-header__art') ?>
        <?php endif; ?>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="page-layout" style="padding-top:0">

            <div class="prose">

                <?php if ($topicPhoto !== null): ?>
                <figure class="article-photo">
                    <picture>
                        <source srcset="/images/<?= e($topicPhoto['file']) ?>.webp" type="image/webp">
                        <img src="/images/<?= e($topicPhoto['file']) ?>.jpg" width="<?= (int) $topicPhoto['w'] ?>" height="<?= (int) $topicPhoto['h'] ?>" alt="<?= e($topicPhoto['alt']) ?>" decoding="async">
                    </picture>
                    <figcaption><?= e($topicPhoto['caption']) ?>. Photo: <a href="<?= e($topicPhoto['url']) ?>"<?= external_link_attrs($topicPhoto['url']) ?>><?= e($topicPhoto['author']) ?></a>, <a href="https://creativecommons.org/licenses/by-sa/2.0/"<?= external_link_attrs('https://creativecommons.org/licenses/by-sa/2.0/') ?>>CC BY-SA 2.0</a></figcaption>
                </figure>
                <?php endif; ?>

                <?php if ($hasImage): ?>
                    <img class="page-hero-img"
                         src="<?= e(image_asset($imageFile)) ?>"
                         width="1200" height="800"
                         alt="<?= e((string) $imageAltText) ?>"
                         decoding="async"
                         loading="lazy">
                <?php endif; ?>

                <?php
                // Graphics that belong inside a particular article: slug => [heading to sit before, include].
                $articleGraphics = [
                    'digital-inclusion-delivery-plan-published' => ['<h2>What the plan does not say</h2>', 'plan-actions.php'],
                ];
                $articleBody = (string) $article['body']; /* trusted HTML — admin-authored only */
                $graphic = $articleGraphics[(string) $article['slug']] ?? null;
                if ($graphic !== null && str_contains($articleBody, $graphic[0])) {
                    ob_start();
                    require __DIR__ . '/includes/graphics/' . $graphic[1];
                    $pos = strpos($articleBody, $graphic[0]);
                    $articleBody = substr($articleBody, 0, $pos) . ob_get_clean() . substr($articleBody, $pos);
                }
                echo $articleBody;
                ?>

                <?php
                $shareUrl     = page_url('news-item?slug=' . rawurlencode((string) $article['slug']));
                $shareTitle   = (string) $article['title'];
                $shareCompact = false;
                require __DIR__ . '/includes/share.php';
                ?>

                <p style="margin-top:1.5rem"><a href="/news">&larr; All news</a></p>

                <?php if (!empty($moreArticles)): ?>
                <div style="margin-top:3rem;padding-top:2.5rem;border-top:1px solid var(--line)">
                    <h2 style="font-family:var(--font-display);font-size:1.35rem;font-weight:800;margin:0 0 1.25rem;color:var(--ink)">Keep reading</h2>
                    <div class="news-card-grid news-card-grid--tight">
                    <?php foreach ($moreArticles as $row):
                        $rowHasImg = !empty($row['image_filename']);
                        $rowTs     = strtotime((string) $row['published_at']);
                    ?>
                        <article class="news-card">
                            <?php if ($rowHasImg): ?>
                            <div class="news-card-thumb" aria-hidden="true">
                                <img src="<?= e(image_asset((string) $row['image_filename'])) ?>" width="600" height="400" alt="" decoding="async" loading="lazy">
                            </div>
                            <?php else: ?>
                            <?= news_visual((string) $row['slug'], (string) $row['title']) ?>
                            <?php endif; ?>
                            <div class="news-card-body">
                                <p class="meta"><time datetime="<?= e((string) $row['published_at']) ?>"><?= e(format_date((string) $row['published_at'])) ?></time></p>
                                <h3><a href="<?= e('/news-item?slug=' . rawurlencode((string) $row['slug'])) ?>"><?= e((string) $row['title']) ?></a></h3>
                                <?php if (!empty($row['summary'])): ?>
                                    <p><?= e((string) $row['summary']) ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Article sidebar -->
            <aside class="page-sidebar" aria-label="Article sidebar">

                <div class="sidebar-card sidebar-card--highlight">
                    <h3>Join WIRES</h3>
                    <p>Get updates on events, consultations, and local actions in Scotland.</p>
                    <a class="btn btn-lg" href="/join"
                       style="background:#fff;color:var(--ink);width:100%;justify-content:center;text-align:center">
                        Join the campaign
                    </a>
                </div>

                <?php if (!empty($otherArticles)): ?>
                <div class="sidebar-card">
                    <h3>More from WIRES</h3>
                    <ul class="sidebar-nav">
                        <?php foreach ($otherArticles as $row): ?>
                            <li>
                                <a href="<?= e('/news-item?slug=' . rawurlencode((string) $row['slug'])) ?>">
                                    <?= e((string) $row['title']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p style="margin-top:0.75rem;margin-bottom:0">
                        <a href="/news" style="font-size:0.85rem;font-weight:600">All news &rarr;</a>
                    </p>
                </div>
                <?php endif; ?>

                <div class="sidebar-card sidebar-card--accent">
                    <h3>Need help getting online?</h3>
                    <p>We list schemes that can lower your broadband costs or get you connected.</p>
                    <a class="btn btn-ghost"
                       href="/get-help"
                       style="width:100%;justify-content:center;text-align:center">
                        See all schemes
                    </a>
                </div>

                <div class="sidebar-card">
                    <h3>Get involved</h3>
                    <ul class="sidebar-nav">
                        <li><a href="/get-involved">Take action locally</a></li>
                        <li><a href="/groups">Find a local group</a></li>
                        <li><a href="/contact">Contact WIRES</a></li>
                    </ul>
                </div>

            </aside>

        </div>
    </div>
</div>

<?php
$ctaHeading = 'Stay in the loop';
$ctaBody    = 'Join the mailing list for campaign updates, event notices, and new articles.';
require __DIR__ . '/includes/cta-join.php';
require_once __DIR__ . '/includes/footer.php';
?>
