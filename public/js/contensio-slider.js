/* Slider - Contensio plugin.
 * Vanilla JS, no dependencies.
 */
(function () {
    'use strict';

    function init(root) {
        if (root.dataset.csInit === '1') return;
        root.dataset.csInit = '1';

        var track  = root.querySelector('.cs-track');
        var slides = root.querySelectorAll('.cs-slide');
        if (!track || slides.length === 0) return;

        var total     = slides.length;
        var current   = 0;
        var autoplay  = root.dataset.autoplay === '1';
        var delay     = parseInt(root.dataset.delay || '5', 10) * 1000;
        var loop      = root.dataset.loop === '1';
        var fade      = root.dataset.transition === 'fade';
        var timer     = null;

        function show(index) {
            if (loop) {
                current = ((index % total) + total) % total;
            } else {
                current = Math.max(0, Math.min(total - 1, index));
            }

            if (fade) {
                slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
            } else {
                track.style.transform = 'translateX(-' + (current * 100) + '%)';
            }

            var dots = root.querySelectorAll('.cs-dot');
            dots.forEach(function (d, i) { d.classList.toggle('is-active', i === current); });
        }

        function next() { show(current + 1); }
        function prev() { show(current - 1); }

        function startTimer() {
            if (!autoplay || total < 2) return;
            stopTimer();
            timer = setInterval(next, delay);
        }
        function stopTimer() {
            if (timer) { clearInterval(timer); timer = null; }
        }

        // Arrows
        var prevBtn = root.querySelector('.cs-prev');
        var nextBtn = root.querySelector('.cs-next');
        if (prevBtn) prevBtn.addEventListener('click', function () { prev(); startTimer(); });
        if (nextBtn) nextBtn.addEventListener('click', function () { next(); startTimer(); });

        // Dots
        root.querySelectorAll('.cs-dot').forEach(function (d, i) {
            d.addEventListener('click', function () { show(i); startTimer(); });
        });

        // Pause on hover
        root.addEventListener('mouseenter', stopTimer);
        root.addEventListener('mouseleave', startTimer);

        // Keyboard (only when slider is focused)
        root.tabIndex = 0;
        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft')  { prev(); startTimer(); }
            if (e.key === 'ArrowRight') { next(); startTimer(); }
        });

        // Touch swipe
        var startX = 0, dx = 0, dragging = false;
        root.addEventListener('touchstart', function (e) {
            if (!e.touches || !e.touches[0]) return;
            startX = e.touches[0].clientX; dx = 0; dragging = true;
            stopTimer();
        }, { passive: true });
        root.addEventListener('touchmove', function (e) {
            if (!dragging || !e.touches || !e.touches[0]) return;
            dx = e.touches[0].clientX - startX;
        }, { passive: true });
        root.addEventListener('touchend', function () {
            if (!dragging) return;
            dragging = false;
            if (Math.abs(dx) > 50) { dx < 0 ? next() : prev(); }
            startTimer();
        });

        show(0);
        startTimer();
    }

    function boot() {
        document.querySelectorAll('.cs-slider').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
