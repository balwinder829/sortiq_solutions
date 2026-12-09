
@extends('layouts.app')

@section('title', 'Sales Analytics')

@section('content')

<style>
    /* Manual Data Summary Cards */
.manual-summary-cards .card {
    min-height: 110px !important;
    height: 100% !important;
}

.manual-summary-cards .card-body {
    padding: 15px !important;
}

.manual-summary-cards .card-body small {
    font-size: 13px;
    line-height: 1.4;
}

.manual-summary-cards .card-body h4 {
    font-size: 24px;
    margin-top: 8px !important;
    margin-bottom: 0 !important;
}

.manual-summary-cards .card-body {
    overflow-wrap: anywhere;
}

.manual-summary-cards .card-body small.d-block {
    font-size: 12px;
    line-height: 1.5;
}
.analytics-session-heading {
    background-color: #e7efff !important;
    color: #084298 !important;
    border-bottom: 2px solid #0d6efd !important;
}
.analytics-overall-heading {
    background-color: #e2f3e9 !important;
    color: #146c43 !important;
    border-bottom: 2px solid #198754 !important;
}
#salespersonTable th, #enquirySalesStaffTable th, #passoutSalesStaffTable th {
    white-space: nowrap;
    vertical-align: middle;
}

/* =====================================================
   SEPARATE SELECTED SESSION AND OVERALL PERFORMANCE
====================================================== */

/* Separate group headings */
.analytics-overall-heading {
    border-left: 8px solid #b0bec5 !important;
}

/* Salesperson table - second header row */
#salespersonTable thead tr:nth-child(2) th:nth-child(6) {
    border-left: 8px solid #b0bec5 !important;
}

/* Salesperson table - body and footer */
#salespersonTable tbody td:nth-child(8),
#salespersonTable tfoot th:nth-child(8) {
    border-left: 8px solid #b0bec5 !important;
}

/* Enquiry and Passout - second header row */
#enquirySalesStaffTable thead tr:nth-child(2) th:nth-child(8),
#passoutSalesStaffTable thead tr:nth-child(2) th:nth-child(8) {
    border-left: 8px solid #b0bec5 !important;
}

/* Enquiry and Passout - body and footer */
#enquirySalesStaffTable tbody td:nth-child(10),
#enquirySalesStaffTable tfoot th:nth-child(10),
#passoutSalesStaffTable tbody td:nth-child(10),
#passoutSalesStaffTable tfoot th:nth-child(10) {
    border-left: 8px solid #b0bec5 !important;
}


/* Selected Session - light blue background */
#salespersonTable tbody td:nth-child(n+3):nth-child(-n+7),
#enquirySalesStaffTable tbody td:nth-child(n+3):nth-child(-n+9),
#passoutSalesStaffTable tbody td:nth-child(n+3):nth-child(-n+9) {
    background-color: #f0f5ff !important;
}


/* Overall Performance - light green background */
#salespersonTable tbody td:nth-child(n+8),
#enquirySalesStaffTable tbody td:nth-child(n+10),
#passoutSalesStaffTable tbody td:nth-child(n+10) {
    background-color: #f0f9f3 !important;
}
</style>

