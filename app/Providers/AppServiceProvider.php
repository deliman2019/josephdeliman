<?php

namespace App\Providers;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Support\Facades\View;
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
        View::composer('components.shop-layout', fn ($view) => $view->with('cartCount', app(Cart::class)->count()));
        View::composer('components.admin-layout', fn ($view) => $view->with([
            'pendingCount' => Order::query()->where('status', Order::STATUS_PENDING)->count(),
            'latestPendingId' => (int) Order::query()->where('status', Order::STATUS_PENDING)->max('id'),
        ]));
    }
}
