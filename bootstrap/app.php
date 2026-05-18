<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Enregistrement des middlewares personnalisés avec alias
        $middleware->alias([
            // Middleware admin (déjà créé)
            'admin' => \App\Http\Middleware\AdminMiddleware::class,

            // Middlewares Laravel standards (optionnels mais utiles)
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class . ':60,1', // 60 requêtes par minute
        ]);

        // Priorité d'exécution des middlewares (recommandé par Laravel)
        $middleware->priority([
            \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
            \Illuminate\Http\Middleware\TrustProxies::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Http\Middleware\ValidatePostSize::class,
            \Illuminate\Foundation\Http\Middleware\TrimStrings::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);

        // Optionnel : ajouter des middlewares globaux
        // $middleware->append(\App\Http\Middleware\TonMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Personnalisation des exceptions (ex : 404, 403, etc.) si besoin
        // $exceptions->renderable(function (Throwable $e, Request $request) {
        //     if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
        //         return response()->view('errors.404', [], 404);
        //     }
        // });
    })->create();