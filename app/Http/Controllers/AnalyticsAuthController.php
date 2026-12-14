<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StudentSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AnalyticsAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Analytics Login
    |--------------------------------------------------------------------------
    */

    public function showLogin(Request $request)
    {
        if (
            Auth::guard('web')->check()
            && $request->session()->get('analytics_authenticated') === true
            && in_array(
                (int) Auth::guard('web')->id(),
                config('analytics.owner_ids', []),
                true
            )
        ) {
            // return redirect()->route('admin.sales-analytics.index');
            return redirect()->route('analytics.dashboard');
        }

        $sessions = StudentSession::orderBy('start_date', 'desc')
            ->get();

        return view('auth.analytics-login', compact('sessions'));
    }

    /*
    |--------------------------------------------------------------------------
    | Analytics Login
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $request->validate([
            'username'   => 'required|string',
            'password'   => 'required|string',
            'session_id' => 'required|integer',
        ]);

        $user = User::withTrashed()
            ->where('username', $request->username)
            ->first();

        if (
            !$user
            || $user->trashed()
            || $user->status === 'inactive'
            || !Hash::check($request->password, $user->password)
            || !in_array(
                (int) $user->id,
                config('analytics.owner_ids', []),
                true
            )
        ) {
            return back()
                ->with('error', 'Invalid credentials or unauthorized access.')
                ->withInput(
                    $request->only('username', 'session_id')
                );
        }

        // Validate selected training session
        $sessionExists = StudentSession::where(
            'id',
            $request->session_id
        )->exists();

        if (!$sessionExists) {
            return back()
                ->with('error', 'Please select a valid session.')
                ->withInput(
                    $request->only('username', 'session_id')
                );
        }

        // Clear previous analytics session data
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Login without remember-me authentication
        Auth::guard('web')->login($user, false);

        $request->session()->regenerate(true);

        // Store analytics authentication and selected session
        $request->session()->put([

            'analytics_authenticated' => true,

            'admin_session_id' => (int) $request->session_id,

            'analytics_login_at' => now()->timestamp,

            'analytics_last_activity_at' => now()->timestamp,

        ]);
        
        // return redirect()->route('admin.sales-analytics.index');
        return redirect()->route('analytics.dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | Analytics Logout
    |--------------------------------------------------------------------------
    */

    /*
|--------------------------------------------------------------------------
| Analytics Logout
|--------------------------------------------------------------------------
*/

    public function logout(Request $request)
    {
        Auth::guard('web')->logoutCurrentDevice();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $message = match ($request->input('reason')) {

            'inactivity' =>
                'You have been logged out due to inactivity.',

            'session_expired' =>
                'Maximum analytics session duration reached. Please log in again.',

            default =>
                'Logged out successfully.',

        };

        return redirect()
            ->route('analytics.login')
            ->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | Change Analytics Session
    |--------------------------------------------------------------------------
    */

    public function changeSession(Request $request)
    {
        $request->validate([
            'session_id' => 'required|integer',
        ]);

        $session = StudentSession::find($request->session_id);

        if (!$session) {
            return back()->with('error', 'Invalid session selected.');
        }

        $request->session()->put('admin_session_id', $session->id);

        return back()->with('success', 'Session changed successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Track Analytics User Activity
    |--------------------------------------------------------------------------
    */

    public function activity(Request $request)
    {
        $now = now()->timestamp;

        $loginAt = (int) $request->session()->get(
            'analytics_login_at', 0
        );

        $idleTimeout = max(
            1,
            (int) config('analytics.idle_timeout_minutes', 15)
        ) * 60;

        $maxLoginDuration = max(
            1,
            (int) config('analytics.max_login_minutes', 120)
        ) * 60;

        // Update last activity timestamp.
        $request->session()->put(
            'analytics_last_activity_at',
            $now
        );

        return response()->json([

            'status' => 'success',

            'server_time' => $now,

            'last_activity_at' => $now,

            'idle_expires_at' => $now + $idleTimeout,

            'session_expires_at' => $loginAt + $maxLoginDuration,

        ])->header('Cache-Control', 'no-store, private');
    }

    /*
|--------------------------------------------------------------------------
| Lock Analytics Access
|--------------------------------------------------------------------------
*/

public function lock(Request $request)
{
    // Remove OTP verification and pending OTP data.
    $request->session()->forget([

        'analytics_otp_verified_until',

        'analytics_otp_hash',

        'analytics_otp_expires_at',

        'analytics_otp_attempts',

    ]);

    return redirect()
        ->route('analytics.otp.show')
        ->with('success', 'Analytics locked successfully.');
}
}