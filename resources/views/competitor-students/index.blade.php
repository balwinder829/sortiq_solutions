@extends('layouts.app')

@section('title', 'Competitor Students')

@section('content')
<style>
    table.dataTable td,
    #competitorStudentsTable td {
        text-transform: capitalize;
        vertical-align: middle;
    }

    #competitorStudentsTable th,
    #competitorStudentsTable td {
        white-space: nowrap;
    }

    #competitorStudentsTable_wrapper .dataTables_length,
    #competitorStudentsTable_wrapper .dataTables_filter {
        margin-bottom: 12px;
    }

    #competitorStudentsTable_wrapper .dataTables_paginate {
        margin-top: 12px;
    }

    .competitor-filter-chip {
        display: inline-block;
        padding: .35rem .65rem;
        border-radius: .35rem;
        background: #6b51df;
        color: #fff;
        text-decoration: none;
        font-size: .8rem;
    }

    .competitor-filter-chip:hover {
        color: #fff;
        opacity: .9;
    }

    .competitor-action-btn {
        background-color: #6b51df;
        color: #fff;
        border-color: #6b51df;
    }

    .competitor-action-btn:hover {
        background-color: #5940c6;
        border-color: #5940c6;
        color: #fff;
    }
</style>

<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-5">
            <h1 class="page_heading">Competitor Students</h1>
        </div>

        <div class="col-md-7 d-flex justify-content-md-end flex-wrap gap-2">
             <button type="button" id="deleteSelectedCompetitors" class="btn btn-danger">
                Delete Selected
            </button>
            <a href="{{ route('admin.competitor-students.create') }}" class="btn competitor-action-btn">
                + Add Competitor Student
            </a>

            <!-- <a href="{{ route('admin.competitor-students.export', request()->query()) }}" class="btn competitor-action-btn">
                Download Excel
            </a> -->
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $filtersApplied = collect(request()->except(['page', 'limit']))
            ->filter(fn ($value) => $value !== null && $value !== '')
            ->isNotEmpty();
    @endphp

    @if($filtersApplied)
        <div class="mb-3">
            <strong>Active Filters:</strong>
            <div class="d-flex flex-wrap gap-2 mt-2">
                @foreach(request()->except(['page']) as $key => $value)
                    @if(is_scalar($value) && $value !== '')
                        <a href="{{ request()->fullUrlWithQuery([$key => null, 'page' => null]) }}"
                           class="competitor-filter-chip">
                            {{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }} ✕
                        </a>
                    @endif
                @endforeach

                <a href="{{ route('admin.competitor-students.index') }}"
                   class="badge bg-danger text-decoration-none p-2">
                    Clear All ✕
                </a>
            </div>
        </div>
    @endif

    <div class="accordion mb-3" id="competitorFiltersAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#competitorCollapseFilters"
                        aria-expanded="false" aria-controls="competitorCollapseFilters">
                    <b>Filters</b>
                </button>
            </h2>

            <div id="competitorCollapseFilters" class="accordion-collapse collapse"
                 data-bs-parent="#competitorFiltersAccordion">
                <div class="accordion-body">
                    <form method="GET" action="{{ route('admin.competitor-students.index') }}" id="competitorFilterForm">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control"
                                       placeholder="Search name, email, mobile, college..."
                                       value="{{ request('search') }}">
                            </div>

                            <div class="col-md-4">
                                <input type="text" name="student_name" class="form-control"
                                       placeholder="Student Name" value="{{ request('student_name') }}">
                            </div>

                            <div class="col-md-4">
                                <input type="text" name="f_name" class="form-control"
                                       placeholder="Father Name" value="{{ request('f_name') }}">
                            </div>

                           <!--  <div class="col-md-3">
                                <input type="text" name="sno" class="form-control"
                                       placeholder="Serial No." value="{{ request('sno') }}">
                            </div> -->

                            <div class="col-md-3">
                                <input type="text" name="contact" class="form-control"
                                       placeholder="Mobile No." value="{{ request('contact') }}">
                            </div>

                            <div class="col-md-3">
                                <input type="text" name="email_id" class="form-control"
                                       placeholder="Email" value="{{ request('email_id') }}">
                            </div>

                            <div class="col-md-3">
                                <select name="gender" class="form-control">
                                    <option value="">-- Gender --</option>
                                    @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                                        <option value="{{ $value }}" {{ request('gender') === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select name="college_name" class="form-control">
                                    <option value="">-- College --</option>
                                    @foreach($colleges as $college)
                                        <option value="{{ $college->id }}"
                                            {{ (string) request('college_name') === (string) $college->id ? 'selected' : '' }}>
                                            {{ $college->FullName ?? $college->college_display_name ?? $college->college_name ?? $college->id }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                           <!--  <div class="col-md-3">
                                <input type="text" name="session" class="form-control"
                                       placeholder="Session ID" value="{{ request('session') }}">
                            </div> -->

                            <!-- <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">-- Status --</option>
                                    @foreach(['joined', 'dropout', 'certificate_only', 'shift_patiala', 'passout'] as $status)
                                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                            {{ ucwords(str_replace('_', ' ', $status)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> -->

                            

                            <div class="col-md-3">
                                <select name="technology" class="form-control">
                                    <option value="">-- Technology --</option>
                                    @foreach($technologies as $technology)
                                        <option value="{{ $technology->id }}"
                                            {{ (string) request('technology') === (string) $technology->id ? 'selected' : '' }}>
                                            {{ $technology->course_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                           <!--  <div class="col-md-3">
                                <label class="form-label mb-1">Start Date From</label>
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label mb-1">End Date To</label>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label mb-1">Registered Date</label>
                                <input type="date" name="join_date" class="form-control" value="{{ request('join_date') }}">
                            </div> -->

                            @php
                                $flagFilters = [
                                    'is_intern' => 'Is Intern',
                                    'is_online' => 'Study Mode Online',
                                    'is_married' => 'Married',
                                ];
                            @endphp

                            @foreach($flagFilters as $field => $label)
                                <div class="col-md-3">
                                    <select name="{{ $field }}" class="form-control">
                                        <option value="">-- {{ $label }} --</option>
                                        <option value="1" {{ request($field) === '1' ? 'selected' : '' }}>Yes</option>
                                        <option value="0" {{ request($field) === '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                            @endforeach

                             
 

                            <div class="col-md-3">
                                <input type="number" name="limit" min="1" max="5000" class="form-control"
                                       placeholder="Limit" value="{{ request('limit') }}">
                            </div>
                        </div>

                        <div class="mt-3 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn competitor-action-btn">Apply Filters</button>
                            <a href="{{ route('admin.competitor-students.index') }}" class="btn btn-secondary">Reset</a>
                            <!-- <a href="{{ route('admin.competitor-students.export', request()->query()) }}" class="btn btn-primary">Download Excel</a> -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Selected IDs are retained while navigating between DataTables pages. --}}
    <form id="bulkDeleteCompetitorsForm" method="POST"
          action="{{ route('admin.competitor-students.bulk-delete') }}" class="d-none">
        @csrf
    </form>

    <div class="desktop-view">
         

        <div class="table-responsive">
            <table id="competitorStudentsTable" class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th><input type="checkbox" id="checkAllCompetitors"></th>
                        <th class="text-center" width="100px">#</th>
                        <th class="text-center">Student Name</th>
                        <th class="text-center">Father Name</th>
                        <th class="text-center">Mobile</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">College</th>
                        <th class="text-center">Technology</th>
                        <th class="text-center">Session</th>
                        <!-- <th class="text-center">Status</th> -->
                        <th class="text-center">Start Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($competitorStudents as $competitorStudent)
                        <tr>
                            <td>
                                <input type="checkbox" class="competitor-record-checked"
                                       value="{{ $competitorStudent->id }}">
                            </td>

                            <td class="text-center"></td>
                            <td>{{ $competitorStudent->student_name }}</td>
                            <td>{{ $competitorStudent->f_name ?? '-' }}</td>
                            <td>{{ $competitorStudent->contact ?? '-' }}</td>
                            <td style="text-transform:none;">{{ $competitorStudent->email_id ?? '-' }}</td>

                            <td>
                                {{ $competitorStudent->collegeData->FullName
                                    ?? $competitorStudent->collegeData->college_display_name
                                    ?? $competitorStudent->college_name
                                    ?? '—' }}
                            </td>

                            <td>{{ $competitorStudent->technology_names ?: '—' }}</td>

                            <td>{{ $competitorStudent->sessionData->session_name ?? '-' }}</td>

                             

                            <td>
                                {{ $competitorStudent->start_date
                                    ? \Carbon\Carbon::parse($competitorStudent->start_date)->format('d M Y')
                                    : '—' }}
                            </td>

                            <td class="text-center">
                                <div class="mb-2">
                                    <a href="{{ route('admin.competitor-students.edit', $competitorStudent->id) }}"
                                       class="btn btn-sm edit_btn" data-bs-toggle="tooltip"
                                       data-bs-placement="top" title="Edit Competitor Student">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.competitor-students.destroy', $competitorStudent->id) }}"
                                          style="display:inline-block;" class="delete-competitor-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Delete Competitor Student">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    // Keep selections when moving between DataTables pages.
    const selectedCompetitorIds = new Set();
    const savedPageKey = 'competitor_students_datatable_page';
    const savedLengthKey = 'competitor_students_datatable_length';
    const savedPage = parseInt(sessionStorage.getItem(savedPageKey) || '0', 10);
    const savedLength = parseInt(sessionStorage.getItem(savedLengthKey) || '10', 10);
    const allowedLengths = [10, 15, 20, 25, 50, 100];
    const pageLength = allowedLengths.includes(savedLength) ? savedLength : 10;

    $.fn.dataTable.ext.pager.numbers_length = 12;

    const table = $('#competitorStudentsTable').DataTable({
        pageLength: pageLength,
        displayStart: savedPage * pageLength,
        lengthMenu: [10, 15, 20, 25, 50, 100],
        scrollX: true,
        autoWidth: true,
        columnDefs: [
            {
                targets: [0, 1, 10],
                searchable: false,
                orderable: false
            }
        ],
        order: []
    });

    function updateCurrentPageCheckboxes() {
        $(table.rows({ page: 'current' }).nodes())
            .find('.competitor-record-checked')
            .each(function () {
                this.checked = selectedCompetitorIds.has(String(this.value));
            });

        const currentCheckboxes = $(table.rows({ page: 'current' }).nodes())
            .find('.competitor-record-checked:not(:disabled)');
        const checkedCount = currentCheckboxes.filter(':checked').length;

        $('#checkAllCompetitors').prop(
            'checked',
            currentCheckboxes.length > 0 && checkedCount === currentCheckboxes.length
        );
    }

    function updateRowNumbers() {
        const pageInfo = table.page.info();

        table.column(1, { page: 'current' }).nodes().each(function (cell, index) {
            cell.innerHTML = pageInfo.start + index + 1;
        });
    }

    table.on('draw.dt', function () {
        updateRowNumbers();
        updateCurrentPageCheckboxes();
        sessionStorage.setItem(savedPageKey, table.page());
        sessionStorage.setItem(savedLengthKey, table.page.len());
    });

    table.on('length.dt', function (event, settings, length) {
        sessionStorage.setItem(savedLengthKey, length);
    });

    $('#checkAllCompetitors').on('click', function (event) {
        event.stopPropagation();
    });

    $('#checkAllCompetitors').on('change', function () {
        const shouldCheck = this.checked;

        $(table.rows({ page: 'current' }).nodes())
            .find('.competitor-record-checked:not(:disabled)')
            .each(function () {
                const id = String(this.value);
                this.checked = shouldCheck;

                if (shouldCheck) {
                    selectedCompetitorIds.add(id);
                } else {
                    selectedCompetitorIds.delete(id);
                }
            });

        updateCurrentPageCheckboxes();
    });

    $('#competitorStudentsTable').on('change', '.competitor-record-checked', function () {
        const id = String(this.value);

        if (this.checked) {
            selectedCompetitorIds.add(id);
        } else {
            selectedCompetitorIds.delete(id);
        }

        updateCurrentPageCheckboxes();
    });

    // Submit dropdown filters immediately, while text fields remain manual.
    $('#competitorFilterForm select').on('change', function () {
        sessionStorage.removeItem(savedPageKey);
        sessionStorage.removeItem(savedLengthKey);
        selectedCompetitorIds.clear();
        $('#competitorFilterForm').trigger('submit');
    });

    // $('#competitorFilterForm').on('submit', function () {
    //     sessionStorage.removeItem(savedPageKey);
    //     sessionStorage.removeItem(savedLengthKey);
    //     selectedCompetitorIds.clear();
    // });

    $('#competitorFilterForm').on('change', 'input, select', function () {
        sessionStorage.removeItem(savedPageKey);
        sessionStorage.removeItem(savedLengthKey);
        selectedCompetitorIds.clear();
        $('#competitorFilterForm').trigger('submit');
    });

    $('a[href="{{ route('admin.competitor-students.index') }}"]').on('click', function () {
        sessionStorage.removeItem(savedPageKey);
        sessionStorage.removeItem(savedLengthKey);
    });

    // Individual delete confirmation.
    $(document).on('submit', '.delete-competitor-form', function (event) {
        const form = this;

        if (form.dataset.confirmed === '1') {
            return;
        }

        event.preventDefault();

        if (window.Swal) {
            Swal.fire({
                title: 'Delete competitor student?',
                text: 'This record will be moved to the trash.',
                icon: 'warning',
                showCancelButton: true,
                reverseButtons: false,
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.dataset.confirmed = '1';
                    form.submit();
                }
            });
        } else if (window.confirm('Delete this competitor student?')) {
            form.dataset.confirmed = '1';
            form.submit();
        }
    });

    // Bulk delete selected IDs across all DataTables pages.
    $('#deleteSelectedCompetitors').on('click', function () {
        const ids = Array.from(selectedCompetitorIds);

        if (!ids.length) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    text: 'Please select at least 1 record.'
                });
            } else {
                window.alert('Please select at least 1 record.');
            }
            return;
        }

        const submitBulkDelete = function () {
            const form = document.getElementById('bulkDeleteCompetitorsForm');

            form.querySelectorAll('input[name="ids[]"]').forEach(input => input.remove());

            ids.forEach(function (id) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });

            form.submit();
        };

        if (window.Swal) {
            Swal.fire({
                title: 'Delete selected competitor students?',
                text: ids.length + ' record(s) selected, including records selected on other table pages.',
                icon: 'warning',
                showCancelButton: true,
                reverseButtons: false,
                confirmButtonText: 'Yes, delete selected',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) {
                    submitBulkDelete();
                }
            });
        } else if (window.confirm('Delete ' + ids.length + ' selected competitor student(s)?')) {
            submitBulkDelete();
        }
    });

    updateRowNumbers();
    updateCurrentPageCheckboxes();
});
</script>
@endsection
