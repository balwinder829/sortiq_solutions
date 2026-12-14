<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictMainDomain
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $host = $request->getHost();

        $mainDomain = config('analytics.main_domain');
        $analyticsDomain = config('analytics.domain');

        // Block normal routes on analytics domain
        if ($host === $analyticsDomain) {
            abort(404);
        }

        // Allow main domain
        if ($host === $mainDomain) {
            return $next($request);
        }

        // Allow localhost and artisan serve locally
        if (app()->environment('local') &&
            in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {

            return $next($request);
        }

        abort(404);
    }
}