<?php

namespace App\Providers;

use App\Models\Menu;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('layouts._header', function ($view) {
            $menus = Menu::whereNull('parent_id')->with('children')->orderBy('order')->get();
            $view->with('menus', $menus);
        });
    }
}
