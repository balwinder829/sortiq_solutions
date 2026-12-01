
@extends('layouts.app')

@section('title', 'Employee Work Report Details')

@section('content')

<style>
    .work-report-page .page_heading {
        margin-bottom: 0;
    }

    .work-report-page .btn-purple {
        background: #6b51df;
        border-color: #6b51df;
        color: #fff;
    }

    .work-report-page .btn-purple:hover {
        background: #5840c4;
        border-color: #5840c4;
        color: #fff;
    }

    .detail-card {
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
        min-height: 350px;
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

    /* EDIT MODAL SCROLLING FIX */

#editReportModal .modal-dialog {
    max-width: 95%;
    height: calc(100% - 40px);
    margin: 20px auto;
}

#editReportModal .modal-content {
    height: 100%;
    max-height: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Form must also be a flex container */
#editReportModal #editReportForm {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-height: 0;
    overflow: hidden;
}

/* Header stays visible */
#editReportModal .modal-header {
    flex-shrink: 0;
    background: #fff;
}

/* Main scrolling area */
#editReportModal .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto !important;
    overflow-x: hidden;
    overscroll-behavior: contain;
    padding: 20px;
}

/* Footer stays visible */
#editReportModal .modal-footer {
    flex-shrink: 0;
    background: #fff;
}

/* CKEditor responsive width */
#editReportModal .cke {
    max-width: 100%;
}

/* Mobile */
@media (max-width: 767px) {

    #editReportModal .modal-dialog {
        max-width: 100%;
        height: calc(100% - 20px);
        margin: 10px;
    }

    #editReportModal .modal-body {
        padding: 15px;
    }

}
</style>

<div class="container mt-4 work-report-page">

    {{-- HEADER --}}
    <div class="row mb-4 align-items-center">

        <div class="col-md-6">
            <h1 class="page_heading">Employee Work Report Details</h1>
        </div>

        <div class="col-md-6 d-flex justify-content-md-end gap-2 flex-wrap mt-2 mt-md-0">

            @if($report->employee)
                <a href="{{ route('admin.employee-work-reports.employee-history', $report->employee_id) }}"
                   class="btn btn-secondary">
                    <i class="fa fa-history"></i> Employee History
                </a>
            @endif

            <a href="{{ route('admin.employee-work-reports.index') }}"
               class="btn btn-purple">
                <i class="fa fa-arrow-left"></i> Back to Reports
            </a>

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

    {{-- EMPLOYEE INFORMATION --}}
    <div class="card detail-card mb-4">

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
                        {{ $report->employee->emp_name ?? 'Employee Deleted' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Employee Code</div>
                    <div class="detail-value">
                        {{ $report->employee->emp_code ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Report Date</div>
                    <div class="detail-value">
                        {{ $report->report_date
                            ? \Carbon\Carbon::parse($report->report_date)->format('d M Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Submitted At</div>
                    <div class="detail-value">
                        {{ $report->submitted_at
                            ? \Carbon\Carbon::parse($report->submitted_at)->format('d M Y h:i A')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Last Updated</div>
                    <div class="detail-value">
                        {{ $report->updated_at
                            ? $report->updated_at->format('d M Y h:i A')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Review Status</div>
                    <div class="detail-value">
                        <span class="status-badge status-{{ $report->status }}">
                            {{ ucfirst($report->status) }}
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Reviewed At</div>
                    <div class="detail-value">
                        {{ $report->reviewed_at
                            ? \Carbon\Carbon::parse($report->reviewed_at)->format('d M Y h:i A')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Reviewed By</div>
                    <div class="detail-value">
                        {{ $report->reviewed_by ?? '-' }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- REPORT CONTENT --}}
    <div class="card detail-card mb-4">

        <div class="card-header">
            <strong>
                <i class="fa fa-file-alt"></i> Submitted Work Report
            </strong>
        </div>

        <div class="card-body">

            <iframe id="reportContentFrame"
                    class="report-content-frame"
                    sandbox=""
                    title="Employee work report content">
            </iframe>

        </div>
    </div>

    {{-- ADMIN REMARKS --}}
    <div class="card detail-card mb-4">

        <div class="card-header">
            <strong>
                <i class="fa fa-comment-alt"></i> Admin Remarks
            </strong>
        </div>

        <div class="card-body">

            @if($report->admin_note)
                {!! nl2br(e($report->admin_note)) !!}
            @else
                <span class="text-muted">No admin remarks added.</span>
            @endif

        </div>
    </div>

    {{-- EDIT BUTTON --}}
    <div class="mb-4">

        <button type="button"
                class="btn btn-purple"
                data-bs-toggle="modal"
                data-bs-target="#editReportModal">

            <i class="fa fa-edit"></i> Edit Report

        </button>

    </div>

</div>


{{-- ================================================= --}}
{{-- EDIT REPORT MODAL --}}
{{-- ================================================= --}}

<div class="modal fade"
     id="editReportModal"
     tabindex="-1"
     aria-labelledby="editReportModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">

            <form method="POST"
                  action="{{ route('admin.employee-work-reports.update', $report->id) }}"
                  id="editReportForm">

                @csrf
                @method('PUT')

                {{-- MODAL HEADER --}}
                <div class="modal-header">

                    <h5 class="modal-title" id="editReportModalLabel">
                        Edit Employee Work Report
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>

                </div>

                {{-- MODAL BODY --}}
                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Report Content
                        </label>

                        <textarea name="report_content"
                                  id="edit_report_content"
                                  class="form-control"
                                  rows="12"
                                  required>{{ $report->report_content }}</textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-bold">
                                Review Status
                            </label>

                            <select name="status"
                                    class="form-control"
                                    required>

                                <option value="pending"
                                    {{ $report->status === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="reviewed"
                                    {{ $report->status === 'reviewed' ? 'selected' : '' }}>
                                    Reviewed
                                </option>

                                <option value="correction"
                                    {{ $report->status === 'correction' ? 'selected' : '' }}>
                                    Correction Required
                                </option>

                            </select>

                        </div>

                        <div class="col-md-8 mb-3">

                            <label class="form-label fw-bold">
                                Admin Remarks
                            </label>

                            <textarea name="admin_note"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Enter admin remarks">{{ $report->admin_note }}</textarea>

                        </div>

                    </div>

                </div>

                {{-- MODAL FOOTER --}}
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Update Report
                    </button>
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    

                </div>

            </form>

        </div>

    </div>
</div>

@endsection


@push('scripts')

<script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

<script>
$(document).ready(function () {

    // Display submitted report content in an isolated iframe.
    const reportContent = @json($report->report_content);

    const frame = document.getElementById('reportContentFrame');

    if (frame) {
        frame.srcdoc = reportContent;
    }

    // Initialize CKEditor.
    if (typeof CKEDITOR !== 'undefined' &&
        !CKEDITOR.instances.edit_report_content) {

        CKEDITOR.replace('edit_report_content');
    }

    // Update textarea before form submission.
    $('#editReportForm').on('submit', function () {

        if (typeof CKEDITOR !== 'undefined' &&
            CKEDITOR.instances.edit_report_content) {

            CKEDITOR.instances.edit_report_content.updateElement();
        }

    });

});
</script>

@endpush
