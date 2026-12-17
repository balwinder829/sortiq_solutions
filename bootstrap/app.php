<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',

        then: function () {

            // Private Analytics Routes
            \Illuminate\Support\Facades\Route::middleware('web')
                ->group(base_path('routes/analytics.php'));

            // Main Application Routes
            \Illuminate\Support\Facades\Route::middleware([
                'web',
                'main.domain'
            ])->group(base_path('routes/web.php'));

        },
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Separate analytics session cookie
        $middleware->prepend(
            \App\Http\Middleware\AnalyticsSessionCookie::class
        );

        $middleware->prependToGroup('web', \App\Http\Middleware\BlockBlockedIp::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\AllowIpWhitelist::class);
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\LogSystemActivity::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Domain Based Login Redirect
        |--------------------------------------------------------------------------
        */

        $middleware->redirectGuestsTo(function (
            \Illuminate\Http\Request $request
        ) {

            if ($request->getHost() === config('analytics.domain')) {
                return route('analytics.login');
            }

            // Sales CRM login
            if ($request->is('sales', 'sales/*')) {
                return route('sale_staff.login');
            }

            return route('login');

        });
        $middleware->alias([
            'ip.whitelist' => \App\Http\Middleware\AllowIpWhitelist::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'enquiry.otp' => \App\Http\Middleware\EnquiryOtpCheck::class,
            'can:view-enquiry' => \App\Http\Middleware\CanViewEnquiry::class,
            // 'permission' => \App\Http\Middleware\PermissionMiddleware::class,
            // ✅ Spatie ONLY
            'permission' => PermissionMiddleware::class,
            'role'       => RoleMiddleware::class,
            'legacy.role' => \App\Http\Middleware\LegacyRole::class,
            'hybrid' => \App\Http\Middleware\HybridAccessMiddleware::class,
            'main.domain' => \App\Http\Middleware\RestrictMainDomain::class,
            'analytics.owner' => \App\Http\Middleware\AnalyticsOwner::class,
            'analytics.otp' => \App\Http\Middleware\AnalyticsOtpCheck::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
