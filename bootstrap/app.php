<?php

use App\Http\Middleware\TrustProxies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'permission' => \App\Http\Middleware\CheckPermissions::class,
            'user.session' => \App\Http\Middleware\UserSessionMiddleware::class,
            'jwt.verify' => \App\Http\Middleware\JWTMiddleware::class,
            'path.session' => \App\Http\Middleware\PathScopedSession::class,
        ]);

        $middleware->web(prepend: [
            // Ensure path-scoped session cookie is set before session starts
            \App\Http\Middleware\PathScopedSession::class,
        ], append: [
            TrustProxies::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $exception, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => $exception->getMessage(),
                    'code' => 500
                ], 500);
            }

            if ($exception instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                return redirect()->route('not.found');
            }

            return null;
        });
    })->create();
