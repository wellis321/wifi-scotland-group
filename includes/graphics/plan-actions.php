<?php
/*
 * Graphic: the 12 actions in the Digital Inclusion Delivery Plan 2026–2029, and how
 * many of them have a budget figure, a numeric target, or cover connectivity (none).
 * Checked against the published plan (see includes/figures_data.php).
 */
declare(strict_types=1);

$planActions = [
    ['1.1', 'Digital Inclusion Policy Hub',        'gov'],
    ['1.2', 'Future funding and partnerships',     'gov'],
    ['1.3', 'Digital skills',                      'gov'],
    ['1.4', 'Care-experienced young people',       'gov'],
    ['1.5', 'Collaboration and shared learning',   'dia'],
    ['2.1', 'Evidence gathering inside government','gov'],
    ['2.2', 'Seven-council pilot of local plans',  'dia'],
    ['2.3', 'New ways to measure exclusion',       'dia'],
    ['2.4', 'Insights Programme',                  'dia'],
    ['2.5', 'Aligning investment',                 'dia'],
    ['3.1', 'Accessible building blocks for public websites', 'gov'],
    ['3.2', 'Accessible public services by default','gov'],
];
$planTallies = [
    'have a budget figure'                 => 0,
    'set a numeric target'                 => 0,
    'are about broadband or mobile coverage' => 0,
];
?>
<figure class="plan-graphic" aria-labelledby="plan-graphic-title">
    <figcaption id="plan-graphic-title" class="plan-graphic__title">The plan at a glance: 12 actions</figcaption>

    <ol class="plan-graphic__actions">
        <?php foreach ($planActions as [$num, $label, $lead]): ?>
        <li class="plan-graphic__action plan-graphic__action--<?= e($lead) ?>">
            <span class="plan-graphic__num"><?= e($num) ?></span>
            <span class="plan-graphic__label"><?= e($label) ?></span>
            <span class="visually-hidden">, led by <?= $lead === 'gov' ? 'the Scottish Government' : 'the Digital Inclusion Alliance' ?></span>
        </li>
        <?php endforeach; ?>
    </ol>
    <ul class="plan-graphic__key">
        <li><span class="plan-graphic__chip plan-graphic__chip--gov" aria-hidden="true"></span>Led by the Scottish Government (7)</li>
        <li><span class="plan-graphic__chip plan-graphic__chip--dia" aria-hidden="true"></span>Led by the Digital Inclusion Alliance (5)</li>
    </ul>

    <p class="plan-graphic__sub">How many of the 12&hellip;</p>
    <dl class="plan-graphic__tallies">
        <?php foreach ($planTallies as $what => $count): ?>
        <div class="plan-graphic__tally">
            <dt>&hellip;<?= e($what) ?>?</dt>
            <dd>
                <span class="plan-graphic__count"><?= (int) $count ?></span>
                <span class="plan-graphic__boxes" aria-hidden="true"><?php for ($i = 0; $i < 12; $i++): ?><i class="<?= $i < $count ? 'is-on' : '' ?>"></i><?php endfor; ?></span>
            </dd>
        </div>
        <?php endforeach; ?>
    </dl>
    <p class="plan-graphic__source">Source: Scottish Government and COSLA, Digital Inclusion Delivery Plan 2026–2029. Action names shortened by WIRES.</p>
</figure>
