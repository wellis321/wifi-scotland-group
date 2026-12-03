<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/line_art.php';
require_once __DIR__ . '/includes/schemes_data.php';

// Title and description use the words people search with (Search Console, Nov 2026):
// "broadband on universal credit", "free internet for those on benefits", "low income".
$pageTitle = 'Cheap Broadband on Universal Credit & Benefits in Scotland';
$pageDescription = 'On Universal Credit or another benefit? Broadband from £12.50 a month, free SIM cards with data, and what to do now Scotland\'s vouchers have closed.';
$currentNav = 'gethelp';

$sidebarRelated = [
    ['href' => '/why-it-matters', 'label' => 'Why it matters'],
    ['href' => '/scotland',       'label' => 'Scottish policy'],
    ['href' => '/get-involved',   'label' => 'Get involved'],
    ['href' => '/resources',      'label' => 'Resources & references'],
];

// DB primary source; PHP array fallback when DB is unavailable
$schemes = [];
if (db_available()) {
    try {
        $schemes = db()->query(
            // Ended schemes stay listed (at the bottom) for six months after we last updated them,
            // so people looking for a scheme they've heard about learn that it has closed.
            'SELECT * FROM schemes
             WHERE status != \'ended\' OR updated_month >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 6 MONTH), \'%Y-%m\')
             ORDER BY (status = \'ended\'), updated_month DESC, sort_order ASC'
        )->fetchAll();
    } catch (Throwable) {
        $schemes = [];
    }
}
if (empty($schemes)) {
    $schemes = load_schemes();
}

// Manual pins: social tariffs and the National Databank lead (biggest impact,
// most people qualify), Connecting Scotland trails (paused for redesign,
// least actionable right now). Everything else keeps its normal
// updated_month/sort_order position.
$pinOrder = ['social-tariffs' => 0, 'national-databank' => 1];
$pinFirst = [];
$pinLast  = [];
$rest     = [];
$closed   = []; // schemes closed to new applications always come last
foreach ($schemes as $s) {
    $slug = $s['slug'] ?? '';
    if (($s['status'] ?? '') === 'ended') {
        $closed[] = $s;
    } elseif (isset($pinOrder[$slug])) {
        $pinFirst[$pinOrder[$slug]] = $s;
    } elseif ($slug === 'connecting-scotland') {
        $pinLast[] = $s;
    } else {
        $rest[] = $s;
    }
}
ksort($pinFirst);
$schemes = [...$pinFirst, ...$rest, ...$pinLast, ...$closed];

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap">
        <h1>Cheaper broadband and free internet if you're on benefits</h1>
        <p>Real schemes that can help people in Scotland get online or pay less, whether you're on Universal Credit, another benefit or a low income. We link to the official sources. Always check there for current prices and eligibility, as these schemes change.</p>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="page-layout" style="padding-top:0">

        <div>

        <nav class="help-chooser" aria-labelledby="help-chooser-heading">
            <p class="help-chooser__eyebrow">Start here</p>
            <h2 id="help-chooser-heading" class="help-chooser__title">Which of these sounds like you?</h2>
            <ul class="help-chooser__list">
                <li><a href="#social-tariffs"><svg class="help-chooser__icon" viewBox="0 0 24 24" width="52" height="52" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 15h16v4H4z"/><path d="M7 15v-3M17 15V9"/><path d="M14.2 6.6a4 4 0 0 1 5.6 0M12.4 4.6a6.6 6.6 0 0 1 9.2 0"/><circle cx="7.5" cy="17" r=".6" fill="currentColor"/></svg><span class="help-chooser__text"><strong>I'm on Universal Credit or another benefit</strong><span class="help-chooser__sub">Cheaper home broadband, from around £12.50 a month</span></span><span class="help-chooser__go" aria-hidden="true">&darr;</span></a></li>
                <li><a href="#national-databank"><svg class="help-chooser__icon" viewBox="0 0 24 24" width="52" height="52" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 3h7l4 4v14H7z"/><path d="M10 12h6v6h-6zM13 12v6M10 15h6"/></svg><span class="help-chooser__text"><strong>I can't afford broadband or data right now</strong><span class="help-chooser__sub">A free SIM card with data, calls and texts</span></span><span class="help-chooser__go" aria-hidden="true">&darr;</span></a></li>
                <li><a href="#r100"><svg class="help-chooser__icon" viewBox="0 0 24 24" width="52" height="52" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21s6-5.4 6-10.2A6 6 0 0 0 6 10.8C6 15.600 12 21 12 21z"/><circle cx="12" cy="10.500" r="2.200"/></svg><span class="help-chooser__text"><strong>There's no decent broadband where I live</strong><span class="help-chooser__sub">Check what is planned for your address</span></span><span class="help-chooser__go" aria-hidden="true">&darr;</span></a></li>
                <li><a href="#no-fixed-address"><svg class="help-chooser__icon" viewBox="0 0 24 24" width="52" height="52" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 11.500 12 5l8 6.500"/><path d="M6.500 10v9h11v-9"/><path d="M10.500 19v-5h3v5" stroke-dasharray="1.6 1.6"/></svg><span class="help-chooser__text"><strong>I don't have a fixed address</strong><span class="help-chooser__sub">Two options that work without one</span></span><span class="help-chooser__go" aria-hidden="true">&darr;</span></a></li>
                <li><a href="#talk-to-someone"><svg class="help-chooser__icon" viewBox="0 0 24 24" width="52" height="52" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 5h16v11H10l-4 3.500V16H4z"/><path d="M8 9.500h8M8 12.500h5"/></svg><span class="help-chooser__text"><strong>I'd rather talk to a person</strong><span class="help-chooser__sub">Free, one-to-one help from Citizens Advice</span></span><span class="help-chooser__go" aria-hidden="true">&darr;</span></a></li>
            </ul>
        </nav>

        <section class="quick-answers" aria-labelledby="quick-answers-heading">
            <h2 id="quick-answers-heading" class="quick-answers__title">Quick answers</h2>

            <div class="quick-answer">
                <h3>Can I get cheap broadband on Universal Credit?</h3>
                <p><strong>Yes.</strong> Most big providers offer a <em>social tariff</em>: home broadband from around £12.50 a month, up to about £25 for faster speeds, with no exit fees and no mid-contract price rises. You qualify if you get Universal Credit, Pension Credit, Employment and Support Allowance, Jobseeker's Allowance or Income Support. You don't have to wait for your current contract to end. Fewer than 1 in 10 households who qualify use one. <a href="#social-tariffs">How to get a social tariff &rarr;</a></p>
            </div>

            <div class="quick-answer">
                <h3>Can I get free internet if I'm on a low income?</h3>
                <p><strong>Yes, on your phone.</strong> The National Databank gives out free SIM cards with mobile data, calls and texts to people who can't afford to get online. You get them through local libraries, foodbanks and community centres, not by applying online. <a href="#national-databank">Where to get a free SIM &rarr;</a></p>
            </div>

            <div class="quick-answer">
                <h3>Is there cheap broadband for pensioners or disabled people?</h3>
                <p>If you get Pension Credit or Employment and Support Allowance, you qualify for most social tariffs. Each provider sets its own list of qualifying benefits, so check with the provider directly. <a href="#social-tariffs">See the social tariffs &rarr;</a></p>
            </div>

            <div class="quick-answer">
                <h3>Is there still a grant for free broadband installation in Scotland?</h3>
                <p><strong>Not for new applications.</strong> The Scottish Broadband Voucher Scheme, worth up to £5,000, closed on 20 November 2026. The UK Gigabit voucher closed to new projects on 31 August 2026. If your home has no decent connection, check whether R100 or Project Gigabit plans to reach it. <a href="#r100">Check R100 coverage &rarr;</a></p>
            </div>
        </section>

        <p class="section-intro">All schemes below, with the most useful first. If you know of a scheme we have missed, <a href="/contact">let us know</a>.</p>

        <?php if (empty($schemes)): ?>
            <div class="callout prose">
                <p>No schemes listed yet. <a href="/contact">Contact us</a> if you know of funding or programmes we should add.</p>
            </div>
        <?php else: ?>
            <div class="scheme-list">
                <?php foreach ($schemes as $s): ?>
                    <?php
                    $statusLabel = match($s['status']) {
                        'active' => 'Open now',
                        'check'  => 'Check current status',
                        'ended'  => 'Closed to new applications',
                        default  => '',
                    };
                    $statusClass = match($s['status']) {
                        'active' => 'pill pill--active',
                        'ended'  => 'pill pill--seeking',
                        default  => 'pill pill--forming',
                    };
                    $scopeLabel = $s['scope'] === 'scotland' ? 'Scotland only' : 'UK-wide';
                    $updatedFormatted = '';
                    if (!empty($s['updated'])) {
                        $ts = strtotime($s['updated'] . '-01');
                        $updatedFormatted = $ts !== false ? date('F Y', $ts) : $s['updated'];
                    }
                    ?>
                    <?php
                    $schemeArt = match (true) {
                        str_contains($s['slug'], 'tariff')    => 'tariff',
                        str_contains($s['slug'], 'databank')  => 'sim',
                        str_contains($s['slug'], 'voucher')   => 'voucher',
                        $s['slug'] === 'r100'                 => 'fibre',
                        str_contains($s['slug'], 'connecting'),
                        str_contains($s['slug'], 'computer')  => 'laptop',
                        str_contains($s['slug'], 'talktalk')  => 'job',
                        default                               => 'qualify',
                    };
                    $statusKey = in_array($s['status'], ['active', 'check', 'ended'], true) ? $s['status'] : 'check';
                    ?>
                    <article class="scheme-card scheme-card--<?= e($statusKey) ?>" id="<?= e($s['slug']) ?>">
                        <div class="scheme-visual" aria-hidden="true"><?= line_art($schemeArt, 'scheme-visual__art') ?></div>
                        <div class="scheme-body">
                        <p class="scheme-meta">
                            <span class="scheme-status scheme-status--<?= e($statusKey) ?>"><?= e($statusLabel) ?></span>
                            <span aria-hidden="true">&middot;</span> <?= e($scopeLabel) ?>
                            <?php if ($updatedFormatted): ?><span aria-hidden="true">&middot;</span> Checked <?= e($updatedFormatted) ?><?php endif; ?>
                        </p>

                        <h2 class="scheme-name"><?= e($s['name']) ?></h2>
                        <p class="scheme-summary"><?= e($s['summary']) ?></p>

                        <dl class="scheme-details">
                            <div class="scheme-detail-row">
                                <dt>Who it's for</dt>
                                <dd><?= e((string)($s['who_for'] ?? $s['who'] ?? '')) ?></dd>
                            </div>
                            <div class="scheme-detail-row">
                                <dt>What you get</dt>
                                <dd><?= e((string)($s['what_you_get'] ?? $s['what'] ?? '')) ?></dd>
                            </div>
                            <div class="scheme-detail-row">
                                <dt>How to apply</dt>
                                <dd><?= e((string)($s['how_to_apply'] ?? $s['how'] ?? '')) ?></dd>
                            </div>
                        </dl>

                        <?php if ($s['slug'] === 'social-tariffs'): ?>
                        <div class="steps-art" aria-labelledby="tariff-steps-heading">
                            <h3 id="tariff-steps-heading" class="steps-art__title">Getting one, in three steps</h3>
                            <ol class="steps-art__list">
                                <li><?= line_art('qualify') ?><strong>Check you qualify</strong><span>You get Universal Credit, Pension Credit, Employment and Support Allowance, Jobseeker's Allowance or Income Support.</span></li>
                                <li><?= line_art('call') ?><strong>Contact a provider</strong><span>Your current provider or a new one. Ask for their social tariff by name.</span></li>
                                <li><?= line_art('switch') ?><strong>Let them check, then switch</strong><span>Providers can confirm your benefit with the DWP, so you don't need paper proof.</span></li>
                            </ol>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($s['note'])): ?>
                            <div class="scheme-note">
                                <p><strong>Note:</strong> <?= e($s['note']) ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="scheme-footer">
                            <a class="btn btn-primary" href="<?= e($s['url']) ?>"<?= external_link_attrs($s['url']) ?>>
                                <?= e($s['source_label']) ?> &rarr;
                            </a>
                            <?php
                            $shareUrl   = page_url('get-help.php#' . rawurlencode((string) $s['slug']));
                            $shareTitle = (string) $s['name'];
                            $shareCompact = true;
                            require __DIR__ . '/includes/share.php';
                            ?>
                        </div>
                        </div><!-- /scheme-body -->
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="info-card" id="no-fixed-address" style="margin-top:3rem">
            <div class="info-card__header">
                <h2 class="info-card__heading">No fixed address doesn't mean no options</h2>
                <p class="info-card__sub">Two things work without one — here's where to start</p>
            </div>
            <div class="info-card__body">
                <p>Most schemes on this page assume a permanent address and a contract. That's a gap in how they were designed, not a reflection of what you're entitled to — and it shuts out people who are homeless or in temporary accommodation, regardless of income.</p>
                <p>The <strong>National Databank</strong> — free SIM cards with data — works without an address. It is distributed through foodbanks, hostels, day centres, and libraries. Ask at a local <a href="https://scotland.shelter.org.uk/get_help"<?= external_link_attrs('https://scotland.shelter.org.uk/get_help') ?>>Shelter Scotland</a> office, foodbank, or community centre whether they carry them.</p>
                <p><strong>Jobcentre Plus</strong> branches across Scotland have free computers and Wi-Fi for job searching, Universal Credit management, and general internet access — no appointment needed for device use. In-person digital support is also available; hours vary by branch, so ask at reception.</p>
                <p><a class="btn btn-ghost btn-sm" href="/why-it-matters#homelessness">Homelessness &amp; digital exclusion &rarr;</a></p>
            </div>
        </div>

        <div class="callout" style="margin:2rem 0">
            <p class="callout__eyebrow">Applying is easier than you'd think</p>
            <p>You don't need to provide paper proof to get a social tariff — your broadband provider can verify your Universal Credit claim automatically through the DWP system. Just tell them you're on Universal Credit and ask for their social tariff.</p>
        </div>

        <div class="info-card" id="talk-to-someone" style="margin-bottom:2rem">
            <div class="info-card__header">
                <h2 class="info-card__heading">Prefer to talk to a real person?</h2>
                <p class="info-card__sub">Free, confidential, one-to-one help applying</p>
            </div>
            <div class="info-card__body">
                <p><a href="https://www.cas.org.uk/get-connected"<?= external_link_attrs('https://www.cas.org.uk/get-connected') ?>>Citizens Advice Scotland's Get Connected campaign</a> exists for exactly this: bureaux across Scotland helping people check what they qualify for and apply for a cheaper deal, in person or on the phone — you don't need to already understand the system.</p>
                <p><a class="btn btn-ghost btn-sm" href="https://www.cas.org.uk/bureaux"<?= external_link_attrs('https://www.cas.org.uk/bureaux') ?>>Find your local bureau &rarr;</a></p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card__header">
                <h2 class="info-card__heading">Know of a scheme we've missed?</h2>
                <p class="info-card__sub">Help us keep this list current</p>
            </div>
            <div class="info-card__body">
                <p>Funding programmes come and go. If there's something that should be on this page — local authority schemes, housing association offers, charity programmes — let us know and we'll add it.</p>
                <p><a class="btn btn-ghost btn-sm" href="/contact">Tell us about it &rarr;</a></p>
            </div>
        </div>

        </div><!-- /main column -->

        <?php require __DIR__ . '/includes/sidebar-campaign.php'; ?>

        </div><!-- /page-layout -->
    </div>
</div>

<div class="section alt" aria-labelledby="local-support-heading">
    <div class="wrap prose">
        <h2 id="local-support-heading">Local support in your area</h2>
        <p>Some of these schemes are delivered through local organisations—libraries, community centres, housing associations, and charities. Your local WIRES group may know what's available near you, or be able to help you find out.</p>
        <p>
            <a class="btn btn-primary" href="/groups">Find a local WIRES group</a>
            <a class="btn btn-ghost" href="/contact">Ask us directly</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
