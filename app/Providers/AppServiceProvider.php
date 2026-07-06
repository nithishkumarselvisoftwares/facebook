<?php

namespace App\Providers;

use Auth;
use Gate;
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
        Gate::define('selfDelete', function (User $user,Post $post) {
            return $user->id === $post->user_id;
        });
    }
}
