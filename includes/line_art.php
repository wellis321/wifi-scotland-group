<?php

declare(strict_types=1);

/*
 * Small line drawings in one house style: thin ink lines on a 24-unit grid, one
 * red accent stroke each. Every stroke has pathLength="1" so CSS can draw it on
 * (see .line-art in site.css and the observer in js/animations.js). Decorative:
 * the text beside each drawing says what it shows.
 */
function line_art(string $name, string $class = ''): string
{
    $a = ' class="la-accent"';
    $art = [
        // Why it matters
        'doctor'    => '<rect x="3.5" y="5" width="17" height="15" rx="1.5"/><path d="M3.5 9.5h17M8 3v4M16 3v4"/><path' . $a . ' d="M12 12v5M9.5 14.5h5"/>',
        'claim'     => '<rect x="4" y="3.5" width="16" height="12" rx="1"/><path d="M2.5 18.5h19M9 18.5v-3M15 18.5v-3"/><path' . $a . ' d="M7.5 8h6M7.5 11h9"/>',
        'job'       => '<rect x="3" y="7.5" width="18" height="12" rx="1.5"/><path d="M8.5 7.5V5.5a1.5 1.5 0 0 1 1.5-1.5h4a1.5 1.5 0 0 1 1.5 1.5v2M3 12.5h18"/><path' . $a . ' d="M11 12.5v2h2v-2"/>',
        'homework'  => '<path d="M3.5 5.5c3-1.5 5.5-1.5 8.5 0v14c-3-1.5-5.5-1.5-8.5 0z"/><path d="M12 5.5c3-1.5 5.5-1.5 8.5 0v14c-3-1.5-5.5-1.5-8.5 0z"/><path' . $a . ' d="M15 9.5l3-.6M15 12.5l3-.6"/>',
        'bank'      => '<path d="M3 9l9-5 9 5M4 20h16M5 9v9M9.5 9v9M14.5 9v9M19 9v9"/><path' . $a . ' d="M3 9h18"/>',
        'family'    => '<rect x="2.5" y="4" width="19" height="13" rx="1.5"/><path d="M8 21h8M12 17v4"/><circle cx="12" cy="9" r="2"/><path' . $a . ' d="M8.5 14.5a3.5 3.5 0 0 1 7 0"/>',
        // Getting a social tariff
        'qualify'   => '<rect x="5" y="3.5" width="14" height="17" rx="1.5"/><path d="M9 3.5v-1h6v1"/><path d="M8.5 9h7M8.5 13h7M8.5 17h4"/><path' . $a . ' d="M13.5 16.5l1.5 1.5 3-3"/>',
        'call'      => '<path d="M6.5 3.5h3l1.5 4-2 1.5a11 11 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/><path' . $a . ' d="M14.5 3.5a6 6 0 0 1 6 6M14.5 7a2.5 2.5 0 0 1 2.5 2.5"/>',
        'switch'    => '<path d="M4 8h14M14.5 4.5L18 8l-3.5 3.5"/><path' . $a . ' d="M20 16H6M9.5 12.5L6 16l3.5 3.5"/>',
        // Start a group
        'people'    => '<circle cx="12" cy="7" r="2.5"/><path d="M7.5 19v-2a4.5 4.5 0 0 1 9 0v2"/><circle cx="5" cy="9.5" r="1.8"/><circle cx="19" cy="9.5" r="1.8"/><path' . $a . ' d="M2 18.5v-1.5a3 3 0 0 1 4-2.8M22 18.5v-1.5a3 3 0 0 0-4-2.8"/>',
        'meeting'   => '<path d="M3 15h18M6 15v5M18 15v5"/><path d="M4 4.5h8v5H8l-2.5 2v-2H4z"/><path' . $a . ' d="M20 6h-6v4h2.5l2 1.5V10H20z"/>',
        'envelope'  => '<rect x="3" y="5.5" width="18" height="13" rx="1.5"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/><path' . $a . ' d="M15 21h6M18.5 18.5L21 21l-2.5 2.5"/>',
        'map'       => '<path d="M3 6.5l6-2.5 6 2.5 6-2.5v13.5l-6 2.5-6-2.5-6 2.5z"/><path d="M9 4v13.5M15 6.5V20"/><path' . $a . ' d="M12 9.5a1.5 1.5 0 1 1 0 .1"/>',
        'chamber'   => '<path d="M3.5 9.5L12 4l8.5 5.5M5 20h14M6.5 9.5v8M10 9.5v8M14 9.5v8M17.5 9.5v8M4 20h16"/><path' . $a . ' d="M12 4V1.5l2.5 1L12 3.5"/>',
        'loop'      => '<path d="M20 12a8 8 0 0 1-13.7 5.6M4 12a8 8 0 0 1 13.7-5.6"/><path' . $a . ' d="M17.5 2.5v4h-4M6.5 21.5v-4h4"/>',
        // Write to your councillor
        'pen'       => '<path d="M4 20l1-4.5L16 4.5l3.5 3.5L8.5 19z"/><path d="M14 7l3.5 3.5"/><path' . $a . ' d="M12 20h8"/>',
        'copy'      => '<rect x="8" y="8" width="12.5" height="12.5" rx="1.5"/><path d="M16 8V5a1.5 1.5 0 0 0-1.5-1.5h-9A1.5 1.5 0 0 0 4 5v9a1.5 1.5 0 0 0 1.5 1.5H8"/><path' . $a . ' d="M11 12.5h6.5M11 16h4"/>',
        'send'      => '<path d="M21 3L3 10.5l7 3 3 7z"/><path' . $a . ' d="M21 3L10 13.5"/>',
        // News topics
        'tariff'    => '<path d="M3.5 12.5V4.5a1 1 0 0 1 1-1h8l8 8-9 9z"/><circle cx="8" cy="8" r="1.5"/><path' . $a . ' d="M12.5 10.5v6M10 14.2l2.5 2.5 2.5-2.5"/>',
        'voucher'   => '<path d="M3 7.5h18v3a2 2 0 0 0 0 4v3H3v-3a2 2 0 0 0 0-4z"/><path' . $a . ' d="M15 7.5v10" stroke-dasharray="1.5 1.8"/><path d="M6.5 11h5M6.5 14h3.5"/>',
        'mast'      => '<path d="M12 8v13M8.5 21L12 8l3.5 13M9.6 17h4.8M10.6 13h2.8"/><circle cx="12" cy="6.5" r="1.3"/><path' . $a . ' d="M8.3 3.8a5 5 0 0 0 0 5.4M15.7 3.8a5 5 0 0 1 0 5.4M5.6 2a8.5 8.5 0 0 0 0 9M18.4 2a8.5 8.5 0 0 1 0 9"/>',
        'fibre'     => '<path d="M3.5 11L10 5.5l6.5 5.5M5 9.8V19h10V9.8"/><path d="M8.5 19v-4h3v4"/><path' . $a . ' d="M15 15c2.5 0 2-3 4-3s2 1.5 2.5 1.5"/>',
        'scales'    => '<path d="M12 3.5v16.5M7.5 20.5h9M5 6.5h14"/><path d="M5 6.5l-2.5 6h5zM19 6.5l-2.5 6h5z"/><path' . $a . ' d="M2.5 12.5a2.5 2.5 0 0 0 5 0M16.5 12.5a2.5 2.5 0 0 0 5 0"/>',
        'plan'      => '<path d="M6 3h8.5L19 7.5V21H6z"/><path d="M14.5 3v4.5H19"/><path d="M9 11.5h7M9 14.5h7M9 17.5h4"/><path' . $a . ' d="M16 17.5l3 3M19 17.5l-3 3"/>',
        'megaphone' => '<path d="M3.5 10v4h3l8 4.5V5.5l-8 4.5z"/><path d="M6.5 14l1.5 5.5h2.5L9.5 15"/><path' . $a . ' d="M18 9.5a3.5 3.5 0 0 1 0 5M20.5 7a7 7 0 0 1 0 10"/>',
        // Help schemes
        'sim'       => '<path d="M7 3h7l4 4v14H7z"/><path' . $a . ' d="M10 12h5v5.5h-5zM12.5 12v5.5M10 14.7h5"/>',
        'laptop'    => '<rect x="4.5" y="4.5" width="15" height="10.5" rx="1"/><path d="M2.5 18.5h19l-1.5-3.5H4z"/><path' . $a . ' d="M9.5 9.5l2 2 3.5-3.5"/>',
        'reply'     => '<path d="M4 5h16v11H10l-4 3.5V16H4z"/><path' . $a . ' d="M8 10.5l2 2 4-4"/>',
    ];
    if (!isset($art[$name])) {
        return '';
    }
    // Every drawable element gets pathLength="1" for the draw-on effect.
    // Every stroke gets pathLength="1" and the class "la" (CSS matches the class:
    // attribute selectors on SVG attributes are unreliable in Chrome).
    $body = str_replace(' class="la-accent"', ' class="la la-accent"', $art[$name]);
    $body = preg_replace('/<(path|rect|circle)\b(?![^>]*class=)/', '<$1 class="la"', $body);
    $body = preg_replace('/<(path|rect|circle)\b/', '<$1 pathLength="1"', $body);
    return '<svg class="line-art ' . htmlspecialchars($class, ENT_QUOTES) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
}
