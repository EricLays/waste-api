<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    public function register()
    {
        $this->app->bind(\App\Repositories\Contracts\HouseholdRepository::class, \App\Repositories\Mongo\MongoHouseholdRepository::class);
        $this->app->bind(\App\Repositories\Contracts\WasteRepository::class, \App\Repositories\Mongo\MongoWasteRepository::class);
        $this->app->bind(\App\Repositories\Contracts\PaymentRepository::class, \App\Repositories\Mongo\MongoPaymentRepository::class);
        $this->app->bind(\App\Repositories\Contracts\ReportRepository::class, \App\Repositories\Mongo\MongoReportRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
