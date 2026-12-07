<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\StudentSession;

class AdminSalesAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        // Session filter
        $sessions = StudentSession::orderBy('id', 'desc')->get();

        $defaultSessionId = session(
            'admin_header_session_id',
            session('admin_session_id')
        );

        $selectedSessionId = $request->input(
            'session_id',
            $defaultSessionId
        );

        /*
        |--------------------------------------------------------------------------
        | Student Fee Summary
        |--------------------------------------------------------------------------
        | Aggregate fees separately to avoid duplicate enquiry counts.
        */

        $studentFees = DB::table('students_detail')
            ->select(
                'enquiry_id',
                DB::raw('SUM(COALESCE(total_fees, 0)) as total_amount'),
                DB::raw('SUM(COALESCE(paid_fees, 0)) as paid_amount')
            )
            ->whereNotNull('enquiry_id')
            ->whereNull('deleted_at')
            ->groupBy('enquiry_id');

        /*
        |--------------------------------------------------------------------------
        | Salesperson Analytics
        |--------------------------------------------------------------------------
        */

        $salespersons = DB::table('sales_staff as ss')
            ->leftJoin('enquiries as e', function ($join) use ($selectedSessionId) {
                $join->on('e.assigned_to', '=', 'ss.id')
                    ->whereNull('e.deleted_at');

                if (!empty($selectedSessionId)) {
                    $join->where('e.session_id', $selectedSessionId);
                }
            })
            ->leftJoinSub($studentFees, 'sf', function ($join) {
                $join->on('sf.enquiry_id', '=', 'e.id');
            })
            ->whereNull('ss.deleted_at')
            ->select(
                'ss.id',
                'ss.name',

                DB::raw("
                    COUNT(e.id) as total_assigned
                "),

                // Registered enquiries
                DB::raw("
                    COUNT(
                        CASE
                            WHEN e.id IS NOT NULL
                            AND (
                                e.registered_at IS NOT NULL
                                OR e.registered_by IS NOT NULL
                            )
                            THEN e.id
                        END
                    ) as registered
                "),

                // Closed enquiries which are not registered
                DB::raw("
                    COUNT(
                        CASE
                            WHEN e.id IS NOT NULL
                            AND e.lead_status = 'closed'
                            AND e.registered_at IS NULL
                            AND e.registered_by IS NULL
                            THEN e.id
                        END
                    ) as dropout
                "),

                // Fees of registered enquiries only
                DB::raw("
                    SUM(
                        CASE
                            WHEN e.registered_at IS NOT NULL
                            OR e.registered_by IS NOT NULL
                            THEN COALESCE(sf.total_amount, 0)
                            ELSE 0
                        END
                    ) as total_amount
                "),

                DB::raw("
                    SUM(
                        CASE
                            WHEN e.registered_at IS NOT NULL
                            OR e.registered_by IS NOT NULL
                            THEN COALESCE(sf.paid_amount, 0)
                            ELSE 0
                        END
                    ) as paid_amount
                ")
            )
            ->groupBy('ss.id', 'ss.name')
            ->orderBy('ss.name')
            ->get();


            // Registered students for workshop matching
            $registeredWorkshopStudents = DB::table('students_detail')
                ->selectRaw('CAST(college_name AS UNSIGNED) as college_id')
                ->selectRaw('TRIM(contact) as mobile')
                ->whereNull('deleted_at')
                ->whereNotNull('contact')
                ->where('contact', '!=', '')
                ->whereNotNull('college_name')
                ->where('college_name', '!=', '')
                ->when(!empty($selectedSessionId), function ($query) use ($selectedSessionId) {
                    $query->where('session', $selectedSessionId);
                })
                ->groupByRaw('CAST(college_name AS UNSIGNED), TRIM(contact)');

            // Workshop attendance college-wise report
            $workshopCollegeWise = DB::table('external_attendance_submissions as eas')

    ->join('colleges as c', 'c.id', '=', 'eas.college_id')

    ->leftJoinSub($registeredWorkshopStudents, 'rs', function ($join) {

        $join->on('rs.college_id', '=', 'eas.college_id')
            ->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(eas.student_mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

    })

    ->select(
        'c.id',
        'c.college_name'
    )

    ->selectRaw('COUNT(eas.id) as total_attendance')

    ->selectRaw("
        COUNT(
            CASE
                WHEN rs.mobile IS NOT NULL THEN eas.id
            END
        ) as registered
    ")

    ->groupBy(
        'c.id',
        'c.college_name'
    )

    ->orderBy('c.college_name')
    ->get();


foreach ($workshopCollegeWise as $college) {
    $college->not_registered =
        $college->total_attendance - $college->registered;
}

            foreach ($workshopCollegeWise as $college) {
                $college->not_registered =
                    $college->total_attendance - $college->registered;
            }


            // =====================================================
// NON-WORKSHOP COLLEGES
// Colleges having students but no workshop attendance
// =====================================================

$nonWorkshopColleges = DB::table('colleges as c')

    ->join('students_detail as sd', function ($join) {
        $join->on(
            DB::raw('CAST(sd.college_name AS UNSIGNED)'),
            '=',
            'c.id'
        )
        ->whereNull('sd.deleted_at');
    })

    ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('external_attendance_submissions as eas')
            ->whereColumn('eas.college_id', 'c.id');
    })

    ->when(!empty($selectedSessionId), function ($query) use ($selectedSessionId) {
        $query->where('sd.session', $selectedSessionId);
    })

    ->select(
        'c.id',
        'c.college_name'
    )

    ->selectRaw('COUNT(sd.id) as total_students')

    ->groupBy(
        'c.id',
        'c.college_name'
    )

    ->orderBy('c.college_name')
    ->get();

        return view('admin.sales_analytics.index', compact(
            'sessions',
            'selectedSessionId',
            'salespersons',
             // 'collegeWise',
            'workshopCollegeWise',
            'nonWorkshopColleges'
        ));
    }
}
