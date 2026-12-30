<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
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
        // Geliştirme ortamında gereksiz sorguları (N+1) hata olarak göster
        Model::preventLazyLoading($this->app->environment('local', 'testing'));

        // Pulse ekranını yalnızca yönetici görebilir
        Gate::define('viewPulse', fn (User $user) => $user->can('access admin area'));
    }
}
