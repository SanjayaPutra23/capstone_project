<?php

namespace App\Providers;

use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Production;
use Illuminate\Database\Eloquent\Relations\Relation;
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
        Relation::morphMap([
            'order' => Order::class,
            'custom_order' => CustomOrder::class,
            'production' => Production::class,
        ]);
    }
}
