<?php

namespace Storno\Laravel;

use Illuminate\Support\ServiceProvider;
use Storno\Laravel\Commands\ListSeriesCommand;
use Storno\Laravel\Commands\RegisterWebhookCommand;
use Storno\Laravel\Commands\TestConnectionCommand;
use Storno\Laravel\Http\Middleware\VerifyStornoSignature;

class StornoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/storno.php',
            'storno'
        );

        $this->app->singleton(StornoClient::class, function ($app) {
            return new StornoClient($app['config']['storno']);
        });
    }

    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/storno.php' => config_path('storno.php'),
        ], 'storno-config');

        // Register webhook routes
        $this->registerRoutes();

        // Register artisan commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                TestConnectionCommand::class,
                RegisterWebhookCommand::class,
                ListSeriesCommand::class,
            ]);
        }
    }

    private function registerRoutes(): void
    {
        $path = config('storno.webhook_path', 'storno/webhook');
        $middleware = config('storno.webhook_middleware', ['api']);

        // Ensure middleware includes signature verification
        if (! in_array(VerifyStornoSignature::class, $middleware)) {
            $middleware[] = VerifyStornoSignature::class;
        }

        $this->app['router']->group([
            'middleware' => $middleware,
        ], function ($router) use ($path) {
            $router->post($path, Http\Controllers\WebhookController::class . '@handle')
                ->name('storno.webhook');
        });
    }
}
