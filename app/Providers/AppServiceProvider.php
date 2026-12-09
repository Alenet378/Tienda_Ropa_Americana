<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
<<<<<<< HEAD
         URL::forceScheme('https');
=======
       // URL::forceScheme('https');
>>>>>>> da0ff62d01be213dcbde3e486a110be8ac1fb9fc

        if($this->app->environment('production')){
            
        }
    }
}
