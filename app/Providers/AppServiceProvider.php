<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
       Blade::directive('js', function($url){
            return "<script type='text/javascript' src='<?=asset('cdns/node_modules/'.$url)?>'></script>";
        });

        Blade::directive('css', function($url){
            return "<link rel='stylesheet' href='<?=asset('cdns/node_modules/'.$url)?>'>";
        });

        Blade::directive('custom_js', function($url){
            return "<script type='text/javascript' src='<?=asset('cdns/custom/js/'.$url)?>'></script>";
        });

        Blade::directive('custom_css', function($url){
            return "<link rel='stylesheet' href='<?=asset('cdns/custom/css/'.$url)?>'>";
        });
    }
}
