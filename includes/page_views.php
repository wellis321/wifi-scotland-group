<?php

declare(strict_types=1);

/*
 * First-party, cookie-free page-view counter.
 *
 * Stores one row per day, page and referring website, with a running count.
 * Nothing about the visitor is stored: no IP address, no cookie, no user agent,
 * no identifier of any kind. So it can count views, but not unique visitors.
 * Viewed at /admin/stats.php.
 */

/** Count this request, if it is an ordinary page view by a person. Never throws. */
function record_page_view(): void
{
    try {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || http_response_code() !== 200) {
            return;
        }
        // Respect "Do Not Track" and Global Privacy Control, even though nothing personal is kept.
        if (($_SERVER['HTTP_DNT'] ?? '') === '1' || ($_SERVER['HTTP_SEC_GPC'] ?? '') === '1') {
            return;
        }
        $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        if ($ua === '' || preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget|python|headless|lighthouse|facebookexternalhit|whatsapp|scan|fetch|http-client/i', $ua)) {
            return;
        }
        // Browsers send these for speculative loads the visitor may never see.
        if (preg_match('/prefetch|prerender/i', ($_SERVER['HTTP_SEC_PURPOSE'] ?? '') . ($_SERVER['HTTP_PURPOSE'] ?? ''))) {
            return;
        }

        $path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
        $path = (string) preg_replace('/\.php$/', '', $path);
        if ($path === '' || $path === '/index') {
            $path = '/';
        }
        if (str_starts_with($path, '/admin') || str_starts_with($path, '/api')) {
            return;
        }
        // News items and groups share one script; keep the slug so each is counted separately.
        if (in_array($path, ['/news-item', '/group', '/council'], true)) {
            $slug = (string) preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['slug'] ?? '')));
            if ($slug !== '') {
                $path = $path === '/council' ? "/council/{$slug}" : "{$path}?slug={$slug}";
            }
        }
        $path = mb_substr($path, 0, 190);

        // Only the referring site's name, and only when it is another site.
        $refHost = strtolower((string) parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_HOST));
        $ownHost = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
        $refHost = (string) preg_replace('/^www\./', '', $refHost);
        if ($refHost === '' || $refHost === preg_replace('/^www\./', '', $ownHost)) {
            $refHost = '';
        }
        $refHost = mb_substr($refHost, 0, 100);

        if (!db_available()) {
            return;
        }
        db()->prepare(
            'INSERT INTO page_views (view_date, path, referrer_host, views) VALUES (CURDATE(), :p, :r, 1)
             ON DUPLICATE KEY UPDATE views = views + 1'
        )->execute(['p' => $path, 'r' => $refHost]);
    } catch (Throwable) {
        // Counting must never break a page (for example before the table exists).
    }
}
