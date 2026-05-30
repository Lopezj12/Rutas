<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\RutaInterface;
use App\Services\RutaService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RutaInterface::class, RutaService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
