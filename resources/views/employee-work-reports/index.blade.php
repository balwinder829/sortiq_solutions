
@extends('layouts.app')

@section('title', 'Employee Work Reports')

@section('content')

<style>
    .page_heading {
        margin-bottom: 0;
    }

    .btn-purple {
        background: #6b51df;
        border-color: #6b51df;
        color: #fff;
    }

    .btn-purple:hover {
        background: #5940c5;
        border-color: #5940c5;
        color: #fff;
    }

    .nav-tabs .nav-link {
        color: #555;
        font-weight: 600;
    }

    .nav-tabs .nav-link.active {
        color: #6b51df;
        border-top: 3px solid #6b51df;
    }

    #reportsTable td,
    #employeesTable td {
        vertical-align: middle;
    }

    .report-content-preview {
        max-width: 350px;
        white-space: normal;
    }

    #reportsTable input[type="checkbox"] {
        cursor: pointer;
        width: 16px;
        height: 16px;
    }
</style>

<div class="container mt-4">

    {{-- PAGE HEADING --}}
    {{-- PAGE HEADING AND ACTION BUTTONS --}}
<div class="row align-items-center mb-3">

    <div class="col-md-5">
        <h1 class="page_heading">Employee Work Reports</h1>
    </div>

    <div class="col-md-7 d-flex justify-content-md-end flex-wrap gap-2 mt-2 mt-md-0">

        {{-- COPY FRONTEND URL --}}
        <button type="button"
                class="btn btn-success"
                id="copyFrontendUrl"
                data-url="{{ route('employee.work-report.form') }}">

            <i class="fas fa-copy"></i>
            Copy Frontend URL

        </button>

        {{-- EXPORT EXCEL --}}
        <a href="{{ route('admin.employee-work-reports.export', request()->only([
            'employee_id',
            'from_date',
            'to_date'
        ])) }}"
           class="btn btn-success" id="exportExcelBtn">

            <i class="fas fa-file-excel"></i>
            Export Excel

        </a>

        {{-- BULK MARK REVIEWED --}}
        <button type="button"
                id="markReviewedBtn"
                class="btn btn-success">

            <i class="fas fa-check-circle"></i>
            Mark Selected as Reviewed

        </button>

    </div>

