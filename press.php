<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Press and media';
$pageDescription = 'For journalists: the latest WIRES press note, sourced figures for all 32 Scottish council areas, and how to reach us.';
$currentNav      = 'press';

$sidebarRelated = [
    ['href' => '/figures',     'label' => 'Figures & sources'],
    ['href' => '/councils',    'label' => 'Figures for your council area'],
    ['href' => '/news',        'label' => 'News'],
    ['href' => '/corrections', 'label' => 'Corrections'],
    ['href' => '/about',       'label' => 'About WIRES'],
];

$ofcomReport = 'https://www.ofcom.org.uk/phones-and-broadband/coverage-and-speeds/connected-nations-2026/nations-reports-2026';
$ofcomData   = 'https://www.ofcom.org.uk/phones-and-broadband/coverage-and-speeds/connected-nations-2026/data-downloads-2026';
$ofcomLetter = 'https://www.ofcom.org.uk/siteassets/resources/documents/about-ofcom/public-correspondence/2026/letter-to-dcms-on-broadband-affordability-and-social-tariffs.pdf';
$plan        = 'https://www.gov.scot/publications/digital-inclusion-action-plan/';

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap">
        <h1>Press and media</h1>
        <p>For journalists and researchers. Every figure we publish is traced to its original source, and you are welcome to quote anything on this site with a credit to <?= e(SITE_BRAND) ?>.</p>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="page-layout" style="padding-top:0">
        <div class="prose">

            <h2>Contact</h2>
            <p>William Ellis, <a href="mailto:hello@wires.org.uk">hello@wires.org.uk</a>, or use the <a href="/contact">contact form</a>. We aim to reply the same day.</p>

            <h2>What we can give you</h2>
            <ul>
                <li><a href="/councils"><strong>Figures for all 32 council areas</strong></a>: broadband coverage, and whether each council has a plan to get residents online.</li>
                <li><a href="/figures"><strong>Every statistic we use, with its source</strong></a>, and a public <a href="/corrections">corrections log</a>.</li>
                <li><a href="/accountability"><strong>Who is responsible for what</strong></a>, and what each body has done.</li>
                <li><a href="/council-replies"><strong>Which councils have answered our letters</strong></a>, and which have not.</li>
            </ul>

            <article class="press-note" aria-labelledby="press-note-heading">
                <p class="press-note__meta">Press note &middot; For immediate release &middot; 3 December 2026</p>
                <h2 id="press-note-heading">Rural Scotland still far behind on fast broadband, as the schemes meant to close the gap shut</h2>

                <p>New Ofcom figures show that gigabit broadband is available to 92% of urban homes in Scotland but only 60% of rural ones. In four council areas, about a third or fewer of homes and businesses can get it:</p>
                <ul>
                    <li><a href="/council/orkney-islands">Orkney Islands</a>: 33%</li>
                    <li><a href="/council/argyll-and-bute">Argyll and Bute</a>: 30%</li>
                    <li><a href="/council/na-h-eileanan-siar">Na h-Eileanan Siar</a>: 25%</li>
                    <li><a href="/council/shetland-islands">Shetland Islands</a>: 20%</li>
                </ul>
                <p>In Renfrewshire the figure is 97%.</p>

                <p>The figures come from Ofcom's Connected Nations 2026 report for Scotland, published on 1 December. They show real progress: full fibre now reaches 78% of Scottish homes, up seven percentage points in a year, and rural coverage grew faster than urban.</p>

                <p>But the routes for the homes still left out are closing:</p>
                <ul>
                    <li><strong>Both broadband voucher schemes have shut to new applicants.</strong> The Scottish Broadband Voucher Scheme, worth up to £5,000 a property, closed on 20 November 2026. The UK Gigabit Broadband Voucher Scheme closed to new projects on 31 August 2026.</li>
                    <li><strong>Ofcom's answer for the hardest-to-reach homes is satellite.</strong> Around 9,000 premises in Scotland cannot get a "decent" 10 Mbps connection from any fixed or wireless network. Ofcom says satellite services now mean virtually all could, in principle, get one. It notes the cheapest package "starts at £40/month", with hardware extra.</li>
                    <li><strong>Cheaper deals for people on benefits are not working as a safety net.</strong> In a letter to the UK Government on 19 November, Ofcom said only around a third (34%) of eligible people know social tariffs exist, and fewer than 10% use one. BT's has risen from £20 to £25 a month. Ofcom said existing social tariffs "do not fully meet the needs" of people on the lowest incomes, and that it has no power to require providers to offer them.</li>
                    <li><strong>Scotland's new national plan does not cover connectivity.</strong> The Digital Inclusion Delivery Plan, published by the Scottish Government and COSLA on 23 November, has 12 actions. None is about broadband or mobile coverage, and the plan has no budget and no targets.</li>
                </ul>

                <blockquote class="council-quote">
                    <p>&ldquo;These figures show the networks are getting better, and that is welcome. But they also show who is being left until last. If you live in Shetland or the Western Isles, the vouchers have closed, the national plan has nothing to say about your connection, and the regulator's answer is a satellite dish at forty pounds a month. We would not accept that for water or roads. Internet access is essential infrastructure now, and it should be treated like it.&rdquo;</p>
                    <footer>William Ellis, <?= e(SITE_BRAND) ?></footer>
                </blockquote>

                <p>Of the 25 councils whose plans <?= e(SITE_BRAND) ?> could verify, one (Glasgow) has a standalone strategy for getting residents online. <a href="/councils">Find your area &rarr;</a></p>

                <h3>Notes to editors</h3>
                <ol>
                    <li><?= e(SITE_BRAND) ?> (Web Infrastructure Rights for Everyone in Scotland) is an independent, volunteer-led campaign for affordable, reliable connectivity as essential public infrastructure.</li>
                    <li>Ofcom, <a href="<?= e($ofcomReport) ?>"<?= external_link_attrs($ofcomReport) ?>><em>Connected Nations 2026: Scotland report</em></a>, 1 December 2026, using data from July 2026. The urban, rural and national figures are for residential premises.</li>
                    <li>The council-area figures are from <a href="<?= e($ofcomData) ?>"<?= external_link_attrs($ofcomData) ?>>Ofcom's local authority data</a> for July 2026 and cover all premises (homes and businesses), rounded to the nearest whole number.</li>
                    <li><a href="<?= e($ofcomLetter) ?>"<?= external_link_attrs($ofcomLetter) ?>>Ofcom's letter to Ian Murray MP</a> on broadband affordability and social tariffs, 19 November 2026.</li>
                    <li>Scottish Government and COSLA, <a href="<?= e($plan) ?>"<?= external_link_attrs($plan) ?>><em>Digital Inclusion Delivery Plan 2026–2029</em></a>. <a href="/news-item?slug=digital-inclusion-delivery-plan-published">Our analysis</a>.</li>
                </ol>
            </article>

            <h2>About <?= e(SITE_BRAND) ?></h2>
            <p><?= e(SITE_BRAND) ?> argues that internet access is essential infrastructure, like roads and water, and should be treated that way. We help people find cheaper ways to get online, publish the evidence, and track what the Scottish Government, councils and regulators are doing about it. We are volunteer-led, independent and non-party. <a href="/about">More about us &rarr;</a></p>

        </div><!-- /prose -->

        <?php require __DIR__ . '/includes/sidebar-campaign.php'; ?>

        </div><!-- /page-layout -->
    </div>
</div>

<?php
require __DIR__ . '/includes/cta-join.php';
require_once __DIR__ . '/includes/footer.php';
