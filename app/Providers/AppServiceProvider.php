<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Izin "kelola-akun": hanya akun berperan admin.
        // Dipakai di route (middleware can:kelola-akun) dan di menu (@can).
        Gate::define('kelola-akun', fn (User $user) => $user->isAdmin());
    }
}