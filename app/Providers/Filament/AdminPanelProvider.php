<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\OrdersByStatusChart;
use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\RevenueTrendChart;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Filament\Widgets\ShopStatsOverview;
use App\Models\SiteSetting;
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
use Illuminate\Support\Facades\Vite;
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
            ->brandName(fn (): string => (string) (SiteSetting::getValue('site_name') ?: 'Zagotechbd'))
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('1.65rem')
            ->favicon(fn (): string => SiteSetting::mediaUrl('site_favicon') ?: asset('images/brand/zagotechbd-favicon.svg'))
            ->font('Inter')
            ->maxContentWidth('full')
            ->sidebarWidth('15.5rem')
            ->defaultThemeMode(ThemeMode::Light)
            ->sidebarCollapsibleOnDesktop()
            ->spa()
            ->login()
            ->colors([
                'primary' => Color::Zinc,
                'gray' => Color::Zinc,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'info' => Color::Blue,
            ])
            ->renderHook(
                PanelsRenderHook::SIMPLE_LAYOUT_START,
                fn () => view('filament.login-media'),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn () => view('filament.topbar-shortcuts'),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <script>
                        try {
                            if (localStorage.getItem('filament:sidebar:open') === 'false') {
                                document.documentElement.classList.add('zago-sb-collapsed');
                            }
                        } catch (e) {}
                    </script>
                    <style>
                        /* Authentic Clean Brand Logo (Auto switches dark/light cleanly) */
                        .zago-admin-brand {
                            display: inline-flex;
                            align-items: center;
                            flex-shrink: 0;
                        }
                        .zago-brand-img-dark {
                            height: 24px;
                            width: auto;
                            display: block;
                        }
                        .zago-brand-img-light {
                            height: 24px;
                            width: auto;
                            display: none;
                        }
                        .zago-brand-img-custom {
                            max-height: 28px;
                            max-width: 150px;
                            width: auto;
                            object-fit: contain;
                            display: block;
                        }
                        .fi-sidebar .zago-brand-img-dark,
                        .dark .zago-brand-img-dark {
                            display: none;
                        }
                        .fi-sidebar .zago-brand-img-light,
                        .dark .zago-brand-img-light {
                            display: block;
                        }
                        @media (min-width: 1024px) {
                            .fi-topbar {
                                padding-left: 0 !important;
                            }
                            .fi-topbar-start {
                                width: var(--sidebar-width, 15.5rem) !important;
                                min-height: var(--topbar-height, 4rem) !important;
                                background: #141417 !important;
                                border-right: 1px solid #27272a !important;
                                border-bottom: 1px solid #27272a !important;
                                padding-inline: 1rem !important;
                                margin-inline-end: 1rem !important;
                                margin-bottom: -1px !important;
                                box-sizing: border-box !important;
                                flex-shrink: 0 !important;
                            }
                            /* Paint sidebar & collapse icon immediately at 0ms (override Alpine x-cloak delay!) */
                            html:not(.zago-sb-collapsed) #fi-main-sidebar[x-cloak],
                            html:not(.zago-sb-collapsed) .fi-sidebar[x-cloak],
                            html:not(.zago-sb-collapsed) .fi-sidebar {
                                display: flex !important;
                                width: var(--sidebar-width, 15.5rem) !important;
                                transform: translateX(0) !important;
                            }
                            html.zago-sb-collapsed #fi-main-sidebar[x-cloak],
                            html.zago-sb-collapsed .fi-sidebar[x-cloak] {
                                display: flex !important;
                                width: var(--collapsed-sidebar-width, 4.5rem) !important;
                                transform: translateX(0) !important;
                            }
                            html:not(.zago-sb-collapsed) .fi-topbar-close-collapse-sidebar-btn[x-cloak] {
                                display: inline-flex !important;
                            }
                            html.zago-sb-collapsed .fi-topbar-open-collapse-sidebar-btn[x-cloak] {
                                display: inline-flex !important;
                            }
                            html.zago-sb-collapsed .fi-topbar-start {
                                width: var(--collapsed-sidebar-width, 4.5rem) !important;
                                justify-content: center;
                                padding-inline: 0.5rem !important;
                            }
                            html.zago-sb-collapsed .fi-topbar-start .fi-logo {
                                display: none !important;
                            }
                            .fi-topbar-start .zago-brand-img-dark {
                                display: none !important;
                            }
                            .fi-topbar-start .zago-brand-img-light {
                                display: block !important;
                            }
                            .fi-topbar-start button,
                            .fi-topbar-start svg {
                                color: #e4e4e7 !important;
                            }
                            .fi-topbar-start button:hover,
                            .fi-topbar-start button:hover svg {
                                color: #ffffff !important;
                                background: #222226 !important;
                            }
                        }

                        /* Calm Shopify / Stripe Neutral Canvas (Zero AI Glows or Gradients) */
                        html:not(.dark) body.fi-body {
                            background: #f5f5f7 !important;
                            color: #18181b;
                        }
                        .dark body.fi-body {
                            background: #09090b !important;
                            color: #f4f4f5;
                        }

                        /* Clean Architectural White / Matte Dark Topbar (Zero Overlap!) */
                        html:not(.dark) .fi-topbar-ctn,
                        html:not(.dark) .fi-topbar {
                            background: #ffffff !important;
                            border-bottom: 1px solid #d4d4d8 !important;
                            box-shadow: none !important;
                        }
                        .dark .fi-topbar-ctn,
                        .dark .fi-topbar {
                            background: #111113 !important;
                            border-bottom: 1px solid #27272a !important;
                            box-shadow: none !important;
                        }
                        .fi-topbar .fi-global-search-field {
                            max-width: 210px !important;
                            min-width: 140px !important;
                        }
                        html:not(.dark) .fi-topbar .fi-global-search-field .fi-input-wrp {
                            background: #f4f4f5 !important;
                            border: 1px solid #d4d4d8 !important;
                            border-radius: 0.5rem !important;
                            box-shadow: none !important;
                        }
                        html:not(.dark) .fi-topbar .fi-global-search-field .fi-input-wrp:focus-within {
                            background: #ffffff !important;
                            border-color: #18181b !important;
                            box-shadow: 0 0 0 2px rgba(24, 24, 27, 0.08) !important;
                        }
                        .dark .fi-topbar .fi-global-search-field .fi-input-wrp {
                            background: #18181b !important;
                            border: 1px solid #3f3f46 !important;
                            border-radius: 0.5rem !important;
                        }

                        /* Compact, Zero-Overlap Topbar Quick Actions */
                        .zago-topbar-actions {
                            display: none;
                            align-items: center;
                            gap: 6px;
                            margin-right: 6px;
                            flex-shrink: 0;
                        }
                        @media (min-width: 1024px) {
                            .zago-topbar-actions {
                                display: inline-flex;
                            }
                        }
                        .zago-tb-hide-md {
                            display: none !important;
                        }
                        @media (min-width: 1200px) {
                            .zago-tb-hide-md {
                                display: inline-flex !important;
                            }
                        }
                        .zago-tb-btn {
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            height: 32px;
                            padding: 0 10px;
                            border-radius: 0.45rem;
                            font-size: 12.5px;
                            font-weight: 500;
                            white-space: nowrap;
                            text-decoration: none;
                            border: 1px solid #d4d4d8;
                            background: #ffffff;
                            color: #27272a;
                            transition: background-color 140ms ease, border-color 140ms ease;
                        }
                        .zago-tb-btn:hover {
                            background: #f4f4f5;
                            border-color: #a1a1aa;
                        }
                        .dark .zago-tb-btn {
                            background: #18181b;
                            border-color: #3f3f46;
                            color: #e4e4e7;
                        }
                        .dark .zago-tb-btn:hover {
                            background: #27272a;
                            border-color: #52525b;
                        }
                        .zago-tb-primary {
                            background: #18181b !important;
                            border-color: #18181b !important;
                            color: #ffffff !important;
                        }
                        .zago-tb-primary:hover {
                            background: #27272a !important;
                            border-color: #27272a !important;
                        }
                        .dark .zago-tb-primary {
                            background: #f4f4f5 !important;
                            border-color: #f4f4f5 !important;
                            color: #09090b !important;
                        }
                        .dark .zago-tb-primary:hover {
                            background: #e4e4e7 !important;
                        }
                        .zago-tb-icon {
                            width: 14px;
                            height: 14px;
                            flex-shrink: 0;
                        }
                        .zago-tb-dot {
                            min-width: 18px;
                            height: 18px;
                            padding: 0 5px;
                            border-radius: 999px;
                            background: #dc2626;
                            color: #ffffff;
                            font-size: 10.5px;
                            font-weight: 700;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            line-height: 1;
                        }

                        /* Matte Graphite Sidebar (Calm, Flat, Zero Neon Glow — Shopify/Linear Craft) */
                        .fi-sidebar {
                            background: #141417 !important;
                            border-right: 1px solid #27272a !important;
                        }
                        .fi-sidebar-header,
                        .fi-sidebar-header-ctn {
                            background: #141417 !important;
                            border-bottom: 1px solid #27272a !important;
                        }
                        .fi-sidebar-header .fi-logo,
                        .fi-sidebar-header a,
                        .fi-sidebar-header span,
                        .fi-sidebar-close-sidebar-btn,
                        .fi-sidebar-close-collapse-sidebar-btn,
                        .fi-sidebar-open-collapse-sidebar-btn {
                            color: #f4f4f5 !important;
                        }
                        .fi-sidebar-nav {
                            background: transparent !important;
                            padding-inline: 0.65rem !important;
                        }
                        .fi-sidebar-nav::-webkit-scrollbar {
                            width: 5px;
                        }
                        .fi-sidebar-nav::-webkit-scrollbar-thumb {
                            background: #3f3f46;
                            border-radius: 999px;
                        }
                        .fi-sidebar-group-label {
                            color: #71717a !important;
                            font-size: 10.5px !important;
                            font-weight: 600 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.06em !important;
                        }
                        .fi-sidebar-group-btn,
                        .fi-sidebar-group-collapse-btn,
                        .fi-sidebar-group-btn svg,
                        .fi-sidebar-group-collapse-btn svg {
                            color: #71717a !important;
                        }
                        .fi-sidebar-item-btn {
                            border-radius: 0.45rem !important;
                            padding-block: 0.48rem !important;
                            transition: background-color 140ms ease, color 140ms ease !important;
                        }
                        .fi-sidebar-item-label {
                            color: #d4d4d8 !important;
                            font-weight: 500 !important;
                            font-size: 0.84rem !important;
                        }
                        .fi-sidebar-item-btn > svg,
                        .fi-sidebar-item-btn .fi-icon {
                            color: #a1a1aa !important;
                        }
                        .fi-sidebar-item-btn:hover {
                            background: #222226 !important;
                        }
                        .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
                        .fi-sidebar-item-btn:hover > svg,
                        .fi-sidebar-item-btn:hover .fi-icon {
                            color: #ffffff !important;
                        }
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
                        .fi-sidebar-item-btn[aria-current="page"] {
                            background: #27272a !important;
                            box-shadow: inset 2.5px 0 0 #0E94C4 !important;
                        }
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
                        .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-label,
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > svg,
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon,
                        .fi-sidebar-item-btn[aria-current="page"] > svg,
                        .fi-sidebar-item-btn[aria-current="page"] .fi-icon {
                            color: #ffffff !important;
                            font-weight: 600 !important;
                        }

                        /* Clean Typography & Flat Crisp Buttons */
                        .fi-header-heading {
                            font-weight: 700 !important;
                            letter-spacing: -0.02em !important;
                        }
                        .fi-btn {
                            border-radius: 0.45rem !important;
                            font-weight: 500 !important;
                            box-shadow: none !important;
                        }

                        /* Clean Structured Tabs */
                        html:not(.dark) .fi-tabs {
                            background: #ffffff !important;
                            border: 1px solid #a1a1aa !important;
                            border-radius: 0.6rem !important;
                            padding: 0.25rem !important;
                            box-shadow: none !important;
                        }
                        .dark .fi-tabs {
                            background: #141417 !important;
                            border: 1px solid #3f3f46 !important;
                            border-radius: 0.6rem !important;
                            padding: 0.25rem !important;
                        }
                        .fi-tabs-item {
                            border-radius: 0.4rem !important;
                            font-weight: 500 !important;
                        }
                        html:not(.dark) .fi-tabs-item.fi-active {
                            background: #18181b !important;
                            color: #ffffff !important;
                        }
                        .dark .fi-tabs-item.fi-active {
                            background: #f4f4f5 !important;
                            color: #09090b !important;
                        }

                        /* Crisp Bold Structured Tables (Clear Dark Borders + Smooth Horizontal Scroll) */
                        html:not(.dark) .fi-ta-ctn {
                            background: #ffffff !important;
                            border: 1.5px solid #52525b !important;
                            border-radius: 0.6rem !important;
                            overflow: visible !important;
                            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
                        }
                        .dark .fi-ta-ctn {
                            background: #141417 !important;
                            border: 1.5px solid #52525b !important;
                            border-radius: 0.6rem !important;
                            overflow: visible !important;
                        }
                        .fi-ta-header-toolbar {
                            padding: 0.75rem 1rem !important;
                            border-bottom: 1.5px solid #71717a !important;
                        }
                        .dark .fi-ta-header-toolbar {
                            border-bottom-color: #3f3f46 !important;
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
                            height: 10px;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-track,
                        .zago-ta-top-scroll::-webkit-scrollbar-track {
                            background: #e4e4e7;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-thumb,
                        .zago-ta-top-scroll::-webkit-scrollbar-thumb {
                            background: #52525b;
                            border-radius: 999px;
                            border: 2px solid #e4e4e7;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-thumb:hover,
                        .zago-ta-top-scroll::-webkit-scrollbar-thumb:hover {
                            background: #18181b;
                        }
                        .zago-ta-scroll-bar {
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            padding: 4px 10px;
                            background: #f4f4f5;
                            border-bottom: 1px solid #a1a1aa;
                        }
                        .dark .zago-ta-scroll-bar {
                            background: #18181b;
                            border-bottom-color: #3f3f46;
                        }
                        .zago-ta-scroll-btn {
                            width: 24px;
                            height: 20px;
                            border-radius: 4px;
                            border: 1px solid #a1a1aa;
                            background: #ffffff;
                            color: #18181b;
                            font-weight: 700;
                            font-size: 13px;
                            line-height: 1;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            cursor: pointer;
                            flex-shrink: 0;
                        }
                        .dark .zago-ta-scroll-btn {
                            background: #27272a;
                            border-color: #52525b;
                            color: #f4f4f5;
                        }
                        .zago-ta-scroll-btn:hover {
                            background: #18181b;
                            color: #ffffff;
                            border-color: #18181b;
                        }
                        .zago-ta-top-scroll {
                            flex: 1;
                            overflow-x: auto;
                            overflow-y: hidden;
                            height: 12px;
                        }
                        .zago-ta-top-scroll-inner {
                            height: 1px;
                        }

                        .fi-ta-table {
                            border-collapse: collapse !important;
                        }
                        html:not(.dark) .fi-ta-table thead tr {
                            background: #e4e4e7 !important;
                        }
                        html:not(.dark) .fi-ta-header-cell {
                            border-bottom: 2px solid #52525b !important;
                            border-right: 1.5px solid #71717a !important;
                            font-size: 11px !important;
                            font-weight: 700 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.04em !important;
                            color: #18181b !important;
                            padding-block: 0.7rem !important;
                        }
                        html:not(.dark) .fi-ta-cell {
                            border-bottom: 1.5px solid #71717a !important;
                            border-right: 1.5px solid #a1a1aa !important;
                            color: #18181b;
                        }
                        .fi-ta-header-cell:last-child,
                        .fi-ta-cell:last-child {
                            border-right: none !important;
                        }
                        .fi-ta-row:last-child .fi-ta-cell {
                            border-bottom: none !important;
                        }
                        html:not(.dark) .fi-ta-row:nth-child(odd) {
                            background-color: #ffffff !important;
                        }
                        html:not(.dark) .fi-ta-row:nth-child(even) {
                            background-color: #fafafa !important;
                        }
                        html:not(.dark) .fi-ta-row:hover {
                            background-color: #f4f4f5 !important;
                        }

                        .dark .fi-ta-table thead tr {
                            background: #1f1f23 !important;
                        }
                        .dark .fi-ta-header-cell {
                            border-bottom: 2px solid #52525b !important;
                            border-right: 1.5px solid #3f3f46 !important;
                            font-size: 11px !important;
                            font-weight: 700 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.04em !important;
                            color: #f4f4f5 !important;
                            padding-block: 0.7rem !important;
                        }
                        .dark .fi-ta-cell {
                            border-bottom: 1.5px solid #3f3f46 !important;
                            border-right: 1px solid #27272a !important;
                            color: #f4f4f5 !important;
                        }
                        .dark .fi-ta-row:nth-child(odd) {
                            background-color: #141417 !important;
                        }
                        .dark .fi-ta-row:nth-child(even) {
                            background-color: #18181b !important;
                        }
                        .dark .fi-ta-row:hover {
                            background-color: #27272a !important;
                        }
                        .fi-ta-row {
                            transition: background-color 120ms ease;
                        }

                        /* Clean Architectural Cards, Sections & KPI Stats (Zero AI Glow) */
                        html:not(.dark) .fi-section,
                        html:not(.dark) .fi-wi-stats-overview-stat,
                        html:not(.dark) .fi-wi-chart {
                            background: #ffffff !important;
                            border: 1.5px solid #a1a1aa !important;
                            border-radius: 0.6rem !important;
                            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03) !important;
                        }
                        html:not(.dark) .fi-section-header {
                            border-bottom: 1px solid #d4d4d8 !important;
                            background: #fafafa !important;
                        }
                        .dark .fi-section,
                        .dark .fi-wi-stats-overview-stat,
                        .dark .fi-wi-chart {
                            background: #141417 !important;
                            border: 1.5px solid #3f3f46 !important;
                            border-radius: 0.6rem !important;
                        }
                        .dark .fi-section-header {
                            border-bottom: 1px solid #27272a !important;
                            background: #18181b !important;
                        }
                        .fi-wi-stats-overview-stat-value {
                            font-variant-numeric: tabular-nums !important;
                            letter-spacing: -0.025em !important;
                            font-weight: 700 !important;
                        }
                        html:not(.dark) .fi-input-wrp {
                            border: 1px solid #a1a1aa !important;
                            border-radius: 0.45rem !important;
                        }
                        html:not(.dark) .fi-input-wrp:focus-within {
                            border-color: #18181b !important;
                            box-shadow: 0 0 0 2px rgba(24, 24, 27, 0.08) !important;
                        }
                        .dark .fi-input-wrp {
                            border: 1px solid #3f3f46 !important;
                            border-radius: 0.45rem !important;
                        }
                        .fi-modal-window {
                            border-radius: 0.75rem !important;
                        }

                        /* Clean 50/50 Split-Screen Admin Login (Left: Pure Tech Photo, Right: Login Form) */
                        .zago-login-media {
                            display: none;
                        }
                        @media (min-width: 1024px) {
                            .fi-simple-layout {
                                display: grid !important;
                                grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr) !important;
                                min-height: 100dvh !important;
                                padding: 0 !important;
                                background: #ffffff !important;
                            }
                            .dark .fi-simple-layout {
                                background: #09090b !important;
                            }
                            .zago-login-media {
                                display: block;
                                position: sticky;
                                top: 0;
                                height: 100dvh;
                                width: 100%;
                                overflow: hidden;
                                background: #141417;
                            }
                            .zago-login-media-img {
                                width: 100%;
                                height: 100%;
                                object-fit: cover;
                                object-position: center;
                                display: block;
                            }
                            .fi-simple-main-ctn {
                                width: 100% !important;
                                min-height: 100dvh !important;
                                display: flex !important;
                                align-items: center !important;
                                justify-content: center !important;
                                padding: 2.5rem 3rem !important;
                                margin: 0 !important;
                                background: #ffffff !important;
                            }
                            .dark .fi-simple-main-ctn {
                                background: #09090b !important;
                            }
                            .fi-simple-main {
                                width: 100% !important;
                                max-width: 400px !important;
                                margin: 0 !important;
                                padding: 0 !important;
                                background: transparent !important;
                                box-shadow: none !important;
                                border: none !important;
                                --tw-ring-shadow: 0 0 #0000 !important;
                            }
                        }
                        .fi-simple-main .zago-brand-img-custom,
                        .fi-simple-main .zago-brand-img-dark,
                        .fi-simple-main .zago-brand-img-light {
                            max-height: 44px !important;
                            height: auto !important;
                            max-width: 190px !important;
                        }
                        .fi-simple-main .fi-simple-header-heading {
                            font-size: 1.65rem !important;
                            font-weight: 700 !important;
                            letter-spacing: -0.025em !important;
                        }
                        .fi-simple-main .fi-btn.fi-size-md {
                            height: 42px !important;
                            font-size: 0.9rem !important;
                            font-weight: 600 !important;
                        }
                    </style>
                HTML),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(
                    Vite::withEntryPoints(['resources/js/admin-motion.js'])->toHtml().<<<'HTML'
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

                            function syncSidebarState() {
                                try {
                                    const store = window.Alpine && window.Alpine.store && window.Alpine.store('sidebar');
                                    const isCollapsed = store
                                        ? !store.isOpen
                                        : localStorage.getItem('filament:sidebar:open') === 'false';
                                    document.documentElement.classList.toggle('zago-sb-collapsed', isCollapsed);
                                } catch (e) {}
                            }

                            document.addEventListener('click', (e) => {
                                if (e.target.closest('.fi-topbar-open-collapse-sidebar-btn, .fi-topbar-close-collapse-sidebar-btn')) {
                                    setTimeout(syncSidebarState, 10);
                                }
                            });

                            const scheduleEnhance = () => requestAnimationFrame(() => {
                                enhanceTables();
                                syncSidebarState();
                            });
                            document.addEventListener('DOMContentLoaded', scheduleEnhance);
                            document.addEventListener('alpine:initialized', syncSidebarState);
                            document.addEventListener('livewire:navigated', scheduleEnhance);
                            window.addEventListener('resize', scheduleEnhance);
                            setInterval(() => {
                                enhanceTables();
                                syncSidebarState();
                            }, 900);
                        })();
                    </script>
                HTML
                ),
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
