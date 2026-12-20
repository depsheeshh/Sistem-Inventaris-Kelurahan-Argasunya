<?php

namespace App\Providers;

use App\Models\Ruangan;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Gunakan Bootstrap 5 untuk tampilan pagination
        Paginator::useBootstrapFive();

        // Set locale Carbon ke Bahasa Indonesia (untuk format tanggal & PDF)
        Carbon::setLocale('id');

        // Rate limiter untuk login (maks 5 percobaan per menit per username+IP)
        RateLimiter::for('login', function (Request $request) {
            $key = strtolower((string) $request->input('username')).'|'.$request->ip();

            return Limit::perMinute(5)->by($key)->response(function () {
                return back()
                    ->withInput(['username' => request('username')])
                    ->withErrors(['login' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.']);
            });
        });

        // Share daftar ruangan khusus untuk sidebar
        View::composer('layouts.sidebar', function ($view) {
            $view->with('sidebarRuangan', Ruangan::orderBy('nama')->get());
        });
    }
}