</div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TABS --}}
    <ul class="nav nav-tabs mb-3" id="reportTabs" role="tablist">

        <li class="nav-item" role="presentation">
            <button
                class="nav-link {{ $activeTab === 'reports' ? 'active' : '' }}"
                id="reports-tab"
                data-bs-toggle="tab"
                data-bs-target="#reports"
                type="button"
                role="tab">
                Reports
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button
                class="nav-link {{ $activeTab === 'employees' ? 'active' : '' }}"
                id="employees-tab"
                data-bs-toggle="tab"
                data-bs-target="#employees"
                type="button"
                role="tab">
                Employees
            </button>
        </li>

    </ul>

    <div class="tab-content">

        {{-- ================================================= --}}
        {{-- REPORTS TAB --}}
        {{-- ================================================= --}}

        <div
            class="tab-pane fade {{ $activeTab === 'reports' ? 'show active' : '' }}"
            id="reports"
            role="tabpanel">

            {{-- FILTERS --}}
            <form method="GET"
                  action="{{ route('admin.employee-work-reports.index') }}"
                  id="filterForm"
                  class="mb-4">

                <input type="hidden" name="tab" value="reports">

                <div class="row g-2">

                    <div class="col-md-4">
                        <label class="form-label">Employee</label>

                        <select name="employee_id" class="form-control filterchange">
                            <option value="">All Employees</option>

                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->emp_name }}
                                    ({{ $employee->emp_code }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">From Date</label>

                        <input type="date"
                               name="from_date"
                               class="form-control filterchange"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">To Date</label>

                        <input type="date"
                               name="to_date"
                               class="form-control filterchange"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('admin.employee-work-reports.index') }}"
                           class="btn btn-secondary w-100">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
 

            {{-- BULK REVIEW FORM --}}
            <form id="bulkReviewForm"
                  method="POST"
                  action="{{ route('admin.employee-work-reports.bulk-review') }}"
                  style="display:none;">

                @csrf

                <div id="selectedReportInputs"></div>

            </form>

            {{-- REPORTS TABLE --}}
            <div class="table-responsive">

                <table id="reportsTable"
                       class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th width="40">
                                <input type="checkbox" id="selectAllPage">
                            </th>

                            <th>#</th>
                            <th>Employee Code</th>
                            <th>Employee Name</th>
                            <th>Report Date</th>
                            <th>Report Content</th>
                            <th>Status</th>
                            <th>Submitted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($reports as $report)

                            <tr>

                                <td>
                                    <input type="checkbox"
                                           class="report-checkbox"
                                           value="{{ $report->id }}">
                                </td>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ optional($report->employee)->emp_code ?? '-' }}
                                </td>

                                <td>
                                    {{ optional($report->employee)->emp_name ?? '-' }}
                                </td>

                                <td data-order="{{ $report->report_date }}">
                                    {{ $report->report_date
                                        ? \Carbon\Carbon::parse($report->report_date)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <div class="report-content-preview">
                                        {{ \Illuminate\Support\Str::limit(
                                            trim(strip_tags($report->report_content)),
                                            120
                                        ) }}
                                    </div>
                                </td>

                                <td>
                                    @if($report->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @elseif($report->status === 'reviewed')
                                        <span class="badge bg-success">
                                            Reviewed
                                        </span>
                                    @elseif($report->status === 'correction')
                                        <span class="badge bg-danger">
                                            Correction
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td data-order="{{ $report->created_at ? $report->created_at->format('Y-m-d H:i:s') : '' }}">
                                    {{ $report->created_at
                                        ? $report->created_at->format('d-m-Y h:i A')
                                        : '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.employee-work-reports.show', $report->id) }}"
                                       class="btn btn-sm">

                                        <i class="fas fa-eye"></i>
                                       

                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- EMPLOYEES TAB --}}
        {{-- ================================================= --}}

        <div
            class="tab-pane fade {{ $activeTab === 'employees' ? 'show active' : '' }}"
            id="employees"
            role="tabpanel">

            <div class="table-responsive">

                <table id="employeesTable"
                       class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee Code</th>
                            <th>Employee Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($employees as $employee)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $employee->emp_code }}</td>

                                <td>{{ $employee->emp_name }}</td>

                                <td>
                                    <a href="{{ route('admin.employee-work-reports.employee-history', $employee->id) }}"
                                       class="btn btn-sm btn-purple">

                                        <i class="fas fa-history"></i>

                                    </a>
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

    let selectedReports = new Set();

    // Declare first to avoid initialization error
    let reportsTable = null;


    /*
    |--------------------------------------------------------------------------
    | UPDATE CURRENT PAGE CHECKBOXES
    |--------------------------------------------------------------------------
    */

    function updatePageCheckboxes() {

        if (!reportsTable) {
            return;
        }

        let currentRows = reportsTable.rows({
            page: 'current'
        }).nodes();

        $(currentRows).find('.report-checkbox').each(function () {

            this.checked = selectedReports.has(this.value);

        });

        let totalOnPage = $(currentRows)
            .find('.report-checkbox').length;

        let selectedOnPage = $(currentRows)
            .find('.report-checkbox:checked').length;

        $('#selectAllPage').prop(
            'checked',
            totalOnPage > 0 && totalOnPage === selectedOnPage
        );

        $('#selectAllPage').prop(
            'indeterminate',
            selectedOnPage > 0 && selectedOnPage < totalOnPage
        );
    }


    /*
    |--------------------------------------------------------------------------
    | REPORTS DATATABLE
    |--------------------------------------------------------------------------
    */

    reportsTable = $('#reportsTable').DataTable({

        scrollX: true,

        autoWidth: false,

        pageLength: 10,

        pagingType: 'full_numbers',

        lengthMenu: [5, 10, 25, 50, 100],

        order: [],

        language: {
            emptyTable: 'No employee work reports found.'
        },

        columnDefs: [
            {
                targets: [0, 8],
                orderable: false,
                searchable: false
            }
        ],

        drawCallback: function () {
            updatePageCheckboxes();
        }

    });


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEES DATATABLE
    |--------------------------------------------------------------------------
    */

    let employeesTable = $('#employeesTable').DataTable({

    scrollX: true,

    autoWidth: false,

    pageLength: 10,

    pagingType: 'full_numbers',

    lengthMenu: [5, 10, 25, 50, 100],

    order: [[2, 'asc']],

    language: {
        emptyTable: 'No active employees found.'
    },

    columnDefs: [
        {
            targets: [3],
            orderable: false,
            searchable: false
        }
    ]

});

    /*
|--------------------------------------------------------------------------
| FIX DATATABLE COLUMN ALIGNMENT ON TAB CHANGE
|--------------------------------------------------------------------------
*/

