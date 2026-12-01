<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\EmployeeWorkReport;

class EmployeeWorkReportController extends Controller
{
    /**
     * Display employee work report form.
     */
    public function create()
    {
        $employees = DB::table('employees')
            ->whereNull('deleted_at')
            ->where('status', 'active')
            ->orderBy('emp_name')
            ->get([
                'id',
                'emp_name',
                'emp_code'
            ]);

        return view('employee_work_reports', compact('employees'));
    }

    /**
     * Store employee daily work report.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'employee_id' => [
                'required',
                Rule::exists('employees', 'id')
                    ->where(function ($query) {
                        $query->whereNull('deleted_at')
                              ->where('status', 'active');
                    }),
            ],

            'report_date' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'report_content' => [
                'required',
                'string',
                'max:50000',
            ],

        ], [

            'employee_id.required' => 'Please select an employee.',
            'employee_id.exists' => 'Selected employee is invalid or inactive.',
            'report_date.required' => 'Please select report date.',
            'report_date.before_or_equal' => 'Future date reports are not allowed.',
            'report_content.required' => 'Please enter your work details.',

        ]);

        /*
         * One report per employee per date.
         * If a report already exists, update it.
         */

        EmployeeWorkReport::updateOrCreate(

            [
                'employee_id' => $validated['employee_id'],
                'report_date' => $validated['report_date'],
            ],

            [
                'report_content' => $validated['report_content'],
                'status' => 'pending',
                'admin_note' => null,
                'submitted_at' => now(),
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]

        );

        return redirect()
            ->route('employee.work-report.form')
            ->with('success', 'Your daily work report has been submitted successfully.');

    }
}
