// Public site motion: scroll reveals, count-ups and a scroll-linked tilt.
// Everything is progressive: without JS (or with reduced motion) content
// renders in its final state.

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    if (reduced || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-in'));
        return;
    }

    document.documentElement.classList.add('reveal-ready');

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
    );

    items.forEach((el) => io.observe(el));
}

function initCountUp() {
    const items = document.querySelectorAll('[data-count]');
    if (!items.length) return;

    const run = (el) => {
        const raw = el.dataset.count;
        const match = raw.match(/^(\D*)([\d.,]+)(.*)$/);
        if (!match || reduced) {
            el.textContent = raw;
            return;
        }
        const [, prefix, num, suffix] = match;
        const target = parseFloat(num.replace(/,/g, ''));
        const decimals = (num.split('.')[1] || '').length;
        const duration = 1400;
        const t0 = performance.now();
        const tick = (now) => {
            const p = Math.min(1, (now - t0) / duration);
            const eased = 1 - Math.pow(1 - p, 4);
            el.textContent = prefix + (target * eased).toFixed(decimals) + suffix;
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                run(entry.target);
                io.unobserve(entry.target);
            });
        },
        { threshold: 0.6 }
    );

    items.forEach((el) => io.observe(el));
}

function initTilt() {
    const el = document.querySelector('[data-tilt]');
    if (!el || reduced) return;

    let ticking = false;
    const update = () => {
        const rect = el.getBoundingClientRect();
        const vh = window.innerHeight;
        // 0 when the frame's top is at the bottom of the viewport, 1 once it
        // reaches ~35% from the top.
        const p = Math.min(1, Math.max(0, (vh - rect.top) / (vh * 0.65)));
        el.style.setProperty('--tilt', String(1 - p));
        ticking = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        },
        { passive: true }
    );
    update();
}

document.addEventListener('DOMContentLoaded', () => {
    initReveal();
    initCountUp();
    initTilt();
});
