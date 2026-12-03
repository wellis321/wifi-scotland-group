<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/admin_auth.php';
require_admin();

$adminTitle   = 'Visitors';
$adminSection = 'stats';

$days = (int) ($_GET['days'] ?? 30);
if (!in_array($days, [7, 30, 90], true)) {
    $days = 30;
}

$ready = false;
$total = 0;
$byDay = $pages = $refs = [];
if (db_available()) {
    try {
        $since = (new DateTimeImmutable("-" . ($days - 1) . " days"))->format('Y-m-d');
        $q = static function (string $sql) use ($since): array {
            $stmt = db()->prepare($sql);
            $stmt->execute(['since' => $since]);
            return $stmt->fetchAll();
        };
        $byDay = $q('SELECT view_date, SUM(views) AS v FROM page_views WHERE view_date >= :since GROUP BY view_date ORDER BY view_date DESC');
        $pages = $q('SELECT path, SUM(views) AS v FROM page_views WHERE view_date >= :since GROUP BY path ORDER BY v DESC LIMIT 25');
        $refs  = $q("SELECT referrer_host, SUM(views) AS v FROM page_views WHERE view_date >= :since AND referrer_host <> '' GROUP BY referrer_host ORDER BY v DESC LIMIT 25");
        $total = array_sum(array_map(static fn($r) => (int) $r['v'], $byDay));
        $ready = true;
    } catch (Throwable) {
        $ready = false;
    }
}
$maxDay = max(1, ...array_map(static fn($r) => (int) $r['v'], $byDay ?: [['v' => 1]]));

require_once __DIR__ . '/includes/admin_header.php';
?>
<div class="admin-page-header">
    <h1 class="admin-page-title">Visitors <span style="font-size:1rem;font-weight:600;color:var(--muted)">(last <?= $days ?> days)</span></h1>
    <div>
        <?php foreach ([7, 30, 90] as $d): ?>
            <a class="admin-btn-sm<?= $d === $days ? '' : ' admin-btn-sm--ghost' ?>" href="/admin/stats.php?days=<?= $d ?>"><?= $d ?> days</a>
        <?php endforeach; ?>
    </div>
</div>

<div class="admin-form" style="margin-bottom:1.5rem;padding:1.25rem 1.5rem">
    <p style="margin:0;color:var(--muted);font-size:0.9rem;line-height:1.6">
        Page views counted on our own server, with no cookies and nothing stored about the visitor.
        This counts <strong>views, not people</strong>: one person reading three pages is three views.
        Search engines, link previews and visitors who send "Do Not Track" are left out.
    </p>
</div>

<?php if (!$ready): ?>
    <div class="admin-table-wrap"><p class="admin-empty">The <code>page_views</code> table doesn't exist yet. Run the CREATE TABLE statement from schema.sql.</p></div>
<?php elseif ($total === 0): ?>
    <div class="admin-table-wrap"><p class="admin-empty">No views counted yet.</p></div>
<?php else: ?>
    <p style="font-size:1.5rem;font-weight:800;margin:0 0 1rem"><?= number_format($total) ?> page views</p>

    <div class="admin-table-wrap" style="margin-bottom:1.5rem">
        <table class="admin-table">
            <thead><tr><th>Page</th><th style="text-align:right">Views</th></tr></thead>
            <tbody>
            <?php foreach ($pages as $r): ?>
                <tr><td><a href="<?= e((string) $r['path']) ?>" target="_blank" rel="noopener"><?= e((string) $r['path']) ?></a></td><td style="text-align:right"><?= number_format((int) $r['v']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-table-wrap" style="margin-bottom:1.5rem">
        <table class="admin-table">
            <thead><tr><th>Came from</th><th style="text-align:right">Views</th></tr></thead>
            <tbody>
            <?php if (!$refs): ?><tr><td colspan="2">No visits from other websites yet.</td></tr><?php endif; ?>
            <?php foreach ($refs as $r): ?>
                <tr><td><?= e((string) $r['referrer_host']) ?></td><td style="text-align:right"><?= number_format((int) $r['v']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Day</th><th>Views</th><th style="width:60%"></th></tr></thead>
            <tbody>
            <?php foreach ($byDay as $r): ?>
                <tr>
                    <td><?= e(date('D j M', strtotime((string) $r['view_date']))) ?></td>
                    <td><?= number_format((int) $r['v']) ?></td>
                    <td><div style="height:0.7rem;background:#145c50;width:<?= max(1, (int) round(((int) $r['v'] / $maxDay) * 100)) ?>%"></div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
