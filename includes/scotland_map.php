<?php

declare(strict_types=1);

require_once __DIR__ . '/councils_data.php';

/*
 * Inline SVG map of Scotland's 32 council areas, shaded by the share of premises
 * that cannot get gigabit broadband (Ofcom, via council_coverage_stats()).
 * Each area links to its council page. Shapes come from data/scotland-map.json,
 * a simplified copy of the council boundaries. Shetland and the other islands are
 * shown in their true positions.
 */

/** Band 1 (fewest left out) to 5 (most left out), from the share without gigabit. */
function scotland_map_band(float $withoutPct): int
{
    return match (true) {
        $withoutPct >= 60 => 5,
        $withoutPct >= 40 => 4,
        $withoutPct >= 23 => 3,
        $withoutPct >= 10 => 2,
        default           => 1,
    };
}

function render_scotland_map(string $idPrefix = 'scotmap'): void
{
    $path = __DIR__ . '/../data/scotland-map.json';
    $map  = is_readable($path) ? json_decode((string) file_get_contents($path), true) : null;
    $stats = council_coverage_stats();
    if (!is_array($map) || empty($map['areas']) || !$stats) {
        return;
    }
    // Tracker names keyed by the name used in the data files.
    $trackerName = [];
    foreach (load_councils() as $c) {
        $trackerName[council_data_name($c['name'])] = $c['name'];
    }
    [$x, $y, $w, $h] = $map['viewBox'];
    $legend = [1 => 'Under 10%', 2 => '10–23%', 3 => '23–40%', 4 => '40–60%', 5 => 'Over 60%'];
    ?>
    <figure class="scotmap" data-scotmap>
        <svg class="scotmap__svg" viewBox="<?= "$x $y $w $h" ?>" role="group" aria-labelledby="<?= e($idPrefix) ?>-title">
            <title id="<?= e($idPrefix) ?>-title">Map of Scotland's 32 council areas, shaded by the share of homes and businesses that cannot get gigabit broadband</title>
            <?php foreach ($map['areas'] as $area):
                $row = $stats[$area['name']] ?? null;
                if ($row === null) continue;
                $name    = $trackerName[$area['name']] ?? $area['name'];
                $without = 100 - (float) $row['gigabit_pct'];
                $label   = $name . ': ' . number_format($without, 0) . '% cannot get gigabit broadband';
            ?>
            <a href="/council/<?= e(council_slug($name)) ?>" class="scotmap__area scotmap__area--<?= scotland_map_band($without) ?>" data-label="<?= e($label) ?>" aria-label="<?= e($label) ?>">
                <path d="<?= e($area['d']) ?>"><title><?= e($label) ?></title></path>
            </a>
            <?php endforeach; ?>
        </svg>
        <figcaption class="scotmap__caption">
            <p class="scotmap__readout" data-scotmap-readout aria-live="polite">Choose an area to see its figure.</p>
            <ul class="scotmap__legend" aria-label="Share that cannot get gigabit broadband">
                <?php foreach ($legend as $band => $text): ?>
                <li><span class="scotmap__swatch scotmap__swatch--<?= $band ?>" aria-hidden="true"></span><?= e($text) ?></li>
                <?php endforeach; ?>
            </ul>
        </figcaption>
    </figure>
    <script>
    (function () {
        document.querySelectorAll('[data-scotmap]').forEach(function (fig) {
            var out = fig.querySelector('[data-scotmap-readout]');
            if (!out || fig.dataset.bound) return;
            fig.dataset.bound = '1';
            var idle = out.textContent;
            fig.querySelectorAll('.scotmap__area').forEach(function (a) {
                var show = function () { out.textContent = a.dataset.label; };
                var hide = function () { out.textContent = idle; };
                a.addEventListener('mouseenter', show);
                a.addEventListener('focus', show);
                a.addEventListener('mouseleave', hide);
                a.addEventListener('blur', hide);
            });
        });
    })();
    </script>
    <?php
}

/**
 * Small decorative map of Scotland with one council area picked out, for the
 * top of a council page. The heading already names the council, so the map is
 * hidden from screen readers.
 */
function render_council_locator(string $councilName): void
{
    $path = __DIR__ . '/../data/scotland-map.json';
    $map  = is_readable($path) ? json_decode((string) file_get_contents($path), true) : null;
    if (!is_array($map) || empty($map['areas'])) {
        return;
    }
    $target = council_data_name($councilName);
    [$x, $y, $w, $h] = $map['viewBox'];
    $others = '';
    $mine   = '';
    foreach ($map['areas'] as $area) {
        if ($area['name'] === $target) {
            $mine .= $area['d'];
        } else {
            $others .= $area['d'];
        }
    }
    if ($mine === '') {
        return;
    }
    ?>
    <svg class="locator" viewBox="<?= "$x $y $w $h" ?>" aria-hidden="true" focusable="false">
        <path class="locator__rest" d="<?= e($others) ?>"/>
        <path class="locator__here" d="<?= e($mine) ?>"/>
    </svg>
    <?php
}
