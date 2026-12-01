<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeWorkReport;
use App\Exports\EmployeeWorkReportsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class AdminEmployeeWorkReportController extends Controller
{
    /**
     * Reports and Employees tabs.
     */
    public function index(Request $request)
    {
        $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'from_date'   => ['nullable', 'date'],
            'to_date'     => ['nullable', 'date', 'after_or_equal:from_date'],
            'tab'         => ['nullable', Rule::in(['reports', 'employees'])],
        ]);

        $reports = $this->reportQuery($request)
            ->with('employee:id,emp_name,emp_code')
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->get();

        $employees = Employee::query()
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('emp_name')
            ->get([
                'id',
                'emp_name',
                'emp_code',
            ]);

        $activeTab = $request->input('tab', 'reports');

        return view(
            'employee-work-reports.index',
            compact('reports', 'employees', 'activeTab')
        );
    }


    /**
     * Common report query used by listing and export.
     */
    protected function reportQuery(Request $request)
    {
        $query = EmployeeWorkReport::query()
            ->whereNull('deleted_at');

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('report_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('report_date', '<=', $request->to_date);
        }

        return $query;
    }


    /**
     * Open an employee's report history.
     */

/**
 * Show all submissions of a particular employee.
 */
public function employeeHistory($employeeId)
{
    $employee = Employee::query()
        ->whereNull('deleted_at')
        ->findOrFail($employeeId);

    $reports = EmployeeWorkReport::query()
        ->where('employee_id', $employee->id)
        ->whereNull('deleted_at')
        ->orderByDesc('report_date')
        ->orderByDesc('id')
        ->paginate(10);

    return view(
        'employee-work-reports.employee-history',
        compact('employee', 'reports')
    );
}

    public function employeeHistory1($employeeId)
    {
        $employee = Employee::query()
            ->whereNull('deleted_at')
            ->findOrFail($employeeId);

        return redirect()->route('admin.employee-work-reports.index', [
            'employee_id' => $employee->id,
            'tab' => 'reports',
        ]);
    }


    /**
     * Export filtered reports to Excel.
     */
    // public function export(Request $request)
    // {
    //     $request->validate([
    //         'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
    //         'from_date'   => ['nullable', 'date'],
    //         'to_date'     => ['nullable', 'date', 'after_or_equal:from_date'],
    //     ]);

    //     return Excel::download(
    //         new EmployeeWorkReportsExport($request),
    //         'employee-work-reports-' . now()->format('d-m-Y') . '.xlsx'
    //     );
    // }

    public function export(Request $request)
{
    $request->validate([
        'ids' => ['sometimes', 'array', 'min:1'],
        'ids.*' => [
            'required',
            'integer',
            'distinct',
            'exists:employee_work_reports,id',
        ],
    ]);

    return Excel::download(
        new EmployeeWorkReportsExport($request),
        'employee_work_reports_' . now()->format('d_m_Y_H_i_s') . '.xlsx'
    );
}


    /**
     * View a single report.
     */
    public function show($id)
    {
        $report = EmployeeWorkReport::query()
            ->with('employee:id,emp_name,emp_code')
            ->whereNull('deleted_at')
            ->findOrFail($id);

        return view('employee-work-reports.show', compact('report'));
    }


    /**
     * Update report content and review status.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'report_content' => ['required', 'string'],

            'status' => [
                'required',
                Rule::in(['pending', 'reviewed', 'correction']),
            ],

            'admin_note' => ['nullable', 'string'],
        ]);

        $report = EmployeeWorkReport::query()
            ->whereNull('deleted_at')
            ->findOrFail($id);

        $report->report_content = $validated['report_content'];
        $report->status = $validated['status'];
        $report->admin_note = $validated['admin_note'] ?? null;

        if ($validated['status'] === 'pending') {
            $report->reviewed_by = null;
            $report->reviewed_at = null;
        } else {
            $report->reviewed_by = Auth::id();
            $report->reviewed_at = now();
        }

        $report->save();

        return redirect()
            ->back()
            ->with('success', 'Employee work report updated successfully.');
    }

    /**
 * Mark multiple employee work reports as reviewed.
 */
public function bulkReview(Request $request)
{
    $validated = $request->validate([
        'ids' => ['required', 'array', 'min:1'],
        'ids.*' => [
            'required',
            'integer',
            'distinct',
            'exists:employee_work_reports,id',
        ],
    ]);

    try {

        $now = now();

        $updated = EmployeeWorkReport::query()
            ->whereNull('deleted_at')
            ->whereIn('id', $validated['ids'])
            ->update([
                'status'      => 'reviewed',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => $now,
                'updated_at'  => $now,
            ]);

        return redirect()
            ->back()
            ->with(
                'success',
                $updated . ' report(s) marked as reviewed successfully.'
            );

    } catch (\Throwable $e) {

        \Log::error('Bulk employee report review failed', [
            'error' => $e->getMessage(),
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->back()
            ->with('error', 'Unable to update reports. Please try again.');

    }
}
}