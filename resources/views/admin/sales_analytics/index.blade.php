
@extends('layouts.app')

@section('title', 'Sales Analytics')

@section('content')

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

                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}"
                            {{ (string)$selectedSessionId === (string)$session->id ? 'selected' : '' }}>
                            {{ $session->session_name }}
                        </option>
                    @endforeach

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

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') == 'college' ? 'active' : '' }}"
                    id="college-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#college"
                    type="button"
                    role="tab">
                College-wise
            </button>
        </li>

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

    </ul>


    <div class="tab-content">

        {{-- =====================================================
             TAB 1: SALESPERSON ANALYTICS
        ====================================================== --}}
        <div class="tab-pane fade {{ request('tab', 'salesperson') == 'salesperson' ? 'show active' : '' }}"
             id="salesperson"
             role="tabpanel">

            <div class="table-responsive">

                <table class="table table-bordered table-striped"
                       id="salespersonTable"
                       width="100%">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Salesperson</th>
                            <th>Total Assigned</th>
                            <th>Registered</th>
                            <th>Dropout / Closed</th>
                            <!-- <th>Total Amount</th>
                            <th>Paid Amount</th> -->
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($salespersons as $person)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $person->name }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info">
                                        {{ $person->total_assigned ?? 0 }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success">
                                        {{ $person->registered ?? 0 }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-danger">
                                        {{ $person->dropout ?? 0 }}
                                    </span>
                                </td>

                                <!-- <td class="text-end">
                                    ₹{{ number_format($person->total_amount ?? 0, 2) }}
                                </td>

                                <td class="text-end">
                                    ₹{{ number_format($person->paid_amount ?? 0, 2) }}
                                </td> -->
                            </tr>

                        @endforeach

                    </tbody>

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
        order: [],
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
        order: [],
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
    order: [],
    columnDefs: [
        {
            targets: 0,
            orderable: false,
            searchable: false
        }
    ]
});

    // Preserve active tab when changing session
    // Preserve active tab when changing session
$('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {

    let target = $(e.target).attr('data-bs-target');

    if (target === '#college') {

        $('#activeTab').val('college');

    } else if (target === '#workshop') {

        $('#activeTab').val('workshop');
        $('#workshopTable').DataTable().columns.adjust();

    } else if (target === '#non-workshop') {

        $('#activeTab').val('non-workshop');
        $('#nonWorkshopTable').DataTable().columns.adjust();

    } else {

        $('#activeTab').val('salesperson');

    }

});

});
</script>
@endpush
