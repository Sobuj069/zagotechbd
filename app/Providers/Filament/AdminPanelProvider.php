<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\OrdersByStatusChart;
use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\RevenueTrendChart;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Filament\Widgets\ShopStatsOverview;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Zagotechbd Admin')
            ->defaultThemeMode(ThemeMode::Light)
            ->sidebarCollapsibleOnDesktop()
            ->login()
            ->colors([
                'primary' => Color::Blue,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        /* Seamless Deep Blue Topbar & Brand Header */
                        .fi-topbar-ctn,
                        .fi-topbar,
                        .fi-topbar-start,
                        .fi-topbar-end {
                            background-color: #091930 !important;
                            border-bottom: 1.5px solid #1e3a5f !important;
                        }
                        .fi-topbar .fi-logo,
                        .fi-topbar-start a,
                        .fi-topbar-start span,
                        .fi-topbar-open-sidebar-btn,
                        .fi-topbar-close-sidebar-btn,
                        .fi-topbar-open-collapse-sidebar-btn,
                        .fi-topbar-close-collapse-sidebar-btn,
                        .fi-topbar-open-sidebar-btn svg,
                        .fi-topbar-close-sidebar-btn svg,
                        .fi-topbar-open-collapse-sidebar-btn svg,
                        .fi-topbar-close-collapse-sidebar-btn svg {
                            color: #ffffff !important;
                        }
                        .fi-topbar .fi-global-search-field .fi-input-wrp {
                            background-color: rgba(255, 255, 255, 0.1) !important;
                            border: 1px solid #335c85 !important;
                        }
                        .fi-topbar .fi-global-search-field input {
                            color: #ffffff !important;
                        }
                        .fi-topbar .fi-global-search-field input::placeholder {
                            color: #93c5fd !important;
                        }
                        .fi-topbar .fi-global-search-field svg {
                            color: #93c5fd !important;
                        }

                        /* Deep Blue Filament Admin Sidebar */
                        .fi-sidebar {
                            background: linear-gradient(180deg, #0b1f3a 0%, #0f294a 100%) !important;
                            border-right: 1.5px solid #1e3a5f !important;
                        }
                        .fi-sidebar-header,
                        .fi-sidebar-header-ctn {
                            background-color: #091930 !important;
                            border-bottom: 1px solid #1e3a5f !important;
                        }
                        .fi-sidebar-header .fi-logo,
                        .fi-sidebar-header a,
                        .fi-sidebar-header span,
                        .fi-sidebar-close-sidebar-btn,
                        .fi-sidebar-close-collapse-sidebar-btn {
                            color: #ffffff !important;
                        }
                        .fi-sidebar-nav {
                            background: transparent !important;
                        }
                        .fi-sidebar-group-label {
                            color: #93c5fd !important;
                            font-weight: 700 !important;
                            letter-spacing: 0.03em !important;
                        }
                        .fi-sidebar-group-btn,
                        .fi-sidebar-group-collapse-btn,
                        .fi-sidebar-group-btn svg,
                        .fi-sidebar-group-collapse-btn svg {
                            color: #93c5fd !important;
                        }
                        .fi-sidebar-group-btn:hover,
                        .fi-sidebar-group-collapse-btn:hover {
                            color: #ffffff !important;
                        }
                        .fi-sidebar-item-btn {
                            border-radius: 0.5rem !important;
                            transition: transform 160ms cubic-bezier(0.22, 1, 0.36, 1), background-color 160ms ease, color 160ms ease !important;
                        }
                        .fi-sidebar-item-label {
                            color: #e2e8f0 !important;
                            font-weight: 500 !important;
                        }
                        .fi-sidebar-item-btn > svg,
                        .fi-sidebar-item-btn .fi-icon {
                            color: #cbd5e1 !important;
                        }
                        .fi-sidebar-item-btn:hover {
                            background-color: rgba(255, 255, 255, 0.1) !important;
                            transform: translateX(3px);
                        }
                        .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
                        .fi-sidebar-item-btn:hover > svg,
                        .fi-sidebar-item-btn:hover .fi-icon {
                            color: #ffffff !important;
                        }
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
                        .fi-sidebar-item-btn[aria-current="page"] {
                            background-color: #1d4ed8 !important;
                            box-shadow: inset 3px 0 0 #72BF44, 0 2px 6px rgba(0, 0, 0, 0.2) !important;
                        }
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > svg,
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon,
                        .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-label,
                        .fi-sidebar-item-btn[aria-current="page"] > svg,
                        .fi-sidebar-item-btn[aria-current="page"] .fi-icon {
                            color: #ffffff !important;
                            font-weight: 600 !important;
                        }
                        .fi-sidebar-footer {
                            border-top: 1px solid #1e3a5f !important;
                        }

                        /* Crisp bordered tables — Light Mode (with full horizontal scrolling!) */
                        .fi-ta-ctn {
                            border: 1.5px solid #64748b !important;
                            border-radius: 0.5rem !important;
                            overflow: visible !important;
                            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08) !important;
                        }
                        .fi-ta-content-ctn {
                            overflow-x: auto !important;
                            overflow-y: visible !important;
                            -webkit-overflow-scrolling: touch;
                            cursor: grab;
                            max-width: 100%;
                        }
                        .fi-ta-content-ctn.is-dragging {
                            cursor: grabbing !important;
                            user-select: none !important;
                            -webkit-user-select: none !important;
                        }
                        .fi-ta-content-ctn.is-dragging * {
                            user-select: none !important;
                            -webkit-user-select: none !important;
                            pointer-events: none;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar,
                        .zago-ta-top-scroll::-webkit-scrollbar {
                            height: 11px;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-track,
                        .zago-ta-top-scroll::-webkit-scrollbar-track {
                            background: #e2e8f0;
                            border-radius: 999px;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-thumb,
                        .zago-ta-top-scroll::-webkit-scrollbar-thumb {
                            background: #475569;
                            border-radius: 999px;
                            border: 2px solid #e2e8f0;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-thumb:hover,
                        .zago-ta-top-scroll::-webkit-scrollbar-thumb:hover {
                            background: #0f294a;
                        }
                        .zago-ta-scroll-bar {
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            padding: 4px 8px;
                            background: #f1f5f9;
                            border-bottom: 1px solid #cbd5e1;
                        }
                        .dark .zago-ta-scroll-bar {
                            background: #162238;
                            border-bottom-color: #334155;
                        }
                        .zago-ta-scroll-btn {
                            width: 24px;
                            height: 20px;
                            border-radius: 4px;
                            border: 1px solid #94a3b8;
                            background: #ffffff;
                            color: #0f294a;
                            font-weight: 800;
                            font-size: 14px;
                            line-height: 1;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            cursor: pointer;
                            flex-shrink: 0;
                        }
                        .zago-ta-scroll-btn:hover {
                            background: #0f294a;
                            color: #ffffff;
                            border-color: #0f294a;
                        }
                        .zago-ta-top-scroll {
                            flex: 1;
                            overflow-x: auto;
                            overflow-y: hidden;
                            height: 13px;
                        }
                        .zago-ta-top-scroll-inner {
                            height: 1px;
                        }
                        .fi-ta-table {
                            border-collapse: collapse !important;
                        }
                        html:not(.dark) .fi-ta-table thead tr {
                            background-color: #e2e8f0 !important;
                        }
                        html:not(.dark) .fi-ta-header-cell {
                            border-bottom: 1.5px solid #64748b !important;
                            border-right: 1px solid #94a3b8 !important;
                            font-weight: 700 !important;
                            color: #0f172a !important;
                        }
                        .fi-ta-header-cell:last-child,
                        .fi-ta-cell:last-child {
                            border-right: none !important;
                        }
                        html:not(.dark) .fi-ta-cell {
                            border-bottom: 1px solid #94a3b8 !important;
                            border-right: 1px solid #cbd5e1 !important;
                            color: #0f172a;
                        }
                        html:not(.dark) .fi-ta-row:nth-child(odd) {
                            background-color: #ffffff !important;
                        }
                        html:not(.dark) .fi-ta-row:nth-child(even) {
                            background-color: #f1f5f9 !important;
                        }
                        html:not(.dark) .fi-ta-row:hover {
                            background-color: #dbeafe !important;
                        }
                        html:not(.dark) .fi-section {
                            border: 1.5px solid #94a3b8 !important;
                            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
                        }
                        html:not(.dark) .fi-section-header {
                            border-bottom: 1px solid #cbd5e1 !important;
                            background-color: #f8fafc !important;
                        }
                        html:not(.dark) .fi-input-wrp {
                            border: 1px solid #94a3b8 !important;
                        }

                        /* High-Contrast Dark Mode — every row, cell & heading crisp and readable */
                        .dark .fi-ta-ctn {
                            border-color: #475569 !important;
                            background-color: #0f172a !important;
                        }
                        .dark .fi-ta-table thead tr {
                            background-color: #1e293b !important;
                        }
                        .dark .fi-ta-header-cell {
                            border-bottom: 1.5px solid #475569 !important;
                            border-right: 1px solid #334155 !important;
                            color: #f8fafc !important;
                            font-weight: 700 !important;
                        }
                        .dark .fi-ta-cell {
                            border-bottom: 1px solid #334155 !important;
                            border-right: 1px solid #334155 !important;
                            color: #f1f5f9 !important;
                        }
                        .dark .fi-ta-row:nth-child(odd) {
                            background-color: #0f172a !important;
                        }
                        .dark .fi-ta-row:nth-child(even) {
                            background-color: #162238 !important;
                        }
                        .dark .fi-ta-row:hover {
                            background-color: #1e3a5f !important;
                        }
                        .dark .fi-section {
                            border: 1.5px solid #334155 !important;
                            background-color: #0f172a !important;
                        }
                        .dark .fi-section-header {
                            border-bottom: 1px solid #334155 !important;
                            background-color: #162238 !important;
                        }
                        .dark .fi-input-wrp {
                            border-color: #475569 !important;
                        }
                        .fi-ta-row {
                            transition: background-color 140ms ease;
                        }

                        /* Framer Motion-style Spring Animations (GPU-accelerated, zero JS overhead) */
                        @keyframes zagoSpringIn {
                            0% {
                                opacity: 0;
                                transform: translateY(16px) scale(0.975);
                            }
                            70% {
                                opacity: 1;
                                transform: translateY(-2px) scale(1.005);
                            }
                            100% {
                                opacity: 1;
                                transform: translateY(0) scale(1);
                            }
                        }

                        .fi-wi-widget,
                        .fi-wi-stats-overview-stat {
                            will-change: transform, opacity;
                            animation: zagoSpringIn 480ms cubic-bezier(0.22, 1, 0.36, 1) both;
                        }
                        .fi-wi-stats-overview-stat:nth-child(1) { animation-delay: 40ms; }
                        .fi-wi-stats-overview-stat:nth-child(2) { animation-delay: 110ms; }
                        .fi-wi-stats-overview-stat:nth-child(3) { animation-delay: 180ms; }
                        .fi-wi-stats-overview-stat:nth-child(4) { animation-delay: 250ms; }

                        .fi-wi-widget:nth-child(2) { animation-delay: 140ms; }
                        .fi-wi-widget:nth-child(3) { animation-delay: 220ms; }
                        .fi-wi-widget:nth-child(4) { animation-delay: 290ms; }
                        .fi-wi-widget:nth-child(5) { animation-delay: 350ms; }

                        html:not(.dark) .fi-wi-stats-overview-stat,
                        html:not(.dark) .fi-wi-chart {
                            border: 1.5px solid #cbd5e1 !important;
                            border-radius: 0.75rem !important;
                            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 240ms cubic-bezier(0.22, 1, 0.36, 1), border-color 200ms ease !important;
                        }
                        .dark .fi-wi-stats-overview-stat,
                        .dark .fi-wi-chart {
                            border: 1.5px solid #334155 !important;
                            background-color: #0f172a !important;
                            border-radius: 0.75rem !important;
                        }
                        .fi-wi-stats-overview-stat:hover,
                        .fi-wi-chart:hover {
                            transform: translateY(-3px) scale(1.008);
                            border-color: #1d4ed8 !important;
                            box-shadow: 0 12px 24px -8px rgba(15, 41, 74, 0.16) !important;
                        }

                        @media (prefers-reduced-motion: reduce) {
                            .fi-wi-widget,
                            .fi-wi-stats-overview-stat {
                                animation: none !important;
                                transition: none !important;
                            }
                        }
                    </style>
                HTML),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <script>
                        (function () {
                            let activeEl = null, startX = 0, startScroll = 0, moved = false;

                            function findScroller(target) {
                                let el = target && target.nodeType === 1 ? target : null;
                                const container = el ? el.closest('.fi-ta-ctn') : null;
                                if (!container) return null;

                                while (el && el !== container.parentElement) {
                                    const style = window.getComputedStyle(el);
                                    const canScrollX = (style.overflowX === 'auto' || style.overflowX === 'scroll')
                                        && el.scrollWidth > el.clientWidth + 2;
                                    if (canScrollX) return el;
                                    el = el.parentElement;
                                }

                                const fallback = container.querySelector('.fi-ta-content-ctn');
                                if (fallback && fallback.scrollWidth > fallback.clientWidth + 2) {
                                    return fallback;
                                }
                                return null;
                            }

                            document.addEventListener('mousedown', (e) => {
                                if (e.button !== 0) return;
                                if (e.target.closest('a, button, input, select, textarea, label, [role="button"], .fi-dropdown-panel, .fi-modal, .zago-ta-scroll-bar')) return;
                                const scroller = findScroller(e.target);
                                if (!scroller) return;
                                activeEl = scroller;
                                moved = false;
                                startX = e.clientX;
                                startScroll = scroller.scrollLeft;
                            }, true);

                            document.addEventListener('mousemove', (e) => {
                                if (!activeEl) return;
                                const dx = e.clientX - startX;
                                if (!moved && Math.abs(dx) < 5) return;
                                if (!moved) {
                                    moved = true;
                                    activeEl.classList.add('is-dragging');
                                }
                                e.preventDefault();
                                activeEl.scrollLeft = startScroll - dx * 1.25;
                            });

                            const endDrag = () => {
                                if (!activeEl) return;
                                activeEl.classList.remove('is-dragging');
                                activeEl = null;
                                moved = false;
                            };
                            document.addEventListener('mouseup', endDrag);
                            window.addEventListener('blur', endDrag);

                            document.addEventListener('dragstart', (e) => {
                                if (activeEl && e.target.closest('.fi-ta-content-ctn')) {
                                    e.preventDefault();
                                }
                            });

                            function enhanceTables() {
                                document.querySelectorAll('.fi-ta-content-ctn').forEach((scroller) => {
                                    const table = scroller.querySelector('table.fi-ta-table');
                                    if (!table) return;

                                    let bar = scroller.previousElementSibling;
                                    const hasBar = bar && bar.classList.contains('zago-ta-scroll-bar');

                                    const needsScroll = scroller.scrollWidth > scroller.clientWidth + 4;
                                    if (!needsScroll) {
                                        if (hasBar) bar.remove();
                                        return;
                                    }

                                    if (!hasBar) {
                                        bar = document.createElement('div');
                                        bar.className = 'zago-ta-scroll-bar';
                                        bar.innerHTML =
                                            '<button type="button" class="zago-ta-scroll-btn" data-dir="-1" title="Scroll left">‹</button>' +
                                            '<div class="zago-ta-top-scroll"><div class="zago-ta-top-scroll-inner"></div></div>' +
                                            '<button type="button" class="zago-ta-scroll-btn" data-dir="1" title="Scroll right">›</button>';
                                        scroller.parentNode.insertBefore(bar, scroller);

                                        const topScroll = bar.querySelector('.zago-ta-top-scroll');
                                        let syncing = false;
                                        topScroll.addEventListener('scroll', () => {
                                            if (syncing) return;
                                            syncing = true;
                                            scroller.scrollLeft = topScroll.scrollLeft;
                                            syncing = false;
                                        });
                                        scroller.addEventListener('scroll', () => {
                                            if (syncing) return;
                                            syncing = true;
                                            topScroll.scrollLeft = scroller.scrollLeft;
                                            syncing = false;
                                        });
                                        bar.querySelectorAll('.zago-ta-scroll-btn').forEach((btn) => {
                                            btn.addEventListener('click', () => {
                                                const dir = parseInt(btn.dataset.dir || '1', 10);
                                                scroller.scrollBy({ left: dir * 320, behavior: 'smooth' });
                                            });
                                        });
                                    }

                                    const topScroll = bar.querySelector('.zago-ta-top-scroll');
                                    const inner = bar.querySelector('.zago-ta-top-scroll-inner');
                                    if (inner) inner.style.width = scroller.scrollWidth + 'px';
                                    if (topScroll) topScroll.scrollLeft = scroller.scrollLeft;
                                });
                            }

                            const scheduleEnhance = () => requestAnimationFrame(enhanceTables);
                            document.addEventListener('DOMContentLoaded', scheduleEnhance);
                            document.addEventListener('livewire:navigated', scheduleEnhance);
                            window.addEventListener('resize', scheduleEnhance);
                            setInterval(enhanceTables, 900);
                        })();
                    </script>
                HTML),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                ShopStatsOverview::class,
                RevenueTrendChart::class,
                OrdersByStatusChart::class,
                SalesByCategoryChart::class,
                RecentOrdersWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
