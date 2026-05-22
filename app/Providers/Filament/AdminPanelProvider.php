<?php

namespace App\Providers\Filament;

use App\Models\Pengaturan;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\RecentAbsensi;
use App\Filament\Widgets\AbsensiChart;
use App\Filament\Widgets\TopGuru;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // Warna fixed #10002b
        $primaryColor = '#10002b';

        // Ambil pengaturan dari database (kecuali warna)
        $appName = 'Absensi Selfie - Admin';
        $logoUrl = null;
        $faviconUrl = null;

        try {
            if (Schema::hasTable('pengaturan')) {
                $appNameSetting = Pengaturan::where('key', 'app_name')->first();
                if ($appNameSetting && $appNameSetting->value) {
                    $appName = $appNameSetting->value . ' - Admin';
                }

                $logo = Pengaturan::where('key', 'logo_app')->first();
                if ($logo && $logo->value) {
                    $logoUrl = asset($logo->value);
                }

                $favicon = Pengaturan::where('key', 'favicon')->first();
                if ($favicon && $favicon->value) {
                    $faviconUrl = asset($favicon->value);
                }

                // ABAIKAN primary_color dari database, tetap pakai #10002b
                // $primaryColorSetting = Pengaturan::where('key', 'primary_color')->first();
                // if ($primaryColorSetting && $primaryColorSetting->value) {
                //     $primaryColor = $primaryColorSetting->value;
                // }
            }
        } catch (\Exception $e) {
            // Gunakan default jika error
        }

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => $primaryColor,  // #10002b
            ])
            ->brandName($appName)
            ->brandLogo($logoUrl)
            ->brandLogoHeight('2.5rem')
            ->favicon($faviconUrl)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->widgets([
                Widgets\AccountWidget::class,
                StatsOverview::class,
                RecentAbsensi::class,
                AbsensiChart::class,
                TopGuru::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Data Master')
                    ->collapsible(false),
                NavigationGroup::make()
                    ->label('Transaksi')
                    ->collapsible(false),
                NavigationGroup::make()
                    ->label('Pengaturan')
                    ->collapsible(false),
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
