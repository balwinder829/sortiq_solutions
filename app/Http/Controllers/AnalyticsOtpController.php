<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AnalyticsOtpController extends Controller
{
    /**
     * Show OTP verification page.
     */
    public function show(Request $request)
    {
        if (
            (int) $request->session()->get(
                'analytics_otp_verified_until', 0
            ) > now()->timestamp
        ) {
            // return redirect()->route('admin.sales-analytics.index');
            return redirect()->route('analytics.dashboard');
        }

        $email = config('analytics.otp_email');

        abort_unless(
            filter_var($email, FILTER_VALIDATE_EMAIL),
            503,
            'Analytics OTP email is not configured.'
        );

        [$local, $domain] = explode('@', $email, 2);

        $maskedEmail = substr($local, 0, 1)
            . str_repeat('*', max(3, strlen($local) - 1))
            . '@'
            . $domain;

        return response()
            ->view('auth.analytics-otp', compact('maskedEmail'))
            ->header('Cache-Control', 'no-store, private');
    }


    /**
     * Send / Resend Analytics OTP.
     */
    public function sendOtp(Request $request)
    {
        $recipientEmail = config('analytics.otp_email');

        if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Analytics OTP email is not configured.'
            ], 503);
        }

        $rateKey = 'analytics-otp-send:'
            . $request->user('web')->id;

        // Maximum 5 send attempts in 15 minutes.
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Too many OTP requests. Please try again later.',
                'retry_after' => RateLimiter::availableIn($rateKey)
            ], 429);
        }

        $resendSeconds = config(
            'analytics.otp_resend_seconds', 60
        );

        $lastSentAt = (int) $request->session()->get(
            'analytics_otp_last_sent_at', 0
        );

        $remaining = ($lastSentAt + $resendSeconds)
            - now()->timestamp;

        if ($remaining > 0) {
            return response()->json([
                'status' => 'error',
                'message' => "Please wait {$remaining} seconds.",
                'retry_after' => $remaining
            ], 429);
        }

        RateLimiter::hit($rateKey, 900);

        // Invalidate previous OTP.
        $request->session()->forget([
            'analytics_otp_hash',
            'analytics_otp_expires_at',
            'analytics_otp_attempts'
        ]);

        $otp = (string) random_int(100000, 999999);

        $expiryMinutes = config(
            'analytics.otp_expiry_minutes', 2
        );

        try {

            // Mail::raw(
            //     "Your private analytics verification OTP is: {$otp}\n\n"
            //     . "This OTP is valid for {$expiryMinutes} minutes.\n\n"
            //     . "Do not share this OTP with anyone.",
            //     function ($msg) use ($recipientEmail) {

            //         $msg->to($recipientEmail)
            //             ->subject('Private Analytics Access OTP');

            //     }
            // );


            Mail::mailer('analytics')->raw(
                "Your private analytics verification OTP is: {$otp}\n\n".
                "This OTP is valid for {$expiryMinutes} minutes.\n\n".
                "Do not share this OTP with anyone.",
                function ($msg) use ($recipientEmail) {

                    $msg->from(
                        config('mail.analytics_from.address'),
                        config('mail.analytics_from.name')
                    );

                    $msg->to($recipientEmail)
                        ->subject('Private Analytics Access OTP');
                }
            );

        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to send OTP. Please try again.'
            ], 500);

        }

        $expiresAt = now()
            ->addMinutes($expiryMinutes)
            ->timestamp;

        $request->session()->put([
            'analytics_otp_hash' => Hash::make($otp),
            'analytics_otp_expires_at' => $expiresAt,
            'analytics_otp_attempts' => 0,
            'analytics_otp_last_sent_at' => now()->timestamp
        ]);

        return response()->json([
            'status' => 'sent',
            'message' => 'OTP sent successfully.',
            'expires_at' => $expiresAt,
            'expires_in' => $expiryMinutes * 60,
            'resend_in' => $resendSeconds
        ]);
    }


    /**
     * Verify Analytics OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $expiresAt = (int) $request->session()->get(
            'analytics_otp_expires_at', 0
        );

        $otpHash = $request->session()->get(
            'analytics_otp_hash'
        );

        if (!$otpHash || now()->timestamp >= $expiresAt) {

            $request->session()->forget([
                'analytics_otp_hash',
                'analytics_otp_expires_at',
                'analytics_otp_attempts'
            ]);

            return response()->json([
                'status' => 'expired',
                'message' => 'OTP has expired. Please request a new OTP.'
            ], 422);
        }

        $maxAttempts = config(
            'analytics.otp_max_attempts', 5
        );

        $attempts = (int) $request->session()->get(
            'analytics_otp_attempts', 0
        );

        if ($attempts >= $maxAttempts) {

            return response()->json([
                'status' => 'blocked',
                'message' => 'Maximum attempts reached. Request a new OTP.'
            ], 429);
        }

        if (!Hash::check((string) $request->otp, $otpHash)) {

            $attempts++;

            $request->session()->put(
                'analytics_otp_attempts', $attempts
            );

            if ($attempts >= $maxAttempts) {

                $request->session()->forget([
                    'analytics_otp_hash',
                    'analytics_otp_expires_at',
                    'analytics_otp_attempts'
                ]);

                return response()->json([
                    'status' => 'blocked',
                    'message' => 'Maximum attempts reached. Request a new OTP.'
                ], 429);
            }

            return response()->json([
                'status' => 'invalid',
                'message' => 'Incorrect OTP.',
                'attempts_remaining' => $maxAttempts - $attempts
            ], 422);
        }

        // OTP successfully verified.
        $loginAt = (int) $request->session()->get(
            'analytics_login_at',
            now()->timestamp
        );

        $verifiedUntil = $loginAt
            + (config('analytics.max_login_minutes', 120) * 60);

        // Remove used OTP.
        $request->session()->forget([
            'analytics_otp_hash',
            'analytics_otp_expires_at',
            'analytics_otp_attempts'
        ]);

        // Regenerate session after successful verification.
        $request->session()->regenerate(true);

        $request->session()->put([

            'analytics_otp_verified_until' => $verifiedUntil,

            'analytics_last_activity_at' => now()->timestamp,

        ]);

        return response()->json([
            'status' => 'verified',
            'message' => 'Analytics access unlocked.',
            'verified_until' => $verifiedUntil,
            'redirect' => route('analytics.dashboard'),
        ]);
    }


    /**
     * Manually lock Analytics.
     */
    public function lock(Request $request)
    {
        $request->session()->forget([
            'analytics_otp_verified_until',
            'analytics_otp_hash',
            'analytics_otp_expires_at',
            'analytics_otp_attempts'
        ]);

        return redirect()->route('analytics.otp.show');
    }
}