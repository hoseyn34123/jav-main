<?php

namespace App\Providers;

use App\Models\BaseProduct;
use App\Models\Language;
use App\Models\Order;
use App\Models\Setting;
use App\Observers\BaseProductObserver;
use Illuminate\Pagination\Paginator;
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
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        require_once app_path('Library/jdate.php');
        $setting = Setting::class;
        $all_languages = Language::all();
        $default_language = Language::getDefault()->first();
        View::share(compact('setting','all_languages','default_language'));
    }
}
