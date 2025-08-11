<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

      View::composer('*', function ($view) {
    $settings = Setting::first();
    
    $logoUrl = $settings && $settings->logo_path
        ? Storage::url($settings->logo_path)
        : null;

    $siteName = $settings ? $settings->site_name : 'Mi Sitio'; // Valor por defecto opcional

    $view->with([
        'logoUrl' => $logoUrl,
        'siteName' => $siteName,
    ]);
});

       Gate::define('access-dashboard', function ($user) {
    return $user->role === 'admin';
});
    }
}
