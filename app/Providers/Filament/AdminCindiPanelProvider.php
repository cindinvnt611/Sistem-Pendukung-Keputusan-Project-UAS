<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Filament\Enums\ThemeMode;
use Filament\Navigation\NavigationGroup;

class AdminCindiPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin cindi')
            ->path('admin cindi')
            ->brandName('👟 LocalSole')
            ->login()
            ->colors([
                'primary' => Color::Pink,
            ])
            ->defaultThemeMode(ThemeMode::Light)
            ->darkMode(false)
            ->sidebarFullyCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Input Data')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label('Laporan')
                    ->collapsed(),
            ])
            // --- MUNCULIN LOGO DI TOPBAR SAAT SIDEBAR NGUMPET ---
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn (): string => '<div style="font-weight: 900; font-size: 1.4rem; color: #000000; padding-left: 0.5rem;">👟 LocalSole</div>',
            )
            // --- BAGIAN INJEKSI CSS (FULL PINK & TEKS HITAM) ---
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<style>
                    /* 1. Paksa Semua Lapisan Atas Jadi Pink */
                    body, .fi-body, .fi-layout, .fi-sidebar-header, header.fi-topbar, .fi-topbar nav { 
                        background-color: #FFF0F5 !important; 
                    }
                    
                    /* Hilangkan bayangan bawaan di atas biar nyatu mulus */
                    header.fi-topbar {
                        box-shadow: none !important;
                        border-bottom: none !important;
                    }

                    /* Sembunyikan logo bawaan di dalam sidebar biar ga dobel */
                    .fi-sidebar-header .fi-logo {
                        display: none !important;
                    }

                    /* 2. Teks Sidebar Jadi Hitam Tegas */
                    .fi-sidebar-item-label, .fi-sidebar-group-label, .fi-sidebar-item-icon { 
                        color: #000000 !important; 
                        font-weight: 700 !important; 
                    }

                    /* 3. Garis Pembatas Kanan HANYA di Navigasi Menu */
                    .fi-sidebar-nav {
                        border-right: 2px dashed #FFB6C1 !important; 
                        padding-right: 10px; 
                    }

                    /* 4. Garis Pembatas Bawah Antar Grup Sidebar */
                    .fi-sidebar-group { 
                        border-bottom: 2px dashed #FFB6C1 !important; 
                        padding-bottom: 1rem !important; 
                        margin-bottom: 1rem !important; 
                    }
                    .fi-sidebar-group:last-child { 
                        border-bottom: none !important; 
                    }
                </style>',
            )
            // --- BAGIAN FOOTER WEB ---
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn (): string => '
                    <div class="mt-6 text-center text-sm p-4" style="background-color: #FFF0F5; color: #000000; font-weight: 600;">
                        &copy; 2026 <b>LocalSole</b>. Cindi Novianti - 0110124072
                    </div>
                '
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsDashboard::class,
                \App\Filament\Widgets\HasilChartWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}