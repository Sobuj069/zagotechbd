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
