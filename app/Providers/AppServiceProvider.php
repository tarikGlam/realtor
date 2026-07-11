<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\View::composer([
            'frontend.themes.*.layouts.*',
            'frontend.shared.*',
            'frontend.layouts.*', // legacy
        ], function ($view) {
            $primaryMenu = \Illuminate\Support\Facades\Cache::rememberForever('menu_primary', function () {
                $menu = \App\Models\Menu::where('location', 'primary')->with(['items' => function($q) {
                    $q->whereNull('parent_id')->orderBy('sort_order')->with(['children' => function($q2) {
                        $q2->orderBy('sort_order');
                    }]);
                }])->first();
                
                return $menu;
            });

            $footerMenu = \Illuminate\Support\Facades\Cache::rememberForever('menu_footer', function () {
                $menu = \App\Models\Menu::where('location', 'footer')->with(['items' => function($q) {
                    $q->whereNull('parent_id')->orderBy('sort_order')->with(['children' => function($q2) {
                        $q2->orderBy('sort_order');
                    }]);
                }])->first();
                
                return $menu;
            });

            $view->with('primaryMenu', $primaryMenu);
            $view->with('footerMenu', $footerMenu);
        });
    }
}
