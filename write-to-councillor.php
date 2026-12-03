<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/line_art.php';

$pageTitle       = 'Write to Your Councillor — Free Template Letter';
$pageDescription = 'A free, ready-to-use template letter about broadband access and digital inclusion. Personalise it in minutes and send it straight to your councillor via WriteToThem.com.';
$currentNav      = 'involved';


$sidebarRelated = [
    ['href' => '/accountability-campaign', 'label' => 'Full campaign overview'],
    ['href' => '/councillor-statements', 'label' => 'Councillor statements'],
    ['href' => '/council-replies','label' => 'Council replies'],
    ['href' => '/get-involved',  'label' => 'Get involved'],
    ['href' => '/scotland',      'label' => 'Scottish policy'],
    ['href' => '/why-it-matters','label' => 'Why it matters'],
    ['href' => '/resources',     'label' => 'Resources & references'],
];

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap">
        <h1>Write to your councillor</h1>
        <p>Personalise the template below, copy it, then send it through WriteToThem.com — a free service that finds your local councillors and delivers your message. The whole thing takes about five minutes.</p>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="page-layout" style="padding-top:0">

        <div class="prose">

            <div class="info-card" style="margin-bottom:2rem">
                <div class="info-card__header">
                    <h2 class="info-card__heading">Why writing works</h2>
                    <p class="info-card__sub">Elected officials respond to constituent contact</p>
                </div>
                <div class="info-card__body">
                    <p>Councillors are accountable to the people who live in their ward. A specific, well-evidenced question — especially one that includes links to official policy — is hard to ignore, and the response becomes public record that you can follow up on.</p>
                    <p>You don't need to be an expert. Asking a simple question, as a constituent, is enough to put broadband access on the record at your council.</p>
                </div>
            </div>

            <h2 class="step-heading"><?= line_art('pen', 'step-heading__art') ?><span>1. Personalise your letter</span></h2>
            <p>Fill in the fields below. The template updates as you type — nothing is sent until you copy and paste it into WriteToThem.com yourself.</p>

            <div class="letter-form">
                <div class="letter-form__row">
                    <label class="letter-form__label" for="your-name">Your name</label>
                    <input class="letter-form__input" id="your-name" type="text" placeholder="e.g. Morag MacDonald" autocomplete="name">
                </div>
                <div class="letter-form__row">
                    <label class="letter-form__label" for="council-area">Your council area</label>
                    <input class="letter-form__input" id="council-area" type="text" placeholder="e.g. Highland, Dundee City, Glasgow City">
                </div>
                <div class="letter-form__row">
                    <label class="letter-form__label" for="postcode">Your postcode</label>
                    <input class="letter-form__input" id="postcode" type="text" placeholder="e.g. IV3 5QA" autocomplete="postal-code">
                    <p class="letter-form__hint">Used in the letter sign-off only — not shared with us.</p>
                </div>
                <div class="letter-form__row">
                    <label class="letter-form__label" for="specific-issue">Specific local issue <span style="font-weight:400;text-transform:none">(optional)</span></label>
                    <textarea class="letter-form__input" id="specific-issue" rows="3"
                        placeholder="e.g. Our street only has one provider and speeds drop below 5 Mbps. The school gate has no mobile signal."></textarea>
                    <p class="letter-form__hint">Leave blank to use the general opening. Adding a local example makes the letter more powerful.</p>
                </div>
            </div>

            <h2 class="step-heading"><?= line_art('copy', 'step-heading__art') ?><span>2. Copy your letter</span></h2>
            <p>The letter below updates as you fill in the form above.</p>

            <div class="letter-output-wrap">
                <textarea class="letter-output" id="letter-output" readonly aria-label="Your personalised letter — copy this text"></textarea>
                <div class="letter-output-actions">
                    <button class="btn btn-primary" id="copy-btn" type="button">Copy to clipboard</button>
                    <span class="letter-output-hint">Then paste into WriteToThem.com</span>
                </div>
            </div>

            <h2 class="step-heading"><?= line_art('send', 'step-heading__art') ?><span>3. Find your councillor and send</span></h2>

            <div class="councillor-routes">
                <a class="councillor-route" href="https://www.writetothem.com/"<?= external_link_attrs('https://www.writetothem.com/') ?>>
                    <strong>WriteToThem.com</strong>
                    <span>Enter your postcode to find all your local councillors and send your letter — free, delivered directly.</span>
                </a>
                <a class="councillor-route" href="https://www.mygov.scot/contact-local-council"<?= external_link_attrs('https://www.mygov.scot/contact-local-council') ?>>
                    <strong>Find your local council</strong>
                    <span>Official Scottish Government directory of all 32 local authorities — find your council's site to look up your councillors.</span>
                </a>
                <a class="councillor-route" href="https://www.theyworkforyou.com/"<?= external_link_attrs('https://www.theyworkforyou.com/') ?>>
                    <strong>TheyWorkForYou.com</strong>
                    <span>Find your MSPs and MPs by postcode — useful if you want to raise this at Holyrood or Westminster too.</span>
                </a>
            </div>

            <div class="pull-quote" style="margin-top:2rem">
                <p>"The response becomes public record. Ask the question, then follow it up."</p>
            </div>

            <h2 class="step-heading"><?= line_art('reply', 'step-heading__art') ?><span>What to do with the response</span></h2>
            <ul>
                <li>Share it with your community group or WIRES local group.</li>
                <li>If the answer is evasive, submit a follow-up question at the next full council meeting.</li>
                <li>If you find something significant — a scheme not being advertised, a gap in provision — <a href="/contact">tell us</a> and we may be able to amplify it.</li>
            </ul>

            <h2 id="cosla-letter" style="margin-top:3.5rem">Write to COSLA and the Scottish Government about "No-One Left Behind"</h2>
            <p>
                In August 2024, Audit Scotland found Scotland's digital inclusion strategy has no clear action plan and no defined accountability. The commitment to "No-One Left Behind" exists on paper. The delivery does not. COSLA and the Scottish Government were asked to publish a clear plan with defined leadership by end of 2024/25. No such plan has been published.
            </p>
            <p>You can write directly to ask what that plan is — and when it will appear. Use the template below.</p>

            <div class="info-card" style="margin-bottom:1.5rem">
                <div class="info-card__header">
                    <h3 class="info-card__heading">Who to write to</h3>
                    <p class="info-card__sub">Three routes — use one or all</p>
                </div>
                <div class="info-card__body">
                    <ul>
                        <li><strong>Your MSP</strong> — find them at <a href="https://www.theyworkforyou.com/"<?= external_link_attrs('https://www.theyworkforyou.com/') ?>>TheyWorkForYou.com</a> by postcode. Ask them to raise the Audit Scotland findings with the Cabinet Secretary for Digital.</li>
                        <li><strong>COSLA directly</strong> — <a href="https://www.cosla.gov.uk/contact-us"<?= external_link_attrs('https://www.cosla.gov.uk/contact-us') ?>>cosla.gov.uk/contact-us</a>. Mark it for the attention of the Digital Office.</li>
                        <li><strong>Scottish Government</strong> — write to the Cabinet Secretary for Digital via the Scottish Parliament contact system or the Scottish Government public correspondence address.</li>
                    </ul>
                </div>
            </div>

            <div class="letter-output-wrap">
                <textarea class="letter-output" id="cosla-letter-output" readonly aria-label="Template letter to COSLA and Scottish Government" style="min-height:480px">Subject: "No-One Left Behind" — request for published action plan following Audit Scotland findings

