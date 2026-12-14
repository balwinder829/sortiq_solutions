<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AnalyticsOwner
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        /*
        |--------------------------------------------------------------------------
        | Analytics Domain Validation
        |--------------------------------------------------------------------------
        */

        if (!config('analytics.enabled')) {
            abort(404);
        }

        if ($request->getHost() !== config('analytics.domain')) {
            abort(404);
        }


        /*
        |--------------------------------------------------------------------------
        | Authorized User Validation
        |--------------------------------------------------------------------------
        */

        $user = $request->user('web');

        $ownerIds = config('analytics.owner_ids', []);

        if (
            !$user
            || $user->trashed()
            || $user->status === 'inactive'
            || !in_array((int) $user->id, $ownerIds, true)
        ) {
            abort(403, 'Unauthorized access.');
        }


        /*
        |--------------------------------------------------------------------------
        | Separate Analytics Login
        |--------------------------------------------------------------------------
        */

        if (
            $request->session()->get('analytics_authenticated') !== true
        ) {
            return $this->expireSession(
                $request,
                'Please log in to private analytics.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Analytics Session Timestamps
        |--------------------------------------------------------------------------
        */

        $now = now()->timestamp;

        $loginAt = (int) $request->session()->get(
            'analytics_login_at', 0
        );

        $lastActivityAt = (int) $request->session()->get(
            'analytics_last_activity_at', 0
        );

        $idleTimeout = max(
            1,
            (int) config('analytics.idle_timeout_minutes', 15)
        ) * 60;

        $maxLoginDuration = max(
            1,
            (int) config('analytics.max_login_minutes', 120)
        ) * 60;


        /*
        |--------------------------------------------------------------------------
        | Invalid Or Old Analytics Session
        |--------------------------------------------------------------------------
        */

        if ($loginAt <= 0 || $lastActivityAt <= 0) {

            return $this->expireSession(
                $request,
                'Please log in again to initialize your secure session.'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Maximum Login Duration
        |--------------------------------------------------------------------------
        */

        if (($now - $loginAt) >= $maxLoginDuration) {

            return $this->expireSession(
                $request,
                'Maximum analytics session duration reached. Please log in again.'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Inactivity Timeout
        |--------------------------------------------------------------------------
        */

        if (($now - $lastActivityAt) >= $idleTimeout) {

            return $this->expireSession(
                $request,
                'You have been logged out due to inactivity.'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Continue Request
        |--------------------------------------------------------------------------
        */

        $response = $next($request);

        $response->headers->set(
            'Cache-Control',
            'no-store, private'
        );

        return $response;

    }


    /*
    |--------------------------------------------------------------------------
    | Expire Analytics Session
    |--------------------------------------------------------------------------
    */

    private function expireSession(
        Request $request,
        string $message
    ): Response {

        Auth::guard('web')->logoutCurrentDevice();

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        // Handle AJAX requests.
        if ($request->expectsJson()) {

            return response()->json([

                'status' => 'session_expired',

                'message' => $message,

                'redirect' => route('analytics.login'),

            ], 401)->header(
                'Cache-Control',
                'no-store, private'
            );

        }


        // Handle normal browser requests.
        return redirect()
            ->route('analytics.login')
            ->with('error', $message);

    }

}