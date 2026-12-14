<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AnalyticsSessionCookie
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if ($request->getHost() === config('analytics.domain')) {

            config([
                'session.cookie' => config('analytics.session_cookie'),
                'session.domain' => null,
            ]);

        }

        return $next($request);
    }
}