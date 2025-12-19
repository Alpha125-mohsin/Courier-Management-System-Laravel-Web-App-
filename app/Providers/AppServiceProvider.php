<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Register middleware aliases
        $router = $this->app['router'];
        $router->aliasMiddleware('admin', \App\Http\Middleware\AdminMiddleware::class);
        $router->aliasMiddleware('agent', \App\Http\Middleware\AgentMiddleware::class);
        $router->aliasMiddleware('user', \App\Http\Middleware\UserMiddleware::class);
    }
}