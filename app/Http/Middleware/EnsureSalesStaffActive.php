<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class EnsureSalesStaffActive {
    public function handle(Request $request, Closure $next) {
        $staff = Auth::guard('sales_staff')->user();
        if (!$staff || $staff->status !== 'active') {
            Auth::guard('sales_staff')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('sale_staff.login')->with('error','Your account is unavailable.');
        }
        return $next($request);
    }
}
