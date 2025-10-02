<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ForceJsonResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        health: '/up',   // 👈 keep health check
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 🔹 Append ForceJsonResponse globally (all requests)
        $middleware->append(ForceJsonResponse::class);

        // 🔹 OR only prepend it for API routes
        $middleware->api(prepend: [
            ForceJsonResponse::class,
        ]);

        // 🔹 Optional alias so you can call it in routes
        $middleware->alias([
            'force.json' => ForceJsonResponse::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
