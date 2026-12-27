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
            ->brandName('Zagotechbd Admin')
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('2rem')
            ->favicon(asset('images/brand/zagotechbd-favicon.svg'))
            ->font('Plus Jakarta Sans')
            ->maxContentWidth('full')
            ->sidebarWidth('16.5rem')
            ->defaultThemeMode(ThemeMode::Light)
            ->sidebarCollapsibleOnDesktop()
            ->login()
            ->colors([
                'primary' => Color::Sky,
                'gray' => Color::Slate,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'info' => Color::Cyan,
            ])
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn () => view('filament.topbar-shortcuts'),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        :root {
                            --zago-accent: #0E94C4;
                            --zago-accent-2: #0284c7;
                            --zago-navy: #071426;
                            --zago-surface: #ffffff;
                            --zago-canvas: #f4f7fb;
                            --zago-border: rgba(15, 23, 42, 0.08);
                            --zago-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px -4px rgba(15, 23, 42, 0.06);
                            --zago-shadow-md: 0 2px 4px rgba(15, 23, 42, 0.04), 0 12px 28px -10px rgba(15, 23, 42, 0.12);
                        }

                        /* Brand Logo Badge (Auto-switches light/dark between sidebar, topbar & login) */
                        .zago-admin-brand {
                            display: inline-flex;
                            align-items: center;
                            gap: 8px;
                        }
                        .zago-brand-img-dark {
                            height: 28px;
                            width: auto;
                            display: block;
                        }
                        .zago-brand-img-light {
                            height: 28px;
                            width: auto;
                            display: none;
                        }
                        .fi-sidebar .zago-brand-img-dark,
                        .fi-topbar .zago-brand-img-dark,
                        .dark .zago-brand-img-dark {
                            display: none;
                        }
                        .fi-sidebar .zago-brand-img-light,
                        .fi-topbar .zago-brand-img-light,
                        .dark .zago-brand-img-light {
                            display: block;
                        }
                        .zago-admin-brand-pill {
                            font-size: 9px;
                            font-weight: 800;
                            letter-spacing: 0.1em;
                            padding: 2px 6px;
                            border-radius: 999px;
                            background: linear-gradient(135deg, #0E94C4, #38bdf8);
                            color: #ffffff;
                            box-shadow: 0 2px 8px rgba(14, 148, 196, 0.35);
                        }

                        /* Ambient Modern SaaS Canvas */
                        html:not(.dark) body.fi-body {
                            background:
                                radial-gradient(ellipse 80% 35% at 55% -10%, rgba(14, 148, 196, 0.09), transparent 70%),
                                var(--zago-canvas) !important;
                            color: #0f172a;
                        }
                        .dark body.fi-body {
                            background:
                                radial-gradient(ellipse 75% 35% at 55% -10%, rgba(14, 148, 196, 0.14), transparent 70%),
                                #060c18 !important;
                            color: #f1f5f9;
                        }

                        /* Cohesive Deep Midnight Glass Topbar (Matches Sidebar + Shimmer Accent) */
                        .fi-topbar-ctn,
                        .fi-topbar {
                            background:
                                radial-gradient(ellipse 50% 120% at 22% 0%, rgba(14, 148, 196, 0.22), transparent 70%),
                                linear-gradient(90deg, #06101f 0%, #0b2140 52%, #07162c 100%) !important;
                            backdrop-filter: blur(18px) saturate(160%);
                            -webkit-backdrop-filter: blur(18px) saturate(160%);
                            border-bottom: 1.5px solid rgba(56, 189, 248, 0.28) !important;
                            box-shadow: 0 6px 24px -10px rgba(6, 16, 31, 0.65) !important;
                        }
                        .fi-topbar .fi-icon-btn,
                        .fi-topbar .fi-topbar-open-sidebar-btn,
                        .fi-topbar .fi-topbar-close-sidebar-btn,
                        .fi-topbar .fi-topbar-open-collapse-sidebar-btn,
                        .fi-topbar .fi-topbar-close-collapse-sidebar-btn,
                        .fi-topbar .fi-icon-btn svg {
                            color: #e2e8f0 !important;
                        }
                        .fi-topbar .fi-icon-btn:hover {
                            background: rgba(255, 255, 255, 0.1) !important;
                            color: #ffffff !important;
                        }
                        .fi-topbar .fi-global-search-field .fi-input-wrp {
                            background: rgba(255, 255, 255, 0.09) !important;
                            border: 1px solid rgba(148, 163, 184, 0.28) !important;
                            border-radius: 999px !important;
                            transition: all 180ms ease;
                        }
                        .fi-topbar .fi-global-search-field .fi-input-wrp:focus-within {
                            background: rgba(15, 23, 42, 0.85) !important;
                            border-color: #38bdf8 !important;
                            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25) !important;
                        }
                        .fi-topbar .fi-global-search-field input {
                            color: #ffffff !important;
                        }
                        .fi-topbar .fi-global-search-field input::placeholder {
                            color: #94a3b8 !important;
                        }
                        .fi-topbar .fi-global-search-field svg {
                            color: #7dd3fc !important;
                        }

                        /* Topbar Quick Shortcut Pills + Keyboard Keycaps */
                        .zago-topbar-shortcuts {
                            display: none;
                            align-items: center;
                            gap: 8px;
                            margin-right: 12px;
                        }
                        @media (min-width: 1024px) {
                            .zago-topbar-shortcuts {
                                display: flex;
                            }
                        }
                        .zago-hide-lg {
                            display: none !important;
                        }
                        @media (min-width: 1280px) {
                            .zago-hide-lg {
                                display: inline-flex !important;
                            }
                        }
                        .zago-shortcut-pill {
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            padding: 5px 10px;
                            border-radius: 999px;
                            background: rgba(255, 255, 255, 0.08);
                            border: 1px solid rgba(148, 163, 184, 0.24);
                            color: #e2e8f0;
                            font-size: 12px;
                            font-weight: 600;
                            text-decoration: none;
                            white-space: nowrap;
                            cursor: pointer;
                            transition: background-color 160ms ease, border-color 160ms ease, color 160ms ease, box-shadow 160ms ease;
                        }
                        .zago-shortcut-pill:hover {
                            background: rgba(56, 189, 248, 0.18);
                            border-color: rgba(56, 189, 248, 0.55);
                            color: #ffffff;
                            box-shadow: 0 4px 14px -4px rgba(14, 148, 196, 0.45);
                        }
                        .zago-shortcut-cta {
                            background: linear-gradient(135deg, #0E94C4 0%, #0284c7 100%);
                            border-color: rgba(125, 211, 252, 0.45);
                            color: #ffffff;
                            box-shadow: 0 2px 10px rgba(14, 148, 196, 0.4);
                        }
                        .zago-shortcut-cta:hover {
                            background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%);
                            border-color: #7dd3fc;
                        }
                        .zago-shortcut-store {
                            background: rgba(16, 185, 129, 0.15);
                            border-color: rgba(52, 211, 153, 0.38);
                            color: #a7f3d0;
                        }
                        .zago-shortcut-store:hover {
                            background: rgba(16, 185, 129, 0.28);
                            border-color: #34d399;
                            color: #ffffff;
                        }
                        .zago-shortcut-search-hint {
                            padding: 5px 8px;
                            background: rgba(255, 255, 255, 0.06);
                        }
                        .zago-sp-icon {
                            width: 14px;
                            height: 14px;
                            flex-shrink: 0;
                        }
                        .zago-sp-badge {
                            min-width: 18px;
                            height: 18px;
                            padding: 0 5px;
                            border-radius: 999px;
                            background: #f59e0b;
                            color: #091526;
                            font-size: 10px;
                            font-weight: 800;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            line-height: 1;
                        }
                        .zago-kbd {
                            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
                            font-size: 10px;
                            font-weight: 700;
                            padding: 1px 5px;
                            border-radius: 4px;
                            background: rgba(2, 6, 23, 0.45);
                            border: 1px solid rgba(255, 255, 255, 0.2);
                            color: #bae6fd;
                            line-height: 1.3;
                        }

                        /* Premium Midnight Glass Sidebar */
                        .fi-sidebar {
                            background:
                                radial-gradient(circle at 0% 0%, rgba(14, 148, 196, 0.22), transparent 42%),
                                linear-gradient(180deg, #06101f 0%, #091a33 55%, #061224 100%) !important;
                            border-right: 1px solid rgba(148, 163, 184, 0.14) !important;
                        }
                        .fi-sidebar-header,
                        .fi-sidebar-header-ctn {
                            background: transparent !important;
                            border-bottom: 1px solid rgba(148, 163, 184, 0.12) !important;
                        }
                        .fi-sidebar-header .fi-logo,
                        .fi-sidebar-header a,
                        .fi-sidebar-header span,
                        .fi-sidebar-close-sidebar-btn,
                        .fi-sidebar-close-collapse-sidebar-btn,
                        .fi-sidebar-open-collapse-sidebar-btn {
                            color: #ffffff !important;
                        }
                        .fi-sidebar-nav {
                            background: transparent !important;
                            padding-inline: 0.75rem !important;
                        }
                        .fi-sidebar-nav::-webkit-scrollbar {
                            width: 5px;
                        }
                        .fi-sidebar-nav::-webkit-scrollbar-thumb {
                            background: rgba(148, 163, 184, 0.25);
                            border-radius: 999px;
                        }
                        .fi-sidebar-group-label {
                            color: #7dd3fc !important;
                            font-size: 10.5px !important;
                            font-weight: 700 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.09em !important;
                            opacity: 0.85;
                        }
                        .fi-sidebar-group-btn,
                        .fi-sidebar-group-collapse-btn,
                        .fi-sidebar-group-btn svg,
                        .fi-sidebar-group-collapse-btn svg {
                            color: #7dd3fc !important;
                        }
                        .fi-sidebar-item-btn {
                            border-radius: 0.65rem !important;
                            padding-block: 0.55rem !important;
                            border: 1px solid transparent !important;
                            transition: all 170ms cubic-bezier(0.22, 1, 0.36, 1) !important;
                        }
                        .fi-sidebar-item-label {
                            color: #cbd5e1 !important;
                            font-weight: 500 !important;
                            font-size: 0.84rem !important;
                        }
                        .fi-sidebar-item-btn > svg,
                        .fi-sidebar-item-btn .fi-icon {
                            color: #94a3b8 !important;
                            transition: color 170ms ease, transform 170ms ease;
                        }
                        .fi-sidebar-item-btn:hover {
                            background: rgba(255, 255, 255, 0.065) !important;
                            border-color: rgba(255, 255, 255, 0.07) !important;
                        }
                        .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
                        .fi-sidebar-item-btn:hover > svg,
                        .fi-sidebar-item-btn:hover .fi-icon {
                            color: #ffffff !important;
                        }
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
                        .fi-sidebar-item-btn[aria-current="page"] {
                            background: linear-gradient(90deg, rgba(14, 148, 196, 0.34) 0%, rgba(14, 148, 196, 0.12) 100%) !important;
                            border-color: rgba(56, 189, 248, 0.35) !important;
                            box-shadow: inset 3px 0 0 #38bdf8, 0 4px 14px -4px rgba(14, 148, 196, 0.45) !important;
                        }
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
                        .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-label {
                            color: #ffffff !important;
                            font-weight: 600 !important;
                        }
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > svg,
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon,
                        .fi-sidebar-item-btn[aria-current="page"] > svg,
                        .fi-sidebar-item-btn[aria-current="page"] .fi-icon {
                            color: #38bdf8 !important;
                        }

                        /* Page Header & Typography */
                        .fi-header-heading {
                            font-weight: 800 !important;
                            letter-spacing: -0.025em !important;
                        }
                        .fi-breadcrumbs-item-label {
                            font-weight: 600 !important;
                            font-size: 0.78rem !important;
                        }

                        /* Modern Gradient Primary Buttons (Framer Motion whileHover / whileTap spring) */
                        .fi-btn.fi-color-primary:not(.fi-outlined):not(.fi-btn-outlined) {
                            background: linear-gradient(135deg, #0E94C4 0%, #0284c7 100%) !important;
                            border: 1px solid rgba(255, 255, 255, 0.18) !important;
                            box-shadow: 0 2px 6px rgba(14, 148, 196, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.25) !important;
                            border-radius: 0.65rem !important;
                            font-weight: 600 !important;
                            transition: transform 200ms cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 200ms ease, filter 160ms ease !important;
                        }
                        .fi-btn.fi-color-primary:not(.fi-outlined):not(.fi-btn-outlined):hover {
                            transform: translateY(-2px) scale(1.015);
                            box-shadow: 0 8px 18px -4px rgba(14, 148, 196, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
                            filter: brightness(1.04);
                        }
                        .fi-btn {
                            border-radius: 0.65rem !important;
                            font-weight: 600 !important;
                            transition: transform 180ms cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 180ms ease, background-color 160ms ease !important;
                        }
                        .fi-btn:hover {
                            transform: translateY(-1px);
                        }
                        .fi-btn:active {
                            transform: translateY(0) scale(0.965) !important;
                        }

                        /* Floating Pill Tabs (Products Sections, etc.) */
                        html:not(.dark) .fi-tabs {
                            background: rgba(255, 255, 255, 0.94) !important;
                            border: 1px solid #cbd5e1 !important;
                            border-radius: 0.9rem !important;
                            padding: 0.35rem !important;
                            box-shadow: var(--zago-shadow-sm) !important;
                        }
                        .dark .fi-tabs {
                            background: rgba(15, 23, 42, 0.9) !important;
                            border: 1px solid #334155 !important;
                            border-radius: 0.9rem !important;
                            padding: 0.35rem !important;
                        }
                        .fi-tabs-item {
                            border-radius: 0.65rem !important;
                            font-weight: 600 !important;
                            transition: transform 180ms cubic-bezier(0.34, 1.56, 0.64, 1), background-color 150ms ease, color 150ms ease !important;
                        }
                        .fi-tabs-item:hover {
                            transform: translateY(-1px);
                        }
                        .fi-tabs-item:active {
                            transform: scale(0.97);
                        }
                        html:not(.dark) .fi-tabs-item.fi-active {
                            background: linear-gradient(135deg, #e0f2fe 0%, #f0f9ff 100%) !important;
                            color: #0369a1 !important;
                            box-shadow: inset 0 0 0 1px rgba(14, 148, 196, 0.3) !important;
                        }
                        .dark .fi-tabs-item.fi-active {
                            background: rgba(14, 148, 196, 0.2) !important;
                            color: #38bdf8 !important;
                            box-shadow: inset 0 0 0 1px rgba(56, 189, 248, 0.32) !important;
                        }

                        /* Modern Structured SaaS Tables (Bold Crisp Dark Borders) */
                        html:not(.dark) .fi-ta-ctn {
                            background: #ffffff !important;
                            border: 2px solid #475569 !important;
                            border-radius: 1rem !important;
                            overflow: visible !important;
                            box-shadow: var(--zago-shadow-sm) !important;
                        }
                        .dark .fi-ta-ctn {
                            background: #0d1729 !important;
                            border: 1.5px solid #64748b !important;
                            border-radius: 1rem !important;
                            overflow: visible !important;
                            box-shadow: 0 8px 24px -10px rgba(0, 0, 0, 0.5) !important;
                        }
                        .fi-ta-header-toolbar {
                            padding: 0.85rem 1.15rem !important;
                            border-bottom: 1.5px solid #64748b !important;
                        }
                        .dark .fi-ta-header-toolbar {
                            border-bottom-color: #475569 !important;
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
                            height: 9px;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-track,
                        .zago-ta-top-scroll::-webkit-scrollbar-track {
                            background: transparent;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-thumb,
                        .zago-ta-top-scroll::-webkit-scrollbar-thumb {
                            background: rgba(100, 116, 139, 0.42);
                            border-radius: 999px;
                            border: 2px solid transparent;
                            background-clip: content-box;
                        }
                        .fi-ta-content-ctn::-webkit-scrollbar-thumb:hover,
                        .zago-ta-top-scroll::-webkit-scrollbar-thumb:hover {
                            background: #0E94C4;
                            background-clip: content-box;
                        }
                        .zago-ta-scroll-bar {
                            display: flex;
                            align-items: center;
                            gap: 8px;
                            padding: 5px 12px;
                            background: #f8fafc;
                            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
                        }
                        .dark .zago-ta-scroll-bar {
                            background: rgba(15, 23, 42, 0.7);
                            border-bottom-color: rgba(148, 163, 184, 0.12);
                        }
                        .zago-ta-scroll-btn {
                            width: 24px;
                            height: 22px;
                            border-radius: 999px;
                            border: 1px solid rgba(15, 23, 42, 0.12);
                            background: #ffffff;
                            color: #334155;
                            font-weight: 800;
                            font-size: 13px;
                            line-height: 1;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            cursor: pointer;
                            flex-shrink: 0;
                            transition: all 150ms ease;
                        }
                        .dark .zago-ta-scroll-btn {
                            background: #1e293b;
                            border-color: rgba(148, 163, 184, 0.25);
                            color: #e2e8f0;
                        }
                        .zago-ta-scroll-btn:hover {
                            background: #0E94C4;
                            color: #ffffff;
                            border-color: #0E94C4;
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
                            background: #e2e8f0 !important;
                        }
                        html:not(.dark) .fi-ta-header-cell {
                            border-bottom: 2px solid #475569 !important;
                            border-right: 1.5px solid #64748b !important;
                            font-size: 11px !important;
                            font-weight: 800 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.055em !important;
                            color: #0f172a !important;
                            padding-block: 0.75rem !important;
                        }
                        html:not(.dark) .fi-ta-cell {
                            border-bottom: 1.5px solid #64748b !important;
                            border-right: 1.5px solid #94a3b8 !important;
                            color: #0f172a;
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
                            background-color: #f8fafc !important;
                        }
                        html:not(.dark) .fi-ta-row:hover {
                            background-color: #e0f2fe !important;
                        }

                        .dark .fi-ta-table thead tr {
                            background: #162642 !important;
                        }
                        .dark .fi-ta-header-cell {
                            border-bottom: 2px solid #64748b !important;
                            border-right: 1.5px solid #475569 !important;
                            font-size: 11px !important;
                            font-weight: 800 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.055em !important;
                            color: #f8fafc !important;
                            padding-block: 0.75rem !important;
                        }
                        .dark .fi-ta-cell {
                            border-bottom: 1.5px solid #475569 !important;
                            border-right: 1px solid #334155 !important;
                            color: #f1f5f9 !important;
                        }
                        .dark .fi-ta-row:nth-child(odd) {
                            background-color: #0d1729 !important;
                        }
                        .dark .fi-ta-row:nth-child(even) {
                            background-color: #111f36 !important;
                        }
                        .dark .fi-ta-row:hover {
                            background-color: rgba(14, 148, 196, 0.18) !important;
                        }
                        .fi-ta-row {
                            transition: background-color 140ms ease;
                        }

                        /* Modern Elevated Form Sections & Inputs */
                        html:not(.dark) .fi-section {
                            background: #ffffff !important;
                            border: 1px solid #cbd5e1 !important;
                            border-radius: 1rem !important;
                            box-shadow: var(--zago-shadow-sm) !important;
                            overflow: hidden;
                        }
                        html:not(.dark) .fi-section-header {
                            border-bottom: 1px solid #e2e8f0 !important;
                            background: linear-gradient(180deg, #fafcff 0%, #f1f5f9 100%) !important;
                        }
                        .dark .fi-section {
                            background: #0d1729 !important;
                            border: 1px solid #334155 !important;
                            border-radius: 1rem !important;
                            overflow: hidden;
                        }
                        .dark .fi-section-header {
                            border-bottom: 1px solid #334155 !important;
                            background: rgba(255, 255, 255, 0.03) !important;
                        }
                        html:not(.dark) .fi-input-wrp {
                            border: 1px solid #cbd5e1 !important;
                            border-radius: 0.65rem !important;
                            transition: border-color 150ms ease, box-shadow 150ms ease !important;
                        }
                        html:not(.dark) .fi-input-wrp:focus-within {
                            border-color: #0E94C4 !important;
                            box-shadow: 0 0 0 3px rgba(14, 148, 196, 0.15) !important;
                        }
                        .dark .fi-input-wrp {
                            border: 1px solid rgba(148, 163, 184, 0.22) !important;
                            border-radius: 0.65rem !important;
                        }
                        .dark .fi-input-wrp:focus-within {
                            border-color: #38bdf8 !important;
                            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18) !important;
                        }

                        /* Modals & Slide-overs */
                        .fi-modal-window {
                            border-radius: 1.15rem !important;
                            box-shadow: 0 24px 60px -16px rgba(15, 23, 42, 0.32) !important;
                        }
                        .fi-modal-close-overlay {
                            backdrop-filter: blur(5px);
                            -webkit-backdrop-filter: blur(5px);
                        }

                        /* Sleek Login Screen */
                        .fi-simple-layout {
                            background:
                                radial-gradient(circle at 18% 20%, rgba(14, 148, 196, 0.18), transparent 40%),
                                radial-gradient(circle at 82% 80%, rgba(11, 47, 86, 0.15), transparent 42%),
                                #f4f7fb !important;
                        }
                        .dark .fi-simple-layout {
                            background:
                                radial-gradient(circle at 18% 20%, rgba(14, 148, 196, 0.22), transparent 40%),
                                radial-gradient(circle at 82% 80%, rgba(2, 132, 199, 0.18), transparent 42%),
                                #060c18 !important;
                        }
                        .fi-simple-main {
                            border-radius: 1.25rem !important;
                            box-shadow: var(--zago-shadow-md) !important;
                            border: 1px solid rgba(15, 23, 42, 0.08) !important;
                        }

                        /* Modals & Dropdowns Pop-in (while real Framer Motion JS handles cards, tables, rows, buttons & shortcuts) */
                        @keyframes zagoModalPop {
                            0% { opacity: 0; transform: translateY(12px) scale(0.95); }
                            70% { opacity: 1; transform: translateY(-1px) scale(1.008); }
                            100% { opacity: 1; transform: translateY(0) scale(1); }
                        }
                        .fi-modal-window,
                        .fi-dropdown-panel {
                            animation: zagoModalPop 260ms cubic-bezier(0.22, 1, 0.36, 1) both;
                        }

                        .fi-wi-stats-overview-stat-value {
                            font-variant-numeric: tabular-nums !important;
                            letter-spacing: -0.03em !important;
                            font-weight: 800 !important;
                        }
                        html:not(.dark) .fi-wi-stats-overview-stat,
                        html:not(.dark) .fi-wi-chart {
                            position: relative;
                            background: #ffffff !important;
                            border: 1.5px solid #94a3b8 !important;
                            border-radius: 1rem !important;
                            box-shadow: var(--zago-shadow-sm) !important;
                            overflow: hidden;
                            transition: box-shadow 220ms ease, border-color 200ms ease !important;
                        }
                        .dark .fi-wi-stats-overview-stat,
                        .dark .fi-wi-chart {
                            position: relative;
                            background: #0d1729 !important;
                            border: 1.5px solid #475569 !important;
                            border-radius: 1rem !important;
                            overflow: hidden;
                            transition: box-shadow 220ms ease, border-color 200ms ease !important;
                        }
                        .fi-wi-stats-overview-stat::before {
                            content: '';
                            position: absolute;
                            inset-inline: 0;
                            top: 0;
                            height: 3px;
                            background: linear-gradient(90deg, #0E94C4, #38bdf8);
                            opacity: 0;
                            transition: opacity 220ms ease;
                        }
                        .fi-wi-stats-overview-stat:hover::before {
                            opacity: 1;
                        }
                        .fi-wi-stats-overview-stat:hover,
                        .fi-wi-chart:hover {
                            transform: translateY(-4px) scale(1.01);
                            border-color: rgba(14, 148, 196, 0.48) !important;
                            box-shadow: 0 16px 32px -12px rgba(14, 148, 196, 0.28) !important;
                        }

                        @media (prefers-reduced-motion: reduce) {
                            .fi-header,
                            .fi-tabs,
                            .fi-ta-ctn,
                            .fi-section,
                            .fi-modal-window,
                            .fi-dropdown-panel,
                            .fi-ta-row.zago-motion-row,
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

                            const scheduleEnhance = () => requestAnimationFrame(enhanceTables);
                            document.addEventListener('DOMContentLoaded', scheduleEnhance);
                            document.addEventListener('livewire:navigated', scheduleEnhance);
                            window.addEventListener('resize', scheduleEnhance);
                            setInterval(enhanceTables, 900);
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
