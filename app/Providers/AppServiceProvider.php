<?php

namespace App\Providers;

use App\Models\PenugasanGuru;
use App\Models\User;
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
        Gate::define('akses-penilaian', function (User $user, int $kelasId, int $mapelId): bool {
            if ($user->role !== 'guru' || ! $user->status_aktif || ! $user->id_guru) {
                return false;
            }

            return PenugasanGuru::cekHakAkses($user->id_guru, $kelasId, $mapelId);
        });
    }
}
