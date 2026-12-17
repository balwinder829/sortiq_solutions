<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\SalesStaff;
class SalesStaffLoginController extends Controller {
    public function showLoginForm() {
        if (Auth::guard('sales_staff')->check() && Auth::guard('sales_staff')->user()->status === 'active') return redirect()->route('sales.dashboard');
        return view('auth.sale_staff_login');
    }
    public function login(Request $request) {
        $request->validate(['username'=>'required|string','password'=>'required|string']);
        $staff = SalesStaff::withTrashed()->where('username',$request->username)->first();
        if (!$staff || !Hash::check($request->password,$staff->password)) return back()->withInput($request->only('username'))->with('error','Invalid username or password');
        if ($staff->trashed() || $staff->status !== 'active') return back()->with('error','Your account is unavailable. Contact administration.');
        foreach (['web','trainer','employee','sales_staff','student'] as $guard) Auth::guard($guard)->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Auth::guard('sales_staff')->login($staff);
        $request->session()->regenerate();
        return redirect()->route('sales.dashboard');
    }
    public function logout(Request $request) {
        Auth::guard('sales_staff')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('sale_staff.login');
    }
}
