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
       $sessionsList = StudentSession::withoutGlobalScope('normalSession')
        ->whereIn('session_type', [0, 1])
        ->orderBy('id', 'desc')
        ->get();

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
            ->orderByDesc('total_assigned')
            ->orderBy('ss.name')
            ->get();

            /*
|--------------------------------------------------------------------------
| SALESPERSON OVERALL PERFORMANCE - ALL SESSIONS
|--------------------------------------------------------------------------
*/

$overallSalespersons = DB::table('enquiries as e')
    ->whereNull('e.deleted_at')
    ->whereNotNull('e.assigned_to')
    ->select('e.assigned_to')
    ->selectRaw('COUNT(e.id) as total_assigned')

    ->selectRaw("
        COUNT(
            CASE
                WHEN e.registered_at IS NOT NULL
                OR e.registered_by IS NOT NULL
                THEN e.id
            END
        ) as registered
    ")

    ->selectRaw("
        COUNT(
            CASE
                WHEN e.lead_status = 'closed'
                AND e.registered_at IS NULL
                AND e.registered_by IS NULL
                THEN e.id
            END
        ) as dropout
    ")

    ->groupBy('e.assigned_to')
    ->get()
    ->keyBy('assigned_to');


foreach ($salespersons as $person) {

    $overall = $overallSalespersons->get($person->id);

    // Selected session pending records
    $person->pending =
        $person->total_assigned
        - $person->registered
        - $person->dropout;

    // Overall performance
    $person->overall_assigned =
        $overall->total_assigned ?? 0;

    $person->overall_registered =
        $overall->registered ?? 0;

    $person->overall_closed =
        $overall->dropout ?? 0;

    $person->overall_pending =
        $person->overall_assigned
        - $person->overall_registered
        - $person->overall_closed;

    $person->overall_success_rate =
        $person->overall_assigned > 0
            ? round(
                ($person->overall_registered /
                 $person->overall_assigned) * 100,
                2
            )
            : 0;
}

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

    ->orderByDesc('total_attendance')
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
    ->orderByDesc('total_students')
    ->orderBy('c.college_name')
    ->get();

    /*
|--------------------------------------------------------------------------
| DROPOUT ANALYTICS
|--------------------------------------------------------------------------
|
| certificate_status = 4 identifies dropout students.
| Include soft-deleted students.
| Apply selected session.
|
*/

$salesReferralType = 'staff';

$dropoutBaseQuery = DB::table('students_detail as sd')
    ->where('sd.certificate_status', 4)
    ->when(!empty($selectedSessionId), function ($query) use ($selectedSessionId) {
        $query->where('sd.session', $selectedSessionId);
    });


/*
|--------------------------------------------------------------------------
| Overall Dropout Summary
|--------------------------------------------------------------------------
*/

$dropoutSummary = (clone $dropoutBaseQuery)
    ->selectRaw('COUNT(sd.id) as total_dropouts')
    ->selectRaw('COALESCE(SUM(sd.total_fees), 0) as total_fees')
    ->selectRaw('COALESCE(SUM(sd.reg_fees), 0) as reg_fees')
    ->selectRaw('COALESCE(SUM(sd.paid_fees), 0) as paid_fees')
    ->first();

// Calculate actual business loss
$dropoutSummary->pending_fees =
    $dropoutSummary->total_fees
    - $dropoutSummary->reg_fees
    - $dropoutSummary->paid_fees;


/*
|--------------------------------------------------------------------------
| Sales Staff Wise Dropout Analytics
|--------------------------------------------------------------------------
|
| Match referred_by with sales_staff.id.
| Include inactive and soft-deleted sales staff.
|
*/

$dropoutSalesStaff = (clone $dropoutBaseQuery)
    ->join('sales_staff as ss', 'ss.id', '=', 'sd.referred_by')
    ->where('sd.referred_by_type', $salesReferralType)
    ->select(
        'ss.id',
        'ss.name'
    )
    ->selectRaw('COUNT(sd.id) as total_dropouts')
    ->selectRaw('COALESCE(SUM(sd.total_fees), 0) as total_fees')
    ->selectRaw('COALESCE(SUM(sd.reg_fees), 0) as reg_fees')
    ->selectRaw('COALESCE(SUM(sd.paid_fees), 0) as paid_fees')
    ->groupBy('ss.id', 'ss.name')
    ->orderByDesc('total_dropouts')
    ->get();


/*
|--------------------------------------------------------------------------
| Individual Sales Staff Business Loss
|--------------------------------------------------------------------------
*/

foreach ($dropoutSalesStaff as $staff) {

    $staff->pending_fees =
        $staff->total_fees
        - $staff->reg_fees
        - $staff->paid_fees;

    $staff->loss_percentage =
        $staff->total_fees > 0
            ? round(
                ($staff->pending_fees / $staff->total_fees) * 100,
                2
            )
            : 0;
}


/*
|--------------------------------------------------------------------------
| Sales Staff Assigned Summary
|--------------------------------------------------------------------------
*/

$dropoutSalesSummary = (object) [

    'total_dropouts' => $dropoutSalesStaff->sum('total_dropouts'),

    'total_fees' => $dropoutSalesStaff->sum('total_fees'),

    'reg_fees' => $dropoutSalesStaff->sum('reg_fees'),

    'paid_fees' => $dropoutSalesStaff->sum('paid_fees'),

    'pending_fees' => $dropoutSalesStaff->sum('pending_fees'),

];


/*
|--------------------------------------------------------------------------
| Non-Sales Staff Dropout Summary
|--------------------------------------------------------------------------
|
| Overall dropout summary minus sales staff summary.
|
*/

$dropoutNonSalesSummary = (object) [

    'total_dropouts' =>
        $dropoutSummary->total_dropouts
        - $dropoutSalesSummary->total_dropouts,

    'total_fees' =>
        $dropoutSummary->total_fees
        - $dropoutSalesSummary->total_fees,

    'reg_fees' =>
        $dropoutSummary->reg_fees
        - $dropoutSalesSummary->reg_fees,

    'paid_fees' =>
        $dropoutSummary->paid_fees
        - $dropoutSalesSummary->paid_fees,

    'pending_fees' =>
        $dropoutSummary->pending_fees
        - $dropoutSalesSummary->pending_fees,

];


/*
|--------------------------------------------------------------------------
| Calculate Overall Loss Percentage
|--------------------------------------------------------------------------
*/

$dropoutSummary->loss_percentage =
    $dropoutSummary->total_fees > 0
        ? round(
            ($dropoutSummary->pending_fees /
             $dropoutSummary->total_fees) * 100,
            2
        )
        : 0;


/*
|--------------------------------------------------------------------------
| Calculate Sales Staff Loss Percentage
|--------------------------------------------------------------------------
*/

$dropoutSalesSummary->loss_percentage =
    $dropoutSalesSummary->total_fees > 0
        ? round(
            ($dropoutSalesSummary->pending_fees /
             $dropoutSalesSummary->total_fees) * 100,
            2
        )
        : 0;


/*
|--------------------------------------------------------------------------
| Calculate Non-Sales Staff Loss Percentage
|--------------------------------------------------------------------------
*/

$dropoutNonSalesSummary->loss_percentage =
    $dropoutNonSalesSummary->total_fees > 0
        ? round(
            ($dropoutNonSalesSummary->pending_fees /
             $dropoutNonSalesSummary->total_fees) * 100,
            2
        )
        : 0;


/*
|--------------------------------------------------------------------------
| MANUAL DATA ANALYTICS
|--------------------------------------------------------------------------
|
| College names from manual_data.college_name.
| Include manual data from all sessions.
| Apply selected session only to registered students.
| Match students using mobile numbers.
| Exclude soft-deleted records and dropout students.
|
*/


/*
|--------------------------------------------------------------------------
| Registered Students Mobile Numbers
|--------------------------------------------------------------------------
|
| DISTINCT prevents duplicate student matches from
| increasing the manual data registration count.
|
*/

$registeredManualStudents = DB::table('students_detail as sd')

    ->selectRaw("
        CONVERT(TRIM(sd.contact) USING utf8mb4)
        COLLATE utf8mb4_unicode_ci as mobile
    ")

    ->whereNull('sd.deleted_at')

    ->where('sd.certificate_status', '!=', 4)

    ->whereNotNull('sd.contact')

    ->whereRaw("TRIM(sd.contact) != ''")

    ->when(!empty($selectedSessionId), function ($query) use ($selectedSessionId) {

        $query->where('sd.session', $selectedSessionId);

    })

    ->distinct();


/*
|--------------------------------------------------------------------------
| College Name Grouping Expression
|--------------------------------------------------------------------------
|
| Ignore uppercase/lowercase differences.
| Remove leading and trailing spaces.
| Empty college names will appear as Unknown College.
|
*/

$manualCollegeNameExpression = "
    COALESCE(
        NULLIF(
            TRIM(md.college_name),
            ''
        ),
        'Unknown College'
    ) COLLATE utf8mb4_unicode_ci
";


/*
|--------------------------------------------------------------------------
| College Wise Manual Data Analytics
|--------------------------------------------------------------------------
*/

$manualDataCollegeWise = DB::table('manual_data as md')

    ->leftJoinSub(
        $registeredManualStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(md.student_mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->whereNull('md.deleted_at')

    ->selectRaw("
        MIN($manualCollegeNameExpression) as college_name
    ")

    ->selectRaw('COUNT(md.id) as total_data')

    ->selectRaw("
        SUM(
            CASE
                WHEN md.is_moved_to_enquiry = 1
                THEN 1
                ELSE 0
            END
        ) as moved
    ")

    ->selectRaw("
        SUM(
            CASE
                WHEN md.is_moved_to_enquiry = 0
                THEN 1
                ELSE 0
            END
        ) as not_moved
    ")

    ->selectRaw("
        COUNT(
            CASE
                WHEN rs.mobile IS NOT NULL
                THEN md.id
            END
        ) as registered
    ")

    ->groupByRaw($manualCollegeNameExpression)

    ->orderByDesc('total_data')

    ->orderBy('college_name')

    ->get();


/*
|--------------------------------------------------------------------------
| Calculate Not Registered and Conversion Percentage
|--------------------------------------------------------------------------
*/

foreach ($manualDataCollegeWise as $college) {

    $college->not_registered =
        $college->total_data
        - $college->registered;

    $college->conversion_percentage =
        $college->total_data > 0
            ? round(
                ($college->registered / $college->total_data) * 100,
                2
            )
            : 0;
}


/*
|--------------------------------------------------------------------------
| Overall Manual Data Summary
|--------------------------------------------------------------------------
*/

$manualDataSummary = (object) [

    'total_colleges' =>
        $manualDataCollegeWise->count(),

    'total_data' =>
        $manualDataCollegeWise->sum('total_data'),

    'moved' =>
        $manualDataCollegeWise->sum('moved'),

    'not_moved' =>
        $manualDataCollegeWise->sum('not_moved'),

    'registered' =>
        $manualDataCollegeWise->sum('registered'),

    'not_registered' =>
        $manualDataCollegeWise->sum('not_registered'),

];


/*
|--------------------------------------------------------------------------
| Overall Manual Data Conversion Percentage
|--------------------------------------------------------------------------
*/

$manualDataSummary->conversion_percentage =
    $manualDataSummary->total_data > 0
        ? round(
            (
                $manualDataSummary->registered /
                $manualDataSummary->total_data
            ) * 100,
            2
        )
        : 0;


        /*
|--------------------------------------------------------------------------
| Overall Manual Data Conversion - All Sessions
|--------------------------------------------------------------------------
|
| Match mobile numbers across all student sessions.
| Do not apply selected session filter.
| Exclude deleted students and dropouts.
|
*/

$registeredOverallManualStudents = DB::table('students_detail as sd')

    ->selectRaw("
        CONVERT(TRIM(sd.contact) USING utf8mb4)
        COLLATE utf8mb4_unicode_ci as mobile
    ")

    ->whereNull('sd.deleted_at')

    ->where('sd.certificate_status', '!=', 4)

    ->whereNotNull('sd.contact')

    ->whereRaw("TRIM(sd.contact) != ''")

    ->distinct();


$manualDataSummary->overall_registered = DB::table('manual_data as md')

    ->joinSub(
        $registeredOverallManualStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(md.student_mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->whereNull('md.deleted_at')

    ->count('md.id');


/*
|--------------------------------------------------------------------------
| Overall Conversion Percentage
|--------------------------------------------------------------------------
*/

$manualDataSummary->overall_conversion_percentage =
    $manualDataSummary->total_data > 0
        ? round(
            (
                $manualDataSummary->overall_registered /
                $manualDataSummary->total_data
            ) * 100,
            2
        )
        : 0;


        /*
|--------------------------------------------------------------------------
| HARD DATA ANALYTICS
|--------------------------------------------------------------------------
|
| College names from hard_data.college_name.
| Include hard data from all sessions.
| Apply selected session only to registered students.
| Match students using mobile numbers.
| Exclude soft-deleted records and dropout students.
|
*/


/*
|--------------------------------------------------------------------------
| College Name Grouping Expression
|--------------------------------------------------------------------------
*/

$hardCollegeNameExpression = "
    COALESCE(
        NULLIF(
            TRIM(hd.college_name),
            ''
        ),
        'Unknown College'
    ) COLLATE utf8mb4_unicode_ci
";


/*
|--------------------------------------------------------------------------
| College Wise Hard Data Analytics
|--------------------------------------------------------------------------
*/

$hardDataCollegeWise = DB::table('hard_data as hd')

    ->leftJoinSub(
        $registeredManualStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(hd.student_mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->whereNull('hd.deleted_at')

    ->selectRaw("
        MIN($hardCollegeNameExpression) as college_name
    ")

    ->selectRaw('COUNT(hd.id) as total_data')

    ->selectRaw("
        SUM(
            CASE
                WHEN hd.is_moved_to_enquiry = 1
                THEN 1
                ELSE 0
            END
        ) as moved
    ")

    ->selectRaw("
        SUM(
            CASE
                WHEN hd.is_moved_to_enquiry = 0
                THEN 1
                ELSE 0
            END
        ) as not_moved
    ")

    ->selectRaw("
        COUNT(
            CASE
                WHEN rs.mobile IS NOT NULL
                THEN hd.id
            END
        ) as registered
    ")

    ->groupByRaw($hardCollegeNameExpression)

    ->orderByDesc('total_data')

    ->orderBy('college_name')

    ->get();


/*
|--------------------------------------------------------------------------
| Calculate Not Registered and Conversion Percentage
|--------------------------------------------------------------------------
*/

foreach ($hardDataCollegeWise as $college) {

    $college->not_registered =
        $college->total_data
        - $college->registered;

    $college->conversion_percentage =
        $college->total_data > 0
            ? round(
                ($college->registered / $college->total_data) * 100,
                2
            )
            : 0;
}


/*
|--------------------------------------------------------------------------
| Overall Hard Data Summary
|--------------------------------------------------------------------------
*/

$hardDataSummary = (object) [

    'total_colleges' =>
        $hardDataCollegeWise->count(),

    'total_data' =>
        $hardDataCollegeWise->sum('total_data'),

    'moved' =>
        $hardDataCollegeWise->sum('moved'),

    'not_moved' =>
        $hardDataCollegeWise->sum('not_moved'),

    'registered' =>
        $hardDataCollegeWise->sum('registered'),

    'not_registered' =>
        $hardDataCollegeWise->sum('not_registered'),

];


/*
|--------------------------------------------------------------------------
| Selected Session Conversion Percentage
|--------------------------------------------------------------------------
*/

$hardDataSummary->conversion_percentage =
    $hardDataSummary->total_data > 0
        ? round(
            (
                $hardDataSummary->registered /
                $hardDataSummary->total_data
            ) * 100,
            2
        )
        : 0;


/*
|--------------------------------------------------------------------------
| Overall Hard Data Registration - All Sessions
|--------------------------------------------------------------------------
|
| Reuse the overall registered students query.
| No session filter is applied.
|
*/

$hardDataSummary->overall_registered = DB::table('hard_data as hd')

    ->joinSub(
        $registeredOverallManualStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(hd.student_mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->whereNull('hd.deleted_at')

    ->count('hd.id');


/*
|--------------------------------------------------------------------------
| Overall Conversion Percentage - All Sessions
|--------------------------------------------------------------------------
*/

$hardDataSummary->overall_conversion_percentage =
    $hardDataSummary->total_data > 0
        ? round(
            (
                $hardDataSummary->overall_registered /
                $hardDataSummary->total_data
            ) * 100,
            2
        )
        : 0;

/*
|--------------------------------------------------------------------------
| ENQUIRY ANALYTICS
|--------------------------------------------------------------------------
|
| Include only enquiries (is_passout = 0).
| Exclude passout and soft-deleted records.
| College ID is stored in enquiries.college.
| Match registrations using mobile numbers.
| Apply existing selected session.
|
*/


/*
|--------------------------------------------------------------------------
| Registered Students - All Sessions
|--------------------------------------------------------------------------
*/

$registeredOverallEnquiryStudents = DB::table('students_detail as sd')

    ->selectRaw("
        CONVERT(TRIM(sd.contact) USING utf8mb4)
        COLLATE utf8mb4_unicode_ci as mobile
    ")

    ->whereNull('sd.deleted_at')

    ->where('sd.certificate_status', '!=', 4)

    ->whereNotNull('sd.contact')

    ->whereRaw("TRIM(sd.contact) != ''")

    ->distinct();


/*
|--------------------------------------------------------------------------
| Registered Students - Selected Session
|--------------------------------------------------------------------------
*/

$registeredEnquiryStudents = (clone $registeredOverallEnquiryStudents)

    ->when(!empty($selectedSessionId), function ($query) use ($selectedSessionId) {

        $query->where('sd.session', $selectedSessionId);

    });


/*
|--------------------------------------------------------------------------
| Enquiry Base Query
|--------------------------------------------------------------------------
|
| Start from enquiries instead of colleges.
| Include only enquiry records, not passout records.
|
*/

$enquiryBaseQuery = DB::table('enquiries as e')

    ->join('colleges as c', function ($join) {

        $join->on(
            DB::raw('CAST(e.college AS UNSIGNED)'),
            '=',
            'c.id'
        );

    })

    ->where('e.is_passout', 0)

    ->whereNull('e.deleted_at');


/*
|--------------------------------------------------------------------------
| College Wise Enquiry Analytics - Selected Session
|--------------------------------------------------------------------------
*/

$enquiryCollegeWise = (clone $enquiryBaseQuery)

    ->when(!empty($selectedSessionId), function ($query) use ($selectedSessionId) {

        $query->where('e.session_id', $selectedSessionId);

    })

    ->leftJoinSub(
        $registeredEnquiryStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(e.mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->select(
        'c.id',
        'c.college_name'
    )

    ->selectRaw('COUNT(e.id) as total_data')

    ->selectRaw("
        SUM(
            CASE
                WHEN e.assigned_to IS NOT NULL
                THEN 1
                ELSE 0
            END
        ) as assigned
    ")

    ->selectRaw("
        SUM(
            CASE
                WHEN e.assigned_to IS NULL
                THEN 1
                ELSE 0
            END
        ) as unassigned
    ")

    ->selectRaw("
        COUNT(
            CASE
                WHEN rs.mobile IS NOT NULL
                THEN e.id
            END
        ) as registered
    ")

    ->selectRaw("
        SUM(
            CASE
                WHEN e.enquiry_status = 'closed'
                AND rs.mobile IS NULL
                THEN 1
                ELSE 0
            END
        ) as closed
    ")

    ->groupBy(
        'c.id',
        'c.college_name'
    )

    ->orderByDesc('total_data')

    ->orderBy('c.college_name')

    ->get();


/*
|--------------------------------------------------------------------------
| Calculate College Wise Conversion
|--------------------------------------------------------------------------
*/

foreach ($enquiryCollegeWise as $college) {

    $college->not_registered =
        $college->total_data
        - $college->registered;

    $college->conversion_percentage =
        $college->total_data > 0
            ? round(
                ($college->registered / $college->total_data) * 100,
                2
            )
            : 0;
}


/*
|--------------------------------------------------------------------------
| Selected Session Enquiry Summary
|--------------------------------------------------------------------------
*/

$enquirySummary = (object) [

    'total_colleges' =>
        $enquiryCollegeWise->count(),

    'total_data' =>
        $enquiryCollegeWise->sum('total_data'),

    'assigned' =>
        $enquiryCollegeWise->sum('assigned'),

    'unassigned' =>
        $enquiryCollegeWise->sum('unassigned'),

    'registered' =>
        $enquiryCollegeWise->sum('registered'),

    'not_registered' =>
        $enquiryCollegeWise->sum('not_registered'),

    'closed' =>
        $enquiryCollegeWise->sum('closed'),

];


/*
|--------------------------------------------------------------------------
| Selected Session Conversion Percentage
|--------------------------------------------------------------------------
*/

$enquirySummary->conversion_percentage =
    $enquirySummary->total_data > 0
        ? round(
            (
                $enquirySummary->registered /
                $enquirySummary->total_data
            ) * 100,
            2
        )
        : 0;


/*
|--------------------------------------------------------------------------
| Overall Enquiry Analytics - All Sessions
|--------------------------------------------------------------------------
|
| No session filter on enquiries or students.
| Passout records remain excluded.
| DISTINCT student mobile numbers prevent duplicate matches.
|
*/

$overallEnquirySummary = (clone $enquiryBaseQuery)

    ->leftJoinSub(
        $registeredOverallEnquiryStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(e.mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->selectRaw('COUNT(e.id) as total_data')

    ->selectRaw("
        COUNT(
            CASE
                WHEN rs.mobile IS NOT NULL
                THEN e.id
            END
        ) as registered
    ")

    ->first();


/*
|--------------------------------------------------------------------------
| Overall Enquiry Conversion Percentage
|--------------------------------------------------------------------------
*/

$enquirySummary->overall_total_data =
    $overallEnquirySummary->total_data;

$enquirySummary->overall_registered =
    $overallEnquirySummary->registered;

$enquirySummary->overall_conversion_percentage =
    $enquirySummary->overall_total_data > 0
        ? round(
            (
                $enquirySummary->overall_registered /
                $enquirySummary->overall_total_data
            ) * 100,
            2
        )
        : 0;

/*
|--------------------------------------------------------------------------
| PASSOUT ANALYTICS
|--------------------------------------------------------------------------
|
| Include only passout records (is_passout = 1).
| Exclude soft-deleted records.
| College ID is stored in enquiries.college.
| Match registrations using mobile numbers.
| Show only colleges having passout records in selected session.
|
*/


/*
|--------------------------------------------------------------------------
| Passout Base Query
|--------------------------------------------------------------------------
*/

$passoutBaseQuery = DB::table('enquiries as e')

    ->join('colleges as c', function ($join) {

        $join->on(
            DB::raw('CAST(e.college AS UNSIGNED)'),
            '=',
            'c.id'
        );

    })

    ->where('e.is_passout', 1)

    ->whereNull('e.deleted_at');


/*
|--------------------------------------------------------------------------
| College Wise Passout Analytics - Selected Session
|--------------------------------------------------------------------------
|
| Reuse registered student query from Enquiry Analytics.
|
*/

$passoutCollegeWise = (clone $passoutBaseQuery)

    ->when(!empty($selectedSessionId), function ($query) use ($selectedSessionId) {

        $query->where('e.session_id', $selectedSessionId);

    })

    ->leftJoinSub(
        $registeredEnquiryStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(e.mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->select(
        'c.id',
        'c.college_name'
    )

    ->selectRaw('COUNT(e.id) as total_data')

    ->selectRaw("
        SUM(
            CASE
                WHEN e.assigned_to IS NOT NULL
                THEN 1
                ELSE 0
            END
        ) as assigned
    ")

    ->selectRaw("
        SUM(
            CASE
                WHEN e.assigned_to IS NULL
                THEN 1
                ELSE 0
            END
        ) as unassigned
    ")

    ->selectRaw("
        COUNT(
            CASE
                WHEN rs.mobile IS NOT NULL
                THEN e.id
            END
        ) as registered
    ")

    ->selectRaw("
        SUM(
            CASE
                WHEN e.enquiry_status = 'closed'
                AND rs.mobile IS NULL
                THEN 1
                ELSE 0
            END
        ) as closed
    ")

    ->groupBy(
        'c.id',
        'c.college_name'
    )

    ->orderByDesc('total_data')

    ->orderBy('c.college_name')

    ->get();


/*
|--------------------------------------------------------------------------
| Calculate College Wise Conversion
|--------------------------------------------------------------------------
*/

foreach ($passoutCollegeWise as $college) {

    $college->not_registered =
        $college->total_data
        - $college->registered;

    $college->conversion_percentage =
        $college->total_data > 0
            ? round(
                ($college->registered / $college->total_data) * 100,
                2
            )
            : 0;
}


/*
|--------------------------------------------------------------------------
| Selected Session Passout Summary
|--------------------------------------------------------------------------
*/

$passoutSummary = (object) [

    'total_colleges' =>
        $passoutCollegeWise->count(),

    'total_data' =>
        $passoutCollegeWise->sum('total_data'),

    'assigned' =>
        $passoutCollegeWise->sum('assigned'),

    'unassigned' =>
        $passoutCollegeWise->sum('unassigned'),

    'registered' =>
        $passoutCollegeWise->sum('registered'),

    'not_registered' =>
        $passoutCollegeWise->sum('not_registered'),

    'closed' =>
        $passoutCollegeWise->sum('closed'),

];


/*
|--------------------------------------------------------------------------
| Selected Session Conversion Percentage
|--------------------------------------------------------------------------
*/

$passoutSummary->conversion_percentage =
    $passoutSummary->total_data > 0
        ? round(
            (
                $passoutSummary->registered /
                $passoutSummary->total_data
            ) * 100,
            2
        )
        : 0;


/*
|--------------------------------------------------------------------------
| Overall Passout Analytics - All Sessions
|--------------------------------------------------------------------------
|
| No session filter on passout records or registered students.
| Only is_passout = 1 records are included.
|
*/

$overallPassoutSummary = (clone $passoutBaseQuery)

    ->leftJoinSub(
        $registeredOverallEnquiryStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(e.mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->selectRaw('COUNT(e.id) as total_data')

    ->selectRaw("
        COUNT(
            CASE
                WHEN rs.mobile IS NOT NULL
                THEN e.id
            END
        ) as registered
    ")

    ->first();


/*
|--------------------------------------------------------------------------
| Overall Passout Conversion Percentage
|--------------------------------------------------------------------------
*/

$passoutSummary->overall_total_data =
    $overallPassoutSummary->total_data;

$passoutSummary->overall_registered =
    $overallPassoutSummary->registered;

$passoutSummary->overall_conversion_percentage =
    $passoutSummary->overall_total_data > 0
        ? round(
            (
                $passoutSummary->overall_registered /
                $passoutSummary->overall_total_data
            ) * 100,
            2
        )
        : 0;

    /*
|--------------------------------------------------------------------------
| SALES STAFF WISE ENQUIRY AND PASSOUT ANALYTICS
|--------------------------------------------------------------------------
|
| Selected session and overall performance.
| is_passout = 0 : Enquiries
| is_passout = 1 : Passout
|
*/

$getSalesStaffAnalytics = function ($isPassout) use (
    $selectedSessionId,
    $registeredEnquiryStudents,
    $registeredOverallEnquiryStudents
) {

    /*
    |--------------------------------------------------------------------------
    | Common Staff Statistics Query
    |--------------------------------------------------------------------------
    */

    $getStaffStatistics = function ($overall = false) use (
        $isPassout,
        $selectedSessionId,
        $registeredEnquiryStudents,
        $registeredOverallEnquiryStudents
    ) {

        $registeredStudents = $overall
            ? $registeredOverallEnquiryStudents
            : $registeredEnquiryStudents;

        return DB::table('enquiries as e')

            ->leftJoinSub(
                $registeredStudents,
                'rs',
                function ($join) {

                    $join->on(
                        'rs.mobile',
                        '=',
                        DB::raw("
                            CONVERT(TRIM(e.mobile) USING utf8mb4)
                            COLLATE utf8mb4_unicode_ci
                        ")
                    );

                }
            )

            ->where('e.is_passout', $isPassout)

            ->whereNull('e.deleted_at')

            ->whereNotNull('e.assigned_to')

            ->when(
                !$overall && !empty($selectedSessionId),
                function ($query) use ($selectedSessionId) {
                    $query->where('e.session_id', $selectedSessionId);
                }
            )

            ->select('e.assigned_to')

            ->selectRaw('COUNT(e.id) as assigned')

            ->selectRaw("
                SUM(
                    CASE
                        WHEN e.enquiry_status = 'active'
                        AND rs.mobile IS NULL
                        THEN 1
                        ELSE 0
                    END
                ) as active
            ")

            ->selectRaw("
                COUNT(
                    CASE
                        WHEN rs.mobile IS NOT NULL
                        THEN e.id
                    END
                ) as registered
            ")

            ->selectRaw("
                SUM(
                    CASE
                        WHEN e.enquiry_status = 'closed'
                        AND rs.mobile IS NULL
                        THEN 1
                        ELSE 0
                    END
                ) as closed
            ")

            ->groupBy('e.assigned_to')

            ->get()

            ->keyBy('assigned_to');

    };


    /*
    |--------------------------------------------------------------------------
    | Selected Session and Overall Statistics
    |--------------------------------------------------------------------------
    */

    $sessionStatistics = $getStaffStatistics(false);

    $overallStatistics = $getStaffStatistics(true);


    /*
    |--------------------------------------------------------------------------
    | All Sales Staff
    |--------------------------------------------------------------------------
    |
    | Include non-deleted staff with zero assignments.
    | Retain deleted staff having historical assignments.
    |
    */

    $historicalStaffIds = $overallStatistics->keys()->all();

    $salesStaffWise = DB::table('sales_staff as ss')

        ->where(function ($query) use ($historicalStaffIds) {

            $query->whereNull('ss.deleted_at');

            if (!empty($historicalStaffIds)) {
                $query->orWhereIn('ss.id', $historicalStaffIds);
            }

        })

        ->select('ss.id', 'ss.name')

        ->orderBy('ss.name')

        ->get();


    /*
    |--------------------------------------------------------------------------
    | Merge Session and Overall Performance
    |--------------------------------------------------------------------------
    */

    foreach ($salesStaffWise as $staff) {

        $current = $sessionStatistics->get($staff->id);

        $overall = $overallStatistics->get($staff->id);


        // Selected Session

        $staff->assigned = $current->assigned ?? 0;

        $staff->active = $current->active ?? 0;

        $staff->registered = $current->registered ?? 0;

        $staff->closed = $current->closed ?? 0;

        $staff->not_registered =
            $staff->assigned - $staff->registered;

        $staff->pending =
            $staff->assigned
            - $staff->registered
            - $staff->closed;

        $staff->success_rate =
            $staff->assigned > 0
                ? round(
                    ($staff->registered / $staff->assigned) * 100,
                    2
                )
                : 0;


        // Overall Performance

        $staff->overall_assigned = $overall->assigned ?? 0;

        $staff->overall_active = $overall->active ?? 0;

        $staff->overall_registered = $overall->registered ?? 0;

        $staff->overall_closed = $overall->closed ?? 0;

        $staff->overall_not_registered =
            $staff->overall_assigned
            - $staff->overall_registered;

        $staff->overall_pending =
            $staff->overall_assigned
            - $staff->overall_registered
            - $staff->overall_closed;

        $staff->overall_success_rate =
            $staff->overall_assigned > 0
                ? round(
                    ($staff->overall_registered /
                     $staff->overall_assigned) * 100,
                    2
                )
                : 0;

    }


    /*
    |--------------------------------------------------------------------------
    | Maximum Assigned First
    |--------------------------------------------------------------------------
    */

    $salesStaffWise = $salesStaffWise
        ->sortByDesc('assigned')
        ->values();


    /*
    |--------------------------------------------------------------------------
    | Sales Staff Summary
    |--------------------------------------------------------------------------
    */

    $summary = (object) [

        'total_staff' => $salesStaffWise->count(),

        'assigned_staff' => $salesStaffWise
            ->where('assigned', '>', 0)
            ->count(),

        // Selected Session

        'assigned' => $salesStaffWise->sum('assigned'),

        'active' => $salesStaffWise->sum('active'),

        'registered' => $salesStaffWise->sum('registered'),

        'not_registered' => $salesStaffWise->sum('not_registered'),

        'closed' => $salesStaffWise->sum('closed'),

        'pending' => $salesStaffWise->sum('pending'),


        // Overall Performance

        'overall_assigned' => $salesStaffWise->sum('overall_assigned'),

        'overall_active' => $salesStaffWise->sum('overall_active'),

        'overall_registered' => $salesStaffWise->sum('overall_registered'),

        'overall_not_registered' => $salesStaffWise->sum('overall_not_registered'),

        'overall_closed' => $salesStaffWise->sum('overall_closed'),

        'overall_pending' => $salesStaffWise->sum('overall_pending'),

    ];


    $summary->success_rate =
        $summary->assigned > 0
            ? round(
                ($summary->registered / $summary->assigned) * 100,
                2
            )
            : 0;


    $summary->overall_success_rate =
        $summary->overall_assigned > 0
            ? round(
                ($summary->overall_registered /
                 $summary->overall_assigned) * 100,
                2
            )
            : 0;


    return [
        $salesStaffWise,
        $summary
    ];

};


/*
|--------------------------------------------------------------------------
| ENQUIRY SALES STAFF ANALYTICS
|--------------------------------------------------------------------------
*/

[
    $enquirySalesStaffWise,
    $enquirySalesStaffSummary

] = $getSalesStaffAnalytics(0);


/*
|--------------------------------------------------------------------------
| PASSOUT SALES STAFF ANALYTICS
|--------------------------------------------------------------------------
*/

[
    $passoutSalesStaffWise,
    $passoutSalesStaffSummary

] = $getSalesStaffAnalytics(1);

/*
|--------------------------------------------------------------------------
| COMMON PERCENTAGE CALCULATION
|--------------------------------------------------------------------------
*/

$calculatePercentage = function ($registered, $total) {

    return $total > 0
        ? round(($registered / $total) * 100, 2)
        : 0;

};


/*
|--------------------------------------------------------------------------
| SALESPERSON SUMMARY CARDS
|--------------------------------------------------------------------------
*/

foreach ($salespersons as $person) {

    $person->success_rate = $calculatePercentage(
        $person->registered ?? 0,
        $person->total_assigned ?? 0
    );

}


/*
|--------------------------------------------------------------------------
| Only Staff Having Assigned Records
|--------------------------------------------------------------------------
*/

$assignedSalespersons = $salespersons->filter(function ($person) {

    return ($person->total_assigned ?? 0) > 0;

});


$highestSuccessStaff = $assignedSalespersons
    ->sortByDesc(function ($person) {
        return $person->registered / $person->total_assigned;
    })
    ->first();

$lowestSuccessStaff = $assignedSalespersons
    ->sortBy(function ($person) {
        return $person->registered / $person->total_assigned;
    })
    ->first();

$maximumAssignedStaff = $assignedSalespersons
    ->sortByDesc('total_assigned')
    ->first();

$minimumAssignedStaff = $assignedSalespersons
    ->sortBy('total_assigned')
    ->first();


/*
|--------------------------------------------------------------------------
| Salesperson Summary
|--------------------------------------------------------------------------
*/

$salespersonSummary = (object) [

    'total_staff' => $assignedSalespersons->count(),

    'total_assigned' => $salespersons->sum('total_assigned'),

    'registered' => $salespersons->sum('registered'),

    'closed' => $salespersons->sum('dropout'),

    'highest_success_staff' => $highestSuccessStaff,

    'lowest_success_staff' => $lowestSuccessStaff,

    'maximum_assigned_staff' => $maximumAssignedStaff,

    'minimum_assigned_staff' => $minimumAssignedStaff,

];

$salespersonSummary->success_rate = $calculatePercentage(
    $salespersonSummary->registered,
    $salespersonSummary->total_assigned
);


/*
|--------------------------------------------------------------------------
| SALESPERSON OVERALL SUMMARY
|--------------------------------------------------------------------------
*/

$salespersonSummary->all_staff =
    $salespersons->count();

$salespersonSummary->pending =
    $salespersons->sum('pending');

$salespersonSummary->overall_assigned =
    $salespersons->sum('overall_assigned');

$salespersonSummary->overall_registered =
    $salespersons->sum('overall_registered');

$salespersonSummary->overall_closed =
    $salespersons->sum('overall_closed');

$salespersonSummary->overall_pending =
    $salespersons->sum('overall_pending');

$salespersonSummary->overall_success_rate =
    $calculatePercentage(
        $salespersonSummary->overall_registered,
        $salespersonSummary->overall_assigned
    );


$salespersonSummary->best_overall_staff = $salespersons

    ->where('overall_assigned', '>', 0)

    ->sortByDesc(function ($person) {

        return $person->overall_registered
            / $person->overall_assigned;

    })

    ->first();

/*
|--------------------------------------------------------------------------
| WORKSHOP SUMMARY CARDS
|--------------------------------------------------------------------------
*/

$maximumWorkshopRegistration = $workshopCollegeWise
    ->where('registered', '>', 0)
    ->sortByDesc('registered')
    ->first();

$maximumWorkshopAttendance = $workshopCollegeWise
    ->sortByDesc('total_attendance')
    ->first();


$workshopSummary = (object) [

    'total_colleges' => $workshopCollegeWise->count(),

    'total_attendance' => $workshopCollegeWise->sum(
        'total_attendance'
    ),

    'registered' => $workshopCollegeWise->sum(
        'registered'
    ),

    'not_registered' => $workshopCollegeWise->sum(
        'not_registered'
    ),

    'maximum_registration' => $maximumWorkshopRegistration,

    'maximum_attendance' => $maximumWorkshopAttendance,

];


$workshopSummary->conversion_percentage = $calculatePercentage(
    $workshopSummary->registered,
    $workshopSummary->total_attendance
);


/*
|--------------------------------------------------------------------------
| WORKSHOP OVERALL REGISTRATION - ALL SESSIONS
|--------------------------------------------------------------------------
|
| Match college ID and mobile number.
| Keep the same registration rules as existing Workshop Analytics.
| DISTINCT prevents duplicate student matches.
|
*/

$registeredOverallWorkshopStudents = DB::table(
    'students_detail as sd'
)

    ->selectRaw(
        'CAST(sd.college_name AS UNSIGNED) as college_id'
    )

    ->selectRaw("
        CONVERT(TRIM(sd.contact) USING utf8mb4)
        COLLATE utf8mb4_unicode_ci as mobile
    ")

    ->whereNull('sd.deleted_at')

    ->whereNotNull('sd.contact')

    ->whereRaw("TRIM(sd.contact) != ''")

    ->whereNotNull('sd.college_name')

    ->where('sd.college_name', '!=', '')

    ->distinct();


$workshopSummary->overall_registered = DB::table(
    'external_attendance_submissions as eas'
)

    ->join(
        'colleges as c',
        'c.id',
        '=',
        'eas.college_id'
    )

    ->joinSub(
        $registeredOverallWorkshopStudents,
        'rs',
        function ($join) {

            $join->on(
                'rs.college_id',
                '=',
                'eas.college_id'
            );

            $join->on(
                'rs.mobile',
                '=',
                DB::raw("
                    CONVERT(TRIM(eas.student_mobile) USING utf8mb4)
                    COLLATE utf8mb4_unicode_ci
                ")
            );

        }
    )

    ->count('eas.id');


$workshopSummary->overall_conversion_percentage =
    $calculatePercentage(
        $workshopSummary->overall_registered,
        $workshopSummary->total_attendance
    );


/*
|--------------------------------------------------------------------------
| NON-WORKSHOP SUMMARY CARDS
|--------------------------------------------------------------------------
*/

$nonWorkshopSummary = (object) [

    'total_colleges' => $nonWorkshopColleges->count(),

    'total_students' => $nonWorkshopColleges->sum(
        'total_students'
    ),

    'maximum_registration' => $nonWorkshopColleges
        ->sortByDesc('total_students')
        ->first(),

    'minimum_registration' => $nonWorkshopColleges
        ->sortBy('total_students')
        ->first(),

];
        return view('admin.sales_analytics.index', compact(
            'sessionsList',
            'selectedSessionId',
            'salespersons',
             // 'collegeWise',
            'workshopCollegeWise',
            'nonWorkshopColleges',
            'dropoutSummary',
            'dropoutSalesStaff',
            'dropoutSalesSummary',
            'dropoutNonSalesSummary',
            'manualDataCollegeWise',
            'manualDataSummary',
            'hardDataCollegeWise',
            'hardDataSummary',
            'enquiryCollegeWise',
            'enquirySummary',
            'passoutCollegeWise',
            'passoutSummary',
            'enquirySalesStaffWise',
            'enquirySalesStaffSummary',
            'passoutSalesStaffWise',
            'passoutSalesStaffSummary',
            'salespersonSummary',
            'workshopSummary',
            'nonWorkshopSummary',
        ));
    }
}
