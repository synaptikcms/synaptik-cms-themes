(function () {
    'use strict';

    function initReveal() {
        var els = document.querySelectorAll('.reveal');
        if (!els.length) return;

        if (!window.IntersectionObserver) {
            els.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var pending = [];
        els.forEach(function (el) {
            if (el.getBoundingClientRect().top < window.innerHeight) {
                el.classList.add('is-visible');
            } else {
                pending.push(el);
            }
        });

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        pending.forEach(function (el) { io.observe(el); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReveal);
    } else {
        initReveal();
    }
})();
