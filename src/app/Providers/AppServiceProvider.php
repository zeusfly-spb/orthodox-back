<?php

declare(strict_types=1);

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Contracts\Services\TourServiceInterface::class, \App\Services\TourService::class);
        $this->app->bind(\App\Contracts\Services\TourInheritanceServiceInterface::class, \App\Services\TourInheritanceService::class);
        $this->app->bind(\App\Contracts\Services\EntityServiceInterface::class, \App\Services\EntityService::class);

        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Date::use(CarbonImmutable::class);

        Model::shouldBeStrict();

        DB::prohibitDestructiveCommands(
            $this->app->isProduction(),
        );
    }
}
