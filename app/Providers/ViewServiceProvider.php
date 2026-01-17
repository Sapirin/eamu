<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Menu;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
                    $view->with(
                'utilityMenu',
                \App\Models\Menu::where('name', 'utility')->with('items')->first()
            );

            $view->with(
                'mainMenu',
                \App\Models\Menu::where('name', 'main')->with('items')->first()
            );

            $view->with('footerMenu',
                Menu::where('name', 'footer')->with('items')->first()
            );
        });
    }
}