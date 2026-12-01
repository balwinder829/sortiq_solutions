
<!DOCTYPE html>
<html>
<head>
    <title>Daily Work Report</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SELECT2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>

        .hero-section {
            padding: 40px 0;
            background: #f5f7fb;
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
            background: rgba(255,255,255,0.95);
        }

        .card-header {
            background-color: #343957;
            color: #fff;
            border-radius: 15px 15px 0 0;
            min-height: 55px;
        }

        .primary-btn {
            background-color: #343957;
            color: #fff;
            border: none;
            padding: 10px 25px;
        }

        .primary-btn:hover {
            background-color: #2a2f4a;
            color: #fff;
        }

        .form-control,
        .form-select {
            min-height: 44px;
        }

        /* SELECT2 MATCH STYLE */

        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            height: 44px;
            border-radius: 6px;
            border: 1px solid #ced4da;
        }

        .select2-selection__rendered {
            line-height: 44px !important;
            padding-left: 12px !important;
        }

        .select2-selection__arrow {
            height: 44px !important;
        }

        /* REPORT EDITOR */

        .report-editor {
            min-height: 280px;
            resize: vertical;
            line-height: 1.8;
            padding: 15px;
            font-size: 15px;
        }

        .report-editor:focus {
            border-color: #343957;
            box-shadow: 0 0 0 0.15rem rgba(52,57,87,0.15);
        }

        .report-info {
            font-size: 13px;
            color: #6c757d;
        }

        /* MOBILE */

        @media (max-width: 767.98px) {

            .hero-section {
                padding: 15px 0;
            }

            .hero-section .container {
                padding-left: 10px;
                padding-right: 10px;
            }

            .card {
                border-radius: 10px;
            }

            .card-body {
                padding: 15px;
            }

            .card-header {
                padding: 12px 15px;
            }

            .primary-btn {
                width: 100%;
                padding: 12px 20px;
            }

            .report-editor {
                min-height: 250px;
            }
        }

        @media (max-width: 375px) {

            .hero-section .container {
                padding-left: 7px;
                padding-right: 7px;
            }

            .card-body {
                padding: 12px;
            }
        }

    </style>
</head>

<body>

<section class="hero-section">

<div class="container">

<div class="card shadow">

    <!-- HEADER -->

    <div class="card-header d-flex align-items-center position-relative">

        <!-- LEFT LOGO -->

        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/front_ss-logo.png') }}"
                 style="height:35px;"
                 alt="Logo">
        </div>

        <!-- CENTER TITLE -->

        <div class="position-absolute w-100 text-center">
            <strong>Daily Work Report</strong>
        </div>

        <div class="ms-auto"></div>

    </div>

    <div class="card-body">

        <!-- SUCCESS MESSAGE -->

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <!-- ERROR MESSAGE -->

        @if ($errors->any())

            <div class="alert alert-danger">
                <strong>Please check the following:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif

        @if($employees->isEmpty())

            <div class="alert alert-warning">
                No active employees found.
            </div>

        @else

        <form method="POST"
              action="{{ route('employee.work-report.submit') }}">

            @csrf

            <!-- EMPLOYEE -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Employee Name <span class="text-danger">*</span>
                </label>

                <select class="form-select select2"
                        name="employee_id"
                        required>

                    <option value="">Select Employee</option>

                    @foreach($employees as $employee)

                        <option value="{{ $employee->id }}"
                            {{ old('employee_id') == $employee->id ? 'selected' : '' }}>

                            {{ $employee->emp_name }}
                            ({{ $employee->emp_code }})

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- REPORT DATE -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Report Date <span class="text-danger">*</span>
                </label>

                <input type="date"
                       class="form-control"
                       name="report_date"
                       value="{{ old('report_date', now()->toDateString()) }}"
                       max="{{ now()->toDateString() }}"
                       required>

                <div class="report-info mt-1">
                    You can also submit reports for previous dates.
                </div>

            </div>

            <!-- WORK DETAILS -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Work Details <span class="text-danger">*</span>
                </label>

                <textarea
    name="report_content"
    id="report_content"
    class="form-control"
    rows="8"
>{{ old('report_content') }}</textarea>

<script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
<script>
    CKEDITOR.replace('report_content');
</script>

                <div class="report-info mt-2">
                    Describe all the work completed, ongoing tasks and pending activities for the selected date.
                </div>

            </div>

            <!-- SUBMIT -->

            <div class="text-center mt-4">

                <button type="submit"
                        class="btn primary-btn px-5">

                    Submit Work Report

                </button>

            </div>

        </form>

        @endif

    </div>

</div>

</div>

</section>

<!-- JQUERY -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- SELECT2 JS -->

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

    $(document).ready(function() {

        $('.select2').select2({
            placeholder: "Search Employee",
            allowClear: true,
            width: '100%'
        });

    });
$(document).ready(function () {

    document.addEventListener('DOMContentLoaded', function () {

    if (typeof CKEDITOR !== 'undefined') {

        CKEDITOR.replace('report_content');

    } else {
        console.error('CKEditor library not loaded.');
    }

});

});
</script>

</body>
</html>
