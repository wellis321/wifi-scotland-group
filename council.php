<?php

declare(strict_types=1);

/*
 * One page per Scottish council: /council/{slug} (rewritten to council.php?slug=…).
 * Built from the tracker (includes/councils_data.php), Ofcom coverage figures
 * (data/wifi-area-stats.json) and, where the database is reachable, our letters to
 * the council and its councillors. Only public information is shown.
 */

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/councils_data.php';

$slug    = strtolower(trim((string) ($_GET['slug'] ?? '')));
$council = $slug !== '' ? council_by_slug($slug) : null;

if ($council === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$name       = $council['name'];
$dataName   = council_data_name($name);
$fullName   = $name === 'Na h-Eileanan Siar' ? 'Comhairle nan Eilean Siar' : $name . ' Council';
$stats      = council_coverage_stats();
$coverage   = $stats[$dataName] ?? null;
$statsMeta  = $stats['_meta'] ?? [];
$totalCouncils = count(load_councils());

$verdicts = [
    'strategy' => ['answer' => 'Yes',             'class' => 'council-verdict--yes',     'text' => "{$fullName} has a standalone plan for getting residents online. It is one of very few councils in Scotland that does."],
    'plan'     => ['answer' => 'Not a dedicated one', 'class' => 'council-verdict--partial', 'text' => "{$fullName} mentions digital inclusion inside a wider plan, but has no standalone plan for getting residents online."],
    'none'     => ['answer' => 'No',              'class' => 'council-verdict--no',      'text' => "We searched {$fullName}'s published strategies and plans and found no plan for getting residents online."],
    'unknown'  => ['answer' => "We don't know yet", 'class' => 'council-verdict--unknown', 'text' => "We haven't been able to find or read {$fullName}'s documents. If you know whether it has a plan, please tell us."],
];
$verdict = $verdicts[$council['status']] ?? $verdicts['unknown'];

// Our letters to the council and its councillors. Public information only:
// dates, reply status, and quotes we have permission to share.
$letters     = null;
$councillors = ['sent' => 0, 'replied' => 0, 'quotes' => []];
if (db_available()) {
    try {
        $stmt = db()->prepare(
            'SELECT outreach_sent_at, outreach_replied_at, reply_summary,
                    leader_sent_at, leader_replied_at, leader_reply_summary
             FROM council_contacts WHERE council_area = ?'
        );
        $stmt->execute([$dataName]);
        $letters = $stmt->fetch() ?: null;

        $stmt = db()->prepare(
            "SELECT full_name, replied_at, reply_is_auto, public_quote
             FROM councillor_campaign_sends
             WHERE council_area = ? AND status = 'sent'"
        );
        $stmt->execute([$dataName]);
        foreach ($stmt->fetchAll() as $r) {
            $councillors['sent']++;
            if (reply_state($r) === 'replied') {
                $councillors['replied']++;
            }
            if (!empty($r['public_quote'])) {
                $councillors['quotes'][] = ['name' => $r['full_name'], 'quote' => $r['public_quote']];
            }
        }
    } catch (Throwable) {
        $letters = null;
    }
}

$hasLetters = $letters !== null && (!empty($letters['outreach_sent_at']) || !empty($letters['leader_sent_at']));

$fmtDate = static fn(?string $d): string => $d ? date('j F Y', strtotime($d)) : '';

$pageTitle       = "{$name}: digital inclusion plan and broadband coverage";
$pageDescription = "Does {$fullName} have a plan to get residents online? Our verdict, Ofcom broadband coverage figures, and whether the council has answered our letters.";
$currentNav      = 'councils';

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap council-header">
        <div class="council-header__text">
            <p class="page-header__crumb"><a href="/councils">&larr; All 32 councils</a></p>
            <h1>Does <?= e($fullName) ?> have a plan to get residents online?</h1>
            <div class="council-verdict <?= e($verdict['class']) ?>">
                <p class="council-verdict__answer"><?= e($verdict['answer']) ?>.</p>
                <p class="council-verdict__text"><?= e($verdict['text']) ?></p>
            </div>
        </div>
        <div class="council-header__map"><?php require_once __DIR__ . '/includes/scotland_map.php'; render_council_locator($name); ?></div>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="page-layout" style="padding-top:0">
        <div class="prose">

            <h2>What we found</h2>
            <?php if (!empty($council['note'])): ?>
                <p><?= e($council['note']) ?></p>
            <?php else: ?>
                <p>We haven't yet been able to check <?= e($fullName) ?>'s strategies and plans.</p>
            <?php endif; ?>
            <p class="meta">
                <?php if (!empty($council['checked'])): ?>Checked <?= e($council['checked']) ?>, against the council's own documents.<?php endif; ?>
                <?php if (!empty($council['url'])): ?>
                    <a href="<?= e($council['url']) ?>"<?= external_link_attrs($council['url']) ?>>Read the source &rarr;</a>
                <?php endif; ?>
            </p>
            <p class="meta">Spotted something we've missed, or has the council published something new? <a href="/contact">Tell us</a> and we'll check it.</p>

            <?php if ($coverage !== null): ?>
            <h2>Broadband in <?= e($name) ?></h2>
            <p>Share of homes and businesses in <?= e($name) ?> that can get each kind of fixed broadband connection.</p>
            <dl class="record-list council-coverage">
                <div class="record-row meter-row">
                    <dt>Gigabit-capable broadband (the fastest)</dt>
                    <dd><?= e(number_format((float) $coverage['gigabit_pct'], 1)) ?>%</dd>
                    <span class="meter" aria-hidden="true"><span class="meter__fill" style="width:<?= e(number_format(max(0, min(100, (float) $coverage['gigabit_pct'])), 1, '.', '')) ?>%"></span></span>
                </div>
                <div class="record-row meter-row">
                    <dt>Full fibre</dt>
                    <dd><?= e(number_format((float) $coverage['full_fibre_pct'], 1)) ?>%</dd>
                    <span class="meter" aria-hidden="true"><span class="meter__fill" style="width:<?= e(number_format(max(0, min(100, (float) $coverage['full_fibre_pct'])), 1, '.', '')) ?>%"></span></span>
                </div>
                <div class="record-row meter-row">
                    <dt>Superfast broadband (30 Mbps or more)</dt>
                    <dd><?= e(number_format((float) $coverage['superfast_pct'], 1)) ?>%</dd>
                    <span class="meter" aria-hidden="true"><span class="meter__fill" style="width:<?= e(number_format(max(0, min(100, (float) $coverage['superfast_pct'])), 1, '.', '')) ?>%"></span></span>
                </div>
                <div class="record-row">
                    <dt>Can't get a decent connection (10 Mbps) from any fixed or wireless network</dt>
                    <dd><?= e(number_format((float) $coverage['below_uso_pct'], 1)) ?>%</dd>
                </div>
            </dl>
            <p><?= e($name) ?> ranks <strong><?= (int) $coverage['gigabit_rank'] ?> of <?= (int) count(array_filter(array_keys($stats), static fn($k) => $k !== '_meta')) ?></strong> Scottish councils for gigabit coverage, where 1 is best.</p>
            <p class="meta">Source: <?php if (!empty($statsMeta['source_url'])): ?><a href="<?= e($statsMeta['source_url']) ?>"<?= external_link_attrs($statsMeta['source_url']) ?>><?= e($statsMeta['source'] ?? 'Ofcom Connected Nations') ?></a><?php else: ?><?= e($statsMeta['source'] ?? 'Ofcom Connected Nations') ?><?php endif; ?>. Coverage means a connection is available at the address, not that anyone there can afford it. <a href="/wifi-map">Compare all councils on the map &rarr;</a></p>
            <?php endif; ?>

            <h2>Has <?= e($fullName) ?> answered us?</h2>
            <?php if (!$hasLetters && $councillors['sent'] === 0): ?>
                <p>See <a href="/council-replies">council replies</a> and <a href="/councillor-statements">councillor statements</a> for the latest.</p>
            <?php else: ?>
                <?php if ($hasLetters): ?>
                <dl class="record-list council-letters">
                    <?php foreach ([
                        ['label' => 'Chief Executive', 'sent' => $letters['outreach_sent_at'], 'replied' => $letters['outreach_replied_at'], 'summary' => $letters['reply_summary']],
                        ['label' => 'Council Leader',  'sent' => $letters['leader_sent_at'],   'replied' => $letters['leader_replied_at'],   'summary' => $letters['leader_reply_summary']],
                    ] as $l): if (empty($l['sent'])) continue; ?>
                    <div class="record-row <?= !empty($l['replied']) ? 'record-row--yes' : 'record-row--no' ?>">
                        <dt>Our letter to the <?= e($l['label']) ?>, sent <?= e($fmtDate($l['sent'])) ?></dt>
                        <dd><?= !empty($l['replied']) ? 'Replied ' . e($fmtDate($l['replied'])) : 'No reply yet' ?></dd>
                    </div>
                    <?php if (!empty($l['summary'])): ?>
                        <p class="council-letters__summary"><strong><?= e($l['label']) ?>:</strong> <?= e($l['summary']) ?></p>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </dl>
                <?php endif; ?>

                <?php if ($councillors['sent'] > 0): ?>
                <p>We wrote to <strong><?= $councillors['sent'] ?></strong> <?= e($name) ?> councillor<?= $councillors['sent'] === 1 ? '' : 's' ?>, asking them to back connectivity as essential infrastructure. <strong><?= $councillors['replied'] ?></strong> <?= $councillors['replied'] === 1 ? 'has' : 'have' ?> replied. <a href="/councillor-statements">See who replied &rarr;</a></p>
                <?php endif; ?>

                <?php foreach ($councillors['quotes'] as $q): ?>
                    <blockquote class="council-quote">
                        <p>&ldquo;<?= e($q['quote']) ?>&rdquo;</p>
                        <footer>Cllr <?= e($q['name']) ?></footer>
                    </blockquote>
                <?php endforeach; ?>
            <?php endif; ?>

            <h2>What you can do</h2>
            <ul class="council-actions">
                <li><a href="/write-to-councillor"><strong>Write to your <?= e($name) ?> councillor</strong></a>. Our template letter takes two minutes.</li>
                <li><a href="/get-help"><strong>Get help with the cost of getting online</strong></a>: cheaper broadband on benefits, and free SIM cards.</li>
                <li><a href="/groups"><strong>Find or start a local group</strong></a> in <?= e($name) ?>.</li>
            </ul>

        </div><!-- /prose -->

        <?php require __DIR__ . '/includes/sidebar-campaign.php'; ?>

        </div><!-- /page-layout -->
    </div>
</div>

<?php
$ctaHeading = "Live in {$name}?";
$ctaBody    = 'Join WIRES and we\'ll tell you when your council replies, and what you can do next.';
require __DIR__ . '/includes/cta-join.php';
require_once __DIR__ . '/includes/footer.php';
