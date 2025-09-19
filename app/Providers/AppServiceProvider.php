<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Support\Facades\Schema;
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
        View::composer(['layouts.client'], function (\Illuminate\View\View $view) {
            $settings = [];
            if (Schema::hasTable('settings')) {
                $settings = Setting::query()->first();
            }
            $categories = Category::query()->where('status', 1)->limit(4)->get();
            $cartService = app(CartService::class);
            $carts = $cartService->cartList();
            $view->with([
                'settings' => $settings,
                'carts' => $carts,
                'categories' => $categories,
            ]);
        });
        View::composer('client.contact', function (\Illuminate\View\View $view) {
            $settings = [];
            if (Schema::hasTable('settings')) {
                $settings = Setting::query()->first();
            }
            $view->with(['settings' => $settings]);
        });
    }
}