Dear [name / To whom it may concern],

I am writing about the Scottish Government and COSLA's commitment to "No-One Left Behind" — the digital inclusion pillar of Scotland's Digital Strategy.

In August 2024, Audit Scotland published Tackling Digital Exclusion, which found that approximately one in six Scottish adults remains digitally excluded, and that since the pandemic-era Connecting Scotland programme, momentum has stalled and leadership has weakened. Most significantly, Audit Scotland found that there is no clear action plan for reducing digital exclusion, and that it is unclear who is responsible for delivery across Scottish Government, COSLA, and the third sector.

Audit Scotland called on Scottish Government and COSLA to develop a clear action plan, with defined leadership and accountability, by the end of 2024/25.

I am not aware that such a plan has been published. I would like to ask:

1. Has a clear action plan for reducing digital exclusion been published in response to the Audit Scotland recommendations? If so, where can I find it?

2. Who is now the named accountable lead for delivery of the "No-One Left Behind" commitment, within both Scottish Government and COSLA?

3. What specific, measurable actions are being taken in 2025/26 to reduce the number of Scottish adults who are digitally excluded?

Audit Scotland is Scotland's independent public spending watchdog. Its August 2024 findings represent a significant accountability failure on a stated national commitment. I would welcome a substantive response.

Yours sincerely,

