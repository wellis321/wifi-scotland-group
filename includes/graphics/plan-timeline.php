<?php
/*
 * Graphic: from Audit Scotland's 2024 finding to the plan, and what is due next.
 * Every date here is also in the tracker entries and includes/figures_data.php.
 */
declare(strict_types=1);

$planTimeline = [
    ['Aug 2024',  'Audit Scotland: no clear plan, nobody clearly responsible', 'past'],
    ['Mar 2025',  'Audit Scotland\'s deadline for a plan passes',              'missed'],
    ['Nov 2025',  'Strategy refreshed, but no plan on digital exclusion',      'past'],
    ['Sep 2026',  'Ministers promise a plan "later this year"',                'past'],
    ['Nov 2026',  'Minister named. Plan published, with no budget or targets', 'now'],
    ['2027',      'Due: seven-council pilot, and new ways to measure progress','future'],
    ['2029',      'The plan ends',                                             'future'],
];
?>
<figure class="timeline-graphic" aria-labelledby="timeline-graphic-title">
    <figcaption id="timeline-graphic-title" class="timeline-graphic__title">Twenty-seven months from warning to plan</figcaption>
    <ol class="timeline-graphic__list">
        <?php foreach ($planTimeline as [$when, $what, $state]): ?>
        <li class="timeline-graphic__item timeline-graphic__item--<?= e($state) ?>">
            <span class="timeline-graphic__when"><?= e($when) ?></span>
            <span class="timeline-graphic__what"><?= e($what) ?><?= $state === 'future' ? '<span class="visually-hidden"> (not yet happened)</span>' : '' ?></span>
        </li>
        <?php endforeach; ?>
    </ol>
</figure>
