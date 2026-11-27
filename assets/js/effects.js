/* ============================================================
   EFFECTS.JS — micro-interactions shared by admin & user side
   - Ripple feedback on primary buttons
   - Count-up animation for dashboard numbers
   - Scroll-reveal for sections below the fold
   Fails silently / gracefully if something is missing.
   ============================================================ */
(function () {
    "use strict";

    var prefersReducedMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- 1. RIPPLE ON CLICK ---------- */
    function attachRipple() {
        var selector = '.btn-purple, .btn-save, .btn-primary-custom, .btn-cart, .ms-btn-cart, .btn-edit, .btn-hapus, .btn-detail, .hero-btn, .ql-btn';
        document.querySelectorAll(selector).forEach(function (el) {
            if (el.dataset.fxRipple) return;
            el.dataset.fxRipple = '1';
            el.style.position = el.style.position || 'relative';
            el.style.overflow = 'hidden';
            el.addEventListener('click', function (e) {
                if (prefersReducedMotion) return;
                var rect = el.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height) * 1.8;
                var span = document.createElement('span');
                span.className = 'fx-ripple';
                span.style.width = span.style.height = size + 'px';
                span.style.left = (e.clientX - rect.left - size / 2) + 'px';
                span.style.top = (e.clientY - rect.top - size / 2) + 'px';
                el.appendChild(span);
                window.setTimeout(function () { span.remove(); }, 650);
            });
        });
    }

    /* ---------- 2. COUNT-UP NUMBERS ---------- */
    function countUp(el) {
        var raw = (el.textContent || '').trim();
        var match = raw.match(/[\d.,]+/);
        if (!match) return;
        var numStr = match[0];
        var target = parseFloat(numStr.replace(/\./g, '').replace(',', '.'));
        if (isNaN(target)) return;
        var prefix = raw.slice(0, raw.indexOf(numStr));
        var suffix = raw.slice(raw.indexOf(numStr) + numStr.length);
        var isThousandFormatted = /\./.test(numStr);

        if (prefersReducedMotion) return;

        var duration = 900;
        var start = null;

        function fmt(v) {
            var n = Math.round(v);
            return isThousandFormatted ? n.toLocaleString('id-ID') : String(n);
        }

        function step(ts) {
            if (!start) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = prefix + fmt(target * eased) + suffix;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = prefix + fmt(target) + suffix;
            }
        }
        requestAnimationFrame(step);
    }

    function attachCountUp() {
        var nodes = document.querySelectorAll('.sc-number, .stat-value');
        if (!nodes.length || !('IntersectionObserver' in window)) {
            nodes.forEach(countUp);
            return;
        }
        var io = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    countUp(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });
        nodes.forEach(function (n) { io.observe(n); });
    }

    /* ---------- 3. SCROLL REVEAL ---------- */
    function attachScrollReveal() {
        var nodes = document.querySelectorAll('.fx-scroll');
        if (!nodes.length) return;
        if (!('IntersectionObserver' in window) || prefersReducedMotion) {
            nodes.forEach(function (n) { n.classList.add('fx-in-view'); });
            return;
        }
        var io = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fx-in-view');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        nodes.forEach(function (n) {
            n.classList.add('fx-armed');
            io.observe(n);
        });
    }

    function init() {
        attachRipple();
        attachCountUp();
        attachScrollReveal();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