<div class="container">

    <div class="row mb-3">
        <div class="col-md-6">
            <h1 class="page_heading">Sales Analytics</h1>
        </div>
    </div>

    {{-- SESSION FILTER --}}
    <form method="GET"
          action="{{ route('admin.sales-analytics.index') }}"
          id="filterForm"
          class="p-3 rounded mb-3"
          style="background:#f1f3f8">

        {{-- Preserve selected tab after session change --}}
        <input type="hidden"
               name="tab"
               id="activeTab"
               value="{{ request('tab', 'salesperson') }}">

        <div class="row">

            <div class="col-md-3 mb-2">
                <label>Session</label>

                <select name="session_id"
                        class="form-select"
                        onchange="this.form.submit()">

                    {{-- Normal Sessions --}}
                    <optgroup label="Normal Sessions">

                        @foreach($sessionsList->where('session_type', 0) as $session)

                            <option value="{{ $session->id }}"
                                {{ (string)$selectedSessionId === (string)$session->id ? 'selected' : '' }}>

                                {{ $session->session_name }}

                            </option>

                        @endforeach

                    </optgroup>


                    {{-- Sales Sessions --}}
                    <optgroup label="Sales Sessions">

                        @foreach($sessionsList->where('session_type', 1) as $session)

                            <option value="{{ $session->id }}"
                                {{ (string)$selectedSessionId === (string)$session->id ? 'selected' : '' }}>

                                {{ $session->session_name }}

                            </option>

                        @endforeach

                    </optgroup>

                </select>
            </div>

            <div class="col-md-2 mb-2 d-flex align-items-end">
                <a href="{{ route('admin.sales-analytics.index') }}"
                   class="btn btn-secondary w-100">
                    Reset
                </a>
            </div>

        </div>
    </form>


    {{-- TABS --}}
    <ul class="nav nav-tabs mb-3" id="salesAnalyticsTabs" role="tablist">

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab', 'salesperson') == 'salesperson' ? 'active' : '' }}"
                    id="salesperson-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#salesperson"
                    type="button"
                    role="tab">
                Salesperson
            </button>
        </li>

        <!-- <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') == 'college' ? 'active' : '' }}"
                    id="college-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#college"
                    type="button"
                    role="tab">
                College-wise
            </button>
        </li> -->

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') == 'workshop' ? 'active' : '' }}"
                    id="workshop-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#workshop"
                    type="button"
                    role="tab">
                Workshop Attendance
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') == 'non-workshop' ? 'active' : '' }}"
                    id="non-workshop-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#non-workshop"
                    type="button"
                    role="tab">
                Non-Workshop Colleges
            </button>
        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link {{ request('tab') == 'dropout' ? 'active' : '' }}"
                    id="dropout-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#dropout"
                    type="button"
                    role="tab">

                Dropout Analytics

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link {{ request('tab') == 'manual-data' ? 'active' : '' }}"
                    id="manual-data-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#manual-data"
                    type="button"
                    role="tab">

                Manual Data

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link {{ request('tab') == 'hard-data' ? 'active' : '' }}"
                    id="hard-data-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#hard-data"
                    type="button"
                    role="tab">

                Hard Data

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link {{ request('tab') == 'enquiry' ? 'active' : '' }}"
                    id="enquiry-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#enquiry"
                    type="button"
                    role="tab">

                Enquiry Analytics

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link {{ request('tab') == 'passout' ? 'active' : '' }}"
                    id="passout-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#passout"
                    type="button"
                    role="tab">

                Passout Analytics

            </button>

        </li>

    </ul>


    <div class="tab-content">

        {{-- =====================================================
             TAB 1: SALESPERSON ANALYTICS
        ====================================================== --}}
        <div class="tab-pane fade {{ request('tab', 'salesperson') == 'salesperson' ? 'show active' : '' }}"
             id="salesperson"
             role="tabpanel">
             {{-- =====================================================
                     SALESPERSON SUMMARY CARDS
                ====================================================== --}}

                @include('admin.sales_analytics.summary-cards', [

                    'cards' => [

                        [
                            'label' => 'Total Sales Staff',
                            'value' => number_format(
                                $salespersonSummary->all_staff
                            ),
                            'subtitle' => number_format($salespersonSummary->total_staff) . ' Assigned Staff',
                        ],

                        [
                            'label' => 'Total Assigned',
                            'value' => number_format(
                                $salespersonSummary->total_assigned
                            ),
                            'color' => 'text-primary',
                        ],

                        [
                            'label' => 'Total Registered',
                            'value' => number_format(
                                $salespersonSummary->registered
                            ),
                            'color' => 'text-success',
                        ],

                        [
                            'label' => 'Session Success Rate',
                            'value' => number_format(
                                $salespersonSummary->success_rate, 2
                            ) . '%',
                            'color' => 'text-success',
                        ],

                        [
                            'label' => 'Highest Success Rate',

                            'value' => $salespersonSummary->highest_success_staff
                                ? number_format(
                                    $salespersonSummary->highest_success_staff->success_rate,
                                    2
                                ) . '%'
                                : '—',

                            'subtitle' => $salespersonSummary
                                ->highest_success_staff?->name ?? 'No Data',

                            'color' => 'text-success',
                        ],

                        [
                            'label' => 'Lowest Success Rate',

                            'value' => $salespersonSummary->lowest_success_staff
                                ? number_format(
                                    $salespersonSummary->lowest_success_staff->success_rate,
                                    2
                                ) . '%'
                                : '—',

                            'subtitle' => $salespersonSummary
                                ->lowest_success_staff?->name ?? 'No Data',

                            'color' => 'text-danger',
                        ],

                        [
                            'label' => 'Maximum Assigned',

                            'value' => $salespersonSummary->maximum_assigned_staff
                                ? number_format(
                                    $salespersonSummary->maximum_assigned_staff->total_assigned
                                )
                                : '—',

                            'subtitle' => $salespersonSummary
                                ->maximum_assigned_staff?->name ?? 'No Data',

                            'color' => 'text-primary',
                        ],

                        [
                            'label' => 'Minimum Assigned',

                            'value' => $salespersonSummary->minimum_assigned_staff
                                ? number_format(
                                    $salespersonSummary->minimum_assigned_staff->total_assigned
                                )
                                : '—',

                            'subtitle' => $salespersonSummary
                                ->minimum_assigned_staff?->name ?? 'No Data',
                        ],

                    ]

                ])

                <h5 class="mb-3">Overall Performance - All Sessions</h5>
                @include('admin.sales_analytics.summary-cards', [
                    'cards' => [
                        ['label' => 'Overall Assigned', 'value' => number_format($salespersonSummary->overall_assigned), 'color' => 'text-primary'],
                        ['label' => 'Overall Registered', 'value' => number_format($salespersonSummary->overall_registered), 'color' => 'text-success'],
                        ['label' => 'Overall Success Rate', 'value' => number_format($salespersonSummary->overall_success_rate, 2) . '%', 'color' => 'text-success'],
                        ['label' => 'Best Overall Performer', 'value' => $salespersonSummary->best_overall_staff ? number_format($salespersonSummary->best_overall_staff->overall_success_rate, 2) . '%' : '—', 'subtitle' => $salespersonSummary->best_overall_staff?->name ?? 'No Data', 'color' => 'text-success'],
                    ]
                ])

                <h5 class="mb-3">
                    Salesperson Wise Analytics
                </h5>
            <div class="table-responsive">

                <table class="table table-bordered table-striped" id="salespersonTable" width="100%">
                    <thead>
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2">Salesperson</th>
                            <th colspan="5" class="text-center analytics-session-heading">Selected Session</th>
                            <th colspan="5" class="text-center analytics-overall-heading">Overall Performance</th>
                        </tr>
                        <tr>
                            @foreach(['Selected Session', 'Overall'] as $group)
                                <th>Assigned</th>
                                <th>Registered</th>
                                <th>Closed</th>
                                <th>Pending</th>
                                <th>Success %</th>
                            @endforeach
                            {{-- Optional fee headings: Total Amount, Paid Amount --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($salespersons as $person)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $person->name }}</td>
                                @foreach([
                                    ['total_assigned', 'registered', 'dropout', 'pending', 'success_rate'],
                                    ['overall_assigned', 'overall_registered', 'overall_closed', 'overall_pending', 'overall_success_rate']
                                ] as $fields)
                                    @foreach(['bg-info', 'bg-success', 'bg-danger', 'bg-warning text-dark'] as $i => $badgeClass)
                                        <td class="text-center" data-order="{{ $person->{$fields[$i]} }}">
                                            <span class="badge {{ $badgeClass }}">{{ number_format($person->{$fields[$i]}) }}</span>
                                        </td>
                                    @endforeach
                                    <td class="text-center" data-order="{{ $person->{$fields[0]} > 0 ? $person->{$fields[4]} : -1 }}">
                                        @if($person->{$fields[0]} > 0)
                                            <span class="badge {{ $person->{$fields[4]} > 0 ? 'bg-success' : 'bg-secondary' }}">{{ number_format($person->{$fields[4]}, 2) }}%</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                @endforeach
                                {{-- Optional fee cells:
                                <td class="text-end">₹{{ number_format($person->total_amount ?? 0, 2) }}</td>
                                <td class="text-end">₹{{ number_format($person->paid_amount ?? 0, 2) }}</td>
                                --}}
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <th></th>
                            <th>Grand Total</th>
                            @foreach([
                                ['total_assigned', 'registered', 'closed', 'pending', 'success_rate'],
                                ['overall_assigned', 'overall_registered', 'overall_closed', 'overall_pending', 'overall_success_rate']
                            ] as $fields)
                                @foreach(['text-primary', 'text-success', 'text-danger', ''] as $i => $color)
                                    <th class="text-center {{ $color }}">{{ number_format($salespersonSummary->{$fields[$i]}) }}</th>
                                @endforeach
                                <th class="text-center text-success">{{ $salespersonSummary->{$fields[0]} > 0 ? number_format($salespersonSummary->{$fields[4]}, 2) . '%' : '—' }}</th>
                            @endforeach
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>


        {{-- =====================================================
             TAB 2: COLLEGE-WISE ANALYTICS
             
             WORK PENDING:
             - Enquiry registered students
             - Hard Data registered students
             - Manual Data registered students
             - Workshop registered students
             - Total Amount
             - Paid Amount

             This section is intentionally commented out until
             salesperson analytics is verified.
        ====================================================== --}}

        <div class="tab-pane fade {{ request('tab') == 'college' ? 'show active' : '' }}"
             id="college"
             role="tabpanel">

            {{--
            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="collegeTable"
                       width="100%">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>College Name</th>
                            <th>Enquiry</th>
                            <th>Hard</th>
                            <th>Manual</th>
                            <th>Workshop</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($colleges as $college)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $college->college_name }}</td>
                                <td>{{ $college->enquiry_count }}</td>
                                <td>{{ $college->hard_count }}</td>
                                <td>{{ $college->manual_count }}</td>
                                <td>Coming Soon</td>
                                <td>{{ number_format($college->total_amount, 2) }}</td>
                                <td>{{ number_format($college->paid_amount, 2) }}</td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
            --}}

            <p class="text-muted">
                College-wise analytics implementation will be added after
                salesperson analytics is verified.
            </p>

        </div>

        {{-- =====================================================
             TAB 3: WORKSHOP ATTENDANCE
        ====================================================== --}}
        <div class="tab-pane fade {{ request('tab') == 'workshop' ? 'show active' : '' }}"
             id="workshop"
             role="tabpanel">

             {{-- =====================================================
                 WORKSHOP SUMMARY CARDS
            ====================================================== --}}

            @include('admin.sales_analytics.summary-cards', [

                'cards' => [

                    [
                        'label' => 'Total Colleges',
                        'value' => number_format(
                            $workshopSummary->total_colleges
                        ),
                    ],

                    [
                        'label' => 'Total Attendance',
                        'value' => number_format(
                            $workshopSummary->total_attendance
                        ),
                        'color' => 'text-primary',
                    ],

                    [
                        'label' => 'Registered',
                        'value' => number_format(
                            $workshopSummary->registered
                        ),
                        'color' => 'text-success',
                    ],

                    [
                        'label' => 'Not Registered',
                        'value' => number_format(
                            $workshopSummary->not_registered
                        ),
                        'color' => 'text-danger',
                    ],

                    [
                        'label' => 'Conversion %',
                        'value' => number_format(
                            $workshopSummary->conversion_percentage, 2
                        ) . '%',
                        'color' => 'text-success',
                    ],

                    [
                        'label' => 'Overall Conversion %',

                        'value' => number_format(
                            $workshopSummary->overall_conversion_percentage,
                            2
                        ) . '%',

                        'subtitle' => number_format(
                            $workshopSummary->overall_registered
                        ) . ' Registered',

                        'color' => 'text-success',
                    ],

                    [
                        'label' => 'Maximum Registration',

                        'value' => number_format(
                            $workshopSummary->maximum_registration?->registered ?? 0
                        ),

                        'subtitle' => $workshopSummary
                            ->maximum_registration?->college_name
                            ?? 'No Registrations',

                        'color' => 'text-success',
                    ],

                    [
                        'label' => 'Maximum Attendance',

                        'value' => number_format(
                            $workshopSummary->maximum_attendance?->total_attendance ?? 0
                        ),

                        'subtitle' => $workshopSummary
                            ->maximum_attendance?->college_name
                            ?? 'No Data',

                        'color' => 'text-primary',
                    ],

                ]

            ])

            <h5 class="mb-3">
                College Wise Workshop Analytics
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="workshopTable"
                       width="100%">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>College Name</th>
                            <th>Total Attendance</th>
                            <th>Registered</th>
                            <th>Not Registered</th>
                            <th>Conversion %</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($workshopCollegeWise as $college)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $college->college_name }}</td>

                                <td class="text-center">
                                    {{ $college->total_attendance }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-success">
                                        {{ $college->registered }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-danger">
                                        {{ $college->not_registered }}
                                    </span>
                                </td>
                                @php
                                    $workshopConversion = $college->total_attendance > 0
                                        ? round(
                                            ($college->registered / $college->total_attendance) * 100,
                                            2
                                        )
                                        : 0;
                                @endphp

                                <td class="text-center"
                                    data-order="{{ $workshopConversion }}">

                                    <span class="badge bg-success">

                                        {{ number_format($workshopConversion, 2) }}%

                                    </span>

                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- =====================================================
             TAB 4: NON-WORKSHOP COLLEGES
        ====================================================== --}}

        <div class="tab-pane fade {{ request('tab') == 'non-workshop' ? 'show active' : '' }}"
             id="non-workshop"
             role="tabpanel">

             {{-- =====================================================
                 NON-WORKSHOP SUMMARY CARDS
            ====================================================== --}}

            @include('admin.sales_analytics.summary-cards', [

                'cards' => [

                    [
                        'label' => 'Total Colleges',

                        'value' => number_format(
                            $nonWorkshopSummary->total_colleges
                        ),
                    ],

                    [
                        'label' => 'Total Registered',

                        'value' => number_format(
                            $nonWorkshopSummary->total_students
                        ),

                        'color' => 'text-success',
                    ],

                    [
                        'label' => 'Maximum Registration',

                        'value' => number_format(
                            $nonWorkshopSummary
                                ->maximum_registration?->total_students ?? 0
                        ),

                        'subtitle' => $nonWorkshopSummary
                            ->maximum_registration?->college_name
                            ?? 'No Data',

                        'color' => 'text-success',
                    ],

                    [
                        'label' => 'Minimum Registration',

                        'value' => number_format(
                            $nonWorkshopSummary
                                ->minimum_registration?->total_students ?? 0
                        ),

                        'subtitle' => $nonWorkshopSummary
                            ->minimum_registration?->college_name
                            ?? 'No Data',
                    ],

                ]

            ])

            <h5 class="mb-3">
                College Wise Non-Workshop Analytics
            </h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped"
                       id="nonWorkshopTable"
                       width="100%">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>College Name</th>
                            <th>Total Students</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($nonWorkshopColleges as $college)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $college->college_name }}</td>

                                <td class="text-center">
                                    <span class="badge bg-primary">
                                        {{ $college->total_students }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

         {{-- =====================================================
             TAB 5: DROPOUT ANALYTICS
        ====================================================== --}}

        <div class="tab-pane fade {{ request('tab') == 'dropout' ? 'show active' : '' }}"
             id="dropout"
             role="tabpanel">

            {{-- =====================================================
                 OVERALL DROPOUT SUMMARY
            ====================================================== --}}

            <div class="row g-3 mb-4">

                <div class="col-md-4 col-lg-2">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">
                                Total Dropouts
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                {{ number_format($dropoutSummary->total_dropouts) }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">
                                Total Course Fees
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                ₹{{ number_format($dropoutSummary->total_fees) }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">
                                Registration Fees
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-primary">
                                ₹{{ number_format($dropoutSummary->reg_fees) }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">
                                Total Paid Fees
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                ₹{{ number_format($dropoutSummary->paid_fees) }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">
                                Total Pending Fees
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                ₹{{ number_format($dropoutSummary->pending_fees) }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">
                                Potential Loss %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                {{ number_format($dropoutSummary->loss_percentage, 2) }}%
                            </h4>
                        </div>
                    </div>
                </div>

            </div>


            {{-- =====================================================
                 SALES STAFF VS NON-SALES STAFF SUMMARY
            ====================================================== --}}

            <h5 class="mb-3">
                Sales Staff vs Non-Sales Staff
            </h5>

            <div class="table-responsive mb-4">

                <table class="table table-bordered table-striped"
                       width="100%">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Total Dropouts</th>
                            <th>Total Fees</th>
                            <th>Reg. Fees</th>
                            <th>Paid Fees</th>
                            <th>Pending Fees</th>
                            <th>Loss %</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- Sales Staff Assigned --}}
                        <tr>

                            <td>1</td>

                            <td>Sales Staff Assigned</td>

                            <td class="text-center">
                                <span class="badge bg-danger">
                                    {{ $dropoutSalesSummary->total_dropouts }}
                                </span>
                            </td>

                            <td class="text-end">
                                ₹{{ number_format($dropoutSalesSummary->total_fees, 2) }}
                            </td>

                            <td class="text-end">
                                ₹{{ number_format($dropoutSalesSummary->reg_fees, 2) }}
                            </td>

                            <td class="text-end text-success">
                                ₹{{ number_format($dropoutSalesSummary->paid_fees, 2) }}
                            </td>

                            <td class="text-end text-danger">
                                ₹{{ number_format($dropoutSalesSummary->pending_fees, 2) }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-danger">
                                    {{ number_format($dropoutSalesSummary->loss_percentage, 2) }}%
                                </span>
                            </td>

                        </tr>


                        {{-- Non-Sales Staff Assigned --}}
                        <tr>

                            <td>2</td>

                            <td>Non-Sales Staff Assigned</td>

                            <td class="text-center">
                                <span class="badge bg-danger">
                                    {{ $dropoutNonSalesSummary->total_dropouts }}
                                </span>
                            </td>

                            <td class="text-end">
                                ₹{{ number_format($dropoutNonSalesSummary->total_fees, 2) }}
                            </td>

                            <td class="text-end">
                                ₹{{ number_format($dropoutNonSalesSummary->reg_fees, 2) }}
                            </td>

                            <td class="text-end text-success">
                                ₹{{ number_format($dropoutNonSalesSummary->paid_fees, 2) }}
                            </td>

                            <td class="text-end text-danger">
                                ₹{{ number_format($dropoutNonSalesSummary->pending_fees, 2) }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-danger">
                                    {{ number_format($dropoutNonSalesSummary->loss_percentage, 2) }}%
                                </span>
                            </td>

                        </tr>

                    </tbody>

                    {{-- Grand Total --}}
                    <tfoot>
                        <tr class="fw-bold">

                            <th></th>

                            <th>Grand Total</th>

                            <th class="text-center">
                                {{ $dropoutSummary->total_dropouts }}
                            </th>

                            <th class="text-end">
                                ₹{{ number_format($dropoutSummary->total_fees, 2) }}
                            </th>

                            <th class="text-end">
                                ₹{{ number_format($dropoutSummary->reg_fees, 2) }}
                            </th>

                            <th class="text-end text-success">
                                ₹{{ number_format($dropoutSummary->paid_fees, 2) }}
                            </th>

                            <th class="text-end text-danger">
                                ₹{{ number_format($dropoutSummary->pending_fees, 2) }}
                            </th>

                            <th class="text-center text-danger">
                                {{ number_format($dropoutSummary->loss_percentage, 2) }}%
                            </th>

                        </tr>
                    </tfoot>

                </table>

            </div>


            {{-- =====================================================
                 SALES STAFF WISE DROPOUT ANALYTICS
            ====================================================== --}}

            <h5 class="mb-3">
                Sales Staff Wise Dropout Analytics
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="dropoutTable"
                       width="100%">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Salesperson</th>
                            <th>Total Dropouts</th>
                            <th>Total Fees</th>
                            <th>Reg. Fees</th>
                            <th>Paid Fees</th>
                            <th>Pending Fees</th>
                            <th>Loss %</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($dropoutSalesStaff as $staff)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $staff->name }}</td>

                                <td class="text-center"
                                    data-order="{{ $staff->total_dropouts }}">

                                    <span class="badge bg-danger">
                                        {{ $staff->total_dropouts }}
                                    </span>

                                </td>

                                <td class="text-end"
                                    data-order="{{ $staff->total_fees }}">

                                    ₹{{ number_format($staff->total_fees, 2) }}

                                </td>

                                <td class="text-end"
                                    data-order="{{ $staff->reg_fees }}">

                                    ₹{{ number_format($staff->reg_fees, 2) }}

                                </td>

                                <td class="text-end text-success"
                                    data-order="{{ $staff->paid_fees }}">

                                    ₹{{ number_format($staff->paid_fees, 2) }}

                                </td>

                                <td class="text-end text-danger"
                                    data-order="{{ $staff->pending_fees }}">

                                    ₹{{ number_format($staff->pending_fees, 2) }}

                                </td>

                                <td class="text-center"
                                    data-order="{{ $staff->loss_percentage }}">

                                    <span class="badge bg-danger">
                                        {{ number_format($staff->loss_percentage, 2) }}%
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                    {{-- Total Sales Staff --}}
                    <tfoot>

                        <tr class="fw-bold">

                            <th></th>

                            <th>Total Sales Staff</th>

                            <th class="text-center">
                                {{ $dropoutSalesSummary->total_dropouts }}
                            </th>

                            <th class="text-end">
                                ₹{{ number_format($dropoutSalesSummary->total_fees, 2) }}
                            </th>

                            <th class="text-end">
                                ₹{{ number_format($dropoutSalesSummary->reg_fees, 2) }}
                            </th>

                            <th class="text-end text-success">
                                ₹{{ number_format($dropoutSalesSummary->paid_fees, 2) }}
                            </th>

                            <th class="text-end text-danger">
                                ₹{{ number_format($dropoutSalesSummary->pending_fees, 2) }}
                            </th>

                            <th class="text-center text-danger">
                                {{ number_format($dropoutSalesSummary->loss_percentage, 2) }}%
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

        {{-- =====================================================
             TAB 6: MANUAL DATA ANALYTICS
        ====================================================== --}}

        <div class="tab-pane fade {{ request('tab') == 'manual-data' ? 'show active' : '' }}"
             id="manual-data"
             role="tabpanel">


            {{-- =====================================================
                 OVERALL MANUAL DATA SUMMARY
            ====================================================== --}}

            <div class="row g-3 mb-4 manual-summary-cards">

                {{-- Total Colleges --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Total Colleges
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                {{ number_format($manualDataSummary->total_colleges) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Total Manual Data --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Total Manual Data
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-primary">
                                {{ number_format($manualDataSummary->total_data) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Moved To Enquiry --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Moved To Enquiry
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-info">
                                {{ number_format($manualDataSummary->moved) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Registered Students --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($manualDataSummary->registered) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Not Registered Students --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Not Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                {{ number_format($manualDataSummary->not_registered) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Conversion Percentage --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($manualDataSummary->conversion_percentage, 2) }}%
                            </h4>

                        </div>

                    </div>

                </div>

                {{-- Overall Conversion Percentage --}}
                {{-- Overall Conversion Percentage --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Overall Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($manualDataSummary->overall_conversion_percentage, 2) }}%
                            </h4>

                            <small class="text-muted d-block mt-1">
                                {{ number_format($manualDataSummary->overall_registered) }} Registered
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 COLLEGE WISE MANUAL DATA ANALYTICS
            ====================================================== --}}

            <h5 class="mb-3">
                College Wise Manual Data Analytics
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="manualDataTable"
                       width="100%">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>College Name</th>

                            <th>Total Data</th>

                            <th>Moved</th>

                            <th>Not Moved</th>

                            <th>Registered</th>

                            <th>Not Registered</th>

                            <th>Conversion %</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($manualDataCollegeWise as $college)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- College Name --}}
                                <td>
                                    {{ $college->college_name }}
                                </td>


                                {{-- Total Manual Data --}}
                                <td class="text-center"
                                    data-order="{{ $college->total_data }}">

                                    <span class="badge bg-primary">

                                        {{ number_format($college->total_data) }}

                                    </span>

                                </td>


                                {{-- Moved To Enquiry --}}
                                <td class="text-center"
                                    data-order="{{ $college->moved }}">

                                    <span class="badge bg-info">

                                        {{ number_format($college->moved) }}

                                    </span>

                                </td>


                                {{-- Not Moved --}}
                                <td class="text-center"
                                    data-order="{{ $college->not_moved }}">

                                    {{ number_format($college->not_moved) }}

                                </td>


                                {{-- Registered Students --}}
                                <td class="text-center"
                                    data-order="{{ $college->registered }}">

                                    <span class="badge bg-success">

                                        {{ number_format($college->registered) }}

                                    </span>

                                </td>


                                {{-- Not Registered Students --}}
                                <td class="text-center"
                                    data-order="{{ $college->not_registered }}">

                                    <span class="badge bg-danger">

                                        {{ number_format($college->not_registered) }}

                                    </span>

                                </td>


                                {{-- Conversion Percentage --}}
                                <td class="text-center"
                                    data-order="{{ $college->conversion_percentage }}">

                                    <span class="badge bg-success">

                                        {{ number_format($college->conversion_percentage, 2) }}%

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>


                    {{-- =====================================================
                         GRAND TOTAL
                    ====================================================== --}}

                    <tfoot>

                        <tr class="fw-bold">

                            <th></th>

                            <th>Grand Total</th>

                            <th class="text-center">

                                {{ number_format($manualDataSummary->total_data) }}

                            </th>

                            <th class="text-center">

                                {{ number_format($manualDataSummary->moved) }}

                            </th>

                            <th class="text-center">

                                {{ number_format($manualDataSummary->not_moved) }}

                            </th>

                            <th class="text-center text-success">

                                {{ number_format($manualDataSummary->registered) }}

                            </th>

                            <th class="text-center text-danger">

                                {{ number_format($manualDataSummary->not_registered) }}

                            </th>

                            <th class="text-center text-success">

                                {{ number_format($manualDataSummary->conversion_percentage, 2) }}%

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

        {{-- =====================================================
             TAB 7: HARD DATA ANALYTICS
        ====================================================== --}}

        <div class="tab-pane fade {{ request('tab') == 'hard-data' ? 'show active' : '' }}"
             id="hard-data"
             role="tabpanel">


            {{-- =====================================================
                 OVERALL HARD DATA SUMMARY
            ====================================================== --}}

            <div class="row g-3 mb-4 manual-summary-cards">

                {{-- Total Colleges --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Total Colleges
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                {{ number_format($hardDataSummary->total_colleges) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Total Hard Data --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Total Hard Data
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-primary">
                                {{ number_format($hardDataSummary->total_data) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Moved To Enquiry --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Moved To Enquiry
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-info">
                                {{ number_format($hardDataSummary->moved) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Registered Students --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($hardDataSummary->registered) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Not Registered Students --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Not Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                {{ number_format($hardDataSummary->not_registered) }}
                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Selected Session Conversion Percentage --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">

                                {{ number_format($hardDataSummary->conversion_percentage, 2) }}%

                            </h4>

                        </div>

                    </div>

                </div>


                {{-- Overall Conversion Percentage --}}
                <div class="col-6 col-md-4 col-lg">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <small class="text-muted">
                                Overall Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">

                                {{ number_format($hardDataSummary->overall_conversion_percentage, 2) }}%

                            </h4>

                            <small class="text-muted d-block mt-1">

                                {{ number_format($hardDataSummary->overall_registered) }}
                                Registered

                            </small>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 COLLEGE WISE HARD DATA ANALYTICS
            ====================================================== --}}

            <h5 class="mb-3">
                College Wise Hard Data Analytics
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="hardDataTable"
                       width="100%">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>College Name</th>

                            <th>Total Data</th>

                            <th>Moved</th>

                            <th>Not Moved</th>

                            <th>Registered</th>

                            <th>Not Registered</th>

                            <th>Conversion %</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($hardDataCollegeWise as $college)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- College Name --}}
                                <td>
                                    {{ $college->college_name }}
                                </td>


                                {{-- Total Hard Data --}}
                                <td class="text-center"
                                    data-order="{{ $college->total_data }}">

                                    <span class="badge bg-primary">

                                        {{ number_format($college->total_data) }}

                                    </span>

                                </td>


                                {{-- Moved To Enquiry --}}
                                <td class="text-center"
                                    data-order="{{ $college->moved }}">

                                    <span class="badge bg-info">

                                        {{ number_format($college->moved) }}

                                    </span>

                                </td>


                                {{-- Not Moved --}}
                                <td class="text-center"
                                    data-order="{{ $college->not_moved }}">

                                    {{ number_format($college->not_moved) }}

                                </td>


                                {{-- Registered Students --}}
                                <td class="text-center"
                                    data-order="{{ $college->registered }}">

                                    <span class="badge bg-success">

                                        {{ number_format($college->registered) }}

                                    </span>

                                </td>


                                {{-- Not Registered Students --}}
                                <td class="text-center"
                                    data-order="{{ $college->not_registered }}">

                                    <span class="badge bg-danger">

                                        {{ number_format($college->not_registered) }}

                                    </span>

                                </td>


                                {{-- Conversion Percentage --}}
                                <td class="text-center"
                                    data-order="{{ $college->conversion_percentage }}">

                                    <span class="badge bg-success">

                                        {{ number_format($college->conversion_percentage, 2) }}%

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>


                    {{-- =====================================================
                         GRAND TOTAL
                    ====================================================== --}}

                    <tfoot>

                        <tr class="fw-bold">

                            <th></th>

                            <th>Grand Total</th>

                            <th class="text-center">

                                {{ number_format($hardDataSummary->total_data) }}

                            </th>

                            <th class="text-center">

                                {{ number_format($hardDataSummary->moved) }}

                            </th>

                            <th class="text-center">

                                {{ number_format($hardDataSummary->not_moved) }}

                            </th>

                            <th class="text-center text-success">

                                {{ number_format($hardDataSummary->registered) }}

                            </th>

                            <th class="text-center text-danger">

                                {{ number_format($hardDataSummary->not_registered) }}

                            </th>

                            <th class="text-center text-success">

                                {{ number_format($hardDataSummary->conversion_percentage, 2) }}%

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

        {{-- =====================================================
             TAB 8: ENQUIRY ANALYTICS
        ====================================================== --}}

        <div class="tab-pane fade {{ request('tab') == 'enquiry' ? 'show active' : '' }}"
             id="enquiry"
             role="tabpanel">


            {{-- =====================================================
                 ENQUIRY SUMMARY CARDS
            ====================================================== --}}

            <div class="row g-3 mb-4 manual-summary-cards">

                {{-- Total Colleges --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Total Colleges
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                {{ number_format($enquirySummary->total_colleges) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Total Enquiries --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Total Enquiries
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-primary">
                                {{ number_format($enquirySummary->total_data) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Assigned --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Assigned
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-info">
                                {{ number_format($enquirySummary->assigned) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Unassigned --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Unassigned
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                {{ number_format($enquirySummary->unassigned) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Registered --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($enquirySummary->registered) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Not Registered --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Not Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                {{ number_format($enquirySummary->not_registered) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Closed Enquiries --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Closed
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                {{ number_format($enquirySummary->closed) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Selected Session Conversion --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($enquirySummary->conversion_percentage, 2) }}%
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Overall Conversion --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Overall Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($enquirySummary->overall_conversion_percentage, 2) }}%
                            </h4>

                            <small class="text-muted d-block mt-1">
                                {{ number_format($enquirySummary->overall_registered) }}
                                Registered
                            </small>

                        </div>
                    </div>
                </div>

            </div>


            {{-- =====================================================
                 COLLEGE WISE ENQUIRY ANALYTICS
            ====================================================== --}}

            <h5 class="mb-3">
                College Wise Enquiry Analytics
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="enquiryAnalyticsTable"
                       width="100%">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>College Name</th>

                            <th>Total Enquiries</th>

                            <th>Assigned</th>

                            <th>Unassigned</th>

                            <th>Registered</th>

                            <th>Not Registered</th>

                            <th>Closed</th>

                            <th>Conversion %</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($enquiryCollegeWise as $college)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- College Name --}}
                                <td>
                                    {{ $college->college_name }}
                                </td>


                                {{-- Total Enquiries --}}
                                <td class="text-center"
                                    data-order="{{ $college->total_data }}">

                                    <span class="badge bg-primary">
                                        {{ number_format($college->total_data) }}
                                    </span>

                                </td>


                                {{-- Assigned --}}
                                <td class="text-center"
                                    data-order="{{ $college->assigned }}">

                                    <span class="badge bg-info">
                                        {{ number_format($college->assigned) }}
                                    </span>

                                </td>


                                {{-- Unassigned --}}
                                <td class="text-center"
                                    data-order="{{ $college->unassigned }}">

                                    {{ number_format($college->unassigned) }}

                                </td>


                                {{-- Registered --}}
                                <td class="text-center"
                                    data-order="{{ $college->registered }}">

                                    <span class="badge bg-success">
                                        {{ number_format($college->registered) }}
                                    </span>

                                </td>


                                {{-- Not Registered --}}
                                <td class="text-center"
                                    data-order="{{ $college->not_registered }}">

                                    <span class="badge bg-danger">
                                        {{ number_format($college->not_registered) }}
                                    </span>

                                </td>


                                {{-- Closed --}}
                                <td class="text-center"
                                    data-order="{{ $college->closed }}">

                                    <span class="badge bg-danger">
                                        {{ number_format($college->closed) }}
                                    </span>

                                </td>


                                {{-- Conversion Percentage --}}
                                <td class="text-center"
                                    data-order="{{ $college->conversion_percentage }}">

                                    <span class="badge bg-success">
                                        {{ number_format($college->conversion_percentage, 2) }}%
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>


                    {{-- =====================================================
                         GRAND TOTAL
                    ====================================================== --}}

                    <tfoot>

                        <tr class="fw-bold">

                            <th></th>

                            <th>Grand Total</th>

                            <th class="text-center">
                                {{ number_format($enquirySummary->total_data) }}
                            </th>

                            <th class="text-center">
                                {{ number_format($enquirySummary->assigned) }}
                            </th>

                            <th class="text-center">
                                {{ number_format($enquirySummary->unassigned) }}
                            </th>

                            <th class="text-center text-success">
                                {{ number_format($enquirySummary->registered) }}
                            </th>

                            <th class="text-center text-danger">
                                {{ number_format($enquirySummary->not_registered) }}
                            </th>

                            <th class="text-center text-danger">
                                {{ number_format($enquirySummary->closed) }}
                            </th>

                            <th class="text-center text-success">
                                {{ number_format($enquirySummary->conversion_percentage, 2) }}%
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

            {{-- =====================================================
                 SALES STAFF WISE ENQUIRY ANALYTICS
            ====================================================== --}}

            @include('admin.sales_analytics.sales-staff-conversion', [

                'tableTitle' => 'Sales Staff Wise Enquiry Analytics',

                'tableId' => 'enquirySalesStaffTable',

                'staffRecords' => $enquirySalesStaffWise,

                'staffSummary' => $enquirySalesStaffSummary,

            ])

        </div>


        {{-- =====================================================
             TAB 9: PASSOUT ANALYTICS
        ====================================================== --}}

        <div class="tab-pane fade {{ request('tab') == 'passout' ? 'show active' : '' }}"
             id="passout"
             role="tabpanel">


            {{-- =====================================================
                 PASSOUT SUMMARY CARDS
            ====================================================== --}}

            <div class="row g-3 mb-4 manual-summary-cards">

                {{-- Total Colleges --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Total Colleges
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                {{ number_format($passoutSummary->total_colleges) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Total Passout --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Total Passout
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-primary">
                                {{ number_format($passoutSummary->total_data) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Assigned --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Assigned
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-info">
                                {{ number_format($passoutSummary->assigned) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Unassigned --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Unassigned
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold">
                                {{ number_format($passoutSummary->unassigned) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Registered --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($passoutSummary->registered) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Not Registered --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Not Registered
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                {{ number_format($passoutSummary->not_registered) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Closed --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Closed
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-danger">
                                {{ number_format($passoutSummary->closed) }}
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Selected Session Conversion --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($passoutSummary->conversion_percentage, 2) }}%
                            </h4>

                        </div>
                    </div>
                </div>


                {{-- Overall Conversion --}}
                <div class="col-6 col-md-4 col-lg">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <small class="text-muted">
                                Overall Conversion %
                            </small>

                            <h4 class="mt-2 mb-0 fw-bold text-success">
                                {{ number_format($passoutSummary->overall_conversion_percentage, 2) }}%
                            </h4>

                            <small class="text-muted d-block mt-1">
                                {{ number_format($passoutSummary->overall_registered) }}
                                Registered
                            </small>

                        </div>
                    </div>
                </div>

            </div>


            {{-- =====================================================
                 COLLEGE WISE PASSOUT ANALYTICS
            ====================================================== --}}

            <h5 class="mb-3">
                College Wise Passout Analytics
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="passoutAnalyticsTable"
                       width="100%">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>College Name</th>

                            <th>Total Passout</th>

                            <th>Assigned</th>

                            <th>Unassigned</th>

                            <th>Registered</th>

                            <th>Not Registered</th>

                            <th>Closed</th>

                            <th>Conversion %</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($passoutCollegeWise as $college)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- College Name --}}
                                <td>
                                    {{ $college->college_name }}
                                </td>


                                {{-- Total Passout --}}
                                <td class="text-center"
                                    data-order="{{ $college->total_data }}">

                                    <span class="badge bg-primary">
                                        {{ number_format($college->total_data) }}
                                    </span>

                                </td>


                                {{-- Assigned --}}
                                <td class="text-center"
                                    data-order="{{ $college->assigned }}">

                                    <span class="badge bg-info">
                                        {{ number_format($college->assigned) }}
                                    </span>

                                </td>


                                {{-- Unassigned --}}
                                <td class="text-center"
                                    data-order="{{ $college->unassigned }}">

                                    {{ number_format($college->unassigned) }}

                                </td>


                                {{-- Registered --}}
                                <td class="text-center"
                                    data-order="{{ $college->registered }}">

                                    <span class="badge bg-success">
                                        {{ number_format($college->registered) }}
                                    </span>

                                </td>


                                {{-- Not Registered --}}
                                <td class="text-center"
                                    data-order="{{ $college->not_registered }}">

                                    <span class="badge bg-danger">
                                        {{ number_format($college->not_registered) }}
                                    </span>

                                </td>


                                {{-- Closed --}}
                                <td class="text-center"
                                    data-order="{{ $college->closed }}">

                                    <span class="badge bg-danger">
                                        {{ number_format($college->closed) }}
                                    </span>

                                </td>


                                {{-- Conversion Percentage --}}
                                <td class="text-center"
                                    data-order="{{ $college->conversion_percentage }}">

                                    <span class="badge bg-success">
                                        {{ number_format($college->conversion_percentage, 2) }}%
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>


                    {{-- =====================================================
                         GRAND TOTAL
                    ====================================================== --}}

                    <tfoot>

                        <tr class="fw-bold">

                            <th></th>

                            <th>Grand Total</th>

                            <th class="text-center">
                                {{ number_format($passoutSummary->total_data) }}
                            </th>

                            <th class="text-center">
                                {{ number_format($passoutSummary->assigned) }}
                            </th>

                            <th class="text-center">
                                {{ number_format($passoutSummary->unassigned) }}
                            </th>

                            <th class="text-center text-success">
                                {{ number_format($passoutSummary->registered) }}
                            </th>

                            <th class="text-center text-danger">
                                {{ number_format($passoutSummary->not_registered) }}
                            </th>

                            <th class="text-center text-danger">
                                {{ number_format($passoutSummary->closed) }}
                            </th>

                            <th class="text-center text-success">
                                {{ number_format($passoutSummary->conversion_percentage, 2) }}%
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        
            {{-- =====================================================
                 SALES STAFF WISE PASSOUT ANALYTICS
            ====================================================== --}}

            @include('admin.sales_analytics.sales-staff-conversion', [

                'tableTitle' => 'Sales Staff Wise Passout Analytics',

                'tableId' => 'passoutSalesStaffTable',

                'staffRecords' => $passoutSalesStaffWise,

                'staffSummary' => $passoutSalesStaffSummary,

            ])
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    // Salesperson DataTable
    $('#salespersonTable').DataTable({
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        scrollX: true,
        order: [[2, 'desc']],
        columnDefs: [
            {
                targets: 0,
                orderable: false,
                searchable: false
            }
        ]
    });

    // College tab DataTable will be enabled when its table is implemented.

    // Workshop Attendance DataTable
    $('#workshopTable').DataTable({
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        scrollX: true,
        order: [[2, 'desc']],
        columnDefs: [
            {
                targets: 0,
                orderable: false,
                searchable: false
            }
        ]
    });


    // =====================================================
// NON-WORKSHOP COLLEGES DATATABLE
// =====================================================

$('#nonWorkshopTable').DataTable({
    pageLength: 25,
    lengthMenu: [10, 25, 50, 100],
    scrollX: true,
    order: [[2, 'desc']],
    columnDefs: [
        {
            targets: 0,
            orderable: false,
            searchable: false
        }
    ]
});

// =====================================================
// DROPOUT ANALYTICS DATATABLE
// =====================================================

$('#dropoutTable').DataTable({
    pageLength: 25,
    lengthMenu: [10, 25, 50, 100],
    scrollX: true,
    order: [[2, 'desc']],
    columnDefs: [
        {
            targets: 0,
            orderable: false,
            searchable: false
        }
    ]
});

// =====================================================
// MANUAL DATA ANALYTICS DATATABLE
// =====================================================

$('#manualDataTable').DataTable({

    pageLength: 25,

    lengthMenu: [10, 25, 50, 100],

    scrollX: true,

    order: [[2, 'desc']],

    columnDefs: [
        {
            targets: 0,
            orderable: false,
            searchable: false
        }
    ]

});

// =====================================================
// HARD DATA ANALYTICS DATATABLE
// =====================================================

$('#hardDataTable').DataTable({

    pageLength: 25,

    lengthMenu: [10, 25, 50, 100],

    scrollX: true,

    order: [[2, 'desc']],

    columnDefs: [
        {
            targets: 0,
            orderable: false,
            searchable: false
        }
    ]

});

// =====================================================
// ENQUIRY ANALYTICS DATATABLE
// =====================================================

$('#enquiryAnalyticsTable').DataTable({

    pageLength: 25,

    lengthMenu: [10, 25, 50, 100],

    scrollX: true,

    order: [[2, 'desc']],

    columnDefs: [
        {
            targets: 0,
            orderable: false,
            searchable: false
        }
    ]

});

// =====================================================
// PASSOUT ANALYTICS DATATABLE
// =====================================================

$('#passoutAnalyticsTable').DataTable({

    pageLength: 25,

    lengthMenu: [10, 25, 50, 100],

    scrollX: true,

    order: [[2, 'desc']],

    columnDefs: [
        {
            targets: 0,
            orderable: false,
            searchable: false
        }
    ]

});
// Sales staff DataTables (shared partial)
$('#enquirySalesStaffTable, #passoutSalesStaffTable').each(function () {
    if (!$.fn.DataTable.isDataTable(this)) {
        $(this).DataTable({
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            scrollX: true,
            order: [[2, 'desc']],
            columnDefs: [{ targets: 0, orderable: false, searchable: false }]
        });
    }
});

    // Preserve active tab when changing session
    // Preserve active tab when changing session
// =====================================================
// TAB CHANGE HANDLING
// =====================================================

// =====================================================
// TAB CHANGE HANDLING
// Preserve active tab on page refresh and session change
// =====================================================

$('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {

    let target = $(e.target).attr('data-bs-target');

    // Get active tab name
    let activeTab = target.replace('#', '');

    // Preserve active tab when changing session
    $('#activeTab').val(activeTab);

    // Preserve active tab on page refresh
    let url = new URL(window.location.href);

    url.searchParams.set('tab', activeTab);

    window.history.replaceState(
        window.history.state,
        '',
        url.toString()
    );

    // Adjust DataTable columns
    if (target === '#college') {

        // College DataTable will be enabled later

    } else if (target === '#workshop') {

        $('#workshopTable').DataTable().columns.adjust();

    } else if (target === '#non-workshop') {

        $('#nonWorkshopTable').DataTable().columns.adjust();

    } else if (target === '#dropout') {

        $('#dropoutTable').DataTable().columns.adjust();

    } else if (target === '#manual-data') {

        $('#manualDataTable').DataTable().columns.adjust();

    } else if (target === '#hard-data') {

        $('#hardDataTable').DataTable().columns.adjust();

    } else if (target === '#enquiry') {

        $('#enquiryAnalyticsTable').DataTable().columns.adjust();
        if ($.fn.DataTable.isDataTable('#enquirySalesStaffTable')) {
            $('#enquirySalesStaffTable').DataTable().columns.adjust();
        }

    } else if (target === '#passout') {

        $('#passoutAnalyticsTable').DataTable().columns.adjust();
        if ($.fn.DataTable.isDataTable('#passoutSalesStaffTable')) {
            $('#passoutSalesStaffTable').DataTable().columns.adjust();
        }

    } else {

        $('#salespersonTable').DataTable().columns.adjust();

    }

});

});
</script>
@endpush
