<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\StoreProfile;
use Illuminate\Support\Facades\Auth;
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
        View::composer('*', function ($view): void {
            $view->with('storeProfile', StoreProfile::first());

            if ($view->getName() === 'layouts.admin') {
                $view->with('pendingOrderNotificationCount', Order::where('status', 'menunggu')->count());
            }

            if ($view->getName() === 'layouts.shop' && Auth::check()) {
                $view->with(
                    'orderStatusNotificationCount',
                    Auth::user()->orders()->whereNotNull('status_changed_at')->whereNull('status_seen_at')->count()
                );
            }
        });
    }
}
