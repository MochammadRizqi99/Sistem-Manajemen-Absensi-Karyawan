<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\BrandSetting;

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
    public function boot(): void
{
    view()->composer('*', function ($view) {
        $brand = BrandSetting::first();
        $view->with('brandName', $brand ? $brand->brand_name : 'Website Absensi');
    });
}
    // public function boot()
    // {
    //     //
    // }
}
