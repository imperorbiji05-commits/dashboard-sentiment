<?php

namespace App\Providers\Filament;

use App\Filament\Pages\PublicStyleDashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use Filament\Enums\UserMenuPosition;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Selangor Public Feedback')
            ->colors([
                'primary' => Color::Amber,
                'danger' => Color::Rose,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
            ])
            ->darkMode(false)
            ->themeSwitcher(false)
            ->sidebarWidth('15.5rem')
            ->topbar(false)
            ->sidebarCollapsibleOnDesktop()
            ->userMenu(position: UserMenuPosition::Sidebar)
            ->globalSearch(false)
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        :root { --sp-amber: #f59e0b; --sp-amber-dark: #d97706; --sp-red: #b91c1c; }
                        body, .fi-body { background: #f6f7f9 !important; }
                        .fi-sidebar { background: #ffffff !important; border-right: 1px solid #e5e7eb !important; }
                        .fi-sidebar-header { border-bottom: 1px solid #e5e7eb !important; background: #ffffff !important; }
                        .fi-topbar { background: rgba(255, 255, 255, 0.96) !important; border-bottom: 1px solid #e5e7eb !important; }
                        .fi-sidebar-header { height: 70px !important; min-height: 70px !important; }
                        .fi-sidebar-header .fi-logo { color: #111827 !important; font-weight: 800 !important; }
                        .fi-sidebar-nav { padding-top: 18px !important; }
                        .fi-sidebar-group-label { color: #71717a !important; font-size: 11px !important; font-weight: 800 !important; letter-spacing: 0.12em !important; text-transform: uppercase !important; }
                        .fi-sidebar-item-button { min-height: 42px !important; border-radius: 8px !important; color: #6b7280 !important; font-weight: 650 !important; }
                        .fi-sidebar-item-active .fi-sidebar-item-button {
                            background: #fff7e8 !important;
                            color: #111827 !important;
                            box-shadow: inset 3px 0 0 var(--sp-amber) !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-icon,
                        .fi-sidebar-item-active .fi-sidebar-item-label { color: #d97706 !important; }
                        .fi-sidebar > div:last-of-type { margin-top: auto !important; }
                        .fi-sidebar [data-user-menu],
                        .fi-sidebar .fi-user-menu {
                            margin: 12px 8px 8px !important;
                            padding: 10px !important;
                            border: 1px solid #e5e7eb !important;
                            border-radius: 10px !important;
                            background: #fff !important;
                        }
                        .fi-sidebar [data-user-menu]:hover,
                        .fi-sidebar .fi-user-menu:hover {
                            border-color: #f59e0b !important;
                            background: #fff7e8 !important;
                        }
                        .fi-header-heading { color: #111827 !important; letter-spacing: -0.03em; }
                        .fi-section, .fi-ta-ctn, .fi-card, .fi-wi-stats-overview-stat {
                            border: 1px solid #e5e7eb !important;
                            border-radius: 12px !important;
                            box-shadow: 0 4px 16px rgb(17 24 39 / 0.04) !important;
                        }
                        .fi-ta-header-cell { background: #374151 !important; color: #fff !important; }
                        .fi-ta-header-cell .fi-icon-btn { color: #fff !important; }
                        .fi-ta-header-heading, .fi-ta-cell { border-color: #e5e7eb !important; }
                        .fi-ta-row:nth-child(even) { background: #f9fafb !important; }
                        .fi-ta-row:hover { background: #fffbeb !important; }
                        .fi-btn-color-primary, .fi-btn-color-warning { border-radius: 8px !important; }
                        .fi-input, .fi-select-input, .fi-input-wrp {
                            border-radius: 8px !important;
                        }
                        .fi-badge { border-radius: 999px !important; }
                    </style>
HTML),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                PublicStyleDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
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
