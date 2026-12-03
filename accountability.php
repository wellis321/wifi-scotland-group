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
            <p>These organisations have either a formal mandate or public funding to address digital exclusion in Scotland. This is what we know about what they have actually delivered.</p>

            <div class="community-net-list" style="margin-bottom:2.5rem">
                <div class="community-net-item">
                    <div class="community-net-meta">
                        <span class="pill pill--forming">Scottish Government backed</span>
                        <span class="pill pill--seeking" style="margin-left:0.4rem">Accountability gap</span>
                    </div>
                    <h3 class="community-net-name">Digital Inclusion Alliance Scotland</h3>
                    <p>A multi-sector body with Scottish Government backing intended to coordinate digital inclusion activity across Scotland. Glasgow Council for the Voluntary Sector (GCVS) was confirmed as host in November 2025, but no published action plan, delivery framework, or outcome metrics have been identified since. The SCVO has described its early work as a "talking shop" with no clear lines of accountability.</p>
                    <a class="community-net-link" href="https://scvo.scot/support/digital/inclusion/error-404-digital-inclusion-still-not-found/why-we-dont-support-a-digital-inclusion-alliance"<?= external_link_attrs('https://scvo.scot/support/digital/inclusion/error-404-digital-inclusion-still-not-found/why-we-dont-support-a-digital-inclusion-alliance') ?>>SCVO: Why we don't support a Digital Inclusion Alliance &rarr;</a>
                    &nbsp;&middot;&nbsp;
                    <a class="community-net-link" href="https://gcvs.org.uk/digital-inclusion-alliance/"<?= external_link_attrs('https://gcvs.org.uk/digital-inclusion-alliance/') ?>>GCVS: hosting the Digital Inclusion Alliance &rarr;</a>
                </div>

                <div class="community-net-item">
                    <div class="community-net-meta">
                        <span class="pill pill--forming">Local government body</span>
                        <span class="pill pill--seeking" style="margin-left:0.4rem">Audit Scotland: no clear action plan</span>
                    </div>
                    <h3 class="community-net-name">COSLA Digital Office</h3>
                    <p>
                        COSLA's Digital Office co-owns the national Digital Strategy for Scotland (jointly with Scottish Government), which commits under "No-One Left Behind" to world-leading digital inclusion. The strategy also commits to "Digital Education and Skills" and "An Ethical Digital Nation."
                    </p>
                    <p>
                        In August 2024, Audit Scotland published <em>Tackling Digital Exclusion</em> — an independent assessment that was direct in its findings: roughly 1 in 6 Scottish adults (15%) lack the foundation digital skills needed for everyday life — the same figure the Scottish Government cites elsewhere as "15% lack foundational digital competencies"; momentum has stalled and leadership has weakened since the pandemic-era Connecting Scotland programme; <strong>there is no clear action plan for reducing exclusion, and it is unclear who is responsible</strong> across Scottish Government, local government, and the third sector. The Digital Inclusion Alliance had made slow progress and governance groups met infrequently. Audit Scotland called on Scottish Government and COSLA to develop a clear action plan with defined leadership by end of 2024/25.
                    </p>
                    <p>
                        COSLA's own internal paper (LD/24/025, May 2024) acknowledged the strategy needed refreshing and flagged reduced funding to local areas as a risk to delivery. The Third Force News summarised the situation as: <em>"No leadership, no momentum: Scottish Government has failed to act on digital exclusion."</em>
                    </p>
                    <p>
                        In November 2025, the Scottish Government published a refreshed <em>Digital Strategy for Scotland: vision statement</em>, developed jointly with COSLA, alongside the first in a promised series of delivery plans — the strategy refresh Audit Scotland had called for. Worth acknowledging as real movement. But that first delivery plan covers sustainable digital public services, not digital exclusion specifically, and the vision statement's own Performance Framework is described as still being refreshed. At that point, no delivery plan or named accountable lead for digital exclusion had been published.
                    </p>
                    <p>
                        In September 2026, answering written questions from Carol Mochan MSP, the Scottish Government said it is developing a dedicated <strong>Digital Inclusion Delivery Plan, "to be published later this year"</strong>, setting out clear actions and "how progress will be measured and reported." That's the plan Audit Scotland asked for.
                    </p>
                    <p>
                        <strong>Update, 24 November 2026:</strong> the <a href="https://www.gov.scot/publications/digital-inclusion-action-plan/"<?= external_link_attrs('https://www.gov.scot/publications/digital-inclusion-action-plan/') ?>>Digital Inclusion Delivery Plan 2026–2029</a> was published, jointly with COSLA, on 23 November 2026. In <a href="https://www.parliament.scot/chamber-and-committees/questions-and-answers/question?ref=S7W-04962"<?= external_link_attrs('https://www.parliament.scot/chamber-and-committees/questions-and-answers/question?ref=S7W-04962') ?>>written answer S7W-04962</a>, Tom Arthur confirmed that, as Minister for Business and Fair Work, he has ministerial responsibility for digital inclusion. So both gaps Audit Scotland identified now have an answer on paper. The plan has 12 actions to 2029, but it attaches no budget, sets no targets, and none of its actions is about broadband or mobile coverage. <a href="/news-item?slug=digital-inclusion-delivery-plan-published">Read our analysis of what's in it &rarr;</a>
                    </p>
                    <p>
                        Independent evidence backs this up: Citizens Advice Scotland told the Scottish Parliament's Public Audit Committee that digitally excluded clients recorded across its bureaux network rose 59% in two years — from 1,932 in 2021/22 to 3,065 in 2023/24 — with advisers spending an increasing share of their time helping people navigate digital-by-default public services rather than giving advice on the issues that brought them in.
                    </p>
                    <p>
                        Note: a separate body — the <strong>Digital Office for Scottish Local Government</strong> (digitaloffice.scot) — is hosted at COSLA but operates independently, focused on digital transformation and data maturity within councils. It is distinct from COSLA's own Digital Office function.
                    </p>
                    <a class="community-net-link" href="https://audit.scot/uploads/2024-08/nr_240822_tackling_digital_exclusion.pdf"<?= external_link_attrs('https://audit.scot/uploads/2024-08/nr_240822_tackling_digital_exclusion.pdf') ?>>Audit Scotland: Tackling Digital Exclusion (August 2024, PDF) &rarr;</a>
                    &nbsp;&middot;&nbsp;
                    <a class="community-net-link" href="https://audit.scot/news/clearer-leadership-and-focus-needed-to-tackle-digital-exclusion"<?= external_link_attrs('https://audit.scot/news/clearer-leadership-and-focus-needed-to-tackle-digital-exclusion') ?>>Audit Scotland news release &rarr;</a>
                    &nbsp;&middot;&nbsp;
                    <a class="community-net-link" href="https://www.cosla.gov.uk/about-cosla/our-teams/digital-office"<?= external_link_attrs('https://www.cosla.gov.uk/about-cosla/our-teams/digital-office') ?>>COSLA Digital Office &rarr;</a>
                    &nbsp;&middot;&nbsp;
                    <a class="community-net-link" href="https://www.parliament.scot/-/media/files/committees/public-audit-committee/correspondence/2024/tackling-digital-exclusion-cas-to-pac-13-dec-2024.pdf"<?= external_link_attrs('https://www.parliament.scot/-/media/files/committees/public-audit-committee/correspondence/2024/tackling-digital-exclusion-cas-to-pac-13-dec-2024.pdf') ?>>Citizens Advice Scotland: evidence to the Public Audit Committee (PDF) &rarr;</a>
                    &nbsp;&middot;&nbsp;
                    <a class="community-net-link" href="https://www.gov.scot/publications/digital-strategy-scotland-vision-statement/"<?= external_link_attrs('https://www.gov.scot/publications/digital-strategy-scotland-vision-statement/') ?>>Digital Strategy for Scotland: vision statement (Nov 2025) &rarr;</a>
                </div>

                <div class="community-net-item">
                    <div class="community-net-meta">
                        <span class="pill pill--forming">Scottish Government</span>
                        <span class="pill pill--seeking" style="margin-left:0.4rem">Plan published, unfunded</span>
                    </div>
                    <h3 class="community-net-name">Scottish Government — digital inclusion</h3>
                    <p>The Scottish Government declared a housing emergency in 2024. Connecting Scotland, its flagship digital inclusion programme, has had no successor since its Covid-era phase. A Digital Inclusion Delivery Plan was finally published on 23 November 2026, with Tom Arthur named as the minister responsible. But it attaches no budget, and its own text admits that funding is "siloed" and that "funding arrangements make it difficult to sustain activity". SCVO has described digital inclusion work in Scotland as "under-resourced, undervalued, and increasingly stretched."</p>
                    <a class="community-net-link" href="https://www.gov.scot/policies/digital/"<?= external_link_attrs('https://www.gov.scot/policies/digital/') ?>>Scottish Government: digital policy &rarr;</a>
                </div>

                <div class="community-net-item">
                    <div class="community-net-meta">
                        <span class="pill pill--forming">Regulator</span>
                        <span class="pill pill--forming" style="margin-left:0.4rem">Social tariff powers under-used</span>
                    </div>
                    <h3 class="community-net-name">Ofcom</h3>
                    <p>Ofcom monitors social tariffs and sets expectations for how providers promote them, but it has no power to require providers to offer one. Fewer than 1 in 10 eligible households use the social tariff they are entitled to, and about 2 in 3 don't know these deals exist. In November 2026, Ofcom told the UK Government there are limits to what this voluntary approach can achieve. <a href="/news-item?slug=ofcom-letter-social-tariffs-voluntary-limits">What Ofcom said &rarr;</a></p>
                    <a class="community-net-link" href="https://www.ofcom.org.uk/phones-and-broadband/saving-money/social-tariffs"<?= external_link_attrs('https://www.ofcom.org.uk/phones-and-broadband/saving-money/social-tariffs') ?>>Ofcom: social tariffs &rarr;</a>
                </div>

                <div class="community-net-item">
                    <div class="community-net-meta">
                        <span class="pill pill--forming">Housing regulator</span>
                        <span class="pill pill--forming" style="margin-left:0.4rem">No digital inclusion requirement</span>
                    </div>
                    <h3 class="community-net-name">Scottish Housing Regulator</h3>
                    <p>The Scottish Housing Regulator oversees RSLs and local council housing. It does not currently require RSLs to report on digital inclusion or tenant connectivity as part of regulatory performance reporting — meaning the scale of digital exclusion among social housing tenants remains largely unmeasured at a national level.</p>
                    <a class="community-net-link" href="https://www.scottishhousingregulator.gov.uk/"<?= external_link_attrs('https://www.scottishhousingregulator.gov.uk/') ?>>Scottish Housing Regulator &rarr;</a>
                </div>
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
