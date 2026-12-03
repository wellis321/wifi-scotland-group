<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Who is acting on digital exclusion in Scotland?';
$pageDescription = 'A tracker of which Scottish councils have a published digital inclusion strategy, which bodies have a mandate to act and what they have delivered, and where accountability is missing.';
$currentNav      = 'accountability';

$pageOgImage    = image_asset('scotland-landscape.jpg');
$pageOgImageAlt = 'Scotland — representing the councils and bodies that should be tackling digital exclusion.';

require_once __DIR__ . '/includes/councils_data.php';
$councils = load_councils();

$statusConfig = [
    'strategy' => ['label' => 'Strategy published',      'class' => 'pill pill--active'],
    'plan'     => ['label' => 'Referenced in plan',      'class' => 'pill pill--forming'],
    'none'     => ['label' => 'No visible strategy',     'class' => 'pill pill--seeking'],
    'unknown'  => ['label' => 'Not yet verified',        'class' => 'pill pill--forming'],
];

$counts = array_count_values(array_column($councils, 'status'));

$sidebarRelated = [
    ['href' => '/council-replies', 'label' => 'Council replies'],
    ['href' => '/scotland',        'label' => 'Scottish policy'],
    ['href' => '/landscape',       'label' => 'Why WIRES exists'],
    ['href' => '/get-involved',    'label' => 'Get involved'],
    ['href' => '/contact',         'label' => 'Tell us what you know'],
];

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap">
        <h1>Who is acting on digital exclusion?</h1>
        <p>A tracker of which Scottish councils have published a digital inclusion strategy, which bodies have a mandate to act and what they have delivered, and where accountability is missing. We update this as we find out more — <a href="/contact">tell us</a> if you know something we've missed.</p>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="page-layout" style="padding-top:0">
        <div class="prose">

            <div class="stat-strip">
                <a class="stat-item stat-item--link" href="#councils-verified">
                    <span class="stat-value"><?= $counts['strategy'] ?? 0 ?></span>
                    <span class="stat-label">council<?= ($counts['strategy'] ?? 0) !== 1 ? 's' : '' ?> with a published strategy</span>
                </a>
                <a class="stat-item stat-item--link" href="#councils-verified">
                    <span class="stat-value"><?= $counts['plan'] ?? 0 ?></span>
                    <span class="stat-label">with digital inclusion referenced in existing plans</span>
                </a>
                <a class="stat-item stat-item--link" href="#councils-verified">
                    <span class="stat-value"><?= $counts['none'] ?? 0 ?></span>
                    <span class="stat-label">with no visible strategy found</span>
                </a>
                <a class="stat-item stat-item--link" href="#councils-unverified">
                    <span class="stat-value"><?= $counts['unknown'] ?? 0 ?></span>
                    <span class="stat-label">not yet verified — help us find out</span>
                </a>
            </div>

            <div class="callout" style="margin-bottom:2rem">
                <p class="callout__eyebrow">Methodology</p>
                <p>We search council websites, Local Housing Strategies, corporate plans, and published strategy documents. "No visible strategy" means we searched and found nothing — not that nothing exists. If your council has something we've missed, <a href="/contact">tell us</a>. This tracker is a live document.</p>
            </div>

            <h2>Bodies with a mandate</h2>
            <p>These organisations have a formal mandate or public funding to act on digital exclusion in Scotland. Each entry starts with where things stand now. Open "The detail" for the evidence behind it.</p>

            <?php
            $ext = static fn(string $u): string => external_link_attrs($u);
            $bodies = [
                [
                    'id'      => 'scottish-government',
                    'name'    => 'Scottish Government',
                    'role'    => 'Sets national policy',
                    'state'   => 'partial',
                    'verdict' => 'Plan published and a minister named. No budget, no targets.',
                    'summary' => 'After two years without one, the Government published a Digital Inclusion Delivery Plan on 23 November 2026. Tom Arthur, Minister for Business and Fair Work, is responsible for it. The plan has 12 actions to 2029, but attaches no money, sets no targets, and none of its actions is about broadband or mobile coverage.',
                    'timeline' => [
                        ['August 2024',      'Audit Scotland finds "no clear action plan" and that it is unclear who is responsible. It asks for a plan by the end of 2024/25.'],
                        ['November 2025',    'A refreshed Digital Strategy vision statement is published with COSLA. Its first delivery plan covers digital public services, not digital exclusion.'],
                        ['September 2026',   'Ministers tell Parliament a Digital Inclusion Delivery Plan will be published "later this year".'],
                        ['17 November 2026', 'Tom Arthur confirms he has ministerial responsibility for digital inclusion (written answer S7W-04962).'],
                        ['23 November 2026', 'The Digital Inclusion Delivery Plan 2026–2029 is published.'],
                    ],
                    'detail' => [
                        'Connecting Scotland, the Government\'s flagship programme, gave out devices and connections during the pandemic. It has had no successor. The new plan says its own funding is "siloed" and that "funding arrangements make it difficult to sustain activity, build capacity or scale successful approaches."',
                        'Audit Scotland also found that roughly 1 in 6 Scottish adults (15%) lack the basic digital skills needed for everyday life, and that momentum and leadership had weakened since the pandemic.',
                        'Citizens Advice Scotland told the Scottish Parliament\'s Public Audit Committee that digitally excluded clients across its bureaux rose 59% in two years, from 1,932 in 2021/22 to 3,065 in 2023/24. Advisers were spending more of their time helping people use digital-by-default public services.',
                        'SCVO has described digital inclusion work in Scotland as "under-resourced, undervalued, and increasingly stretched." Third Force News summed up the period as "No leadership, no momentum".',
                    ],
                    'links' => [
                        ['/news-item?slug=digital-inclusion-delivery-plan-published', 'Our analysis of the plan'],
                        ['https://www.gov.scot/publications/digital-inclusion-action-plan/', 'The plan (gov.scot)'],
                        ['https://www.parliament.scot/chamber-and-committees/questions-and-answers/question?ref=S7W-04962', 'Written answer S7W-04962'],
                        ['https://audit.scot/uploads/2024-08/nr_240822_tackling_digital_exclusion.pdf', 'Audit Scotland report (PDF)'],
                        ['https://www.parliament.scot/-/media/files/committees/public-audit-committee/correspondence/2024/tackling-digital-exclusion-cas-to-pac-13-dec-2024.pdf', 'Citizens Advice Scotland evidence (PDF)'],
                    ],
                ],
                [
                    'id'      => 'cosla',
                    'name'    => 'COSLA',
                    'role'    => 'Speaks for Scotland\'s 32 councils',
                    'state'   => 'partial',
                    'verdict' => 'Co-owns the national plan. Only seven council areas will explore local plans, from 2027.',
                    'summary' => 'COSLA jointly owns the national Digital Strategy and co-published the delivery plan. The plan describes councils as "at the forefront", but commits only to a pilot in seven council areas that will "explore the development of local digital inclusion plans". When we read every council\'s published plans, one had a standalone strategy.',
                    'timeline' => [
                        ['May 2024',         'COSLA\'s own paper (LD/24/025) says the strategy needs refreshing, and flags reduced funding to local areas as a risk.'],
                        ['November 2025',    'COSLA co-publishes the refreshed Digital Strategy vision statement.'],
                        ['23 November 2026', 'COSLA co-publishes the Digital Inclusion Delivery Plan.'],
                    ],
                    'detail' => [
                        'A separate body, the Digital Office for Scottish Local Government (digitaloffice.scot), is hosted at COSLA but works independently. It focuses on councils\' own digital transformation and data, not on getting residents online.',
                    ],
                    'links' => [
                        ['/councils', 'What each council has in place'],
                        ['https://www.cosla.gov.uk/about-cosla/our-teams/digital-office', 'COSLA Digital Office'],
                        ['https://www.gov.scot/publications/digital-strategy-scotland-vision-statement/', 'Digital Strategy vision statement'],
                    ],
                ],
                [
                    'id'      => 'digital-inclusion-alliance',
                    'name'    => 'Digital Inclusion Alliance Scotland',
                    'role'    => 'Government-backed coordinating body',
                    'state'   => 'partial',
                    'verdict' => 'Now leads 5 of the plan\'s 12 actions. Its job is to coordinate, not deliver.',
                    'summary' => 'The Alliance is hosted by Glasgow Council for the Voluntary Sector. Under the delivery plan it leads the work on evidence and measurement, and a seven-council pilot of local plans. The plan says its role is "to enable collective action rather than direct delivery".',
                    'timeline' => [
                        ['November 2025',    'GCVS is confirmed as host.'],
                        ['23 November 2026', 'The delivery plan gives the Alliance five actions and a seat on the plan\'s Oversight Group.'],
                        ['From 2026',        'Due: an ongoing "Insights Programme" collecting evidence on digital exclusion.'],
                        ['2027',             'Due: the seven-council pilot, and new ways of measuring digital exclusion.'],
                    ],
                    'detail' => [
                        'SCVO has said openly that it does not support the Alliance, warning that "the last thing Scotland needs is yet another talking shop" and that the model risks introducing "bureaucracy and complexity, rather than enabling practical action."',
                    ],
                    'links' => [
                        ['https://gcvs.org.uk/digital-inclusion-alliance/', 'GCVS: hosting the Alliance'],
                        ['https://scvo.scot/support/digital/inclusion/error-404-digital-inclusion-still-not-found/why-we-dont-support-a-digital-inclusion-alliance', 'SCVO: why we don\'t support it'],
                    ],
                ],
                [
                    'id'      => 'ofcom',
                    'name'    => 'Ofcom',
                    'role'    => 'UK communications regulator',
                    'state'   => 'gap',
                    'verdict' => 'Has no power to require cheaper deals, and has told ministers the voluntary approach has limits.',
                    'summary' => 'Social tariffs are cheaper broadband deals for people on benefits. Ofcom encourages providers to offer them but cannot make them. Fewer than 1 in 10 eligible households use one, and about 2 in 3 don\'t know they exist.',
                    'timeline' => [
                        ['19 November 2026', 'Ofcom writes to the UK Government about the "challenges with relying on the voluntary approach", and offers to work on "what further action may be needed".'],
                        ['1 December 2026',  'Ofcom\'s annual report shows gigabit broadband reaching 92% of urban homes in Scotland and 60% of rural ones.'],
                    ],
                    'detail' => [],
                    'links' => [
                        ['/news-item?slug=ofcom-letter-social-tariffs-voluntary-limits', 'What Ofcom told ministers'],
                        ['/news-item?slug=ofcom-connected-nations-2026-scotland', 'Ofcom\'s 2026 coverage figures'],
                        ['https://www.ofcom.org.uk/phones-and-broadband/saving-money/social-tariffs', 'Ofcom: social tariffs'],
                    ],
                ],
                [
                    'id'      => 'scottish-housing-regulator',
                    'name'    => 'Scottish Housing Regulator',
                    'role'    => 'Regulates social landlords',
                    'state'   => 'gap',
                    'verdict' => 'Does not ask social landlords to report on whether tenants can get online.',
                    'summary' => 'The regulator oversees housing associations and council housing. Digital inclusion and tenant connectivity are not part of the performance reporting it requires, so the scale of digital exclusion among social housing tenants is largely unmeasured nationally.',
                    'timeline' => [],
                    'detail'   => [],
                    'links' => [
                        ['https://www.scottishhousingregulator.gov.uk/', 'Scottish Housing Regulator'],
                    ],
                ],
            ];
            ?>

            <?php require __DIR__ . '/includes/graphics/plan-timeline.php'; ?>

            <div class="body-list">
                <?php foreach ($bodies as $b): ?>
                <article class="body-entry body-entry--<?= e($b['state']) ?>" id="<?= e($b['id']) ?>">
                    <p class="body-entry__role"><?= e($b['role']) ?></p>
                    <h3 class="body-entry__name"><?= e($b['name']) ?></h3>
                    <p class="body-entry__verdict"><?= e($b['verdict']) ?></p>
                    <p class="body-entry__summary"><?= e($b['summary']) ?></p>

                    <?php if ($b['timeline'] || $b['detail']): ?>
                    <details class="body-entry__more">
                        <summary>The detail<span class="visually-hidden">: <?= e($b['name']) ?></span></summary>
                        <?php if ($b['timeline']): ?>
                        <ol class="body-timeline">
                            <?php foreach ($b['timeline'] as [$when, $what]): ?>
                            <li><span class="body-timeline__when"><?= e($when) ?></span> <span class="body-timeline__what"><?= e($what) ?></span></li>
                            <?php endforeach; ?>
                        </ol>
                        <?php endif; ?>
                        <?php foreach ($b['detail'] as $para): ?>
                            <p><?= e($para) ?></p>
                        <?php endforeach; ?>
                    </details>
                    <?php endif; ?>

                    <ul class="body-entry__links">
                        <?php foreach ($b['links'] as [$href, $label]): ?>
                        <li><a href="<?= e($href) ?>"<?= $ext($href) ?>><?= e($label) ?> &rarr;</a></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
                <?php endforeach; ?>
            </div>

            <h2>The 32 Scottish councils</h2>
            <p>Scotland has 32 local authorities. Each has responsibility for housing, community development, and local services — and each could act on digital exclusion within its area. Below is what we have verified so far.</p>

            <?php
            $verified   = array_filter($councils, fn($c) => $c['status'] !== 'unknown');
            $unverified = array_filter($councils, fn($c) => $c['status'] === 'unknown');
            ?>

            <?php if (!empty($verified)): ?>
            <div class="council-list" id="councils-verified">
                <?php foreach ($verified as $c):
                    $sc = $statusConfig[$c['status']] ?? $statusConfig['unknown'];
                ?>
                <div class="council-entry" data-status="<?= e($c['status']) ?>">
                    <div class="council-entry__head">
                        <strong class="council-entry__name"><a href="/council/<?= e(council_slug($c['name'])) ?>"><?= e($c['name']) ?></a></strong>
                        <span class="<?= e($sc['class']) ?>"><?= e($sc['label']) ?></span>
                        <?php if (!empty($c['checked'])): ?>
                            <span class="council-entry__date">Checked <?= e($c['checked']) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($c['note'])): ?>
                        <p class="council-entry__note"><?= e($c['note']) ?></p>
                        <?php if (!empty($c['url'])): ?>
                            <a class="btn btn-ghost btn-sm" href="<?= e($c['url']) ?>"<?= external_link_attrs($c['url']) ?>><span class="visually-hidden"><?= e($c['name']) ?>: </span>View source &rarr;</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($unverified)): ?>
            <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:800;margin:2rem 0 0.75rem">Not yet verified — help us find out</h3>
            <p style="color:var(--muted);font-size:0.92rem;margin-bottom:1rem">We haven't been able to confirm what, if anything, these councils have in place. If you live or work in one of these areas, <a href="/contact">check and tell us</a>.</p>
            <div class="council-unknown-grid" id="councils-unverified">
                <?php foreach ($unverified as $c): ?>
                <div class="council-unknown-item">
                    <strong><a href="/council/<?= e(council_slug($c['name'])) ?>"><?= e($c['name']) ?></a></strong>
                    <?php if (!empty($c['note'])): ?>
                        <span class="council-unknown-note"><?= e($c['note']) ?></span>
                    <?php endif; ?>
                    <a href="/contact" class="council-unknown-link">Tell us</a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="info-card" style="margin-top:2rem">
                <div class="info-card__header">
                    <h2 class="info-card__heading">Help us complete this tracker</h2>
                    <p class="info-card__sub">31 councils still need verification</p>
                </div>
                <div class="info-card__body">
                    <p>If you live or work in any of the unverified council areas, you can help. Check your council's website for a digital strategy, digital inclusion plan, or any reference to digital access in its Local Housing Strategy or corporate plan. Then <a href="/contact">tell us what you find</a> — including a link if there is one.</p>
                    <p>If your council has no plan, that itself is worth recording. A formal absence is accountability information.</p>
                    <p><a class="btn btn-primary btn-sm" href="/contact">Send us what you know &rarr;</a></p>
                </div>
            </div>

            <p class="meta" style="margin-top:1.5rem">This tracker was last updated June 2026. Status labels reflect what WIRES has verified — not a comprehensive audit. Councils may have plans not easily findable online; equally, plans that exist on paper do not guarantee action. <a href="/contact">Corrections and additions welcome</a>.</p>

        </div><!-- /prose -->

        <?php require __DIR__ . '/includes/sidebar-campaign.php'; ?>

        </div>
    </div>
</div>

<?php
$ctaHeading = 'Accountability requires attention';
$ctaBody    = 'Join WIRES and help us track what councils and bodies are actually doing — not just what they say.';
require __DIR__ . '/includes/cta-join.php';
require_once __DIR__ . '/includes/footer.php';
?>
