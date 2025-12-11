<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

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
        Relation::morphMap([
            'Official' => \App\Models\Official::class,
            'RunningOfficial' => \App\Models\RunningOfficial::class,
            'CurrentSK' => \App\Models\CurrentSK::class,
            'RunningSK' => \App\Models\RunningSK::class,
        ]);
    }
}
