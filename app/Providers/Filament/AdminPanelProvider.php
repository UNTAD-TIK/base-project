<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Auth\Pages\Login;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Actions\Action;
use App\Filament\Pages\Settings;
use Illuminate\Support\Facades\Auth;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->globalSearch(false)
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->pages([
                Dashboard::class,
                Settings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->userMenuItems([
                // Display user's name as a header (non-clickable item)
                Action::make('profile')
                    ->label(fn (): string => (Auth::user()?->name ?? 'User'))
                    ->url('#')
                    ->icon('heroicon-m-user')
                    ->color('gray')
                    ->extraAttributes(['class' => 'font-medium cursor-default']),
                
                // Settings option
                Action::make('settings')
                    ->label('Settings')
                    ->url('/admin/settings')
                    ->icon('heroicon-o-cog-6-tooth'),
            ])
            ->renderHook(
                'panels::global-search.before',
                function (): ?\Illuminate\Contracts\View\View {
                    $user = \Illuminate\Support\Facades\Auth::user();
                    $roles = $user ? $user->roles()->get() : collect();
                    if ($roles->count() <= 1) {
                        return null;
                    }
                    $activeRoleId = session('active_role_id');
                    $activeRole = $roles->firstWhere('id', $activeRoleId) ?? $roles->first();
                    return view('filament.custom.header-menu', [
                        'roles' => $roles,
                        'activeRole' => $activeRole,
                    ]);
                },
            );
    }
}
