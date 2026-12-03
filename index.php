<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/news_art.php';

$pageTitle = 'Connectivity as a public good';
$pageDescription = 'A Scotland-rooted campaign for affordable, reliable internet access—backed by evidence and community action.';
$currentNav = 'home';

$latestNews = [];
if (db_available()) {
    try {
        $stmt = db()->query(
            'SELECT title, slug, summary, published_at FROM news_items ORDER BY published_at DESC, id DESC LIMIT 3'
        );
        $latestNews = $stmt->fetchAll();
    } catch (Throwable) {
        $latestNews = [];
    }
}


/* Preload the hero image so it's the LCP candidate the browser fetches immediately */

require_once __DIR__ . '/includes/councils_data.php';
$councilCounts = array_count_values(array_column(load_councils(), 'status')) + ['strategy' => 0, 'plan' => 0, 'none' => 0];
$councilsVerified = $councilCounts['strategy'] + $councilCounts['plan'] + $councilCounts['none'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="hero-kicker">Web Infrastructure Rights for Everyone in Scotland</p>
            <h1>Internet access should be treated like the essential infrastructure it already is.</h1>
            <p class="hero-lede">
                <?= e(SITE_BRAND) ?> campaigns for dignified, affordable connectivity in homes and
                neighbourhoods—tracking what Scottish Government, councils, and communities are
                doing to close the gap between policy promises and everyday life online.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="/join">Join the campaign</a>
                <a class="btn btn-ghost" href="/get-help">Get help getting online</a>
            </div>
        </div>
        <div class="hero-side">
            <aside class="record" aria-labelledby="record-heading">
                <p class="record-kicker">The public record &middot; November 2026</p>
                <h2 id="record-heading" class="record-title">Is Scotland getting everyone online?</h2>
                <dl class="record-list">
                    <div class="record-row record-row--yes">
                        <dt>A national plan to tackle digital exclusion</dt>
                        <dd><span class="record-mark" aria-hidden="true">&#10003;</span> Published 23&nbsp;Nov</dd>
                    </div>
                    <div class="record-row record-row--yes">
                        <dt>A minister named as responsible</dt>
                        <dd><span class="record-mark" aria-hidden="true">&#10003;</span> Tom Arthur</dd>
                    </div>
                    <div class="record-row record-row--no">
                        <dt>Money attached to the plan</dt>
                        <dd><span class="record-mark" aria-hidden="true">&#10005;</span> None stated</dd>
                    </div>
                    <div class="record-row record-row--no">
                        <dt>Targets to judge it by</dt>
                        <dd><span class="record-mark" aria-hidden="true">&#10005;</span> None yet</dd>
                    </div>
                    <div class="record-row record-row--no">
                        <dt>Councils with a standalone plan</dt>
                        <dd><span class="record-mark" aria-hidden="true">&#10005;</span> <?= (int) $councilCounts['strategy'] ?> of <?= (int) $councilsVerified ?> checked</dd>
                    </div>
                    <div class="record-row record-row--no">
                        <dt>Vouchers for homes the networks won't reach</dt>
                        <dd><span class="record-mark" aria-hidden="true">&#10005;</span> Both closed</dd>
                    </div>
                </dl>
                <p class="record-links">
                    <a href="/news-item?slug=digital-inclusion-delivery-plan-published">What's in the plan</a>
                    <a href="/accountability">Full tracker</a>
                    <a href="/figures">Sources</a>
                </p>
            </aside>
        </div>
    </div>
</section>

<section class="statement-band" aria-label="Campaign statement">
    <div class="wrap">
        <div class="statement-band-inner">
            <p class="statement-band-quote">
                "When you can't get online, you can't fully participate.<br>
                That's not <strong>personal failure</strong>&nbsp;— it's a <strong>policy failure</strong>."
            </p>
            <div>
                <a class="btn btn-outline-light btn-lg" href="/why-it-matters">See the evidence</a>
            </div>
        </div>
        <div class="statement-band-stats" role="region" aria-label="Key statistics">
            <div class="statement-stat stat-anim">
                <span class="statement-stat__value">1 in 12</span>
                <span class="statement-stat__label">of qualifying households use the social tariff they're entitled to</span>
            </div>
            <div class="statement-stat stat-anim">
                <span class="statement-stat__value">6.2m</span>
                <span class="statement-stat__label">UK households on Universal Credit or other qualifying benefits can get a social tariff</span>
            </div>
            <div class="statement-stat stat-anim">
                <span class="statement-stat__value">2 in 3</span>
                <span class="statement-stat__label">people who qualify don't know that social tariffs exist</span>
            </div>
        </div>
        <p class="statement-band-source">Sources: Ofcom, Pricing and consumer engagement 2025; Ofcom letter to the UK Government, November 2026 &middot; <a href="/get-help#social-tariffs">Find out if you qualify</a></p>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/scotland_map.php';
$mapStats = council_coverage_stats();
unset($mapStats['_meta']);
uasort($mapStats, static fn($a, $b) => $a['gigabit_pct'] <=> $b['gigabit_pct']);
$mapWorst = array_slice($mapStats, 0, 5, true);
?>
<section class="map-section" aria-labelledby="map-heading">
    <div class="wrap map-section__grid">
        <div>
            <h2 id="map-heading">Where you live decides how connected you are.</h2>
            <p class="map-section__lede">The darker the area, the more homes and businesses there cannot get gigabit broadband. Choose your council area to see its figures, and whether your council has a plan.</p>
            <ol class="map-section__list" aria-label="The five council areas where most premises cannot get gigabit broadband">
                <?php foreach ($mapWorst as $dataName => $row):
                    $display = $dataName === 'Eilean Siar' ? 'Na h-Eileanan Siar' : $dataName; ?>
                <li><a href="/council/<?= e(council_slug($display)) ?>"><?= e($display) ?></a><span><?= number_format(100 - (float) $row['gigabit_pct'], 0) ?>%</span></li>
                <?php endforeach; ?>
            </ol>
            <p class="map-section__source">Share of premises that cannot get gigabit-capable broadband. Source: Ofcom, Connected Nations 2026, data for July 2026. <a href="/councils">See all 32 areas as a table</a>.</p>
        </div>
        <?php render_scotland_map('home-map'); ?>
    </div>
</section>

<section class="arguments-section" aria-labelledby="arguments-heading">
    <div class="wrap">
        <h2 id="arguments-heading">Our case for change</h2>
        <ol class="arguments-list">
            <li class="argument-item fade-up">
                <div class="argument-text">
                    <span class="argument-number" aria-hidden="true">01</span>
                    <h3>Access shapes participation</h3>
                    <p>Work, learning, health services, and democracy increasingly assume you can get online reliably. When connectivity is unstable or unaffordable, people are excluded from ordinary expectations—not through personal failure, but structural neglect.</p>
                </div>
                <div class="argument-fact">
                    <p class="argument-fact__figure">1&nbsp;in&nbsp;6</p>
                    <p class="argument-fact__caption">Scottish adults lack the basic digital skills needed for everyday life.</p>
                    <p class="argument-fact__source">Audit Scotland, <em>Tackling digital exclusion</em>, 2024</p>
                </div>
            </li>
            <li class="argument-item fade-up">
                <div class="argument-text">
                    <span class="argument-number" aria-hidden="true">02</span>
                    <h3>Public money should mean public clarity</h3>
                    <p>Significant public investment flows into broadband and digital inclusion programmes. People deserve a clear path to the help that exists—not complicated applications, confusing criteria, or announcements buried so deep that the people who need them most never hear about them.</p>
                </div>
                <div class="argument-fact argument-fact--ink">
                    <p class="argument-fact__figure">12</p>
                    <p class="argument-fact__caption">actions in Scotland's new digital inclusion plan. Not one has a budget attached.</p>
                    <p class="argument-fact__source">Scottish Government &amp; COSLA, <em>Digital Inclusion Delivery Plan 2026&ndash;2029</em></p>
                </div>
            </li>
            <li class="argument-item fade-up">
                <div class="argument-text">
                    <span class="argument-number" aria-hidden="true">03</span>
                    <h3>Communities show a different way is possible</h3>
                    <p>Cooperative and non-profit network projects worldwide—from Guifi.net in Catalonia to NYC Mesh—demonstrate that connectivity can be transparent, neighbourhood-scale, and governed in the public interest. Scotland can learn from these models.</p>
                </div>
                <div class="argument-fact">
                    <p class="argument-fact__figure">2017</p>
                    <p class="argument-fact__caption">Volunteers in Ullapool built their own broadband network for Wester Ross. It still runs today, now under Scotnet.</p>
                    <p class="argument-fact__source">Scotnet, <em>Wester Ross rural broadband</em></p>
                </div>
            </li>
        </ol>
    </div>
</section>

<section class="paths-section" aria-labelledby="paths-heading">
    <div class="wrap">
        <p class="paths-kicker">Find your way in</p>
        <h2 id="paths-heading" class="paths-heading">This campaign serves everyone affected</h2>
        <ul class="paths-grid">
            <li><a class="path-card fade-up" href="/why-it-matters" data-delay="0">
                <p class="path-label">Residents</p>
                <h3 class="path-heading">Understand your options</h3>
                <p class="path-body">Learn what schemes exist, what you're entitled to, and how poor connectivity harms people through no fault of their own.</p>
                <span class="path-link" aria-hidden="true">Why it matters →</span>
            </a></li>
            <li><a class="path-card fade-up" href="/get-involved" data-delay="80">
                <p class="path-label">Organisers</p>
                <h3 class="path-heading">Get active with us</h3>
                <p class="path-body">Find practical ways to campaign, raise questions at council level, and connect with others working on digital inclusion in Scotland.</p>
                <span class="path-link" aria-hidden="true">Get involved →</span>
            </a></li>
            <li><a class="path-card fade-up" href="/scotland" data-delay="160">
                <p class="path-label">Researchers &amp; press</p>
                <h3 class="path-heading">Verify the evidence</h3>
                <p class="path-body">Policy documents, official programmes, and cited sources—everything linked so you can check claims and go deeper.</p>
                <span class="path-link" aria-hidden="true">Scottish policy →</span>
            </a></li>
        </ul>
    </div>
</section>

<section class="section" aria-labelledby="quick-help-heading">
    <div class="wrap">
        <h2 id="quick-help-heading">If you need this now, here's where to go</h2>
        <p class="section-intro">These two schemes help the most people, fastest — no long forms, no means-testing beyond what you already receive.</p>
        <div class="card-grid cols-2">
            <div class="info-card" style="margin-bottom:0">
                <div class="info-card__header">
                    <h3 class="info-card__heading">Social tariffs</h3>
                    <p class="info-card__sub">Cheaper broadband for people on benefits</p>
                </div>
                <div class="info-card__body">
                    <p>Broadband from around &pound;12.50 a month if you're on Universal Credit or another qualifying benefit. No paper proof needed — just ask your provider.</p>
                    <p><a class="btn btn-primary btn-sm" href="/get-help#social-tariffs">Check if you qualify &rarr;</a></p>
                </div>
            </div>
            <div class="info-card" style="margin-bottom:0">
                <div class="info-card__header">
                    <h3 class="info-card__heading">National Databank</h3>
                    <p class="info-card__sub">Free SIM cards with data — no address needed</p>
                </div>
                <div class="info-card__body">
                    <p>Free SIM cards with mobile data, distributed through foodbanks, libraries, and hostels. One of the only schemes available if you don't have a fixed address.</p>
                    <p><a class="btn btn-primary btn-sm" href="/get-help#national-databank">Find a distribution point &rarr;</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="audit-feature" aria-labelledby="audit-feature-heading">
    <div class="wrap audit-feature-inner">
        <div class="audit-feature-content">
            <p class="audit-feature-kicker">
                <span class="audit-feature-badge">Update · 23 November 2026</span>
            </p>
            <h2 id="audit-feature-heading" class="audit-feature-heading">Scotland finally has a digital inclusion plan. It has no budget and no targets.</h2>
            <p class="audit-feature-body">
                In 2024, Audit Scotland found no clear plan for tackling digital exclusion and no one clearly responsible. On 23 November 2026, the Scottish Government and COSLA published one, and Tom Arthur is now named as the minister responsible. That is progress. But the plan attaches no money and sets no targets, and none of its 12 actions is about broadband or mobile coverage. We'll track every action against its date.
            </p>
            <div class="audit-feature-actions">
                <a class="btn btn-primary btn-sm" href="/news-item?slug=digital-inclusion-delivery-plan-published">What's in the plan &rarr;</a>
                <a class="btn btn-ghost btn-sm" href="/accountability">Accountability tracker</a>
                <a class="btn btn-ghost btn-sm" href="https://audit.scot/uploads/2024-08/nr_240822_tackling_digital_exclusion.pdf" target="_blank" rel="noopener noreferrer">Audit Scotland report (PDF)</a>
            </div>
        </div>
        <div class="audit-feature-aside" aria-hidden="true">
            <p class="audit-feature-quote">"Our investment is also siloed and funding arrangements make it difficult to sustain activity, build capacity or scale successful approaches."</p>
            <p class="audit-feature-cite">Scottish Government and COSLA, <em>Digital Inclusion Delivery Plan 2026–2029</em></p>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="campaign-scale-heading">
    <div class="wrap">
        <p class="paths-kicker">Rather than wait for someone else to act</p>
        <h2 id="campaign-scale-heading" class="paths-heading">We're writing to everyone who can do something about it</h2>
        <p class="section-intro">Every councillor, every council Chief Executive, every council Leader, and every MSP at Holyrood — over 1,300 people in total, each asked directly what they're doing to close this gap and to say so publicly.</p>
        <div class="stat-strip">
            <div class="stat-item">
                <span class="stat-value">~1,200</span>
                <span class="stat-label">councillors</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">32</span>
                <span class="stat-label">councils — Chief Executive and Leader</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">129</span>
                <span class="stat-label">MSPs at Holyrood</span>
            </div>
        </div>
        <p style="margin-top:1.5rem"><a class="btn btn-primary" href="/accountability-campaign">See the full picture, and every reply &rarr;</a></p>
    </div>
</section>

<section class="section alt" aria-labelledby="news-heading">
    <div class="wrap">
        <h2 id="news-heading">Latest from the campaign</h2>
        <p class="section-intro">Editorial notes and pointers to official updates. For primary statistics, always check the sources linked on our Scotland and Resources pages.</p>
        <?php if ($latestNews): ?>
            <div class="home-news-grid">
                <?php foreach ($latestNews as $row): ?>
                    <article class="home-news-item">
                        <?= news_visual((string) $row['slug'], (string) $row['title'], 'home') ?>
                        <p class="meta"><time datetime="<?= e((string) $row['published_at']) ?>"><?= e(format_date((string) $row['published_at'])) ?></time></p>
                        <h3><a href="<?= e('/news-item?slug=' . rawurlencode((string) $row['slug'])) ?>"><?= e((string) $row['title']) ?></a></h3>
                        <?php if (!empty($row['summary'])): ?>
                            <p><?= e((string) $row['summary']) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <p style="margin-top: 1.75rem"><a class="btn btn-ghost" href="/news">All news &rarr;</a></p>
        <?php else: ?>
            <div class="callout">
                <p><strong>Database not connected.</strong> Import <code>schema.sql</code> and configure <code>.env</code> to show starter articles here.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="join-band" aria-labelledby="join-band-heading">
    <div class="wrap join-band-inner">
        <div>
            <h2 id="join-band-heading">Ready to get involved?</h2>
            <p>Join the mailing list and we'll let you know about events, consultations, and ways to take action. No spam—this is a volunteer campaign.</p>
        </div>
        <a class="btn btn-lg" href="/join">Join the campaign &rarr;</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
