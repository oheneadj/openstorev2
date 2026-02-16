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
        $middleware->redirectUsersTo(function () {
            $user = \Illuminate\Support\Facades\Auth::user();
            
            if (!$user) {
                return route('login');
            }

            // 1. If user has a current business, send to dashboard
            if ($user->currentBusiness) {
                return route('dashboard', ['tenant' => $user->currentBusiness->slug]);
            }

            // 2. Fallback to first business
            $firstBusiness = $user->businesses()->first();
            if ($firstBusiness) {
                $user->current_business_id = $firstBusiness->id;
                $user->save();
                return route('dashboard', ['tenant' => $firstBusiness->slug]);
            }

            // 3. Fallback to business creation if no business exists
            return route('businesses.create');
        });

        $middleware->web(append: [
            \App\Http\Middleware\LogRouteAccess::class,
            \App\Http\Middleware\EnsureUserIsNotSuspended::class,
            \App\Http\Middleware\MonitorPerformance::class,
        ]);
        
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
