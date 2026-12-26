<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'permission' => PermissionMiddleware::class,
            'role' => RoleMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        // Guest-only pages such as /login send signed-in people to their own dashboard.
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()->homeUrl());
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Long multi-step forms (manufacturer registration, admin forms with uploads)
        // should send people back to the form with a clear message instead of a bare
        // "413 Content Too Large" or "419 Page Expired" error page.
        $exceptions->render(function (PostTooLargeException $exception, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            return back()->withErrors([
                'form' => 'The files you attached are too large to upload together, so the form was not submitted. Please choose smaller files (logos up to 2 MB, documents up to 5 MB) and try again.',
            ]);
        });

        $exceptions->render(function (HttpException $exception, Request $request) {
            if ($exception->getStatusCode() !== 419 || $request->expectsJson() || ! $request->isMethod('post')) {
                return null;
            }

            if ($request->routeIs('logout')) {
                return redirect()->route('login');
            }

            return back()
                ->withInput($request->except(['_token', 'password', 'password_confirmation']))
                ->withErrors([
                    'form' => 'Your session expired before the form was submitted. Your entries have been kept; please re-enter any password and re-attach files, then submit again.',
                ]);
        });
    })->create();
