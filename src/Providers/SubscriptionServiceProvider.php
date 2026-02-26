<?php

namespace Bytebeez\SubscriptionCore\Providers;

use Illuminate\Support\ServiceProvider;

class SubscriptionServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Merge default config with app config
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/subscription.php',
            'subscription'
        );
    }

    public function boot()
    {
        // Allow publishing config file
        $this->publishes([
            __DIR__ . '/../../config/subscription.php' =>
            config_path('subscription.php'),
        ], 'subscription-config');


        // Allow publishing migration files
        $this->publishes([
            __DIR__ . '/../../database/migrations' =>
            database_path('migrations'),
        ], 'subscription-migrations');


        // Auto-load migrations even if not published
        $this->loadMigrationsFrom(
            __DIR__ . '/../../database/migrations'
        );
    }
}
