
@extends('layouts.app')

@section('content')

<div class="container">

    <form method="POST" action="{{ route('admin.competitor-students.update', $competitorStudent->id) }}">
        @csrf
        @method('PUT')

        @php
            $selectedTechnologies = old('technology');

            if ($selectedTechnologies === null) {
                $selectedTechnologies = $competitorStudent->technology
                    ? array_map('trim', explode(',', $competitorStudent->technology))
                    : [];
            }

            if (!is_array($selectedTechnologies)) {
                $selectedTechnologies = [];
            }
        @endphp

        <div class="row mb-2 align-items-center">
            <div class="col-md-8">
                <h1 class="page_heading">Edit Competitor Student</h1>
            </div>
        </div>

        <div class="form-row">

            <div class="form-group col-md-6">
                <label>Student Name</label>
                <input type="text" maxlength="55" required class="form-control"
                       name="student_name"
                       value="{{ old('student_name', $competitorStudent->student_name) }}"
                       oninput="capitalizeWords(this)">
                @error('student_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Father Name</label>
                <input type="text" maxlength="55" required class="form-control"
                       name="f_name"
                       value="{{ old('f_name', $competitorStudent->f_name) }}"
                       oninput="handleMrPrefix(this)">
                @error('f_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="" disabled>--Select--</option>
                    <option value="male" {{ old('gender', $competitorStudent->gender) == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $competitorStudent->gender) == 'female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6" id="collegeWrapper">
                <label>College Name</label>
                <select name="college_name" id="college_name" required class="form-control select2">
                    <option value="" disabled>Choose one</option>

                    @foreach($colleges as $college)
                        @php
                            $originalName = trim($college->college_name ?? '');
                            $displayName = trim($college->FullName ?? '');

                            $normalizedOriginal = trim(preg_replace('/\s*\([^)]*\)/', '', $originalName));
                            $normalizedDisplay = trim(preg_replace('/\s*\([^)]*\)/', '', $displayName));
                        @endphp

                        <option value="{{ $college->id }}"
                            {{ old('college_name', $competitorStudent->college_name) == $college->id ? 'selected' : '' }}>
                            {{ $normalizedOriginal === $normalizedDisplay
                                ? ($displayName ?: '--')
                                : ($originalName ?: '--') . ' -- ' . ($displayName ?: '--') }}
                        </option>
                    @endforeach
                </select>
                @error('college_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Email</label>
                <input type="email" required name="email_id" class="form-control"
                       value="{{ old('email_id', $competitorStudent->email_id) }}">
                @error('email_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Contact No</label>
                <input type="text" class="form-control"
                       name="contact"
                       value="{{ old('contact', $competitorStudent->contact) }}"
                       minlength="10"
                       pattern="[0-9]{10}"
                       title="Enter a valid 10-digit mobile number"
                       onpaste="handlePaste(event)"
                       oninput="sanitizeContact(this)">
                @error('contact') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Alternate No</label>
                <input type="text" class="form-control"
                       name="alternative_phone"
                       value="{{ old('alternative_phone', $competitorStudent->alternative_phone) }}"
                       minlength="10"
                       pattern="[0-9]{10}"
                       title="Enter a valid 10-digit mobile number"
                       onpaste="handlePaste(event)"
                       oninput="sanitizeContact(this)">
                @error('alternative_phone') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="" disabled>Choose one</option>

                    @foreach($student_status as $s)
                        <option value="{{ $s->status }}"
                            {{ old('status', $competitorStudent->status) == $s->status ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>

                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Technology</label>
                <select name="technology[]" class="form-control" multiple>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ in_array((string) $course->id, array_map('strval', $selectedTechnologies)) ? 'selected' : '' }}>
                            {{ $course->course_name }}
                        </option>
                    @endforeach
                </select>
                @error('technology') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="row col-md-12 border border-warning p-3">

                <div class="form-group col-md-6">
                    <label>Registered Date</label>
                    <input type="date" name="join_date" class="form-control" id="join_date"
                           value="{{ old('join_date', $competitorStudent->join_date ? \Carbon\Carbon::parse($competitorStudent->join_date)->format('Y-m-d') : '') }}">
                    <small class="text-danger d-none" id="join_error">
                        Sunday is not allowed
                    </small>
                    @error('join_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-6">
                    <label>Duration</label>
                    <select name="duration" class="form-control" id="duration">
                        <option value="" disabled>--Select--</option>

                        @foreach($course_duration as $d)
                            <option value="{{ $d->duration }}"
                                {{ old('duration', $competitorStudent->duration) == $d->duration ? 'selected' : '' }}>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('duration')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control"
                           value="{{ old('start_date', $competitorStudent->start_date ? \Carbon\Carbon::parse($competitorStudent->start_date)->format('Y-m-d') : '') }}"
                           id="start_date">
                    <small class="text-danger d-none" id="start_error">
                        Sunday is not allowed
                    </small>
                    <small id="date_error" class="text-danger d-none">
                        Start date must be on or after the registered date.
                    </small>
                    @error('start_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <input type="hidden"
                       id="session_end_date"
                       value="{{ $activeSession->end_date ?? '' }}">

                <div class="form-group col-md-6">
                    <label>End Date</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           id="end_date"
                           value="{{ old('end_date', $competitorStudent->end_date ? \Carbon\Carbon::parse($competitorStudent->end_date)->format('Y-m-d') : '') }}">
                    <small class="text-danger d-none" id="end_error">
                        Sunday is not allowed
                    </small>
                    @error('end_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

            </div>

            <div class="form-group col-md-6">
                <label>Batch Assign</label>
                <select name="batch_assign" class="form-control">
                    <option value="" disabled>Choose one</option>
                    <option value="" {{ old('batch_assign', $competitorStudent->batch_assign) == '' ? 'selected' : '' }}>
                        Not Decided
                    </option>

                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}"
                            {{ old('batch_assign', $competitorStudent->batch_assign) == $batch->id ? 'selected' : '' }}>
                            {{ $batch->batch_name }}
                        </option>
                    @endforeach
                </select>
                @error('batch_assign') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Study Mode?</label>
                <select name="is_online" class="form-control">
                    <option value="0" {{ old('is_online', $competitorStudent->is_online) == '0' ? 'selected' : '' }}>Offline</option>
                    <option value="1" {{ old('is_online', $competitorStudent->is_online) == '1' ? 'selected' : '' }}>Online</option>
                </select>
            </div>

            <div class="form-group col-md-6">
                <label>Address</label>
                <textarea name="address"
                          class="form-control"
                          rows="3">{{ old('address', $competitorStudent->address) }}</textarea>

                @error('address')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <button type="submit" class="btn"
                style="background-color: #6b51df; color: #fff; margin-left: 8px;">
            Update
        </button>

        <a href="{{ route('admin.competitor-students.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: "Search college name",
        allowClear: true
    });
});

let endDateManuallyChanged = false;

document.addEventListener('DOMContentLoaded', function () {
    calculateEndDateFromSession();
});

document.getElementById('end_date').addEventListener('input', function () {
    // Keep existing manual date entry behavior.
});

document.getElementById('start_date').addEventListener('change', function () {
    validateDates();

    if (!endDateManuallyChanged) {
        calculateEndDateFromSession();
    }
});

document.getElementById('duration').addEventListener('change', function () {
    calculateEndDateFromSession();
});

function validateDates() {
    let joinDate = $('#join_date').val();
    let startDate = $('#start_date').val();

    if (!joinDate || !startDate) return;

    if (new Date(startDate) < new Date(joinDate)) {
        $('#date_error').removeClass('d-none');
        $('#start_date').val('');
        $('#end_date').val('');
    } else {
        $('#date_error').addClass('d-none');
    }
}

function calculateEndDateFromSession() {

    handleFieldsEnableDisable();

    const sessionEnd = document.getElementById('session_end_date').value;
    const startDate = document.getElementById('start_date').value;
    const duration = document.getElementById('duration').value || 0;

    if (!sessionEnd || !startDate) return;

    let endDate = new Date(startDate);
    let start = new Date(startDate);

    endDate.setDate(start.getDate() + Number(duration));

    if (endDate.getDay() === 0) {
        endDate.setDate(endDate.getDate() + 1);
    }

    setEndDate(endDate);
}

function handleFieldsEnableDisable() {

    const duration = document.getElementById('duration').value;
    const startDate = document.getElementById('start_date').value;

    if (duration == "") {
        document.getElementById('start_date').disabled = true;
        document.getElementById('end_date').disabled = true;
        return;
    } else {
        document.getElementById('start_date').disabled = false;
    }

    if (startDate == "") {
        document.getElementById('end_date').disabled = true;
        return;
    }

    if (startDate !== "" && duration !== "") {
        document.getElementById('start_date').disabled = false;
        document.getElementById('end_date').disabled = false;
    }
}

function setEndDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    document.getElementById('end_date').value = `${year}-${month}-${day}`;
}

document.getElementById('end_date').addEventListener('change', function () {
    if (!this.value) return;

    const date = new Date(this.value);

    if (date.getDay() === 0) {
        this.value = '';
        document.getElementById('end_error').classList.remove('d-none');
    } else {
        document.getElementById('end_error').classList.add('d-none');
    }
});

$('#join_date').on('change', validateDates);

function capitalizeWords(input) {
    const start = input.selectionStart;
    const end = input.selectionEnd;

    let value = input.value.toLowerCase();
    input.value = value.replace(/\b\w/g, char => char.toUpperCase());

    input.setSelectionRange(start, end);
}

function handlePaste(e) {
    e.preventDefault();

    let pasted = (e.clipboardData || window.clipboardData).getData('text');
    let digits = pasted.replace(/\D/g, '').slice(0, 10);

    e.target.value = digits;
}

function sanitizeContact(el) {
    let digits = el.value.replace(/\D/g, '').slice(0, 10);
    el.value = digits;
}

function blockSunday(input, errorId) {
    input.addEventListener('change', function () {
        if (!this.value) return;

        const day = new Date(this.value).getDay();

        if (day === 0) {
            this.value = '';
            document.getElementById(errorId).classList.remove('d-none');
        } else {
            document.getElementById(errorId).classList.add('d-none');
        }
    });
}

blockSunday(document.getElementById('start_date'), 'start_error');
blockSunday(document.getElementById('end_date'), 'end_error');

function handleMrPrefix(input) {
    const prefix = 'Mr. ';

    let cursorPos = input.selectionStart;
    let original = input.value;

    let value = original.replace(/^(mr\.?\s*)+/i, '');
    value = value.replace(/\b\w/g, char => char.toUpperCase());

    let finalValue = prefix + value;

    let diff = finalValue.length - original.length;
    cursorPos += diff;

    input.value = finalValue;

    requestAnimationFrame(() => {
        input.setSelectionRange(cursorPos, cursorPos);
    });
}
</script>

@endpush
