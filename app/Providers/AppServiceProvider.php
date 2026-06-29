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
        $this->app->register(CoreAppServiceProvider::class);
        $this->app->register(CustomAppServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*Do not change below one start here*/
        require_once app_path('Helpers/sys_core_helpers.php');
        require_once app_path('Helpers/sys_helpers.php');
        /*Do not change below one end here*/
    }
//End
}
