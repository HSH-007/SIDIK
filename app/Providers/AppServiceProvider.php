<?php

namespace App\Providers;

use App\Models\Pustaka;
use App\Models\Training;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // Nilai item_type pada pivot klasifikasi
        Relation::morphMap([
            'training' => Training::class,
            'pustaka' => Pustaka::class,
        ]);
    }
}
