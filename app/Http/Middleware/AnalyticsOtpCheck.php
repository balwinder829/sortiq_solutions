<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AnalyticsOtpCheck
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        /*
        |--------------------------------------------------------------------------
        | Check Analytics OTP Verification
        |--------------------------------------------------------------------------
        */

        $verifiedUntil = (int) $request->session()->get(
            'analytics_otp_verified_until', 0
        );

        if ($verifiedUntil > now()->timestamp) {

            $response = $next($request);

            $response->headers->set(
                'Cache-Control',
                'no-store, private'
            );

            return $response;

        }


        /*
        |--------------------------------------------------------------------------
        | Remove Invalid OTP Verification
        |--------------------------------------------------------------------------
        */

        $request->session()->forget(
            'analytics_otp_verified_until'
        );


        /*
        |--------------------------------------------------------------------------
        | Handle AJAX Requests
        |--------------------------------------------------------------------------
        */

        if ($request->expectsJson()) {

            return response()->json([

                'status' => 'otp_required',

                'message' => 'Analytics OTP verification is required.',

                'redirect' => route('analytics.otp.show'),

            ], 403);

        }


        /*
        |--------------------------------------------------------------------------
        | Redirect To OTP Verification
        |--------------------------------------------------------------------------
        */

        return redirect()->route('analytics.otp.show');

    }
}