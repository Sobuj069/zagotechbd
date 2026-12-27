import { animate, press, spring, stagger } from 'motion';

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Crisp, critically-damped Linear/Stripe-style motion (zero cartoonish bounce)
const crispSpring = { type: spring, stiffness: 420, damping: 34, mass: 0.85 };

function animateNumberCountUp(el) {
    if (el.dataset.zagoCounted) return;
    el.dataset.zagoCounted = '1';

    const raw = (el.textContent || '').trim();
    const match = raw.match(/^([^0-9-]*)([0-9][0-9,]*(?:\.[0-9]+)?)(.*)$/);
    if (!match) return;

    const [, prefix, numStr, suffix] = match;
    const target = parseFloat(numStr.replace(/,/g, ''));
    if (!Number.isFinite(target) || target === 0) return;

    const decimals = numStr.includes('.') ? numStr.split('.')[1].length : 0;
    const formatter = new Intl.NumberFormat('en-US', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    });

    animate(0, target, {
        duration: 0.55,
        ease: [0.16, 1, 0.3, 1],
        onUpdate: (latest) => {
            el.textContent = `${prefix}${formatter.format(decimals ? latest : Math.round(latest))}${suffix}`;
        },
        onComplete: () => {
            el.textContent = raw;
        },
    });
}

function runMotionPass() {
    if (prefersReducedMotion()) return;

    // 1. Subtle crisp header reveal
    const headers = [...document.querySelectorAll('.fi-header:not([data-fm])')];
    if (headers.length) {
        headers.forEach((el) => (el.dataset.fm = '1'));
        animate(headers, { opacity: [0, 1], y: [6, 0] }, crispSpring);
    }

    // 2. Dashboard KPI cards (clean staggered rise + count-up)
    const stats = [...document.querySelectorAll('.fi-wi-stats-overview-stat:not([data-fm])')];
    if (stats.length) {
        stats.forEach((el) => (el.dataset.fm = '1'));
        animate(
            stats,
            { opacity: [0, 1], y: [10, 0] },
            { ...crispSpring, delay: stagger(0.045) },
        );
        stats.forEach((card) => {
            const valEl = card.querySelector('.fi-wi-stats-overview-stat-value');
            if (valEl) animateNumberCountUp(valEl);
        });
    }

    // 3. Charts, Tables & Form Sections
    const blocks = [...document.querySelectorAll('.fi-wi-chart:not([data-fm]), .fi-wi-table:not([data-fm]), .fi-ta-ctn:not([data-fm]), .fi-section:not([data-fm])')];
    if (blocks.length) {
        blocks.forEach((el) => (el.dataset.fm = '1'));
        animate(
            blocks,
            { opacity: [0, 1], y: [8, 0] },
            { ...crispSpring, delay: stagger(0.04) },
        );
    }

    // 4. Table Rows (fast subtle stagger)
    const rows = [...document.querySelectorAll('.fi-ta-table tbody tr.fi-ta-row:not([data-fm])')];
    if (rows.length) {
        rows.forEach((el) => (el.dataset.fm = '1'));
        animate(
            rows.slice(0, 18),
            { opacity: [0, 1], y: [4, 0] },
            { duration: 0.2, ease: [0.16, 1, 0.3, 1], delay: stagger(0.018) },
        );
    }

    // 5. Tactile button press (subtle Linear feel)
    const interactive = [...document.querySelectorAll('.fi-btn:not([data-fm]), .zago-tb-btn:not([data-fm])')];
    interactive.forEach((btn) => {
        btn.dataset.fm = '1';
        press(btn, () => {
            animate(btn, { scale: 0.97 }, { duration: 0.08 });
            return () => animate(btn, { scale: 1 }, crispSpring);
        });
    });
}

// Silent Productivity Keyboard Shortcuts (Ctrl+K, Alt+D/P/N/O/S/B/C/V)
function bindAdminShortcuts() {
    if (window.__zagoShortcutsBound) return;
    window.__zagoShortcutsBound = true;

    document.addEventListener('keydown', (e) => {
        const key = (e.key || '').toLowerCase();

        if ((e.ctrlKey || e.metaKey) && key === 'k') {
            e.preventDefault();
            const input = document.querySelector('.fi-global-search-field input');
            if (input) {
                input.focus();
                input.select();
            }
            return;
        }

        const tag = document.activeElement?.tagName;
        if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || document.activeElement?.isContentEditable) {
            return;
        }

        if (!e.altKey || e.ctrlKey || e.metaKey) return;

        const map = {
            d: '/admin',
            p: '/admin/products',
            n: '/admin/products/create',
            o: '/admin/orders',
            s: '/admin/site-settings',
            b: '/admin/barcode-studio',
            c: '/admin/categories',
            v: '__store__',
        };

        const target = map[key];
        if (!target) return;

        e.preventDefault();
        if (target === '__store__') {
            window.open('/', '_blank', 'noopener');
        } else {
            window.location.href = target;
        }
    });
}

function initAdminMotion() {
    runMotionPass();
    bindAdminShortcuts();
}

document.addEventListener('DOMContentLoaded', initAdminMotion);
document.addEventListener('livewire:navigated', () => requestAnimationFrame(initAdminMotion));

const observer = new MutationObserver(() => {
    requestAnimationFrame(runMotionPass);
});

if (document.body) {
    observer.observe(document.body, { childList: true, subtree: true });
} else {
    document.addEventListener('DOMContentLoaded', () => {
        observer.observe(document.body, { childList: true, subtree: true });
    });
}
