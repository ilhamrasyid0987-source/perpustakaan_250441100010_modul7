<?php

namespace App\Providers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Policies\PeminjamanPolicy;
use Illuminate\Support\Facades\Gate;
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
        // Modul 6 Soal 3: Gate kelola-buku hanya mengizinkan role admin dan petugas
        Gate::define('kelola-buku', function (User $user) {
            return $user->hasRole('admin') || $user->hasRole('petugas');
        });

        // Modul 6 Soal 4: Daftarkan PeminjamanPolicy untuk model Peminjaman
        Gate::policy(Peminjaman::class, PeminjamanPolicy::class);
    }
}
