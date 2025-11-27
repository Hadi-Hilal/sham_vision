<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'is_admin' => \App\Http\Middleware\IsAdmin::class,
            /**** localS ****/
            'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
        ]);

        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Handle 404 errors with Inertia
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Not Found'], 404);
            }

            // Try Inertia for web requests
            try {
                return \Inertia\Inertia::render('Error404')
                    ->toResponse($request)
                    ->setStatusCode(404);
            } catch (\Throwable $t) {
                // If Inertia fails, return a simple HTML response
                return response()->view('errors::404', [], 404);
            }
        });

//        // Handle 500 errors with Inertia (only for non-HTTP / non-validation errors)
//        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
//            // Skip 404 errors - they're handled above
//            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
//                return null;
//            }
//
//            // IMPORTANT: Skip validation exceptions so Laravel can return 422 (JSON) or redirect with errors
//            if ($e instanceof \Illuminate\Validation\ValidationException) {
//                return null;
//            }
//
//            if ($request->expectsJson() || $request->is('api/*')) {
//                return response()->json(['message' => 'Server Error'], 500);
//            }
//
//            // Try Inertia for web requests
//            try {
//                $message = $e->getMessage();
//                $trace = config('app.debug') ? $e->getTraceAsString() : null;
//
//                return \Inertia\Inertia::render('Error500', [
//                    'error' => $message,
//                    'trace' => $trace,
//                ])
//                    ->toResponse($request)
//                    ->setStatusCode(500);
//            } catch (\Throwable $t) {
//                // If Inertia fails, return a simple HTML response
//                return response()->view('errors::500', [], 500);
//            }
//        });
    })

    ->create();