[Your name]
[Your postcode / organisation if applicable]
</textarea>
                <div class="letter-output-actions">
                    <button class="btn btn-primary" id="cosla-copy-btn" type="button">Copy to clipboard</button>
                    <span class="letter-output-hint">Then send via the contact routes above</span>
                </div>
            </div>

            <p class="meta">
                Source: <a href="https://audit.scot/uploads/2024-08/nr_240822_tackling_digital_exclusion.pdf"<?= external_link_attrs('https://audit.scot/uploads/2024-08/nr_240822_tackling_digital_exclusion.pdf') ?>>Audit Scotland — Tackling Digital Exclusion, August 2024 (PDF)</a>
            </p>

        </div><!-- /prose -->

        <?php require __DIR__ . '/includes/sidebar-campaign.php'; ?>

        </div>
    </div>
</div>

<script>
(function () {
    var defaultIssue = 'I am concerned that many residents still lack affordable, reliable internet access — making it harder to access services, work, learn, and stay in touch with family.';

    function val(id) {
        var el = document.getElementById(id);
        return el ? el.value.trim() : '';
    }

    function updateTemplate() {
        var name     = val('your-name')      || '[Your name]';
        var area     = val('council-area')   || '[Your council area]';
        var postcode = val('postcode')       || '[Your postcode]';
        var issue    = val('specific-issue') || defaultIssue;

        var letter = [
            'Subject: Connectivity and broadband access in ' + area + ' — constituent question',
            '',
            'Dear Councillor,',
            '',
            'I am a constituent in ' + area + ' writing about broadband access and digital inclusion in our community.',
            '',
            issue,
            '',
            'I would like to ask:',
            '',
            '1. Which parts of ' + area + ' still lack superfast broadband, and what is the current timeline for the R100 programme to reach them?',
            '2. How is the council helping residents find and access social tariffs and other schemes that can reduce the cost of broadband?',
            '3. What digital inclusion support — through libraries, community centres, or partner organisations — is available locally, and is it adequately resourced?',
            '',
            'I believe affordable internet access is as essential as water and heating. I would welcome a response on what ' + area + ' Council is doing to close these gaps.',
            '',
            'Yours sincerely,',
            '',
            name,
            postcode,
        ].join('\n');

        var output = document.getElementById('letter-output');
        if (output) output.value = letter;
    }

    ['your-name', 'council-area', 'postcode', 'specific-issue'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('input', updateTemplate);
    });

    var copyBtn = document.getElementById('copy-btn');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var output = document.getElementById('letter-output');
            if (!output) return;
            navigator.clipboard.writeText(output.value).then(function () {
                copyBtn.textContent = 'Copied!';
                setTimeout(function () { copyBtn.textContent = 'Copy to clipboard'; }, 2200);
            }).catch(function () {
                output.select();
                document.execCommand('copy');
                copyBtn.textContent = 'Copied!';
                setTimeout(function () { copyBtn.textContent = 'Copy to clipboard'; }, 2200);
            });
        });
    }

    updateTemplate();

    /* COSLA letter copy button */
    var coslaCopyBtn = document.getElementById('cosla-copy-btn');
    var coslaOut     = document.getElementById('cosla-letter-output');
    if (coslaCopyBtn && coslaOut) {
        coslaCopyBtn.addEventListener('click', function () {
            navigator.clipboard.writeText(coslaOut.value).then(function () {
                coslaCopyBtn.textContent = 'Copied!';
                setTimeout(function () { coslaCopyBtn.textContent = 'Copy to clipboard'; }, 2200);
            }).catch(function () {
                coslaOut.select();
                document.execCommand('copy');
                coslaCopyBtn.textContent = 'Copied!';
                setTimeout(function () { coslaCopyBtn.textContent = 'Copy to clipboard'; }, 2200);
            });
        });
    }
})();
</script>

<?php
$ctaHeading = 'Taken action? Tell us what happened.';
$ctaBody    = 'Responses from COSLA or Scottish Government — even evasive ones — are useful intelligence for the campaign. Join WIRES and share what you find.';
require __DIR__ . '/includes/cta-join.php';
require_once __DIR__ . '/includes/footer.php';
?>
