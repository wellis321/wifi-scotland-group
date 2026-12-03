<?php
/**
 * Default campaign sidebar.
 * Optional: set $sidebarSection ('policy'|'takepart'|'') to highlight related nav.
 * Optional: set $sidebarRelated = [['label'=>'...','href'=>'...'], ...]
 */
declare(strict_types=1);

$sidebarSection = $sidebarSection ?? '';
$sidebarRelated = $sidebarRelated ?? [];

?>
<aside class="page-sidebar" aria-label="Sidebar">

    <?php if (!empty($sidebarRelated)): ?>
    <!-- Related pages -->
    <div class="sidebar-card">
        <h3>On this section</h3>
        <ul class="sidebar-nav">
            <?php foreach ($sidebarRelated as $r): ?>
                <li><a href="<?= e($r['href']) ?>"><?= e($r['label']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Help getting online -->
    <div class="sidebar-card sidebar-card--accent">
        <h3>Get help right now</h3>
        <p>Two schemes help the most people, fastest:</p>
        <ul class="sidebar-nav">
            <li><a href="/get-help#social-tariffs">Social tariffs &mdash; cheaper broadband</a></li>
            <li><a href="/get-help#national-databank">National Databank &mdash; free SIM</a></li>
        </ul>
        <a class="btn btn-ghost" href="/get-help" style="width:100%;justify-content:center;text-align:center;margin-top:0.75rem">See all schemes</a>
    </div>

    <!-- Join CTA -->
    <div class="sidebar-card sidebar-card--highlight">
        <h3>Join WIRES</h3>
        <p>Get updates on events, consultations, and local actions. Volunteer-run, no spam.</p>
        <a class="btn btn-lg" href="/join" style="background:#fff;color:var(--ink);width:100%;justify-content:center;text-align:center">Join the campaign</a>
    </div>

</aside>
