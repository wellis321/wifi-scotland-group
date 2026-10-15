<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Becoming an organisation';
$pageDescription = 'WIRES is run by one volunteer, with no legal form and no money. Here are the options I looked at, what I chose and why, how WIRES will be funded, and the plan to get there.';
$currentNav      = 'becomingorganisation';

$pageOgImage    = image_asset('card-community.jpg');
$pageOgImageAlt = 'People in a community meeting — representing WIRES growing from one volunteer into an organisation.';

$sidebarRelated = [
    ['href' => '/about',        'label' => 'About WIRES'],
    ['href' => '/landscape',    'label' => 'Why WIRES exists'],
    ['href' => '/get-involved', 'label' => 'Get involved'],
    ['href' => '/contact',      'label' => 'Contact us'],
];

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap">
        <h1>WIRES is one person. That has to change.</h1>
        <p>Right now WIRES has no legal form, no bank account and no money. It's me, working as a volunteer. This page sets out the options I looked at, what I've chosen and why, how WIRES will be funded, and what happens next.</p>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="page-layout" style="padding-top:0">

        <div class="prose">

            <div class="campaign-statement-card" aria-hidden="true">
                <p class="campaign-statement-card__line1">The plan</p>
                <p class="campaign-statement-card__line2">A group first.<br>A charity next.</p>
            </div>

            <h2>Where WIRES is now</h2>
            <p>I started WIRES because nobody was campaigning, in public, for connectivity to be treated as essential infrastructure in Scotland. Since then I've written to <a href="/accountability-campaign">over 1,450 elected representatives and council leaders</a>, published every reply, made a <a href="/news-item?slug=wires-cma-submission-bt-talktalk">submission to the competition regulator</a>, and built the <a href="/accountability">accountability tracker</a>.</p>
            <p>All of that has been done by one volunteer with no budget. That works for a while. It doesn't work for long, for four reasons:</p>
            <ul>
                <li><strong>Accountability.</strong> A campaign that asks councils for a named person in charge should have more than one person in charge of itself.</li>
                <li><strong>Money.</strong> I can't accept a donation or a grant properly without a bank account in WIRES's name, and funders won't give to one person.</li>
                <li><strong>Trust.</strong> People and organisations are more willing to work with a group that has a constitution, a committee and published accounts.</li>
                <li><strong>Survival.</strong> If WIRES depends on me alone, it ends when I stop. It needs to outlast any one person.</li>
            </ul>

            <h2>The options I looked at</h2>
            <p>People often ask whether WIRES should be a charity or a social enterprise. Here is what each would mean for a campaign like this one, under Scottish law.</p>

            <div class="info-card" style="margin-bottom:1.5rem">
                <div class="info-card__header">
                    <h3 class="info-card__heading">A community group with a constitution</h3>
                    <p class="info-card__sub">The first step</p>
                </div>
                <div class="info-card__body">
                    <p>Legally this is an "unincorporated association": a group of people who agree a written constitution and elect a committee. It costs nothing, can be done in a single meeting, and is what most funders ask for as a minimum. Nothing needs to be registered.</p>
                    <p>The catch is that the group isn't a separate legal body, so the committee can be personally responsible for its debts. The simple way to manage that: no contracts or commitments the group can't pay for out of money it already holds.</p>
                </div>
            </div>

            <div class="info-card" style="margin-bottom:1.5rem">
                <div class="info-card__header">
                    <h3 class="info-card__heading">A Scottish charity (a SCIO)</h3>
                    <p class="info-card__sub">Where WIRES is heading</p>
                </div>
                <div class="info-card__body">
                    <p>A Scottish Charitable Incorporated Organisation is a charity with its own legal identity, registered with OSCR, the Scottish Charity Regulator. Registering is free. It needs at least three trustees, it protects them from personal liability, and it opens up the widest range of funders. Charities can also claim Gift Aid, which adds 25p to every £1 a UK taxpayer gives.</p>
                    <p>Many people assume a charity can't campaign. In Scotland, it can. OSCR's guidance says:</p>
                    <div class="pull-quote">
                        <p>"Campaigning, for example to change the law or the policy of public bodies, can be a charity's main activity as long as it is advancing its charitable purposes, and political campaigning does not become a purpose in itself."</p>
                        <cite><a href="https://www.oscr.org.uk/guidance-and-forms/meeting-the-charity-test-guidance/party-political-purposes/"<?= external_link_attrs('https://www.oscr.org.uk/guidance-and-forms/meeting-the-charity-test-guidance/party-political-purposes/') ?>>OSCR, Party political purposes</a></cite>
                    </div>
                    <p>That's the important part. WIRES's purposes would have to be charitable ones, such as relieving people in financial hardship, or advancing citizenship and human rights. Campaigning would be how WIRES pursues them, not the purpose itself. A charity can never support or oppose a political party, but WIRES is non-party already. Scotland's <a href="https://www.povertyalliance.org/"<?= external_link_attrs('https://www.povertyalliance.org/') ?>>Poverty Alliance</a> is a registered charity that campaigns on policy every day.</p>
                    <p>The costs are time and openness. OSCR says applications can take more than 100 days. Once registered, WIRES would file accounts and an annual report every year, and the names of its trustees would be public. I think that openness is a good thing for a campaign that asks others to be accountable.</p>
                </div>
            </div>

            <div class="info-card" style="margin-bottom:1.5rem">
                <div class="info-card__header">
                    <h3 class="info-card__heading">A company limited by guarantee (not a charity)</h3>
                    <p class="info-card__sub">The fallback</p>
                </div>
                <div class="info-card__body">
                    <p>This is a not-for-profit company with members instead of shareholders. It's what <a href="https://home.38degrees.org.uk/"<?= external_link_attrs('https://home.38degrees.org.uk/') ?>>38 Degrees</a>, <a href="https://positivemoney.org/"<?= external_link_attrs('https://positivemoney.org/') ?>>Positive Money</a> and Scotland's <a href="https://www.commonweal.scot/"<?= external_link_attrs('https://www.commonweal.scot/') ?>>Common Weal</a> use. It can be set up in a day, costs £100 to register at Companies House plus £50 a year, protects its directors from personal liability, and puts no limits on campaigning.</p>
                    <p>The downsides: no Gift Aid, and a smaller pool of funders. Some of Scotland's biggest trusts, including the Robertson Trust, won't fund companies that aren't charities. If OSCR's rules turn out to be a poor fit for what WIRES does, this is the route it would take.</p>
                </div>
            </div>

            <div class="info-card" style="margin-bottom:1.5rem">
                <div class="info-card__header">
                    <h3 class="info-card__heading">A social enterprise or Community Interest Company</h3>
                    <p class="info-card__sub">Not right for WIRES</p>
                </div>
                <div class="info-card__body">
                    <p>A social enterprise is a business that trades to fund a social purpose. WIRES doesn't sell anything, and shouldn't: its independence depends on not having anything to sell.</p>
                    <p>The usual legal form for a social enterprise is a Community Interest Company (CIC), and the law rules it out for WIRES. The <a href="https://www.legislation.gov.uk/uksi/2005/1788/regulation/3"<?= external_link_attrs('https://www.legislation.gov.uk/uksi/2005/1788/regulation/3') ?>>CIC regulations</a> say that promoting changes in law or public policy is to be treated as not benefiting the community, unless it is only incidental to other work. Campaigning for policy change is WIRES's main work, not a side activity. The CIC Regulator lists "a political campaigning organisation" among those that can't become a CIC.</p>
                </div>
            </div>

            <h2>What I've decided</h2>
            <p>This will happen in two stages. First, WIRES becomes a properly constituted community group with a committee and a bank account. That's quick and free, and it means WIRES can work with funders and partners straight away. Then, during 2027, the committee will take advice and apply to become a Scottish charity (a SCIO), with charitable purposes built around ending digital exclusion and campaigning as the main way of pursuing them.</p>
            <p>If the advice is that the charity rules would get in the way of honest campaigning, WIRES will become a not-for-profit company instead, as 38 Degrees and Common Weal have done. Either way, the decision and the reasons will be published here.</p>

            <h2>How WIRES will be funded</h2>
            <p>WIRES doesn't cost much to run: website hosting, email, printing and travel. Even so, where the money comes from matters as much as how much there is. These are the rules I'm setting, and they'll be written into the constitution:</p>
            <ul>
                <li><strong>No government money.</strong> WIRES holds the Scottish and UK governments and councils to account, so it won't take their grants. I do consider National Lottery funding acceptable: it comes from people who play the Lottery, not from taxes, and the National Lottery Community Fund says its grant decisions are taken independently of government.</li>
                <li><strong>No money from the companies WIRES campaigns about.</strong> That means no funding from broadband, mobile or telecoms companies, or from programmes they pay for. WIRES criticises their prices and their social tariffs, and needs to keep doing that.</li>
                <li><strong>People first.</strong> The aim is for WIRES to be funded mainly by small, regular donations from people who want it to exist. That's the model Common Weal uses.</li>
                <li><strong>Everything in public.</strong> WIRES will publish the name of every organisation that funds it, every single donation over £500, and its accounts every year.</li>
            </ul>
            <p>Once WIRES is constituted, these are the grants it will apply for first. All three are open to new community groups:</p>
            <ul>
                <li><a href="https://www.tnlcommunityfund.org.uk/funding/funding-programmes/national-lottery-awards-for-all-scotland"<?= external_link_attrs('https://www.tnlcommunityfund.org.uk/funding/funding-programmes/national-lottery-awards-for-all-scotland') ?>>National Lottery Awards for All Scotland</a>: £300 to £20,000. It will fund projects that are mainly about campaigning, as long as they aren't party political.</li>
                <li><a href="https://www.jrrt.org.uk/apply-for-a-grant/"<?= external_link_attrs('https://www.jrrt.org.uk/apply-for-a-grant/') ?>>Joseph Rowntree Reform Trust</a>: small grants of up to £10,000, at any time. It's one of very few funders that supports campaigns that aren't charities, though its focus is democracy and accountability, so WIRES will need to show where it fits.</li>
                <li><a href="https://www.therobertsontrust.org.uk/funding/types-of-funding/wee-grants"<?= external_link_attrs('https://www.therobertsontrust.org.uk/funding/types-of-funding/wee-grants') ?>>The Robertson Trust Wee Grants</a>: up to £5,000 for small groups that support people affected by poverty. It would fund WIRES's work helping people find cheaper broadband, not its lobbying.</li>
            </ul>

            <h2>The plan, step by step</h2>
            <p>This is what happens next, and roughly when. I'll keep this list up to date as each step is done.</p>

            <ol class="step-list">
                <li class="step-item">
                    <div>
                        <h3>Find two more people to run WIRES with me <span class="pill pill--forming">Now</span></h3>
                        <p>Nearly every funder needs a committee of at least three people who aren't related to each other, and so does a charity. This is the most important step, and the one I need help with. A treasurer would be especially welcome.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div>
                        <h3>Get free advice <span class="pill pill--forming">Now</span></h3>
                        <p>Scotland has free support for new groups: every council area has a <a href="https://tsi.scot/tsi-directory/"<?= external_link_attrs('https://tsi.scot/tsi-directory/') ?>>Third Sector Interface</a>, and <a href="https://scvo.scot/support/setting-up/structure"<?= external_link_attrs('https://scvo.scot/support/setting-up/structure') ?>>SCVO</a> publishes free model constitutions. I'll use both before writing anything new.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div>
                        <h3>Adopt a constitution at the first meeting <span class="pill">By December 2026</span></h3>
                        <p>A short written constitution: what WIRES is for, who can join, how the committee is elected, and how decisions are made. It will include the funding rules above, so they can't quietly change later.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div>
                        <h3>Open a bank account in WIRES's name <span class="pill">By January 2027</span></h3>
                        <p>Every payment will need two people who aren't related to sign it off. Once it's open, I'll add a way to donate to this site.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div>
                        <h3>Apply for the first grants <span class="pill">Early 2027</span></h3>
                        <p>Starting with the three funders above. Every grant WIRES receives will be listed on this page.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div>
                        <h3>Stay on the right side of election law <span class="pill">Before May 2027</span></h3>
                        <p>Scotland's council elections are on 6 May 2027. WIRES will keep publishing what councillors say, but will never tell anyone how to vote. Where Scottish law requires it, WIRES's online campaign material will carry an imprint: a short line saying who published it and where. WIRES spends far less than the level that would mean registering with the Electoral Commission, and I'll keep checking that it stays that way.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div>
                        <h3>Decide: charity or company <span class="pill">Summer 2027</span></h3>
                        <p>With advice, the committee will draft charitable purposes and test them against OSCR's rules. Then it makes the call, and the reasons are published here.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div>
                        <h3>Register <span class="pill">By the end of 2027</span></h3>
                        <p>Either an application to OSCR or registration at Companies House, with the community group's money and work moving across to the new organisation.</p>
                    </div>
                </li>
            </ol>

            <div class="info-card" style="margin-top:2rem">
                <div class="info-card__header">
                    <h2 class="info-card__heading">Can you help WIRES get there?</h2>
                    <p class="info-card__sub">This is where it stops being one person</p>
                </div>
                <div class="info-card__body">
                    <p><strong>Join the committee.</strong> If you live in Scotland, care about this, and can give a few hours a month, I'd like to hear from you. Experience of running a group, keeping accounts, charity law or fundraising would all help, but none of it is essential.</p>
                    <p><strong>Funders and partners.</strong> If your organisation funds or supports campaigns like this, and the funding rules above work for you, please get in touch.</p>
                    <p><a class="btn btn-primary btn-sm" href="/contact">Get in touch &rarr;</a></p>
                </div>
            </div>

            <p class="meta">William Ellis, founder of WIRES. Last updated 15 October 2026. Sources for every fee, threshold and grant amount on this page are on the <a href="/figures">figures and sources</a> page.</p>

        </div><!-- /prose -->

        <?php require __DIR__ . '/includes/sidebar-campaign.php'; ?>

        </div>
    </div>
</div>

<?php
$ctaHeading = 'Help WIRES outlast its founder';
$ctaBody    = 'Join the campaign to hear when WIRES holds its first meeting, opens for donations, or needs a hand.';
require __DIR__ . '/includes/cta-join.php';
require_once __DIR__ . '/includes/footer.php';
?>
