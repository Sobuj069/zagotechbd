import { animate, hover, press, spring, stagger } from 'motion';

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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
        duration: 0.75,
        ease: [0.22, 1, 0.36, 1],
        onUpdate: (latest) => {
            el.textContent = `${prefix}${formatter.format(decimals ? latest : Math.round(latest))}${suffix}`;
        },
        onComplete: () => {
            el.textContent = raw;
        },
    });
}

function runFramerMotionPass() {
    if (prefersReducedMotion()) return;

    // 1. Page Header spring reveal
    const headers = [...document.querySelectorAll('.fi-header:not([data-fm])')];
    if (headers.length) {
        headers.forEach((el) => (el.dataset.fm = '1'));
        animate(
            headers,
            { opacity: [0, 1], y: [-12, 0] },
            { type: spring, stiffness: 320, damping: 24 },
        );
    }

    // 2. Topbar Shortcut Pills staggered spring pop
    const shortcuts = [...document.querySelectorAll('.zago-shortcut-pill:not([data-fm])')];
    if (shortcuts.length) {
        shortcuts.forEach((el) => (el.dataset.fm = '1'));
        animate(
            shortcuts,
            { opacity: [0, 1], y: [-8, 0], scale: [0.92, 1] },
            { delay: stagger(0.05), type: spring, stiffness: 360, damping: 22 },
        );
        shortcuts.forEach((el) => {
            hover(el, () => {
                animate(el, { y: -2, scale: 1.04 }, { type: spring, stiffness: 450, damping: 20 });
                return () => animate(el, { y: 0, scale: 1 }, { type: spring, stiffness: 400, damping: 22 });
            });
            press(el, () => {
                animate(el, { scale: 0.94 }, { type: spring, stiffness: 600, damping: 25 });
                return () => animate(el, { scale: 1 }, { type: spring, stiffness: 400, damping: 22 });
            });
        });
    }

    // 3. Dashboard KPI Stat Cards (staggered spring bounce + count-up)
    const stats = [...document.querySelectorAll('.fi-wi-stats-overview-stat:not([data-fm])')];
    if (stats.length) {
        stats.forEach((el) => (el.dataset.fm = '1'));
        animate(
            stats,
            { opacity: [0, 1], y: [24, 0], scale: [0.94, 1] },
            { delay: stagger(0.08), type: spring, stiffness: 280, damping: 20 },
        );
        stats.forEach((card) => {
            const valEl = card.querySelector('.fi-wi-stats-overview-stat-value');
            if (valEl) animateNumberCountUp(valEl);

            hover(card, () => {
                animate(card, { y: -5, scale: 1.015 }, { type: spring, stiffness: 360, damping: 20 });
                return () => animate(card, { y: 0, scale: 1 }, { type: spring, stiffness: 320, damping: 22 });
            });
        });
    }

    // 4. Dashboard Chart & Widget Cards
    const widgets = [...document.querySelectorAll('.fi-wi-chart:not([data-fm]), .fi-wi-table:not([data-fm])')];
    if (widgets.length) {
        widgets.forEach((el) => (el.dataset.fm = '1'));
        animate(
            widgets,
            { opacity: [0, 1], y: [22, 0], scale: [0.97, 1] },
            { delay: stagger(0.1), type: spring, stiffness: 250, damping: 22 },
        );
    }

    // 5. Tabs, Tables & Form Sections
    const blocks = [...document.querySelectorAll('.fi-tabs:not([data-fm]), .fi-ta-ctn:not([data-fm]), .fi-section:not([data-fm])')];
    if (blocks.length) {
        blocks.forEach((el) => (el.dataset.fm = '1'));
        animate(
            blocks,
            { opacity: [0, 1], y: [18, 0] },
            { delay: stagger(0.06), type: spring, stiffness: 290, damping: 24 },
        );
    }

    // 6. Staggered Table Rows (smooth spring slide-in)
    const rows = [...document.querySelectorAll('.fi-ta-table tbody tr.fi-ta-row:not([data-fm])')];
    if (rows.length) {
        rows.forEach((el) => (el.dataset.fm = '1'));
        animate(
            rows.slice(0, 20),
            { opacity: [0, 1], x: [-12, 0] },
            { delay: stagger(0.03), type: spring, stiffness: 340, damping: 26 },
        );
    }

    // 7. Sidebar nav items spring hover & press
    const navItems = [...document.querySelectorAll('.fi-sidebar-item-btn:not([data-fm])')];
    navItems.forEach((item) => {
        item.dataset.fm = '1';
        hover(item, () => {
            animate(item, { x: 5 }, { type: spring, stiffness: 450, damping: 22 });
            return () => animate(item, { x: 0 }, { type: spring, stiffness: 400, damping: 24 });
        });
        press(item, () => {
            animate(item, { scale: 0.97 }, { type: spring, stiffness: 600, damping: 26 });
            return () => animate(item, { scale: 1 }, { type: spring, stiffness: 420, damping: 24 });
        });
    });

    // 8. Buttons tactile spring press
    const btns = [...document.querySelectorAll('.fi-btn:not([data-fm])')];
    btns.forEach((btn) => {
        btn.dataset.fm = '1';
        press(btn, () => {
            animate(btn, { scale: 0.95 }, { type: spring, stiffness: 650, damping: 25 });
            return () => animate(btn, { scale: 1 }, { type: spring, stiffness: 450, damping: 22 });
        });
    });
}

// Global Keyboard Shortcuts for Admin Panel
function bindAdminShortcuts() {
    if (window.__zagoShortcutsBound) return;
    window.__zagoShortcutsBound = true;

    document.addEventListener('keydown', (e) => {
        const key = (e.key || '').toLowerCase();

        // Ctrl+K / Cmd+K -> Focus Global Search
        if ((e.ctrlKey || e.metaKey) && key === 'k') {
            e.preventDefault();
            const input = document.querySelector('.fi-global-search-field input');
            if (input) {
                input.focus();
                input.select();
            }
            return;
        }

        // Ignore Alt shortcuts if user is typing inside input/textarea/contenteditable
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
    runFramerMotionPass();
    bindAdminShortcuts();
}

document.addEventListener('DOMContentLoaded', initAdminMotion);
document.addEventListener('livewire:navigated', () => requestAnimationFrame(initAdminMotion));

// Re-animate newly morphed table rows / modals from Livewire updates
const observer = new MutationObserver(() => {
    requestAnimationFrame(runFramerMotionPass);
});

if (document.body) {
    observer.observe(document.body, { childList: true, subtree: true });
} else {
    document.addEventListener('DOMContentLoaded', () => {
        observer.observe(document.body, { childList: true, subtree: true });
    });
}
