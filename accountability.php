<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Who is acting on digital exclusion in Scotland?';
$pageDescription = 'A tracker of which Scottish councils have a published digital inclusion strategy, which bodies have a mandate to act and what they have delivered, and where accountability is missing.';
$currentNav      = 'accountability';

$pageOgImage    = image_asset('scotland-landscape.jpg');
$pageOgImageAlt = 'Scotland — representing the councils and bodies that should be tackling digital exclusion.';

/*
 * Status values:
 *   'strategy'  — Published standalone digital inclusion/housing/connectivity strategy
 *   'plan'      — Referenced in an existing plan (LHS, corporate plan, etc.) but not standalone
 *   'none'      — Searched; no visible strategy or plan found
 *   'unknown'   — Not yet verified — help us find out
 *
 * Last checked: date string shown to visitors
 */
$councils = [
    ['name' => 'Aberdeen City',         'status' => 'unknown', 'note' => 'Connected Aberdeen is run by the charity shmu, not the council. Council strategy not yet confirmed.',  'url' => '', 'checked' => ''],
    ['name' => 'Aberdeenshire',        'status' => 'plan',
     'note' => 'Aberdeenshire\'s Digital Strategy 2020–2025 commits to "ensuring no one is left behind" and to residents having "fast, reliable internet access at home and / or at a public building". It is a council-wide digital strategy rather than a digital inclusion plan, and its period has ended. A council officer told us in October 2026 that, as they understand it, no new digital strategy is being developed, and that its digital aims now sit within Future Aberdeenshire, the council\'s transformation strategy for 2023–2027. That document\'s digital theme is about "how we can utilise new and existing technologies to better improve efficiencies within the Council and create savings". It does not mention digital inclusion, connectivity or broadband. The council does employ a dedicated officer for digital connectivity, who helps residents apply for the Scottish Broadband Voucher Scheme: 1,189 vouchers had been used in Aberdeenshire by October 2026, which the council says is the highest take-up in Scotland. We were told the council gives residents no financial help to get online beyond pointing them to social tariffs, and relies largely on charities for digital skills support.',
     'url' => 'https://www.aberdeenshire.gov.uk/council-and-democracy/digital-strategy/',
     'checked' => 'October 2026'],
    ['name' => 'Angus',                'status' => 'plan',
     'note' => 'The Housing Service Digital Roadmap 2025–2030 includes an objective to "strengthen digital inclusion and equity" for council tenants, informed by a tenant digital skills survey in mid-2025. That covers tenants, not all residents. Angus also has a council Digital Strategy; we found no standalone digital inclusion strategy.',
     'url' => 'https://www.angus.gov.uk/sites/default/files/2025-11/Report%20314_25_Housing%20Service%20Digital%20Roadmap%202025-2030_App%201.pdf',
     'checked' => 'October 2026'],
    ['name' => 'Argyll and Bute',       'status' => 'plan',
     'note' => 'GigaPlus Argyll: community-owned infrastructure serving Colonsay, Mull, Iona, Jura and other Inner Hebrides islands, developed with Community Broadband Scotland funding. Infrastructure-focused — no standalone digital exclusion strategy found.',
     'url' => 'https://www.hie.co.uk/',
     'checked' => 'June 2026'],
    ['name' => 'Clackmannanshire',     'status' => 'none',
     'note' => 'The council\'s Digital Strategy 2019–25 covered its own digital transformation and has now run its course. A council report covering 2019–21 said a Digital Inclusion Strategy was "being developed" for Clackmannanshire; we could not find a published one. The council\'s own list of strategy documents includes a Digital Learning Strategy for schools and a 2011 ICT Strategy, but no digital inclusion strategy. Tell us if we\'ve missed it.',
     'url' => 'https://www.clacks.gov.uk/site/documents/strategies/',
     'checked' => 'October 2026'],
    ['name' => 'Dumfries and Galloway', 'status' => 'plan',
     'note' => 'The Digital and ICT Strategy 2026–2031 names "Digital Inclusion: bridging the digital divide" as a core theme and "reduced digital exclusion" as an outcome, and the council provides free public Wi-Fi in 183 of its buildings. But the strategy\'s delivery plan lists only internal actions — staff skills, AI guidance, automation, cyber security — with none aimed at getting residents online.',
     'url' => 'https://www.dumfriesandgalloway.gov.uk/council-elections/strategies-policies-plans/digital-ict-strategy',
     'checked' => 'October 2026'],
    ['name' => 'Dundee City',          'status' => 'plan',
     'note' => 'Dundee\'s Digital Strategy 2023–27 recognises "the importance of ensuring those residents who are without access, or who lack digital skills or confidence are not left behind in the fast pace of digital change". It is a council-wide digital strategy; we found no standalone digital inclusion strategy.',
     'url' => 'https://www.dundeecity.gov.uk/sites/default/files/publications/dundee_city_council_-_digital_strategy_2023-27_web.pdf',
     'checked' => 'October 2026'],
    ['name' => 'East Ayrshire',        'status' => 'plan',
     'note' => 'The council\'s digital strategy, "Our digital journey to 2027 and beyond", has a Digital Communities theme with a "Digital Inclusion Approach". The council supports the East Ayrshire Digital Access Network, a partnership providing devices, connectivity and digital skills support, and has signed the Digital Poverty Alliance\'s Charter for Digital Inclusion on the network\'s behalf. Inclusion sits within the wider digital strategy rather than a standalone plan.',
     'url' => 'https://www.east-ayrshire.gov.uk/CouncilAndGovernment/strategic-framework/digital-strategy/digital-communities/digital-inclusion/east-ayrshire-digital-access-network.aspx',
     'checked' => 'October 2026'],
    ['name' => 'East Dunbartonshire',  'status' => 'plan',
     'note' => 'The council has signed Scotland\'s Digital Inclusion Charter, pledging to understand digital exclusion and deliver on digital inclusion across the organisation. It describes digital inclusion as "a key priority" in its Digital Strategy 2024–2029. We have not yet read that strategy in full.',
     'url' => 'https://www.eastdunbarton.gov.uk/about/our-council/performance-reports/case-studies-202425/local-outcome-1-east-dunbartonshire-council-signs-up-to-scotland-s-digital-inclusion-charter-to-champion-equal-access-to-digital-services',
     'checked' => 'October 2026'],
    ['name' => 'East Lothian',          'status' => 'unknown', 'note' => '',  'url' => '', 'checked' => ''],
    ['name' => 'East Renfrewshire',     'status' => 'plan',
     'note' => 'Digital inclusion appears in the community plan, not the digital strategy. The "A Place to Grow" Delivery Plan 2026/27 has an outcome that "we will have a modern digital infrastructure to keep our residents, communities and businesses connected", to be measured by "% premises without available ultra-fast broadband connection", and an action to "provide a programme of support to increase digital inclusion for all". Both sit in an annex marked "for reference only — previously approved plan", outside the priorities chosen for this year, and no owner is named. The Digital Transformation Strategy 2025–30 (we read the published summary) is about the council\'s own systems and staff: it aims to "empower residents to self-serve wherever possible" and "reduce reliance on face-to-face and phone contact", and does not mention broadband, affordability or people who are offline. It lists as a risk that transformation "closes off access channels people rely on", adding "(None planned)".',
     'url' => 'https://eastrenfrewshire.gov.uk/media/12509/A-Place-to-Grow-delivery-plan-26-27/pdf/Place_to_Grow_Delivery_Plan_2026-2027_1.pdf?m=1783428610707',
     'checked' => 'October 2026'],
    ['name' => 'City of Edinburgh',    'status' => 'plan',
     'note' => 'The Digital and Smart City Strategy 2024–2027 was approved on 22 October 2024. The council says it has "a big ambition to make sure every resident, regardless of background or ability, has access to affordable digital services and the skills they need", and points to citywide fibre, public Wi-Fi and digital literacy work. Inclusion is one aim of a smart-city strategy, not a standalone plan.',
     'url' => 'https://edinburgh.gov.uk/news/article/14083/edinburgh-s-smart-city-strategy-to-boost-digital-inclusion-and-sustainability',
     'checked' => 'October 2026'],
    ['name' => 'Falkirk',              'status' => 'plan',
     'note' => 'The Executive approved a Digital Strategy 2026–2031 on 19 February 2026, "subject to the development of robust business cases and the availability of appropriate funding". Its "Inclusive Digital Access" section covers free SIM cards with up to six months of data for low-income residents, device lending, free Wi-Fi and drop-in help in libraries, and advice on social tariffs. Inclusion is one pillar of a wider council strategy, not a standalone plan.',
     'url' => 'https://falkirk.gov.uk/news/council/executive-to-consider-digital-strategy-20262031',
     'checked' => 'October 2026'],
    ['name' => 'Fife',                  'status' => 'unknown', 'note' => '',  'url' => '', 'checked' => ''],
    ['name' => 'Glasgow City',          'status' => 'strategy',
     'note' => 'Scotland\'s first Digital Housing Strategy 2022–2028. Evidence base found 35% of social rented households (circa 38,500) do not use home broadband. Backed by 32 RSLs covering 75% of stock. No standalone evaluation published yet.',
     'url' => 'https://www.glasgow.gov.uk/article/2692/Glasgow-s-Digital-Housing-Strategy-to-improve-housing-services-and-tackle-digital-exclusion',
     'checked' => 'June 2026'],
    ['name' => 'Highland',              'status' => 'plan',
     'note' => 'HIE and Community Broadband Scotland have supported pilots in the area including Applecross. Note: the volunteer-run Highland Community Broadband (Ullapool) closed as an organisation in April 2026 after rising costs made it unviable, but sold its network to Scotnet in May 2026, who have kept it running and upgraded it. No standalone council digital inclusion strategy identified.',
     'url' => 'https://www.ispreview.co.uk/index.php/2026/01/wireless-isp-highland-community-broadband-set-to-close-in-april-2026.html',
     'checked' => 'June 2026'],
    ['name' => 'Inverclyde',           'status' => 'plan',
     'note' => 'Digital inclusion is delivered through the council\'s Inclusive Communities service, alongside adult literacy and English-language learning. Its January 2026 annual report says more than 350 adults were supported across digital skills, literacies and numeracy. The council\'s own Digital Strategy dates from 2017. We found no standalone digital inclusion strategy.',
     'url' => 'https://www.inverclyde.gov.uk/meetings/documents/19809/05%20Inclusive%20Communities%20Annual%20Report.pdf',
     'checked' => 'October 2026'],
    ['name' => 'Midlothian',           'status' => 'plan',
     'note' => 'The Digital Transformation Strategy 2024–29 says the council wants "digital inclusivity and efficiency" at the core of what it does, and commits to keeping in-person and phone options for residents "who may experience digital exclusion". It is a strategy for the council\'s own services; we found no standalone digital inclusion strategy.',
     'url' => 'https://www.midlothian.gov.uk/download/downloads/id/4226/midlothian_digital_strategy_2024-29_pdf.pdf',
     'checked' => 'October 2026'],
    ['name' => 'Moray',                 'status' => 'unknown', 'note' => 'Ran a UK-funded Digital Infrastructure Project in 2024–26 aiming "to reduce digital poverty and exclusion". Council strategy not yet read.',  'url' => '', 'checked' => ''],
    ['name' => 'Na h-Eileanan Siar',   'status' => 'plan',
     'note' => 'The Comhairle\'s Corporate Strategy says "it is essential that high-speed digital infrastructure is available across all communities in the Outer Hebrides" and commits to "develop a local approach to digitalisation". The focus is infrastructure and the economy; we found no strategy covering digital skills or affordability for residents.',
     'url' => 'https://www.cne-siar.gov.uk/council-and-committees/strategy-and-performance/corporate-strategy/corporate-strategy-strategic-priorities-0',
     'checked' => 'October 2026'],
    ['name' => 'North Ayrshire',       'status' => 'plan',
     'note' => 'The Digital Strategy 2023 to 2028 says the council recognises "the social and economic impact of those who are digitally excluded, therefore this will be a key priority for the Council", and reports over 2,000 devices provided across North Ayrshire through Connecting Scotland. Inclusion is a priority within the council\'s digital strategy, not a standalone plan.',
     'url' => 'https://www.north-ayrshire.gov.uk/documents/digital-strategy',
     'checked' => 'October 2026'],
    ['name' => 'North Lanarkshire',     'status' => 'plan',
     'note' => 'The Digital and IT Strategy 2024–27 commits to "enhance the coverage and reach of digital networks to all homes", "tackling areas of digital exclusion, and creating markets that support affordability", and to a free public Wi-Fi network across town centres and communities. It names its owner: Katrina Hassell, Chief Officer (Business and Digital). In reply to our letter, we were told the council has connected over 950 council homes to gigabit broadband through its Connected Homes pilot, that free town-centre Wi-Fi goes live in seven towns from November 2026, and that 279 learners were supported with digital skills between April and June 2026. It also runs Digital Zones in two libraries and a Community Digital Services directory. Inclusion sits within the council\'s digital strategy rather than a standalone plan.',
     'url' => 'https://www.northlanarkshire.gov.uk/your-council/council-strategies-and-plans/council-strategies/digital-and-it-strategy',
     'checked' => 'October 2026'],
    ['name' => 'Orkney Islands',       'status' => 'plan',
     'note' => 'The council says better digital connectivity "is a key part of our Council Plan", and its staff help residents and businesses apply for the Scottish Broadband Voucher Scheme — around 940 Orkney premises were eligible in 2023. The focus is infrastructure; we found no strategy covering digital skills or affordability.',
     'url' => 'https://www.orkney.gov.uk/latest-news/digital-connectivity/',
     'checked' => 'October 2026'],
    ['name' => 'Perth and Kinross',    'status' => 'plan',
     'note' => 'Digital Perth and Kinross 2023–2027 includes an "Everyone connected" ambition: identifying and supporting people and communities at risk of digital exclusion, a Local Digital Inclusion Fund for community projects, internet-enabled devices and help to get online in community spaces, and Digital Champions. These sit within a wider council digital strategy rather than a standalone plan.',
     'url' => 'https://www.pkc.gov.uk/article/23353/Digital-Strategy-Our-digital-ambitions',
     'checked' => 'October 2026'],
    ['name' => 'Renfrewshire',         'status' => 'plan',
     'note' => 'The council says digital inclusion is "a key priority" and "central to its Digital Strategy 2025 to 2030". It supports the DigiRen Network of local organisations, Digital Champions in libraries, and a 2026 scheme asking residents to donate devices for people who need them. Inclusion sits within the council\'s digital strategy rather than a standalone plan.',
     'url' => 'https://www.renfrewshire.gov.uk/news/2026/renfrewshire-residents-encouraged-donate-devices-tackle-digital-exclusion',
     'checked' => 'October 2026'],
    ['name' => 'Scottish Borders',     'status' => 'plan',
     'note' => 'A digital strategy, "Digital Borders", presented to the council in February 2021 aimed to "widen access to digital connectivity" and "reduce social isolation and digital exclusion in our communities". The current Council Plan lists "Enhance digital and transport connectivity" as an outcome. We found no standalone digital inclusion strategy.',
     'url' => 'https://www.scotborders.gov.uk/downloads/file/12710/council-plan-2025-26',
     'checked' => 'October 2026'],
    ['name' => 'Shetland Islands',      'status' => 'unknown', 'note' => 'Built its own fibre network (Shetland Telecom, North Isles Fibre). No current digital inclusion strategy found yet.',  'url' => '', 'checked' => ''],
    ['name' => 'South Ayrshire',        'status' => 'unknown', 'note' => 'Change programme has a "Digitally confident" theme about doing more online. Digital strategy not yet read.',  'url' => '', 'checked' => ''],
    ['name' => 'South Lanarkshire',    'status' => 'plan',
     'note' => 'The council has a Digital Strategy 2022–2027, focused on making its own services easier to use online. Separately, a Digital Inclusion Group — active since 2012 and chaired by the council\'s IT service — brings partners together through community planning to help more people get online. We found no standalone published digital inclusion strategy.',
     'url' => 'https://www.southlanarkshirecommunityplanning.org/info/44/challenging_poverty/108/digital_inclusion_group',
     'checked' => 'October 2026'],
    ['name' => 'Stirling',             'status' => 'plan',
     'note' => 'The council\'s priorities for 2022–2027 include "embedding digital and physical connectivity and accelerating infrastructure development". A Digital & ICT Strategy 2026–2029 went to committee for approval in November 2025 (agenda item 17 in the papers linked here). It lists "Digital Inclusion and Skills: supporting staff and citizens with the tools and training needed to thrive in a digital-first world" as a principle, but the initiatives it sets out are for the council\'s own networks, cybersecurity, staff and schools. None is about residents\' connectivity, devices or affordability, and the covering report says "no external consultation was required". Delivery is to be monitored by the Head of Customer Service and Performance. In practice the council does more than the strategy says: its libraries offer volunteer-led "I.T. & ME" sessions and lend tablets with mobile Wi-Fi, its Advice Services run a Digital Inclusion Project, and it has a rural broadband programme. We found no published digital inclusion strategy.',
     'url' => 'https://www.stirling.gov.uk/media/wwfn2vhk/finance-economy-and-culture-committee-13-november-2025.pdf',
     'checked' => 'October 2026'],
    ['name' => 'West Dunbartonshire',  'status' => 'plan',
     'note' => 'The Strategic Plan 2022–2027 says the council and its partners "need residents to have access to fast broadband". Its libraries won £11,575 in 2025 for a project to address digital exclusion. The council\'s Digital Strategy page is no longer available on its website, and we found no digital inclusion strategy.',
     'url' => 'https://www.west-dunbarton.gov.uk/media/4322598/strategic-plan-2022-27.pdf',
     'checked' => 'October 2026'],
    ['name' => 'West Lothian',          'status' => 'unknown', 'note' => 'Customer Strategy 2023–2028 keeps face-to-face and phone channels. No digital inclusion plan found yet.',  'url' => '', 'checked' => ''],
];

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
                    <p>Ofcom has the power to require ISPs to offer social tariffs and to monitor take-up. Only 1 in 12 eligible households currently use the social tariff they are entitled to, and 70% of people on benefits have never heard of them. Ofcom has published data on this but has not used regulatory powers to mandate active promotion by providers.</p>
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
                        <strong class="council-entry__name"><?= e($c['name']) ?></strong>
                        <span class="<?= e($sc['class']) ?>"><?= e($sc['label']) ?></span>
                        <?php if (!empty($c['checked'])): ?>
                            <span class="council-entry__date">Checked <?= e($c['checked']) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($c['note'])): ?>
                        <p class="council-entry__note"><?= e($c['note']) ?></p>
                        <?php if (!empty($c['url'])): ?>
                            <a class="btn btn-ghost btn-sm" href="<?= e($c['url']) ?>"<?= external_link_attrs($c['url']) ?>>View source &rarr;</a>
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
                    <strong><?= e($c['name']) ?></strong>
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
