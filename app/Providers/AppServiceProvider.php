<?php

namespace App\Providers;

use App\Filament\Auth\Pages\Auth\LoginResponse as BaseLoginResponse;
use App\Filament\Auth\Pages\Auth\LogoutResponse as BaseLogoutResponse;
use Filament\Auth\Http\Responses\LoginResponse;
use Filament\Auth\Http\Responses\LogoutResponse;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LoginResponse::class, BaseLoginResponse::class);
      
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->bind(LogoutResponse::class, BaseLogoutResponse::class);
    }

}
