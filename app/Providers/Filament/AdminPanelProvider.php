<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\ShopStatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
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
            ->login()
            ->colors([
                'primary' => Color::Green,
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
                            transition: background-color 150ms ease, color 150ms ease !important;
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

                        /* Crisp dark-bordered table format across all Filament Admin resources */
                        .fi-ta-ctn {
                            border: 1.5px solid #64748b !important;
                            border-radius: 0.5rem !important;
                            overflow: hidden;
                            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08) !important;
                        }
                        .fi-ta-table {
                            border-collapse: collapse !important;
                        }
                        .fi-ta-table thead tr {
                            background-color: #e2e8f0 !important;
                        }
                        .fi-ta-header-cell {
                            border-bottom: 1.5px solid #64748b !important;
                            border-right: 1px solid #94a3b8 !important;
                            font-weight: 700 !important;
                            color: #0f172a !important;
                        }
                        .fi-ta-header-cell:last-child,
                        .fi-ta-cell:last-child {
                            border-right: none !important;
                        }
                        .fi-ta-cell {
                            border-bottom: 1px solid #94a3b8 !important;
                            border-right: 1px solid #cbd5e1 !important;
                        }
                        .fi-ta-row:nth-child(even) {
                            background-color: #f8fafc !important;
                        }
                        .fi-ta-row:hover {
                            background-color: #ecfdf5 !important;
                        }
                        /* Stronger borders on form sections and inputs for crisp readability */
                        .fi-section {
                            border: 1.5px solid #94a3b8 !important;
                            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
                        }
                        .fi-section-header {
                            border-bottom: 1px solid #cbd5e1 !important;
                            background-color: #f8fafc !important;
                        }
                        .fi-input-wrp {
                            border: 1px solid #94a3b8 !important;
                        }
                    </style>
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
                AccountWidget::class,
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
