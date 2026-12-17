<?php
namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\EnquiryFollowup;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Services\SalesPendingWorkService;

class SalesDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('sales_staff')->user();
        $userId = $user->id;
        $today = Carbon::today();
        (new SalesPendingWorkService)->generate($user);
        $assigned = Enquiry::active()->where('assigned_to', $userId);
        $totalAssigned = (clone $assigned)->count();
        $todaysAssignedLeads = (clone $assigned)->with('collegeData')->whereDate('assigned_at', $today)->orderByDesc('assigned_at')->get();
        $todaysAssigned = $todaysAssignedLeads->count();
        $followups = EnquiryFollowup::where('user_id', $userId)->whereHas('enquiry', function ($q) use ($userId) {
            $q->active()->where('assigned_to', $userId);
        });
        $todayFollowups = (clone $followups)->whereDate('next_followup_date', $today)->with('enquiry.collegeData')->orderByDesc('updated_at')->get();
        $upcomingFollowups = (clone $followups)->whereDate('next_followup_date', '>', $today)->with('enquiry.collegeData')->orderBy('next_followup_date')->get();
        $statusCount = (clone $assigned)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $missedFollowups = EnquiryFollowup::where('user_id', $userId)->whereDate('next_followup_date', Carbon::yesterday())->whereNull('status')->count();
        $todayRegistered = (clone $assigned)->whereNotNull('registered_at')->whereDate('registered_at', $today)->count();
        $notPickedCount = (clone $followups)->whereIn('call_status', ['Not Answered','Ringing','Switched Off','Busy','Wrong Number'])->whereDate('updated_at', $today)->count();
        $collegeWiseAssigned = (clone $assigned)->whereNotNull('college')->with('collegeData')->selectRaw('college, COUNT(*) as total')->groupBy('college')->orderByDesc('total')->get();
        return view('sales.dashboard', compact('totalAssigned','todayFollowups','upcomingFollowups','statusCount','todaysAssigned','todaysAssignedLeads','missedFollowups','todayRegistered','notPickedCount','collegeWiseAssigned'));
    }
}
