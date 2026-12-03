<?php

declare(strict_types=1);

/** @var string $pageTitle */
/** @var string $pageDescription */
/** @var string $currentNav */
/** @var string|null $pageOgImage Web path e.g. /images/hero.jpg */
/** @var string $pageOgImageAlt */

$pageTitle       = $pageTitle       ?? SITE_BRAND;
$pageDescription = $pageDescription ?? 'Web Infrastructure Rights for Everyone in Scotland — campaigning for affordable, reliable connectivity as essential public infrastructure.';
$currentNav      = $currentNav      ?? '';
// Pages without their own image share the branded card, so links posted to social
// media or messaging apps always show a preview.
if (($pageOgImage ?? null) === null) {
    $pageOgImage    = '/images/share-card.png';
    $pageOgImageAlt = 'WIRES: Internet access is essential infrastructure. Treat it like it.';
}
$pageOgImageAlt  = $pageOgImageAlt  ?? '';
$pageOgType      = $pageOgType      ?? 'website';
$pageRobots      = $pageRobots      ?? null;

$_canonicalUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
// Normalise /index.php → /
if ($_canonicalUri === '/index.php' || str_starts_with($_canonicalUri, '/index.php?')) {
    $_canonicalUri = '/';
}
// Strip .php extension for canonical (matches the clean URL redirect)
$_canonicalUri = preg_replace('/\.php(?=\?|$)/', '', $_canonicalUri);
$canonicalUrl  = page_url(ltrim($_canonicalUri, '/'));
$ogImageAbs   = $pageOgImage !== null ? absolute_url_for_path($pageOgImage) : null;

$navStructure = [
    // Grouped by what a visitor came to do: get help, see the evidence, hold
    // decision-makers to account, or join in. The logo links home.
    [
        'type' => 'link',
        'id'   => 'gethelp',
        'href' => '/get-help',
        'label' => 'Get help',
    ],
    [
        'type'  => 'group',
        'id'    => 'evidence',
        'label' => 'The evidence',
        'items' => [
            ['id' => 'whymatters',     'href' => '/why-it-matters',  'label' => 'Why it matters'],
            ['id' => 'wifimap',        'href' => '/wifi-map',        'label' => 'Coverage map'],
            ['id' => 'digitalhealth',  'href' => '/digital-health',  'label' => 'Health'],
            ['id' => 'beyondbroadband','href' => '/beyond-broadband','label' => 'Beyond broadband'],
            ['id' => 'scotlandstories','href' => '/scotland-stories','label' => 'Stories from Scotland'],
            ['id' => 'global',         'href' => '/global-spotlight','label' => 'What other countries do'],
            ['id' => 'figures',        'href' => '/figures',         'label' => 'Figures & sources'],
            ['id' => 'resources',      'href' => '/resources',       'label' => 'Further reading'],
        ],
    ],
    [
        'type'  => 'group',
        'id'    => 'account',
        'label' => 'Hold them to account',
        'items' => [
            ['id' => 'councils',               'href' => '/councils',                'label' => 'Your council'],
            ['id' => 'accountability',         'href' => '/accountability',          'label' => 'Who is acting?'],
            ['id' => 'scotlandpolicy',         'href' => '/scotland',                'label' => 'Government policy'],
            ['id' => 'accountabilitycampaign', 'href' => '/accountability-campaign', 'label' => 'Our letters: overview'],
            ['id' => 'councilreplies',         'href' => '/council-replies',         'label' => 'Replies from councils'],
            ['id' => 'councillorstatements',   'href' => '/councillor-statements',   'label' => 'Replies from councillors'],
            ['id' => 'mspstatements',          'href' => '/msp-statements',          'label' => 'Replies from MSPs'],
            ['id' => 'mpstatements',           'href' => '/mp-statements',           'label' => 'Replies from MPs'],
        ],
    ],
    [
        'type'  => 'group',
        'id'    => 'joinin',
        'label' => 'Join in',
        'items' => [
            ['id' => 'involved',         'href' => '/get-involved',        'label' => 'Ways to get involved'],
            ['id' => 'councillor',       'href' => '/write-to-councillor', 'label' => 'Write to your councillor'],
            ['id' => 'groups',           'href' => '/groups',              'label' => 'Local groups'],
            ['id' => 'startgroup',       'href' => '/start-a-group',       'label' => 'Start a group'],
            ['id' => 'fororganisations', 'href' => '/for-organisations',   'label' => 'For organisations'],
            ['id' => 'supporters',       'href' => '/supporters',          'label' => 'Supporters'],
        ],
    ],
    [
        'type'  => 'group',
        'id'    => 'aboutgroup',
        'label' => 'About',
        'items' => [
            ['id' => 'about',                'href' => '/about',                    'label' => 'About WIRES'],
            ['id' => 'landscape',            'href' => '/landscape',                'label' => 'Why WIRES exists'],
            ['id' => 'becomingorganisation', 'href' => '/becoming-an-organisation', 'label' => 'Becoming an organisation'],
            ['id' => 'press',                'href' => '/press',                    'label' => 'Press and media'],
            ['id' => 'corrections',          'href' => '/corrections',              'label' => 'Corrections'],
        ],
    ],
    [
        'type' => 'link',
        'id'   => 'news',
        'href' => '/news',
        'label' => 'News',
    ],
    [
        'type' => 'link',
        'id'   => 'contact',
        'href' => '/contact',
        'label' => 'Contact',
    ],
];