$('#reportTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function () {

    $.fn.dataTable
        .tables({ visible: true, api: true })
        .columns.adjust();

});

    /*
    |--------------------------------------------------------------------------
    | INDIVIDUAL CHECKBOX SELECTION
    |--------------------------------------------------------------------------
    */

    $('#reportsTable tbody').on(
        'change',
        '.report-checkbox',
        function () {

            let reportId = this.value;

            if (this.checked) {
                selectedReports.add(reportId);
            } else {
                selectedReports.delete(reportId);
            }

            updatePageCheckboxes();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | SELECT ALL CURRENT PAGE
    |--------------------------------------------------------------------------
    */

    $('#selectAllPage').on('change', function () {

        let checked = this.checked;

        let currentRows = reportsTable.rows({
            page: 'current'
        }).nodes();

        $(currentRows).find('.report-checkbox').each(function () {

            this.checked = checked;

            if (checked) {
                selectedReports.add(this.value);
            } else {
                selectedReports.delete(this.value);
            }

        });

        updatePageCheckboxes();

    });


    /*
    |--------------------------------------------------------------------------
    | BULK MARK AS REVIEWED
    |--------------------------------------------------------------------------
    */

    $('#markReviewedBtn').on('click', function () {

        if (selectedReports.size === 0) {

            Swal.fire({
                icon: 'warning',
                title: 'No Reports Selected',
                text: 'Please select at least 1 report.',
                confirmButtonColor: '#6b51df',
                reverseButtons: false
            });

            return;
        }

        Swal.fire({

            title: 'Mark as Reviewed?',

            text: 'Are you sure you want to mark ' +
                  selectedReports.size +
                  ' selected report(s) as reviewed?',

            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Yes, Mark Reviewed',

            cancelButtonText: 'Cancel',

            confirmButtonColor: '#198754',

            cancelButtonColor: '#6c757d',

            reverseButtons: false

        }).then((result) => {

            if (result.isConfirmed) {

                let inputContainer = $('#selectedReportInputs');

                inputContainer.empty();

                selectedReports.forEach(function (id) {

                    $('<input>', {
                        type: 'hidden',
                        name: 'ids[]',
                        value: id
                    }).appendTo(inputContainer);

                });

                $('#bulkReviewForm').submit();

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | FILTER AUTO SUBMIT
    |--------------------------------------------------------------------------
    */

    $('.filterchange').on('change', function () {
        $('#filterForm').submit();
    });


$('#exportExcelBtn').on('click', function (e) {
    e.preventDefault();

    let exportUrl = $(this).attr('href');
    let selectedIds = Array.from(selectedReports);

    // If records are checked, export only those records.
    // Otherwise, export using the applied filters.
    if (selectedIds.length > 0) {
        exportUrl += (exportUrl.includes('?') ? '&' : '?') +
            $.param({ ids: selectedIds });
    }

    window.location.href = exportUrl;
});

});
/*
|--------------------------------------------------------------------------
| COPY FRONTEND URL
|--------------------------------------------------------------------------
*/

$('#copyFrontendUrl').on('click', function () {

    let url = $(this).data('url');

    function copySuccess() {

        Swal.fire({
            icon: 'success',
            title: 'URL Copied!',
            text: 'Employee work report frontend URL copied successfully.',
            timer: 2000,
            showConfirmButton: false
        });

    }

    function fallbackCopy() {

        let textarea = document.createElement('textarea');

        textarea.value = url;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';

        document.body.appendChild(textarea);

        textarea.select();

        try {

            if (document.execCommand('copy')) {
                copySuccess();
            } else {
                Swal.fire('Error', 'Unable to copy URL.', 'error');
            }

        } catch (error) {

            Swal.fire('Error', 'Unable to copy URL.', 'error');

        }

        document.body.removeChild(textarea);

    }

    if (navigator.clipboard && window.isSecureContext) {

        navigator.clipboard.writeText(url)
            .then(copySuccess)
            .catch(fallbackCopy);

    } else {

        fallbackCopy();

    }

});

</script>

@endpush
