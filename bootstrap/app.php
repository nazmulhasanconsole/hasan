<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withProviders([
        \App\Providers\AppServiceProvider::class,
        \App\Providers\RouteServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'installer' => \App\Http\Middleware\InstallerMiddleware::class,
        ]);
        // Push installer middleware to web group so it runs on all web routes
        $middleware->appendToGroup('web', \App\Http\Middleware\InstallerMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

// Ensure a valid encryption key exists for first-run installer requests
try {
    $key = env('APP_KEY');
    if (!$key || !is_string($key) || trim($key) === '') {
        $random = base64_encode(random_bytes(32));
        $app->config->set('app.key', 'base64:'.$random);
    }
} catch (\Throwable $e) {
    // If random_bytes fails for any reason, leave as-is; installer will set key later
}

return $app;
