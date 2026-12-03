<?php

declare(strict_types=1);

require_once __DIR__ . '/line_art.php';

/*
 * The picture for each news article: a real photo for stories about one place,
 * otherwise a line drawing for the article's topic. Topic comes from words in the
 * slug and title, so new articles are covered without any extra step.
 */

/** Photos of the places in place-based stories. All Geograph, CC BY-SA 2.0. */
function news_photos(): array
{
    return [
        'highland-broadband-drops-caithness-villages' => ['file' => 'news/keiss', 'w' => 640, 'h' => 427, 'alt' => 'Small fishing boats in Keiss harbour, Caithness, below a stone harbour house', 'caption' => 'Keiss Harbour, Caithness', 'author' => 'Paul E Smith', 'url' => 'https://www.geograph.org.uk/photo/2360553'],
        'highland-community-broadband-closure' => ['file' => 'news/ullapool-point', 'w' => 640, 'h' => 480, 'alt' => 'The houses of Ullapool on the shore of Loch Broom, seen from the ferry', 'caption' => 'Ullapool Point from the ferry', 'author' => 'M J Richardson', 'url' => 'https://www.geograph.org.uk/photo/3466250'],
        'highland-community-broadband-has-closed-and-that-matters' => ['file' => 'stories/ullapool', 'w' => 640, 'h' => 480, 'alt' => 'Ullapool on the shore of Loch Broom, with hills behind', 'caption' => 'Loch Broom and Ullapool', 'author' => 'Colin Smith', 'url' => 'https://www.geograph.org.uk/photo/2544889'],
        'srn-140-masts-islay-second-not-spot' => ['file' => 'news/bowmore', 'w' => 640, 'h' => 480, 'alt' => 'The white round church at Bowmore on Islay, with gravestones in front', 'caption' => 'Kilarrow round church, Bowmore, Islay', 'author' => 'Rob Farrow', 'url' => 'https://www.geograph.org.uk/photo/3971143'],
        'srn-50th-scotland-mast' => ['file' => 'news/kilchoan', 'w' => 640, 'h' => 480, 'alt' => 'A single-track road crossing open moorland towards Kilchoan on the Ardnamurchan peninsula', 'caption' => 'The road to Kilchoan, Ardnamurchan', 'author' => 'Gordon Hatton', 'url' => 'https://www.geograph.org.uk/photo/1804659'],
    ];
}

/** [label, drawing, tone] for an article, from words in its slug and title. */
function news_topic(string $slug, string $title = ''): array
{
    $text = strtolower($slug . ' ' . $title);
    $rules = [
        ['/\bsrn\b|shared-rural|shared rural|\bmasts?\b|mobile|4g|not-spot/', 'Mobile coverage',            'mast',      'tint'],
        ['/voucher/',                                                         'Vouchers',                   'voucher',   'cream'],
        ['/tariff|cheaper broadband|cheaper-broadband|vodafone/',                               'Cost of getting online',     'tariff',    'cream'],
        ['/talktalk|\bcma\b|competition/',                                    'Competition',                'scales',    'ink'],
        ['/access-review|repair target|regulator/',                           'Regulation',                 'scales',    'ink'],
        ['/committee|inquiry|\bmps\b|parliament/',                            'Parliament',                 'chamber',   'ink'],
        ['/community-broadband|community broadband|community-networks|community networks/', 'Community networks', 'people', 'tint'],
        ['/r100|gofibre|gigabit|fibre|connected-nations|broadband/',          'Broadband coverage',         'fibre',     'tint'],
        ['/\\bplans?\\b|strategy|audit-scotland|audit scotland|promises?\\b|council/', 'Accountability',        'plan',      'ink'],
    ];
    foreach ($rules as [$pattern, $label, $art, $tone]) {
        if (preg_match($pattern, $text)) {
            return [$label, $art, $tone];
        }
    }
    return ['From WIRES', 'megaphone', 'cream'];
}

/** The picture block for a news card, the featured article, or an article page. */
function news_visual(string $slug, string $title, string $size = 'card'): string
{
    [$label, $art, $tone] = news_topic($slug, $title);
    $photo = news_photos()[$slug] ?? null;
    $cls   = 'news-visual news-visual--' . $size;
    if ($photo !== null) {
        $src = '/images/' . $photo['file'];
        return '<div class="' . $cls . ' news-visual--photo" aria-hidden="true">'
            . '<picture><source srcset="' . e($src) . '.webp" type="image/webp">'
            . '<img src="' . e($src) . '.jpg" width="' . (int) $photo['w'] . '" height="' . (int) $photo['h'] . '" alt="" loading="lazy" decoding="async"></picture>'
            . '<span class="news-visual__tag">' . e($label) . '</span></div>';
    }
    return '<div class="' . $cls . ' news-visual--' . e($tone) . '" aria-hidden="true">'
        . line_art($art, 'news-visual__art')
        . '<span class="news-visual__label">' . e($label) . '</span></div>';
}