/** True if $currentNav matches a page inside this group (for styling). */
$navGroupIsActive = static function (array $group) use ($currentNav): bool {
    if (($group['type'] ?? '') !== 'group') {
        return false;
    }
    foreach ($group['items'] as $item) {
        if (($item['id'] ?? '') === $currentNav) {
            return true;
        }
    }

    return false;
};

// Site-wide notice for the Scottish Broadband Voucher Scheme closure; hides itself from 21 November.
$_londonTz        = new DateTimeZone('Europe/London');
$_voucherDaysLeft = (int) (new DateTimeImmutable('today', $_londonTz))
    ->diff(new DateTimeImmutable('2026-11-20', $_londonTz))
    ->format('%r%a');
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(seo_truncate($pageTitle, 60)) ?> · <?= e(SITE_BRAND) ?></title>
    <meta name="description" content="<?= e(seo_truncate($pageDescription, 155)) ?>">
    <?php if ($pageRobots !== null): ?>
    <meta name="robots" content="<?= e($pageRobots) ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

    <!-- Open Graph -->
    <meta property="og:site_name" content="<?= e(SITE_BRAND) ?>">
    <meta property="og:type"      content="<?= e($pageOgType) ?>">
    <meta property="og:title"     content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url"       content="<?= e($canonicalUrl) ?>">
    <?php if ($ogImageAbs !== null): ?>
    <meta property="og:image"     content="<?= e($ogImageAbs) ?>">
    <?php if ($pageOgImageAlt !== ''): ?>
    <meta property="og:image:alt" content="<?= e($pageOgImageAlt) ?>">
    <?php endif; ?>
    <?php endif; ?>

    <!-- Twitter / X card -->
    <meta name="twitter:card"        content="<?= $ogImageAbs !== null ? 'summary_large_image' : 'summary' ?>">
    <meta name="twitter:title"       content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <?php if ($ogImageAbs !== null): ?>
    <meta name="twitter:image"       content="<?= e($ogImageAbs) ?>">
    <?php endif; ?>

    <!-- JSON-LD: WebSite with SearchAction — enables Google sitelinks search box -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?= e(SITE_BRAND) ?>",
        "alternateName": "Web Infrastructure Rights for Everyone in Scotland",
        "url": "<?= e(page_url()) ?>",
        "inLanguage": "en-GB",
        "potentialAction": {
            "@type": "SearchAction",
            "target": {
                "@type": "EntryPoint",
                "urlTemplate": "<?= e(page_url('search')) ?>?q={search_term_string}"
            },
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    <!-- JSON-LD: Organisation (every page) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?= e(SITE_BRAND) ?>",
        "alternateName": "Web Infrastructure Rights for Everyone in Scotland",
        "url": "<?= e(page_url()) ?>",
        "logo": "<?= e((string) absolute_url_for_path('/images/favicon-512x512.png')) ?>",
        "description": "Web Infrastructure Rights for Everyone in Scotland — campaigning for affordable, reliable connectivity as essential public infrastructure.",
        "correctionsPolicy": "<?= e(page_url('corrections')) ?>"
    }
    </script>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/images/favicon-96x96.png" type="image/png" sizes="96x96">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Load fonts without blocking page render -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&display=swap"></noscript>
    <link rel="stylesheet" href="<?= e(asset_url('/css/site.css')) ?>">
    <?= $pageExtraHead ?? '' ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<?php if ($_voucherDaysLeft >= 0): ?>
