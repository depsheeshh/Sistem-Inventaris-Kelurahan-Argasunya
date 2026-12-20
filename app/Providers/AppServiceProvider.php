<?php

namespace App\Providers;

use App\Models\Peminjaman;
use App\Models\PeminjamanPerson;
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
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        // Rate limiter untuk login (maks 5 percobaan per menit)
        RateLimiter::for('login', function (Request $request) {
            $key = strtolower((string) $request->input('username')) . '|' . $request->ip();

            return Limit::perMinute(5)->by($key)->response(function () {
                return back()
                    ->withInput(['username' => request('username')])
                    ->withErrors(['login' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.']);
            });
        });

        // Rate limiter untuk pengajuan publik (maks 10 pengajuan per 10 menit per IP)
        RateLimiter::for('public-booking', function (Request $request) {
            return Limit::perMinutes(10, 10)->by($request->ip())->response(function () {
                return back()
                    ->withInput()
                    ->with('error', 'Terlalu banyak pengajuan dalam waktu singkat. Silakan tunggu beberapa menit sebelum mencoba lagi.');
            });
        });

        // Share daftar ruangan dan jumlah pending peminjaman ke sidebar
        View::composer('layouts.sidebar', function ($view) {
            $pendingRuangan = Peminjaman::where('status', 'pending')->count();
            $pendingPerson  = PeminjamanPerson::where('status', 'pending')->count();

            $view->with([
                'sidebarRuangan'        => Ruangan::orderBy('nama')->get(),
                'sidebarPendingRuangan' => $pendingRuangan,
                'sidebarPendingPerson'  => $pendingPerson,
                'sidebarPendingTotal'   => $pendingRuangan + $pendingPerson,
            ]);
        });
    }
}
