<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/scotland_positive_stories.php';

$pageTitle = 'Seven times Scotland got it right';
$pageDescription = 'A village that pooled its vouchers, tower blocks with free broadband, a network built by volunteers: seven Scottish stories that show what works, each with its source.';
$currentNav = 'scotlandstories';

$stories = load_scotland_positive_stories();

$pageOgImage = image_asset('scotland-landscape.jpg');
$pageOgImageAlt = 'Sunlit Scottish landscape—backdrop for curated connectivity success stories with official sources.';

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap">
        <h1>Seven times Scotland got it right</h1>
        <p>Most of this site is about what is missing. This page is about what worked: the places and programmes that got people online, what each one cost or took, and what it shows. Every story links to its source.</p>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <?php if (!$stories): ?>
            <div class="callout prose">
                <p><strong>This list is temporarily unavailable.</strong> Please try again later or <a href="/contact">get in touch</a> if the problem persists.</p>
            </div>
        <?php else: ?>
            <h2 class="visually-hidden">The stories</h2>
            <ol class="atlas atlas--stories">
                <?php foreach ($stories as $n => $story): ?>
                <li class="atlas__entry">
                    <div class="atlas__where">
                        <span class="atlas__num" aria-hidden="true"><?= sprintf('%02d', $n + 1) ?></span>
                        <?php if (!empty($story['figure'])): ?>
                            <span class="atlas__place"><?= e($story['figure']) ?></span>
                            <span class="atlas__figure-label"><?= e($story['figure_label'] ?? '') ?></span>
                        <?php endif; ?>
                        <?php if (!empty($story['photo'])): ?>
                        <figure class="atlas__photo">
                            <picture>
                                <source srcset="/images/stories/<?= e($story['photo']) ?>.webp" type="image/webp">
                                <img src="/images/stories/<?= e($story['photo']) ?>.jpg" width="<?= (int) $story['photo_w'] ?>" height="<?= (int) $story['photo_h'] ?>" alt="<?= e($story['photo_alt'] ?? '') ?>" loading="lazy" decoding="async">
                            </picture>
                            <figcaption><?= e($story['photo_caption'] ?? '') ?>. Photo: <a href="<?= e($story['photo_url'] ?? '') ?>"<?= external_link_attrs((string) ($story['photo_url'] ?? '')) ?>><?= e($story['photo_author'] ?? '') ?></a>, <a href="https://creativecommons.org/licenses/by-sa/2.0/"<?= external_link_attrs('https://creativecommons.org/licenses/by-sa/2.0/') ?>>CC BY-SA 2.0</a></figcaption>
                        </figure>
                        <?php endif; ?>
                    </div>
                    <div class="atlas__what">
                        <p class="atlas__model"><?= e($story['place'] ?? '') ?><?php if (!empty($story['region'])): ?> &middot; <?= e($story['region']) ?><?php endif; ?><?php if ($story['when'] !== ''): ?> &middot; <?= e($story['when']) ?><?php endif; ?></p>
                        <h3 class="atlas__name"><?= e($story['title']) ?></h3>
                        <p class="atlas__body"><?= e($story['summary']) ?></p>
                        <?php if (!empty($story['quote'])): ?>
                        <blockquote class="atlas__quote">
                            <p>&ldquo;<?= e($story['quote']) ?>&rdquo;</p>
                            <?php if (!empty($story['quote_by'])): ?><footer><?= e($story['quote_by']) ?></footer><?php endif; ?>
                        </blockquote>
                        <?php endif; ?>
                        <?php if (!empty($story['lesson'])): ?>
                        <p class="atlas__lesson"><strong>What it shows.</strong> <?= e($story['lesson']) ?></p>
                        <?php endif; ?>
                        <p class="atlas__link">
                            <a href="<?= e($story['primary_url']) ?>"<?= external_link_attrs($story['primary_url']) ?>><?= e($story['primary_label']) ?> &rarr;</a>
                            <?php if (!empty($story['secondary_url']) && !empty($story['secondary_label'])): ?>
                                <a href="<?= e($story['secondary_url']) ?>"<?= external_link_attrs($story['secondary_url']) ?>><?= e($story['secondary_label']) ?> &rarr;</a>
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($story['caveat'])): ?>
                            <p class="atlas__caveat"><?= e($story['caveat']) ?></p>
                        <?php endif; ?>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>

        <div class="callout prose scotland-stories-footer-callout">
            <p>Know a story that belongs here? <a href="/contact">Tell us</a>. For what government and councils are doing now, see <a href="/accountability">who is acting</a> and <a href="/councils">your council</a>.</p>
        </div>
    </div>
</div>

<?php
$ctaHeading = 'These worked. Help us get more of them.';
$ctaBody    = 'Join WIRES and we\'ll tell you when there\'s something you can do where you live.';
require __DIR__ . '/includes/cta-join.php';
?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
