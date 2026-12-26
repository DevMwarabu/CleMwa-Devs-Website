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

// The tag over a team photo says something else and comes up somewhere else on
// every hover; no words come again before all were there. It stays inside the
// photo, in its lower half, so that it never covers the face. A touchscreen has
// no hover: there a tap on the photo brings it, another tap the next one, and a
// tap anywhere else takes it away.
function initTags() {
    document.querySelectorAll('[data-tag-card]').forEach((card) => {
        const tag = card.querySelector('[data-tag]');
        if (!tag) return;
        const between = (from, to) => from + Math.random() * Math.max(0, to - from);
        const line = tag.querySelector('[data-tag-words]');
        const words = JSON.parse(tag.dataset.words);
        let last = null;
        let bag = [];

        const nextWords = () => {
            if (!bag.length) bag = words.filter((w) => words.length < 2 || w !== line.textContent);
            return bag.splice(Math.floor(Math.random() * bag.length), 1)[0];
        };

        const show = () => {
            line.textContent = nextWords();
            const { clientWidth: w, clientHeight: h } = tag.parentElement;
            const half = tag.offsetWidth / 2 + 10;
            let spot;
            for (let i = 0; i < 8; i++) {
                spot = [between(half, w - half), between(h * (w > h ? 0.64 : 0.5), h - tag.offsetHeight - 14)];
                if (!last || Math.hypot(spot[0] - last[0], spot[1] - last[1]) > 50) break;
            }
            last = spot;
            tag.style.setProperty('--tag-x', `${spot[0]}px`);
            tag.style.setProperty('--tag-y', `${spot[1]}px`);
        };

        card.addEventListener('pointerenter', (e) => {
            if (e.pointerType === 'mouse') show();
        });

        let byMouse = false;
        card.addEventListener('pointerdown', (e) => { byMouse = e.pointerType === 'mouse'; });
        tag.parentElement.addEventListener('click', (e) => {
            if (byMouse || tag.contains(e.target)) return;
            show();
            // From small to full size again, also when it was there already.
            card.classList.remove('has-tag');
            void tag.offsetWidth;
            card.classList.add('has-tag');
        });
        document.addEventListener('pointerdown', (e) => {
            if (!tag.parentElement.contains(e.target)) card.classList.remove('has-tag');
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initTags();
    initReveal();
    initCountUp();
    initTilt();
});
