<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/councils_data.php';

$councils = load_councils();
$stats    = council_coverage_stats();
$counts   = array_count_values(array_column($councils, 'status')) + ['strategy' => 0, 'plan' => 0, 'none' => 0, 'unknown' => 0];

$statusLabels = [
    'strategy' => ['label' => 'Standalone plan',      'class' => 'pill pill--active'],
    'plan'     => ['label' => 'Inside a wider plan',  'class' => 'pill pill--forming'],
    'none'     => ['label' => 'No plan found',        'class' => 'pill pill--seeking'],
    'unknown'  => ['label' => 'Not yet verified',     'class' => 'pill pill--unknown'],
];

$pageTitle       = 'Scotland\'s 32 councils: who has a plan to get residents online?';
$pageDescription = 'Council by council: whether each of Scotland\'s 32 councils has a plan to get residents online, and how much of the area can get fast broadband.';
$currentNav      = 'councils';

require_once __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <div class="wrap">
        <h1>Does your council have a plan to get residents online?</h1>
        <p>We read what each of Scotland's 32 councils has published. Only <?= (int) $counts['strategy'] ?> <?= $counts['strategy'] === 1 ? 'has' : 'have' ?> a standalone plan for getting residents online. Choose your council to see what we found, how good broadband coverage is there, and whether the council has answered our letters.</p>
    </div>
</header>

<div class="section">
    <div class="wrap">
        <div class="councils-map">
            <?php require_once __DIR__ . '/includes/scotland_map.php'; render_scotland_map('councils-map'); ?>
            <p class="meta">The darker the area, the more homes and businesses there cannot get gigabit broadband. Choose an area on the map, or find it in the table.</p>
        </div>

        <table class="council-table">
            <caption class="visually-hidden">Scotland's 32 councils: plan status and gigabit broadband coverage</caption>
            <thead>
                <tr>
                    <th scope="col">Council</th>
                    <th scope="col">Plan to get residents online?</th>
                    <th scope="col" class="council-table__num">Homes that can get gigabit broadband</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($councils as $c):
                    $s   = $statusLabels[$c['status']] ?? $statusLabels['unknown'];
                    $cov = $stats[council_data_name($c['name'])] ?? null;
                ?>
                <tr>
                    <th scope="row"><a href="/council/<?= e(council_slug($c['name'])) ?>"><?= e($c['name']) ?></a></th>
                    <td><span class="<?= e($s['class']) ?>"><?= e($s['label']) ?></span></td>
                    <td class="council-table__num" data-label="Gigabit broadband"><?= $cov !== null ? e(number_format((float) $cov['gigabit_pct'], 1)) . '%' : '&mdash;' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="meta" style="margin-top:1rem">Plans: checked by WIRES against each council's own documents (<a href="/accountability#councils-verified">full tracker</a>). Coverage: <?= e($stats['_meta']['source'] ?? 'Ofcom Connected Nations') ?>.</p>
    </div>
</div>

<?php
require __DIR__ . '/includes/cta-join.php';
require_once __DIR__ . '/includes/footer.php';
