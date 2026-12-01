
@extends('layouts.app')

@section('title', 'Employee Report History')

@section('content')

<style>
    .history-page .page_heading {
        margin-bottom: 0;
    }

    .btn-purple {
        background: #6b51df;
        border-color: #6b51df;
        color: #fff;
    }

    .btn-purple:hover {
        background: #5840c4;
        border-color: #5840c4;
        color: #fff;
    }

    .history-card {
        border: 0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
    }

    .detail-label {
        color: #777;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .detail-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .report-content-frame {
        display: block;
        width: 100%;
        min-height: 300px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        background: #fff;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-reviewed {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-correction {
        background: #f8d7da;
        color: #842029;
    }
</style>

<div class="container mt-4 history-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h1 class="page_heading">Employee Report History</h1>
            <div class="text-muted mt-1">
                All submissions by this employee
            </div>
        </div>

        <a href="{{ route('admin.employee-work-reports.index', ['tab' => 'employees']) }}"
           class="btn btn-purple">
            <i class="fa fa-arrow-left"></i>
            Back to Reports
        </a>

    </div>

    {{-- EMPLOYEE INFORMATION --}}
    <div class="card history-card mb-4">

        <div class="card-header">
            <strong>
                <i class="fa fa-user"></i> Employee Information
            </strong>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="detail-label">Employee Name</div>
                    <div class="detail-value">
                        {{ $employee->emp_name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Employee Code</div>
                    <div class="detail-value">
                        {{ $employee->emp_code ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Total Submissions</div>
                    <div class="detail-value">
                        {{ $reports->total() }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- REPORT HISTORY --}}
    @forelse($reports as $historyReport)

        <div class="card history-card mb-4">

            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

                <strong>
                    <i class="fa fa-file-alt"></i>
                    Report #{{ $historyReport->id }}
                </strong>

                <span class="status-badge status-{{ $historyReport->status }}">
                    {{ ucfirst($historyReport->status) }}
                </span>

            </div>

            <div class="card-body">

                {{-- REPORT DETAILS --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <div class="detail-label">Report Date</div>
                        <div class="detail-value">
                            {{ $historyReport->report_date
                                ? \Carbon\Carbon::parse($historyReport->report_date)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="detail-label">Submitted At</div>
                        <div class="detail-value">
                            {{ $historyReport->submitted_at
                                ? \Carbon\Carbon::parse($historyReport->submitted_at)->format('d M Y h:i A')
                                : '-' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">
                            {{ $historyReport->updated_at
                                ? $historyReport->updated_at->format('d M Y h:i A')
                                : '-' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="detail-label">Reviewed At</div>
                        <div class="detail-value">
                            {{ $historyReport->reviewed_at
                                ? \Carbon\Carbon::parse($historyReport->reviewed_at)->format('d M Y h:i A')
                                : '-' }}
                        </div>
                    </div>

                </div>

                {{-- SUBMITTED CONTENT --}}
                <div class="mb-4">

                    <h6 class="fw-bold mb-3">
                        Submitted Work Report
                    </h6>

                    <iframe
                        class="report-content-frame"
                        sandbox=""
                        title="Employee submitted report"
                        srcdoc="{{ $historyReport->report_content }}">
                    </iframe>

                </div>

                {{-- ADMIN REMARKS --}}
                <div class="mb-3">

                    <h6 class="fw-bold mb-2">
                        <i class="fa fa-comment-alt"></i>
                        Admin Remarks
                    </h6>

                    <div class="border rounded p-3">

                        @if($historyReport->admin_note)
                            {!! nl2br(e($historyReport->admin_note)) !!}
                        @else
                            <span class="text-muted">
                                No admin remarks added.
                            </span>
                        @endif

                    </div>

                </div>

                {{-- ACTION --}}
                <div class="text-end">

                    <a href="{{ route('admin.employee-work-reports.show', $historyReport->id) }}"
                       class="btn btn-sm btn-purple">

                        <i class="fa fa-eye"></i>
                        View Full Report

                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="card history-card">
            <div class="card-body text-center py-5">

                <i class="fa fa-file-alt fa-3x text-muted mb-3"></i>

                <h5>No Reports Found</h5>

                <p class="text-muted mb-0">
                    This employee has not submitted any work reports yet.
                </p>

            </div>
        </div>

    @endforelse

    {{-- PAGINATION --}}
    @if($reports->hasPages())
        <div class="d-flex justify-content-end mt-3">
            {{ $reports->links() }}
        </div>
    @endif

</div>

@endsection
