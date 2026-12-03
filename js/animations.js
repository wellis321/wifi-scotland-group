(function () {
    'use strict';

    // Bail immediately if user prefers reduced motion — CSS already collapses
    // transitions, but this prevents adding .js to <html> so elements stay visible.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Signal to CSS that JS-driven animation is active
    document.documentElement.classList.add('js');

    /* ── Statement band stats — staggered fade-up ───────────────────────────
       No count-up: counting from zero flashes wrong figures ("1 in 1", "26%"),
       which anyone screenshotting mid-animation would capture as real. */
    var statsContainer = document.querySelector('.statement-band-stats');
    if (statsContainer) {
        var statsObs = new IntersectionObserver(function (entries) {
            if (!entries[0].isIntersecting) return;
            var statEls = statsContainer.querySelectorAll('.statement-stat');
            statEls.forEach(function (stat, i) {
                setTimeout(function () {
                    stat.classList.add('is-visible');
                }, i * 130);
            });
            statsObs.unobserve(statsContainer);
        }, { threshold: 0.3 });
        statsObs.observe(statsContainer);
    }

    /* ── Line drawings: draw each one once, as it scrolls into view ───────── */
    var lineArt = document.querySelectorAll('.line-art');
    if (lineArt.length) {
        var artObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-drawn');
                artObs.unobserve(entry.target);
            });
        }, { threshold: 0.4 });
        lineArt.forEach(function (el) { artObs.observe(el); });
    }

    /* ── Generic fade-up (path cards, argument items) ────────────────────── */
    var fadeEls = document.querySelectorAll('.fade-up');
    if (!fadeEls.length) return;

    var fadeObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el    = entry.target;
            var delay = parseInt(el.dataset.delay || '0', 10);
            setTimeout(function () { el.classList.add('is-visible'); }, delay);
            fadeObs.unobserve(el);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -60px 0px'
    });

    fadeEls.forEach(function (el) { fadeObs.observe(el); });
})();