<aside class="site-notice" aria-label="Deadline notice">
    <div class="wrap site-notice__inner">
        <p class="site-notice__text">
            <strong class="site-notice__when"><?= $_voucherDaysLeft === 0 ? 'Closes today' : ($_voucherDaysLeft === 1 ? '1 day left' : $_voucherDaysLeft . ' days left') ?></strong>
            The Scottish Broadband Voucher Scheme, worth up to £5,000 towards a faster connection, closes to new applications on 20 November.
        </p>
        <a class="site-notice__link" href="/get-help#scottish-broadband-voucher">Check if you're eligible <span aria-hidden="true">&rarr;</span></a>
    </div>
</aside>
<?php endif; ?>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="/">
            <picture>
                <source srcset="/images/logo-header.webp" type="image/webp">
                <img class="brand-logo"
                     src="/images/logo-header.png"
                     alt="WIRES — Web Infrastructure Rights for Everyone in Scotland"
                     width="200" height="109"
                     loading="eager"
                     fetchpriority="high"
                     decoding="sync">
            </picture>
        </a>
        <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-label">Menu</span>
        </button>
        <nav class="site-nav" id="site-nav" data-site-nav aria-label="Primary">
            <ul class="nav-primary">
                <?php foreach ($navStructure as $entry): ?>
                    <?php if (($entry['type'] ?? '') === 'link'): ?>
                        <li>
                            <a class="nav-link" href="<?= e($entry['href']) ?>"<?= $currentNav === ($entry['id'] ?? '') ? ' aria-current="page"' : '' ?>><?= e($entry['label']) ?></a>
                        </li>
                    <?php elseif (($entry['type'] ?? '') === 'group'):
                        $gid = (string) ($entry['id'] ?? 'group');
                        $subId = 'nav-sub-' . preg_replace('/[^a-z0-9-]/i', '', $gid);
                        $groupActive = $navGroupIsActive($entry);
                        ?>
                        <li class="nav-group<?= $groupActive ? ' nav-group--active' : '' ?>" data-nav-group>
                            <button
                                type="button"
                                class="nav-group-trigger"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="<?= e($subId) ?>"
                                id="nav-trigger-<?= e($gid) ?>"
                                data-nav-group-toggle
                            >
                                <?= e($entry['label']) ?>
                                <span class="nav-group-chevron" aria-hidden="true"></span>
                            </button>
                            <ul class="nav-sub" id="<?= e($subId) ?>" role="list" aria-labelledby="nav-trigger-<?= e($gid) ?>">
                                <?php foreach ($entry['items'] as $item): ?>
                                    <li>
                                        <a class="nav-sub-link" href="<?= e($item['href']) ?>"<?= $currentNav === ($item['id'] ?? '') ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </nav>
        <a class="header-search-btn" href="/search" aria-label="Search WIRES">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.35-4.35"/>
            </svg>
        </a>
        <a class="btn btn-header" href="/join">Join the campaign</a>
    </div>
</header>
<main id="main">
