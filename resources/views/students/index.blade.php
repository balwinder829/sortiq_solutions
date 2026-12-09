@extends('layouts.app')

@section('title', 'Students')

@section('content')
<style>
     table.dataTable td {
    text-transform: capitalize;
}

/* 🔴 OVERDUE */
table.table-striped.dataTable tbody tr.row-overdue > * {
    background-color: red !important;
    color: white!important;
}

/* 🟡 DUE TODAY */
table.table-striped.dataTable tbody tr.row-due-today > * {
    background-color: yellow !important;
}

/* Hover */
table.table-striped.dataTable tbody tr.row-overdue:hover > * {
    background-color: red !important;
}

table.table-striped.dataTable tbody tr.row-due-today:hover > * {
    background-color: yellow !important;
}
/* Amount slider base */
#amountSlider {
    height: 6px;
    margin-top: 8px;
    margin-bottom: 8px;
    position: relative;
    z-index: 10;
}
 

#amountSlider {
    height: 6px;
}

#amountSlider .noUi-handle {
    width: 14px;
    height: 14px;
    right: -7px;
    top: -5px;
    border-radius: 50%;
}

#amountSlider .noUi-handle::before,
#amountSlider .noUi-handle::after {
    display: none;
}

/* =========================
   MOBILE STYLE TOGGLE
========================= */

.switch {
    position: relative;
    display: inline-block;
    width: 42px;
    height: 22px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background-color: #ccc;
    transition: .3s;
    border-radius: 34px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .3s;
    border-radius: 50%;
}

.switch input:checked + .slider {
    background-color: #198754;
}

.switch input:checked + .slider:before {
    transform: translateX(20px);
}
 </style>

 @php
    $role = (int) auth()->user()->role;
@endphp
 {{-- UNIVERSAL POPUP CONTAINER --}}
 
<div class="container mt-4">
   
    <div class="row mb-4">
        <div class="col-md-2">
            <h1 class="page_heading">Students</h1>
        </div>

    <div class=" col-md-10 d-flex justify-content-end gap-2">
        <a href="{{ route('students.create') }}" class="btn" 
           style="background-color: #6b51df; color: #fff;">+ Add Student</a>

        <a href="{{ route('students.importForm') }}" class="btn btn-primary" style="background-color: #6b51df; color: #fff;">
            Import Students
        </a>
         <a href="{{ route('students.importFeeForm') }}" class="btn btn-primary" style="background-color: #6b51df; color: #fff;">
            Update Fee
        </a>
    </div>
</div>

{{-- Search / Filter Form --}}
@php

$filtersApplied = collect([
request('college_name'),
request('start_date'),
request('end_date'),
request('status'),
request('technology'),
request('part_time_offer'),
request('placement_offer'),
request('pg_offer'),
request('is_intern'),
request('is_online'),
request('fee_filter'),
request('gender'),
request('limit'),
request('amount_min'),
request('amount_max')
])->filter()->isNotEmpty();

@endphp


{{-- ACTIVE FILTER CHIPS --}}
@if($filtersApplied)

<div class="mb-3">

<strong>Active Filters:</strong>

<div class="d-flex flex-wrap gap-2 mt-2">
{{-- College --}}
@if(request('college_name'))
@php
$collegeName = $colleges->firstWhere('id', request('college_name'))->FullName ?? request('college_name');
@endphp

<a href="{{ request()->fullUrlWithQuery(['college_name'=>null]) }}"
class="badge bg-primary text-decoration-none">
College name : {{ $collegeName }} ✕
</a>
@endif


{{-- Technology --}}
@if(request('technology'))
@php
$techName = $courses->firstWhere('id', request('technology'))->course_name ?? request('technology');
@endphp

<a href="{{ request()->fullUrlWithQuery(['technology'=>null]) }}"
class="badge bg-primary text-decoration-none">
Technology : {{ $techName }} ✕
</a>
@endif
@foreach(request()->except(['page','college_name','technology']) as $key => $value)

@if($value !== '' && $value !== null)
@php
$displayValue = $value;

/* Convert 0/1 to Yes/No for specific filters */
if(in_array($key, [
    'part_time_offer',
    'placement_offer',
    'pg_offer',
    'is_intern',
    'is_online'
])){
    $displayValue = $value == 1 ? 'Yes' : 'No';
}
if($key == 'is_online'){
    $displayValue = $value == 1 ? 'Online' : 'Offline';
}
@endphp
<a href="{{ request()->fullUrlWithQuery([$key => null]) }}"
class="badge bg-primary text-decoration-none">
{{ ucfirst(str_replace('_',' ',$key)) }} : {{ $displayValue }} ✕
</a>

@endif

@endforeach

<a href="{{ route('students.index') }}"
class="badge bg-danger text-decoration-none">
Clear All ✕
</a>

</div>

</div>

@endif



{{-- FILTER PANEL --}}
<div class="accordion mb-3" id="filtersAccordion">

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#collapseFilters">

<b>Filters</b>

</button>

</h2>

<div id="collapseFilters"
class="accordion-collapse collapse"
data-bs-parent="#filtersAccordion">

<div class="accordion-body">


<form method="GET" id="filterForm" class="mb-4">

<div class="row g-2">


{{-- College --}}
<div class="col-md-3 col-6">

<select name="college_name"
class="form-control collegeName filterchange select2">

<option value="">--College--</option>

@foreach($colleges as $college)

<option value="{{ $college->id }}"
{{ request('college_name') == $college->id ? 'selected' : '' }}>

{{ $college->FullName }}

</option>

@endforeach

</select>

</div>



{{-- Date Range --}}
<div class="col-md-3">

<div class="input-group">

<input type="date"
name="start_date"
class="form-control filterchange"
value="{{ request('start_date') }}">

<input type="date"
name="end_date"
class="form-control filterchange"
value="{{ request('end_date') }}">

</div>

</div>



{{-- Status --}}
<div class="col-md-2 col-6">

<select name="status"
class="form-control statusData filterchange">

<option value="">--Status--</option>

@foreach($student_status as $s)

<option value="{{ $s->status }}"
{{ request('status') == $s->status ? 'selected' : '' }}>

{{ $s->name }}

</option>

@endforeach

</select>

</div>



{{-- Technology --}}
<div class="col-md-2 col-6">

<select name="technology"
class="form-control technology filterchange">

<option value="">--Technology--</option>

@foreach($courses as $course)

<option value="{{ $course->id }}"
{{ request('technology') == $course->id ? 'selected' : '' }}>

{{ $course->course_name }}

</option>

@endforeach

</select>

</div>



{{-- Part Time --}}
<div class="col-md-2 col-6">

<select name="part_time_offer"
class="form-control filterchange">

<option value="">--Part-Time Offer--</option>

<option value="1"
{{ request('part_time_offer')==='1'?'selected':'' }}>
Yes
</option>

<option value="0"
{{ request('part_time_offer')==='0'?'selected':'' }}>
No
</option>

</select>

</div>



{{-- Placement --}}
<div class="col-md-2 col-6">

<select name="placement_offer"
class="form-control filterchange">

<option value="">--Placement Offer--</option>

<option value="1"
{{ request('placement_offer')==='1'?'selected':'' }}>
Yes
</option>

<option value="0"
{{ request('placement_offer')==='0'?'selected':'' }}>
No
</option>

</select>

</div>



{{-- PG Offer --}}
<div class="col-md-2">

<select name="pg_offer"
class="form-control filterchange">

<option value="">--PG Offer--</option>

<option value="1"
{{ request('pg_offer')==='1'?'selected':'' }}>
Yes
</option>

<option value="0"
{{ request('pg_offer')==='0'?'selected':'' }}>
No
</option>

</select>

</div>



{{-- Intern --}}
<div class="col-md-2">

<select name="is_intern"
class="form-control filterchange">

<option value="">--Is Intern--</option>

<option value="1"
{{ request('is_intern')==='1'?'selected':'' }}>
Yes
</option>

<option value="0"
{{ request('is_intern')==='0'?'selected':'' }}>
No
</option>

</select>

</div>



{{-- Study Mode --}}
<div class="col-md-2">

<select name="is_online"
class="form-control filterchange">

<option value="">--Study Mode--</option>

<option value="0"
{{ request('is_online')==='0'?'selected':'' }}>
Offline
</option>

<option value="1"
{{ request('is_online')==='1'?'selected':'' }}>
Online
</option>

</select>

</div>

{{-- Confirmation Sent --}}
    <div class="col-md-2">
        <select name="confirmation_sent" class="form-control filterchange">
            <option value="">--Confirmation Sent--</option>
            <option value="1" {{ request('confirmation_sent') === '1' ? 'selected' : '' }}>Yes</option>
            <option value="0" {{ request('confirmation_sent') === '0' ? 'selected' : '' }}>No</option>
        </select>
    </div>

    {{-- Referred By --}}
    <!-- <div class="col-md-2">
        <select name="referred_by" class="form-control filterchange">
            <option value="">--Referred By--</option>

            <option value="direct"
                {{ request('referred_by') === 'direct' ? 'selected' : '' }}>
                Direct
            </option>

            @foreach($salesStaff as $staff)
                <option value="{{ $staff->id }}"
                    {{ request('referred_by') == $staff->id ? 'selected' : '' }}>
                    {{ $staff->name }}
                </option>
            @endforeach
        </select>
    </div> -->

   {{-- Referred By Filter --}}
<div class="col-md-3">

    <select name="referred_by"
        id="filter_referred_by"
        class="form-control filterchange">

    <option value="">--Referred By--</option>

    <option value="direct"
            data-type="direct"
            {{ request('referred_by') === 'direct' ? 'selected' : '' }}>
        Direct
    </option>

    <optgroup label="Reference">
        @foreach($references as $reference)
            <option value="{{ $reference->id }}"
                    data-type="reference"
                    {{ request('referred_by') == $reference->id
                       && request('referred_by_type') == 'reference'
                       ? 'selected'
                       : '' }}>
                {{ $reference->name }}
            </option>
        @endforeach
    </optgroup>

    <optgroup label="Sales Staff">
        @foreach($salesStaff as $staff)
            <option value="{{ $staff->id }}"
                    data-type="staff"
                    {{ request('referred_by') == $staff->id
                       && request('referred_by_type') == 'staff'
                       ? 'selected'
                       : '' }}>
                {{ $staff->name }}
            </option>
        @endforeach
    </optgroup>

</select>

<input type="hidden"
       name="referred_by_type"
       id="filter_referred_by_type"
       value="{{ request('referred_by_type') }}">

</div>



{{-- Fee Filter --}}
<div class="col-md-3">

<select name="fee_filter"
class="form-control filterchange">

<option value="">-- Fee Related Filter --</option>

<option value="not_paid"
{{ request('fee_filter')=='not_paid'?'selected':'' }}>
Not Paid
</option>

<option value="completed"
{{ request('fee_filter')=='completed'?'selected':'' }}>
Completed Fees
</option>

<option value="pending"
{{ request('fee_filter')=='pending'?'selected':'' }}>
Pending Fees
</option>

<option value="pending_high"
{{ request('fee_filter')=='pending_high'?'selected':'' }}>
Pending High → Low
</option>

<option value="pending_low"
{{ request('fee_filter')=='pending_low'?'selected':'' }}>
Pending Low → High
</option>

<option value="fees_high"
{{ request('fee_filter')=='fees_high'?'selected':'' }}>
Fees High → Low
</option>

<option value="fees_low"
{{ request('fee_filter')=='fees_low'?'selected':'' }}>
Fees Low → High
</option>

</select>

</div>



{{-- Gender --}}
<div class="col-md-2">

<select name="gender"
class="form-control filterchange">

<option value="">--Gender--</option>

<option value="male"
{{ request('gender')=='male'?'selected':'' }}>
Male
</option>

<option value="female"
{{ request('gender')=='female'?'selected':'' }}>
Female
</option>

</select>

</div>

<div class="col-md-2">
    <input type="date"
        name="next_due_date"
        class="form-control filterchange"
        value="{{ request('next_due_date') }}">
</div>


{{-- Regsiteration Fee --}}
<div class="col-md-2">

<input type="number"
name="registration_fee"
class="form-control filterchangetext"
placeholder="Regsiteration Fee"
value="{{ request('registration_fee') }}">

</div>

{{-- Limit --}}
<div class="col-md-1">

<input type="number"
name="limit"
class="form-control filterchangetext"
placeholder="limit"
value="{{ request('limit') }}">

</div>




{{-- Amount Range --}}
<div class="col-md-4">

<label class="form-label fw-bold">
Amount Range
</label>

<div id="amountSlider" class="mb-2"></div>

<div class="d-flex gap-2">

<input type="text"
name="amount_min"
id="amountMin"
class="form-control filterchange"
value="{{ request('amount_min',0) }}">

<input type="text"
name="amount_max"
id="amountMax"
class="form-control filterchange"
value="{{ request('amount_max',200000) }}">

</div>

</div>



</div>


{{-- BUTTONS --}}
<div class="mt-2">

<a href="{{ route('students.index') }}"
class="btn btn-secondary">

Reset

</a>

<!-- <a href="{{ route('students.export.excel', request()->query()) }}"
class="btn btn-primary">Download Excel</a>

<a href="{{ route('students.export.excel', array_merge(request()->query(), ['without_fee' => true])) }}"
class="btn btn-primary">Without Fee Download Excel</a> -->
<a href="{{ route('students.export.excel', request()->query()) }}"
   id="downloadExcel"
   class="btn btn-primary">
    Download Excel
</a>

<a href="{{ route('students.export.excel', array_merge(request()->query(), ['without_fee' => true])) }}"
   id="downloadExcelWithoutFee"
   class="btn btn-primary">
    Without Fee Download Excel
</a>
<button type="button"
id="copySelected"
class="btn btn-success">

Copy to Session

</button>

</div>

</form>


</div>

</div>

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
<style></style>

<div class="desktop-view">
<div class="table-responsive">
    <table id="studentsTable" class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th><input type="checkbox" id="checkAll"></th>
                <th class="text-center" width="100px">#</th>
                <th class="text-center" width="100px">Serial No.</th>
                <th class="text-center">Name</th>
                <th class="text-center">Father Name</th>
                <th class="text-center">Gender</th>
                <th class="text-center" width="100px">Session</th>
                <th class="text-center" width="180px">College</th>
                <th class="text-center">Contact</th>
                <th class="text-center">Email</th>
                <th class="text-center">Status</th>
                <th class="text-center">Technology</th>
                <th class="text-center">Total Fees(Rs.)</th>
                <th class="text-center">Reg Fees(Rs.)</th>
                <th class="text-center">Paid Fees(Rs. )</th>
                <th class="text-center">Pending Fees(Rs.)</th>
                <th class="text-center" width="100px">Pending Fees Due Date</th>
                <!-- <th class="text-center">Department</th> -->
                <th class="text-center" width="100px">Registered date</th>
                <th class="text-center">Duration</th>
                <th class="text-center" width="100px">Start Date</th>
                <th class="text-center" width="100px">End Date</th>
                <th class="text-center">Referred By</th>
                <th class="text-center">Referral Name</th>
                <th class="text-center">Part-Time Job Offer</th>
                <th class="text-center">Placement Offer</th>
                <th class="text-center">PG Offer</th>
                <th class="text-center">Confirmation Status</th>
                <th class="text-center">Is Intern</th>
                <th class="text-center">Study Mode</th>
                <th class="text-center">Email Count</th>
                <th class="text-center">Receipt Count</th>
                <th class="text-center">Created At</th>
                <th class="text-center">Updated At</th>
                <th width="180px" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            
            @foreach ($students as $student)
           @php
    $rowClass = '';

    if ($student->next_due_date && $student->pending_fees > 0) {
        $pending_amnt = $student->pending_fees;
        $nextDue = \Carbon\Carbon::createFromFormat('Y-m-d', $student->next_due_date)->startOfDay();
        $today   = \Carbon\Carbon::today();

        if ($nextDue->lt($today)) {
            $rowClass = 'row-overdue';
        } elseif ($nextDue->eq($today)) {
            $rowClass = 'row-due-today';
        }
    }
@endphp

<tr class="{{ $rowClass }}">
<td><input type="checkbox" class="record_checked" value="{{ $student->id }}" data-email="{{ $student->email_count_confirmation }}"
       data-receipt="{{ $student->count_receipt_download }}" data-pending_fees="{{ $student->pending_fees }}" data-name="{{ $student->student_name }}"
data-contact="{{ $student->contact }}"></td>
                <td></td>
                <td>{{ $student->sno }}</td>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->f_name }}</td>
                <td>{{ $student->gender }}</td>
                <td>
                    {{ $student->sessionData->session_display_name ?? $student->sessionData->session_name ?? '-' }}
                </td>
                <td>{{ $student->collegeData->FullName ?? '-' }}</td>
                <td>{{ $student->contact }}</td>
                <td>{{ $student->email_id }}</td>
                <td><span class="badge bg-{{ $student->status == 'Active' ? 'success' : 'danger' }}">{{ $student->status }}</span></td>
                 <!-- <td>{{ $student->courseData->course_name ?? '-' }}</td> -->
                 <td style="width:150px;">{{ $student->course_name }}</td>

                <td>{{ $student->total_fees }}</td>
                <td>{{ $student->reg_fees }}</td>
                <td>{{ $student->paid_fees }}</td>
                <td>{{ $student->pending_fees }}</td>
                <td>
                    {{ $student->next_due_date ? \Carbon\Carbon::parse($student->next_due_date)->format('d M Y') : '-' }}
                </td>

                <!-- <td>{{ $student->department }}</td> -->
                <td>{{ \Carbon\Carbon::parse($student->join_date)->format('d M Y') }}</td>
                
                <!-- <td>{{ $student->durationData->name ?? '-' }}</td> -->
                <td>{{ $student->sessionData->session_display_name ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($student->start_date)->format('d M Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($student->end_date)->format('d M Y') }}</td>
                
                  {{-- Referred By --}}
<td class="text-center">
    @php
        $reference = $student->referred_by_type == 'reference'
            ? $references->firstWhere('id', $student->referred_by)
            : null;

        $referenceName = $reference->name ?? '';
    @endphp

    @if(empty($student->referred_by))
        Direct

    @elseif($student->referred_by_type == 'reference')
        {{ $referenceName ?: '-' }}

    @elseif($student->referred_by_type == 'staff')
        Sale Team

    @else
        -
    @endif
</td>

{{-- Referral Name / Details --}}
<td class="text-center">
    @if(empty($student->referred_by))
        Direct

    @elseif($student->referred_by_type == 'reference')
        @if(strcasecmp(trim($referenceName), 'Student Reference') === 0)
            {{ $student->student_ref_details ?? '-' }}
        @else
            {{ $referenceName }}
        @endif

    @elseif($student->referred_by_type == 'staff')
        {{ optional($salesStaff->firstWhere('id', $student->referred_by))->name ?? '-' }}

    @else
        -
    @endif
</td>
                <td class="text-center">
                    <span class="badge bg-{{ $student->part_time_offer ? 'success' : 'secondary' }}">
                        {{ $student->part_time_offer ? 'Yes' : 'No' }}
                    </span>
                </td>

                <td class="text-center">
                    <span class="badge bg-{{ $student->placement_offer ? 'success' : 'secondary' }}">
                        {{ $student->placement_offer ? 'Yes' : 'No' }}
                    </span>
                </td>

                <td class="text-center">
                    <span class="badge bg-{{ $student->pg_offer ? 'success' : 'secondary' }}">
                        {{ $student->pg_offer ? 'Yes' : 'No' }}
                    </span>
                </td>
                <td class="text-center">
                    @if($student->confirmation_sent == 1)
                        <span class="badge bg-success">Sent</span>
                    @else
                        <span class="badge bg-danger">Not Sent</span>
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge bg-{{ $student->is_intern ? 'success' : 'secondary' }}">
                        {{ $student->is_intern ? 'Yes' : 'No' }}
                    </span>
                </td>
                <td class="text-center">
                    <span class="badge bg-{{ $student->is_online ? 'success' : 'secondary' }}">
                        {{ $student->is_online ? 'Online' : 'Offline' }}
                    </span>
                </td>

                <td>{{ $student->email_count_confirmation ?? 0 }}</td>
                <td>{{ $student->count_receipt_download ?? 0 }}</td>
                <td data-order="{{ $student->created_at ?   \Carbon\Carbon::parse($student->created_at)->format('Y-m-d H:i:s') : '' }}">
                    {{ $student->created_at ? \Carbon\Carbon::parse($student->created_at)->format('d M Y') : '-' }}
                </td>
                <td data-order="{{ $student->updated_at ? \Carbon\Carbon::parse($student->updated_at)->format('Y-m-d H:i:s') : '' }}">
                    {{ $student->updated_at ? \Carbon\Carbon::parse($student->updated_at)->format('d M Y') : '-' }}
                </td>
        <td class="text-center">
    <div class="mb-2">
        <a href="{{ route('students.idcard', $student) }}"
           class="btn btn-sm"
           data-bs-toggle="tooltip"
           title="Download ID Card">
           <i class="fas fa-id-card"></i>
        </a>
        @include('whatsapp.whatsapp_btn_individual', ["mobile" => $student->contact])
        {{-- Issue --}}

        <!-- <form action="{{ route('students.confirmStudent', $student->id) }}" method="POST" style="display:inline-block;"  class="confirm-single-form" >
            @csrf
            <input type="hidden" name="is_internship" class="isInternshipHiddenSingle">
            <button type="submit" class="btn btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Issue Certificate"
                data-swal-confirm="Send certificate to {{ $student->email_id }}?">
                <i class="fa-solid fa-file-lines"></i>
            </button>
        </form>
 -->


        {{-- Edit --}}
        <a href="{{ route('students.edit',$student->id) }}" class="btn btn-sm edit_btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Student">
            <i class="fa fa-edit"></i>
        </a>

        {{-- Delete --}}
        <form action="{{ route('students.destroy',$student->id) }}" method="POST" style="display:inline-block;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Student"  data-swal-confirm="Delete this student?">
                <i class="fa fa-trash"></i>
            </button>
        </form>


                               {{-- Certificate Sent Toggle --}}
                        <!-- <div class="d-flex align-items-center"> -->

                            <label class="switch mb-0">

                                <input
                                    type="checkbox"
                                    class="certificateToggle"
                                    data-id="{{ $student->id }}"
                                    {{ $student->confirmation_sent ? 'checked' : '' }}
                                >

                                <span class="slider round"></span>

                            </label>

                        <!-- </div> -->
    </div>

    <span class="badge bg-light text-dark">Email count: {{ $student->email_count_confirmation }}</span>
</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
<div class="mobile-view">
<div class="accordion table-accordian" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Vikas Mehra</button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="table-card-view">
			<div class="table-card-wd">
				<div class="table-card">
					<div class="tble-hd">
						<div class="tbl-status">Joined</div>
						<h2><input type="checkbox" id="1c1heckAll1" /> <span>Serial No: 123432</span></h2>
					</div>
					<div class="tble-rep">
						<h3>Personal detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Name:</span> <span>Vikas Mehra</span></li>
							<li><span class="sp-dtl">Father Name:</span> <span>Vikram</span></li>
							<li><span class="sp-dtl">Gender:</span> <span>Male</span></li>
							<li><span class="sp-dtl">Contact:</span> <span>9127150108</span></li>
							<li><span class="sp-dtl">Email:</span> <span>vikas.mehra@yopmail.com</span></li>
							<li><span class="sp-dtl">College:</span> <span>Royal Professional College</span></li>
						</ul>
					</div>
					<div class="tble-rep">
						<h3>Course detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Session:</span> <span>8 Week Session</span></li>
							<li><span class="sp-dtl">Technology:</span> <span>Python/AI</span></li>
							<li><span class="sp-dtl">Total Fees:</span> <span>10000.00</span></li>
							<li><span class="sp-dtl">Reg Fees:</span> <span>1000.00</span></li>
							<li><span class="sp-dtl">Pending Fees:</span> <span>9000.00</span></li>
							<li><span class="sp-dtl">Next Due Date:</span> <span></span></li>
							<li><span class="sp-dtl">Date of Joining:</span> <span>13 Dec 2025</span></li>
							<li><span class="sp-dtl">Duration:</span> <span></span></li>
							<li><span class="sp-dtl">Start Date:</span> <span>19 Dec 2025</span></li>
							<li><span class="sp-dtl">End Date:</span> <span>19 Dec 2025</span></li>
						</ul>
					</div>
					<div class="tble-action">
						<div class="tble-row">
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm view-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Issue Certificate" >
										<i class="fa-solid fa-file-lines"></i>
									</button>
								</form>
							</div>
							<div class="tb-cl-4">
								<a href="#" class="btn btn-sm edit-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Student" >
									<i class="fa fa-edit"></i>
								</a>
							</div>
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm delete-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Student" >
										<i class="fa fa-trash"></i>
									</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="table-card-wd">
				<div class="table-card">
					<div class="tble-hd">
						<div class="tbl-status">Joined</div>
						<h2><input type="checkbox" id="ch1eckAll2" /> <span>Serial No: 123432</span></h2>
					</div>
					<div class="tble-rep">
						<h3>Personal detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Name:</span> <span>Vikas Mehra</span></li>
							<li><span class="sp-dtl">Father Name:</span> <span>Vikram</span></li>
							<li><span class="sp-dtl">Gender:</span> <span>Male</span></li>
							<li><span class="sp-dtl">Contact:</span> <span>9127150108</span></li>
							<li><span class="sp-dtl">Email:</span> <span>vikas.mehra@yopmail.com</span></li>
							<li><span class="sp-dtl">College:</span> <span>Royal Professional College</span></li>
						</ul>
					</div>
					<div class="tble-rep">
						<h3>Course detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Session:</span> <span>8 Week Session</span></li>
							<li><span class="sp-dtl">Technology:</span> <span>Python/AI</span></li>
							<li><span class="sp-dtl">Total Fees:</span> <span>10000.00</span></li>
							<li><span class="sp-dtl">Reg Fees:</span> <span>1000.00</span></li>
							<li><span class="sp-dtl">Pending Fees:</span> <span>9000.00</span></li>
							<li><span class="sp-dtl">Next Due Date:</span> <span></span></li>
							<li><span class="sp-dtl">Date of Joining:</span> <span>13 Dec 2025</span></li>
							<li><span class="sp-dtl">Duration:</span> <span></span></li>
							<li><span class="sp-dtl">Start Date:</span> <span>19 Dec 2025</span></li>
							<li><span class="sp-dtl">End Date:</span> <span>19 Dec 2025</span></li>
						</ul>
					</div>
					<div class="tble-action">
						<div class="tble-row">
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm view-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Issue Certificate" >
										<i class="fa-solid fa-file-lines"></i>
									</button>
								</form>
							</div>
							<div class="tb-cl-4">
								<a href="#" class="btn btn-sm edit-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Student" >
									<i class="fa fa-edit"></i>
								</a>
							</div>
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm delete-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Student" >
										<i class="fa fa-trash"></i>
									</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Accordion Item #2</button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="table-card-view">
			<div class="table-card-wd">
				<div class="table-card">
					<div class="tble-hd">
						<div class="tbl-status">Joined</div>
						<h2><input type="checkbox" id="che1ckAll2" /> <span>Serial No: 123432</span></h2>
					</div>
					<div class="tble-rep">
						<h3>Personal detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Name:</span> <span>Vikas Mehra</span></li>
							<li><span class="sp-dtl">Father Name:</span> <span>Vikram</span></li>
							<li><span class="sp-dtl">Gender:</span> <span>Male</span></li>
							<li><span class="sp-dtl">Contact:</span> <span>9127150108</span></li>
							<li><span class="sp-dtl">Email:</span> <span>vikas.mehra@yopmail.com</span></li>
							<li><span class="sp-dtl">College:</span> <span>Royal Professional College</span></li>
						</ul>
					</div>
					<div class="tble-rep">
						<h3>Course detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Session:</span> <span>8 Week Session</span></li>
							<li><span class="sp-dtl">Technology:</span> <span>Python/AI</span></li>
							<li><span class="sp-dtl">Total Fees:</span> <span>10000.00</span></li>
							<li><span class="sp-dtl">Reg Fees:</span> <span>1000.00</span></li>
							<li><span class="sp-dtl">Pending Fees:</span> <span>9000.00</span></li>
							<li><span class="sp-dtl">Next Due Date:</span> <span></span></li>
							<li><span class="sp-dtl">Date of Joining:</span> <span>13 Dec 2025</span></li>
							<li><span class="sp-dtl">Duration:</span> <span></span></li>
							<li><span class="sp-dtl">Start Date:</span> <span>19 Dec 2025</span></li>
							<li><span class="sp-dtl">End Date:</span> <span>19 Dec 2025</span></li>
						</ul>
					</div>
					<div class="tble-action">
						<div class="tble-row">
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm view-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Issue Certificate" >
										<i class="fa-solid fa-file-lines"></i>
									</button>
								</form>
							</div>
							<div class="tb-cl-4">
								<a href="#" class="btn btn-sm edit-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Student" >
									<i class="fa fa-edit"></i>
								</a>
							</div>
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm delete-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Student" >
										<i class="fa fa-trash"></i>
									</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="table-card-wd">
				<div class="table-card">
					<div class="tble-hd">
						<div class="tbl-status">Joined</div>
						<h2><input type="checkbox" id="che1ckAll1" /> <span>Serial No: 123432</span></h2>
					</div>
					<div class="tble-rep">
						<h3>Personal detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Name:</span> <span>Vikas Mehra</span></li>
							<li><span class="sp-dtl">Father Name:</span> <span>Vikram</span></li>
							<li><span class="sp-dtl">Gender:</span> <span>Male</span></li>
							<li><span class="sp-dtl">Contact:</span> <span>9127150108</span></li>
							<li><span class="sp-dtl">Email:</span> <span>vikas.mehra@yopmail.com</span></li>
							<li><span class="sp-dtl">College:</span> <span>Royal Professional College</span></li>
						</ul>
					</div>
					<div class="tble-rep">
						<h3>Course detail:</h3>
						<ul class="tbl-list">
							<li><span class="sp-dtl">Session:</span> <span>8 Week Session</span></li>
							<li><span class="sp-dtl">Technology:</span> <span>Python/AI</span></li>
							<li><span class="sp-dtl">Total Fees:</span> <span>10000.00</span></li>
							<li><span class="sp-dtl">Reg Fees:</span> <span>1000.00</span></li>
							<li><span class="sp-dtl">Pending Fees:</span> <span>9000.00</span></li>
							<li><span class="sp-dtl">Next Due Date:</span> <span></span></li>
							<li><span class="sp-dtl">Date of Joining:</span> <span>13 Dec 2025</span></li>
							<li><span class="sp-dtl">Duration:</span> <span></span></li>
							<li><span class="sp-dtl">Start Date:</span> <span>19 Dec 2025</span></li>
							<li><span class="sp-dtl">End Date:</span> <span>19 Dec 2025</span></li>
						</ul>
					</div>
					<div class="tble-action">
						<div class="tble-row">
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm view-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Issue Certificate" >
										<i class="fa-solid fa-file-lines"></i>
									</button>
								</form>
							</div>
							<div class="tb-cl-4">
								<a href="#" class="btn btn-sm edit-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Student" >
									<i class="fa fa-edit"></i>
								</a>
							</div>
							<div class="tb-cl-4">
								<form>
									<button type="submit" class="btn btn-sm delete-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Student" >
										<i class="fa fa-trash"></i>
									</button>
								</form>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
      </div>
    </div>
  </div>
</div>   
</div>
{{-- Buttons for selected students --}}
<div class="form-check mb-2">
    <input type="checkbox" class="form-check-input" id="isInternship" name="is_internship">
    <label class="form-check-label" for="isInternship">
        Check it for Internship Confirm
    </label>
</div>
<div class="form-check mb-2">
    <input type="checkbox" class="form-check-input" id="islogoShow" name="is_logo_show">
    <label class="form-check-label" for="islogoShow">
        Show Letters Footer Logo 
    </label>
</div>

<div class="mt-3 tble-bts">

    <!-- <button id="issueSelected" class="btn btn-primary">Confirm Student</button> -->
    <button id="downloadissueSelected" class="btn btn-primary">Download Confirm Letter</button>
    <button id="downloadissueSelectedMonthWise" class="btn btn-primary">Download Confirm Letter (Month Name)</button>
    <button id="downloadReceipts" class="btn btn-warning">Download Receipts</button>
    <button id="moveSelected" class="btn btn-warning">Shift To Certificates</button>
    <button id="deleteSelected" class="btn btn-danger">Delete Selected</button>
    <!-- <button id="copySelected" class="btn btn-success">Copy to Session</button> -->
    <button id="makeInterns" class="btn btn-success">Update as Intern</button>
    <button id="movedropout" class="btn btn-success">Move to Dropout</button>
    <button id="moveToPlacement" class="btn btn-success">Move to Placement</button>
    <button id="markCertificateSent" class="btn btn-success">Mark Confirmaton Sent</button>
    <button id="markCertificateNotSent" class="btn btn-secondary">Mark Confirmaton Not Sent</button>
    <button id="editBulkStudents" class="btn btn-secondary">Edit Students</button>
    <button id="blockSelected" class="btn btn-danger">Block Numbers</button>
    
    <button id="moveToInternStudents" class="btn btn-success">Move to Intern Students</button>
    <button type="button" id="copyToInternStudents" class="btn btn-info">Copy to Intern Students</button>
    <button id="moveToCompetitorStudents" class="btn btn-success">Move to Competitor Students</button>
    <button type="button" id="copyToCompetitorStudents" class="btn btn-info">Copy to Competitor Students</button>
        <button type="button"
            id="copyOldStudentsBtn"
            class="btn btn-success">
        <i class="fas fa-copy"></i> Copy to Old Students
    </button>
    <button id="markSelectedAsCR" class="btn btn-info">
        Mark as CR
    </button>
    <button id="clearStudentDues" class="btn btn-warning">Clear Pending Fee</button>
    <button type="button"
        id="sendWhatsAppNotification"
        class="btn btn-success">
        <i class="fab fa-whatsapp"></i> Send WhatsApp
    </button>

</div>

</div>

{{-- Copy selected students to CR Module --}}
<form id="markStudentsAsCRForm"
      method="POST"
      action="{{ route('admin.cr-students.mark-from-students') }}"
      style="display:none;">

    @csrf

    <input type="hidden"
           name="student_ids"
           id="markStudentsAsCRIds">
</form>
{{-- Move selected students to Intern Students --}}
<form id="bulkMoveToInternForm"
      method="POST"
      action="{{ route('students.moveToIntern') }}"
      style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="bulkMoveToInternIds">
    <input type="hidden" name="mode" id="bulkMoveToInternMode" value="move">
</form>

{{-- Move selected students to Competitor Students --}}
<form id="bulkMoveToCompetitorForm"
      method="POST"
      action="{{ route('students.moveToCompetitor') }}"
      style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="bulkMoveToCompetitorIds">
    <input type="hidden" name="mode" id="bulkMoveToCompetitorMode" value="move">
</form>

<form id="clearDuesForm"
      method="POST"
      action="{{ route('students.clearDues') }}"
      style="display: none;">
    @csrf
    <input type="hidden" name="ids" id="clearDuesIds">
</form>

{{-- Block selected student numbers --}}
<form id="bulkBlockForm"
      method="POST"
      action="{{ route('students.bulkBlockNumbers') }}"
      style="display:none;">

    @csrf

    <input type="hidden"
           name="ids"
           id="bulkBlockIds">

</form>

{{-- Hidden form for bulk issuing (submits like single-row form) --}}
<input type="hidden" id="isInternshipHidden">
<form id="bulkIssueForm" method="POST" action="{{ route('students.confirmMultiple') }}" style="display:none;">
    @csrf
        <input type="hidden" name="is_internship">
    <input type="hidden" name="ids" id="bulkIds">
</form>

<form id="bulkDeleteForm" method="POST" action="{{ route('students.bulk.delete') }}">
    @csrf
    <input type="hidden" name="ids" id="deleteIds" value="">

</form>

<form id="bulkDownloadForm" method="POST" action="{{ route('students.downloadconfirmMultiple') }}" style="display:none;">
    @csrf
    <input type="hidden" name="is_internship">
    <input type="hidden" name="is_monthly">
    <input type="hidden" name="is_logo_show">
    <input type="hidden" name="college_name" value="{{ request('college_name') }}">
    <input type="hidden" name="ids" id="bulkDownloadIds">
</form>

<form id="bulkDownloadFormMonthwise" method="POST" action="{{ route('students.downloadconfirmMultiple') }}" style="display:none;">
    @csrf
    <input type="hidden" name="is_internship">
    <input type="hidden" name="is_logo_show">
    <input type="hidden" name="college_name" value="{{ request('college_name') }}">
    <input type="hidden" name="ids" id="bulkDownloadIds">
</form>

<form id="bulkReceiptForm" method="POST" action="{{ route('students.downloadMultipleReceipts') }}" style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="bulkReceiptIds">
</form>
{{-- Move students to Certificates--}}
<form id="bulkMoveStudent" method="POST" action="{{ route('students.moveMultiple') }}" style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="bulkmove">
</form>

{{-- Move students to Interns--}}
<form id="bulkMakeInternForm" method="POST" action="{{ route('students.make_interns') }}" style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="bulkmakeInterns">
</form>

{{-- Move students to Interns--}}
<form id="bulkMoveDropoutForm" method="POST" action="{{ route('students.move_to_dropout') }}" style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="bulkmoveDropout">
</form>

{{-- Certificates Status chnage send or not sent--}}
<form id="bulkCertificateStatusForm"
      method="POST"
      action="{{ route('students.bulkConfirmationStatus') }}"
      style="display:none;">

    @csrf

    <input type="hidden" name="ids" id="bulkCertificateIds">

    <input type="hidden" name="status" id="bulkCertificateStatus">

</form>

{{-- Move students to Placements--}}
<form id="bulkPlacementForm" method="POST" action="{{ route('students.moveToPlacement') }}" style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="bulkPlacementIds">
</form>
<!-- Copy Students Modal -->
<div class="modal fade" id="copyStudentsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="copyStudentsForm" method="POST" action="{{ route('students.copy') }}">
        @csrf

        <input type="hidden" name="student_ids" id="copyStudentIds">

        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Copy Students to Session</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">
                    Session <span class="text-danger">*</span>
                </label>
                <select name="session" class="form-control" required>
                    <option value="">-- Select Session --</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}">
                            {{ $session->session_name }}
                        </option>
                    @endforeach
                </select>
            </div>
          </div>

          <div class="modal-footer">
            <button type="submit" class="btn btn-success">
                Copy
            </button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                Cancel
            </button>
          </div>
        </div>
    </form>
  </div>
</div>

<!--- Edit Bulk Students start------->

 
<!--- Edit Bulk Students start------->

<div class="modal fade" id="bulkEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <form method="POST" action="{{ route('students.bulkUpdate') }}">
            @csrf

            <input type="hidden" name="ids" id="bulkEditIds">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Bulk Edit Students
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    {{-- College --}}
                    <div class="mb-3">
                        <label>College</label>

                        <select name="college_id"
                                class="form-control"
                                id="bulkCollege">

                            <option value="">Keep Existing</option>

                            @foreach($colleges as $college)
                                <option value="{{ $college->id }}">
                                    {{ $college->FullName }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Technology --}}
                    <div class="mb-3">
                        <label>Technology</label>

                        <select name="technology" class="form-control">

                            <option value="">Keep Existing</option>

                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">
                                    {{ $course->course_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Start Date --}}
                    <div class="mb-3">
                        <label>Start Date</label>

                        <input type="date"
                               name="start_date"
                               class="form-control">
                    </div>

                    {{-- End Date --}}
                    <div class="mb-3">
                        <label>End Date</label>

                        <input type="date"
                               name="end_date"
                               class="form-control">
                    </div>

                    {{-- Placement Offer --}}
                        <div class="mb-3">
                            <label>Placement Offer</label>

                            <select name="placement_offer" class="form-control">
                                <option value="">Keep Existing</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                        {{-- PG Offer --}}
                        <div class="mb-3">
                            <label>PG Offer</label>

                            <select name="pg_offer" class="form-control">
                                <option value="">Keep Existing</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>


                        <input type="hidden" name="bulk_source" value="student">

                        {{-- Confirmation Status --}}
                        <div class="mb-3">
                            <label>Confirmation Status</label>

                            <select name="document_status" class="form-control">
                                <option value="">Keep Existing</option>
                                <option value="1">Done</option>
                                <option value="0">Not Done</option>
                            </select>
                        </div>

                    {{-- Referred By --}}
                    <div class="mb-3">
                        <label>Referred By</label>

                        <select name="referred_by"
                                id="bulkReferredBy"
                                class="form-control">

                            <option value="__keep__" selected>
                                Keep Existing
                            </option>

                            <option value="__direct__">
                                Direct
                            </option>

                            <optgroup label="Reference">

                                @foreach($references as $reference)
                                    <option value="{{ $reference->id }}"
                                            data-type="reference">
                                        {{ $reference->name }}
                                    </option>
                                @endforeach

                            </optgroup>

                            <optgroup label="Sales Staff">

                                @foreach($salesStaff as $staff)
                                    <option value="{{ $staff->id }}"
                                            data-type="staff">
                                        {{ $staff->name }}
                                    </option>
                                @endforeach

                            </optgroup>

                        </select>

                        <input type="hidden"
                               name="referred_by_type"
                               id="bulkReferredByType"
                               value="">
                    </div>

                </div>

                <div class="modal-footer">

                    

                    <button type="submit" class="btn btn-primary">
                        Update Selected Students
                    </button>

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                </div>

            </div>
        </form>

    </div>
</div>

<!--- Edit Bulk Students end------->

<!--- Edit Bulk Students end------->

{{-- Copy Selected Students to Old Students --}}
<div class="modal fade" id="copyToOldStudentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="copyOldStudentsForm"
              method="POST"
              action="{{ route('students.moveToOldStudents') }}">

            @csrf

            {{-- Selected student IDs will be added here by JavaScript --}}
            <div id="copyOldStudentIdsContainer"></div>

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Copy Students to Old Students</h5>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">
                            Destination Session <span class="text-danger">*</span>
                        </label>

                        <select name="destination_session"
                                class="form-control"
                                required>

                            <option value="">-- Select Session --</option>

                            @foreach($sessions as $session)
                                <option value="{{ $session->id }}">
                                    {{ $session->session_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="alert alert-info mb-0">
                        Selected students will be copied to the Old Students module.
                        Original student records will remain unchanged.
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit" class="btn btn-success">
                        Copy to Old Students
                    </button>

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                </div>

            </div>
        </form>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nouislider@15.7.1/dist/nouislider.min.css">


@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/nouislider@15.7.1/dist/nouislider.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const slider = document.getElementById('amountSlider');
    const feeFilter = document.querySelector('select[name="fee_filter"]');

    const minInput = document.getElementById('amountMin');
    const maxInput = document.getElementById('amountMax');

    const MIN = 0;
    const MAX = 200000;

    const startMin = Number(minInput.value || MIN);
    const startMax = Number(maxInput.value || MAX);

    /* ----------------------------
       CREATE SLIDER (NO SNAP)
    -----------------------------*/
    noUiSlider.create(slider, {
        start: [startMin, startMax],
        connect: true,
        step: 1,
        behaviour: 'tap',
        range: {
            min: MIN,
            max: MAX
        },
        format: {
            to: v => Math.round(v),
            from: v => Number(v)
        }
    });

    /* ----------------------------
       SLIDER → INPUT SYNC
    -----------------------------*/
    slider.noUiSlider.on('update', function (values) {
        minInput.value = values[0];
        maxInput.value = values[1];
    });

    /* ----------------------------
       INPUT SANITIZER
    -----------------------------*/
    function sanitize(value) {
        value = parseInt(String(value).replace(/\D/g, ''), 10);
        if (isNaN(value)) value = MIN;
        return Math.min(Math.max(value, MIN), MAX);
    }

    /* ----------------------------
       INPUT → SLIDER SYNC
    -----------------------------*/
    function syncInputsToSlider() {
        let min = sanitize(minInput.value);
        let max = sanitize(maxInput.value);

        if (min > max) min = max;

        minInput.value = min;
        maxInput.value = max;

        slider.noUiSlider.set([min, max]);
    }

    /* ----------------------------
       INPUT EVENTS
    -----------------------------*/
    [minInput, maxInput].forEach(input => {

        // allow only digits while typing
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '');
        });

        // ENTER → update slider
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                syncInputsToSlider();
            }
        });

        // blur → update slider
        input.addEventListener('blur', syncInputsToSlider);
    });

    /* ----------------------------
       ENABLE SLIDER ONLY FOR
       SPECIFIC FEE FILTERS
    -----------------------------*/
    const amountEnabledFilters = [
        'pending_high',
        'pending_low',
        'fees_high',
        'fees_low'
    ];
    
    function toggleSlider() {
    const value = feeFilter.value;
    const enabled = amountEnabledFilters.includes(value);

    if (enabled) {
        // enable slider
        slider.noUiSlider.enable();
        slider.style.opacity = 1;
        slider.style.pointerEvents = 'auto';

        // enable inputs
        minInput.disabled = false;
        maxInput.disabled = false;
    } else {
        // disable slider
        slider.noUiSlider.disable();
        slider.style.opacity = 0.4;
        slider.style.pointerEvents = 'none';

        // disable inputs
        minInput.disabled = true;
        maxInput.disabled = true;

        // reset values
        slider.noUiSlider.set([MIN, MAX]);
        minInput.value = MIN;
        maxInput.value = MAX;
    }
}

     

    feeFilter.addEventListener('change', toggleSlider);
    toggleSlider(); // run on page load

});
</script>
 

<script>
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
})
</script>

<script>
$(document).ready(function () {

    $('#bulkEditModal').on('shown.bs.modal', function () {

        if (!$('#bulkCollege').hasClass("select2-hidden-accessible")) {

            $('#bulkCollege').select2({
                dropdownParent: $('#bulkEditModal'),
                width: '100%',
                placeholder: 'Keep Existing',
                allowClear: true
            });

        }

    });
    // =========================
    // Store selected IDs globally
    // =========================
    let selectedStudents = [];

    $('.confirm-single-form').on('submit', function () {
        let isInternship = $('#isInternship').is(':checked') ? 1 : 0;
        $(this).find('.isInternshipHiddenSingle').val(isInternship);
    });
var savedPage = sessionStorage.getItem('students_confirmation_page');

var pageLength = 10;
$.fn.dataTable.ext.pager.numbers_length = 12;
// Reset page index on search submit
$('form[action*="students"]').on('submit', function () {
    sessionStorage.removeItem('students_confirmation_page');
});
$('a[href="{{ route('students.index') }}"]').on('click', function () {
    sessionStorage.removeItem('students_confirmation_page');
});

    
    var table = $('#studentsTable').DataTable({
        "pageLength": pageLength,
        "displayStart": savedPage ? (savedPage * pageLength) : 0,
        'pagingType': "full_numbers", 
        "lengthMenu": [10,15,20, 25, 50, 100],
        "scrollX": true,
        columnDefs: [
            {
                targets: 1, // first column
                searchable: false,
                orderable: false
            }
        ]
 

    });

    


     // ✅ Save page whenever page changes
    table.on('page.dt', function () {
        sessionStorage.setItem(
            'students_confirmation_page',
            table.page()
        );
    });
 
// 27 july start

    function syncCheckAll() {
        var currentPageCheckboxes = $(table.rows({ page: 'current' }).nodes())
            .find('.record_checked:not(:disabled)');
        var checkedCount = currentPageCheckboxes.filter(':checked').length;

        $('#checkAll').prop(
            'checked',
            currentPageCheckboxes.length > 0 && checkedCount === currentPageCheckboxes.length
        );

        console.log('selectedStudents', selectedStudents);
        console.log('getSelectedIds()', getSelectedIds());
    }

    table.on('draw.dt', function () {
        var PageInfo = table.page.info();

        table.column(1, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = PageInfo.start + i + 1;
        });

        syncCheckAll();
    }).draw();

    $('#checkAll').on('click', function (e) {
        e.stopPropagation();
    });

    $('#checkAll').on('change', function () {
        const checked = this.checked;

        $(table.rows({ page: 'current' }).nodes()).find('.record_checked').each(function () {
            if (this.disabled) {
                this.checked = false; // FORCE UNCHECK
            } else {
                this.checked = checked;
            }
        });

        syncCheckAll();


    });

    $('#studentsTable').on('change', '.record_checked', syncCheckAll);
 
 
    // function getSelectedIds() {

    //     $('.record_checked:checked').each(function() {

    //         let id = $(this).val();

    //         if (!selectedStudents.includes(id)) {
    //             selectedStudents.push(id);
    //         }

    //     });

    //     return selectedStudents;
    // }

    function getSelectedIds() {

    // Remove IDs of unchecked students from the current DataTable
    table.$('.record_checked:not(:checked)').each(function () {

        let id = String($(this).val());

        selectedStudents = selectedStudents.filter(
            selectedId => String(selectedId) !== id
        );

    });

    // Add currently checked students across DataTable pages
    table.$('.record_checked:checked').each(function () {

        let id = String($(this).val());

        if (!selectedStudents.includes(id)) {
            selectedStudents.push(id);
        }

    });

    return selectedStudents;
}
    // ========================================
// UPDATE STUDENT EXCEL EXPORT LINKS
// ========================================
function updateStudentExportLinks() {

    const selectedIds = getSelectedIds();

    const normalUrl = new URL(
        $('#downloadExcel').attr('href'),
        window.location.origin
    );

    const withoutFeeUrl = new URL(
        $('#downloadExcelWithoutFee').attr('href'),
        window.location.origin
    );

    // Remove old selected IDs before updating
    normalUrl.searchParams.delete('selected_ids[]');
    withoutFeeUrl.searchParams.delete('selected_ids[]');

    // Add selected IDs only when students are selected
    if (selectedIds.length > 0) {

        selectedIds.forEach(function (id) {
            normalUrl.searchParams.append('selected_ids[]', id);
            withoutFeeUrl.searchParams.append('selected_ids[]', id);
        });

    }

    $('#downloadExcel').attr('href', normalUrl.toString());

    $('#downloadExcelWithoutFee').attr('href', withoutFeeUrl.toString());
}

// Initial update
updateStudentExportLinks();

// Update whenever a student checkbox changes
$('#studentsTable').on('change', '.record_checked', function () {
    updateStudentExportLinks();
});

// Update after DataTable redraw/pagination/search
table.on('draw.dt', function () {
    updateStudentExportLinks();
});
    
 /* =====================================================
   BULK WHATSAPP - STUDENTS MODULE
   Same popup and sending flow as Enquiries
===================================================== */

// Format Indian mobile number
function formatStudentWhatsAppMobile(mobile) {

    mobile = String(mobile || '').replace(/\D/g, '');

    if (mobile.length === 10) {
        mobile = '91' + mobile;
    } else if (mobile.length === 11 && mobile.startsWith('0')) {
        mobile = '91' + mobile.substring(1);
    }

    if (!/^91[6-9]\d{9}$/.test(mobile)) {
        return null;
    }

    return mobile;
}


// Open WhatsApp chat
function openStudentWhatsApp(record, message, appendName) {

    const mobile = formatStudentWhatsAppMobile(record.contact);

    if (!mobile) {
        return false;
    }

    let finalMessage = message;

    if (appendName && record.name) {
        finalMessage = 'Hi ' + record.name + ',\n\n' + message;
    }

    const url =
        'https://web.whatsapp.com/send?phone=' +
        mobile +
        '&text=' +
        encodeURIComponent(finalMessage);

    const tab = window.open(url, '_blank');

    return !!tab;
}


// Start bulk WhatsApp sending
function startStudentWhatsApp(records) {

    if (!records || records.length === 0) {
        Swal.fire(
            'No Selection',
            'Please select at least one student.',
            'warning'
        );
        return;
    }

    const validRecords = records.filter(record =>
        formatStudentWhatsAppMobile(record.contact)
    );

    const invalidCount = records.length - validRecords.length;

    if (validRecords.length === 0) {
        Swal.fire(
            'Invalid Mobile Numbers',
            'No selected student has a valid Indian mobile number.',
            'warning'
        );
        return;
    }

    Swal.fire({

        title: 'Send WhatsApp Message',

        html: `
            <div class="text-start">

                <label class="form-label">
                    Message
                </label>

                <textarea
                    id="studentWhatsappMessage"
                    class="form-control"
                    rows="5"
                    placeholder="Type your WhatsApp message..."
                ></textarea>

                <div class="form-check mt-3">

                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="studentWhatsappAppendName"
                        checked
                    >

                    <label
                        class="form-check-label"
                        for="studentWhatsappAppendName"
                    >
                        Add student name
                    </label>

                </div>

                <p class="text-muted mt-3 mb-0">
                    Selected: ${records.length}<br>
                    Valid: ${validRecords.length}<br>
                    Invalid: ${invalidCount}
                </p>

            </div>
        `,

        showCancelButton: true,
        confirmButtonText: 'Start Sending',
        cancelButtonText: 'Cancel',
        reverseButtons: false,

        preConfirm: () => {

            const message = document
                .getElementById('studentWhatsappMessage')
                .value.trim();

            const appendName = document
                .getElementById('studentWhatsappAppendName')
                .checked;

            if (!message) {
                Swal.showValidationMessage(
                    'Please enter a message.'
                );
                return false;
            }

            // Open first WhatsApp chat from this user action.
            const opened = openStudentWhatsApp(
                validRecords[0],
                message,
                appendName
            );

            if (!opened) {
                Swal.showValidationMessage(
                    'Unable to open WhatsApp chat. Please allow pop-ups in your browser.'
                );
                return false;
            }

            return {
                message: message,
                appendName: appendName
            };
        }

    }).then(result => {

        if (!result.isConfirmed) {
            return;
        }

        let currentIndex = 1;

        function openNextStudent() {

            if (currentIndex >= validRecords.length) {

                Swal.fire({
                    icon: 'success',
                    title: 'All Chats Opened',
                    text:
                        `Opened ${validRecords.length} valid WhatsApp chats. ` +
                        `Invalid numbers skipped: ${invalidCount}.`
                });

                return;
            }

            const currentRecord = validRecords[currentIndex];

            Swal.fire({

                title: 'WhatsApp Sending',

                html: `
                    <p>
                        Chat ${currentIndex + 1}
                        of ${validRecords.length}
                    </p>

                    <p>
                        <strong>
                            ${$('<div>').text(currentRecord.name || 'Student').html()}
                        </strong>
                    </p>

                    <p class="text-muted">
                        ${$('<div>').text(currentRecord.contact || '').html()}
                    </p>

                    <p>
                        Send the message in WhatsApp, then click
                        <strong>Open Next Student</strong>.
                    </p>
                `,

                showCancelButton: true,
                confirmButtonText: 'Open Next Student',
                cancelButtonText: 'Finish',
                reverseButtons: false,

                preConfirm: () => {

                    const opened = openStudentWhatsApp(
                        currentRecord,
                        result.value.message,
                        result.value.appendName
                    );

                    if (!opened) {
                        Swal.showValidationMessage(
                            'Unable to open this WhatsApp chat. Please allow pop-ups.'
                        );
                        return false;
                    }

                    currentIndex++;
                }

            }).then(nextResult => {

                if (nextResult.isConfirmed) {
                    openNextStudent();
                }

            });
        }

        if (validRecords.length > 1) {
            openNextStudent();
        } else {
            Swal.fire({
                icon: 'success',
                title: 'Chat Opened',
                text: 'The WhatsApp chat has been opened.'
            });
        }

    });
}


// Bulk WhatsApp button
$('#sendWhatsAppNotification').on('click', function () {

    const selectedForWhatsApp = [];

    // Get selected students across DataTable pages
    table.$('.record_checked:checked').each(function () {

        selectedForWhatsApp.push({

            id: $(this).val(),

            name: $(this).attr('data-name') || '',

            contact: $(this).attr('data-contact') || ''

        });

    });

    if (selectedForWhatsApp.length === 0) {

        Swal.fire(
            'No Selection',
            'Please select at least one student.',
            'warning'
        );

        return;
    }

    startStudentWhatsApp(selectedForWhatsApp);

});
    
    // ========================================
// COPY SELECTED STUDENTS TO OLD STUDENTS
// ========================================

$('#copyOldStudentsBtn').on('click', function () {

    let ids = getSelectedIds();

    if (!ids || ids.length === 0) {

        Swal.fire({
            icon: 'warning',
            text: 'Please select at least 1 record.'
        });

        return;
    }

    // Add selected IDs as an array for Laravel validation
    let container = $('#copyOldStudentIdsContainer');

    container.empty();

    ids.forEach(function (id) {

        $('<input>', {
            type: 'hidden',
            name: 'student_ids[]',
            value: id
        }).appendTo(container);

    });

    // Open destination session modal
    $('#copyToOldStudentsModal').modal('show');

});


// ========================================
// SUBMIT COPY FORM USING AJAX
// ========================================

$('#copyOldStudentsForm').on('submit', function (e) {

    e.preventDefault();

    let form = this;

    Swal.fire({
        title: 'Copy Selected Students?',
        text: 'Selected students will be copied to Old Students. Original records will remain unchanged.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Copy',
        cancelButtonText: 'Cancel',
        reverseButtons: false
    }).then(function (result) {

        if (!result.isConfirmed) {
            return;
        }

        let submitButton = $(form).find('button[type="submit"]');

        submitButton.prop('disabled', true);

        $.ajax({

            url: form.action,
            type: 'POST',
            data: $(form).serialize(),
            dataType: 'json',

            success: function (response) {

                $('#copyToOldStudentsModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Copy Completed',
                    html:
                        '<b>Copied:</b> ' + response.copied +
                        '<br><b>Skipped:</b> ' + response.skipped
                }).then(function () {

                    window.location.reload();

                });

            },

            error: function (xhr) {

                let message = 'Unable to copy students. Please try again.';

                if (xhr.responseJSON) {

                    if (xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    if (xhr.responseJSON.errors) {

                        message = Object.values(xhr.responseJSON.errors)
                            .flat()
                            .join('<br>');

                    }
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Copy Completed',
                    html:
                        '<b>Copied:</b> ' + response.copied +
                        '<br><b>Skipped:</b> ' + response.skipped
                }).then(function () {
                    window.location.reload();
                });

            },

            complete: function () {

                submitButton.prop('disabled', false);

            }

        });

    });

});

    // Multi-action buttons
    $('#issueSelected2').click(function() {
        var ids = getSelectedIds();
        if(ids.length === 0) { alert('Select at least one student'); return; }
        if(confirm('Send certificates to selected students?')) {
            console.log('Issue certificates for:', ids);
            // Add AJAX call or form submission here
        }
    });

    // $('#moveToInternStudents').click(function () {
    //     const ids = getSelectedIds();

    //     pageBulkConfirm(
    //         ids,
    //         'Move selected students to Intern Students?',
    //         function () {
    //             $('#bulkMoveToInternIds').val(JSON.stringify(ids));
    //             $('#bulkMoveToInternForm').submit();
    //         }
    //     );
    // });

    // Move selected students to Intern Students
    $('#moveToInternStudents').click(function () {

        const ids = getSelectedIds();

        pageBulkConfirm(
            ids,
            'Move selected students to Intern Students? Original records will be soft-deleted.',
            function () {

                $('#bulkMoveToInternMode').val('move');
                $('#bulkMoveToInternIds').val(JSON.stringify(ids));

                $('#bulkMoveToInternForm').submit();
            }
        );
    });


        // Copy selected students to Intern Students
        $('#copyToInternStudents').click(function () {

            const ids = getSelectedIds();

            pageBulkConfirm(
                ids,
                'Copy selected students to Intern Students? Original student records will remain unchanged.',
                function () {

                    $('#bulkMoveToInternMode').val('copy');
                    $('#bulkMoveToInternIds').val(JSON.stringify(ids));

                    $('#bulkMoveToInternForm').submit();
                }
            );
        });

         // Move selected students to Intern Students
    $('#moveToCompetitorStudents').click(function () {

        const ids = getSelectedIds();

        pageBulkConfirm(
            ids,
            'Move selected students to Competitor Students? Original records will be soft-deleted.',
            function () {

                $('#bulkMoveToCompetitorMode').val('move');
                $('#bulkMoveToCompetitorIds').val(JSON.stringify(ids));

                $('#bulkMoveToCompetitorForm').submit();
            }
        );
    });


        // Copy selected students to Competitor Students
        $('#copyToCompetitorStudents').click(function () {

            const ids = getSelectedIds();

            pageBulkConfirm(
                ids,
                'Copy selected students to Competitor Students? Original student records will remain unchanged.',
                function () {

                    $('#bulkMoveToCompetitorMode').val('copy');
                    $('#bulkMoveToCompetitorIds').val(JSON.stringify(ids));

                    $('#bulkMoveToCompetitorForm').submit();
                }
            );
        });

    $('#issueSelected').click(function () {
        var ids = getSelectedIds();

        // if (ids.length === 0) {
        //     alert('Select at least one student');
        //     return;
        // }

        // if (!confirm('Send certificates to selected students?')) {
        //     return;
        // }
        pageBulkConfirm(ids, 'Send certificates to selected students?', function () {

            let isInternship = $('#isInternship').is(':checked') ? 1 : 0;

            // set global hidden value
            $('#isInternshipHidden').val(isInternship);

            // copy value into each form before submit
            $('input[name="is_internship"]').val(isInternship);

            // Put IDs as JSON into hidden input and submit the form
            $('#bulkIds').val(JSON.stringify(ids));
             $('#isInternshipHidden').val(isInternship);
            $('#bulkIssueForm').submit(); // normal submit -> page reload
        });
    });

    $('#clearStudentDues').click(function () {

        let ids = getSelectedIds();

        if (ids.length === 0) {
            Swal.fire({
                icon: 'warning',
                text: 'Select at least one student'
            });
            return;
        }

        Swal.fire({
            title: 'Clear Dues?',
            text: 'Pending fees will be added to Paid Fees and Pending Fees will become 0 for the selected students.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Clear Dues',
            cancelButtonText: 'Cancel'
        }).then((result) => {

            if (result.isConfirmed) {
                $('#clearDuesIds').val(JSON.stringify(ids));
                $('#clearDuesForm').submit();
            }

        });
    });
   
    // $('#moveSelected').click(function () {
    $('#moveSelected').off('click').on('click', function () {

        let selectedCount = $('.record_checked:checked').length;

        // 🔴 Nothing selected
        if (selectedCount === 0) {
            Swal.fire({
                icon: 'warning',
                text: 'Select at least one student'
            });
            return;
        }


        let eligibleIds = [];
        let ineligibleIds = [];

        $('.record_checked:checked').each(function () {
            let pending_fees = parseInt($(this).data('pending_fees')) || 0;

            if (pending_fees === 0) {
                eligibleIds.push($(this).val());
            } else {
                ineligibleIds.push($(this).val());
            }
        });

        // if (eligibleIds.length === 0) {
        //     alert('None of the selected students are eligible for certificates.');
        //     return;
        // }

        if (eligibleIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                text: 'None of the selected students are eligible for certificates.'
            });
            return;
        }

        let message = '';
        if (ineligibleIds.length > 0) {
            message = ineligibleIds.length +
                ' selected student(s) have pending fees and will be skipped.\n\n';
        }

        message += 'Send eligible students to certificate section?';

        // if (!confirm(message)) {
        //     return;
        // }

        // 🟡 SweetAlert confirm
        Swal.fire({
            title: 'Are you sure?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes'
        }).then((result) => {

            if (!result.isConfirmed) return;

            $('#bulkmove').val(JSON.stringify(eligibleIds));
            $('#bulkMoveStudent').submit();
            // $('#bulkmove').val(JSON.stringify(eligibleIds));

            // 🔥 native submit (avoids swal loop)
            // document.getElementById('bulkMoveStudent').submit();

        });

        
    });

    

    // Download Confirm Letter(s)
    $('#downloadissueSelected').click(function () {
        var ids = getSelectedIds();

        // if (ids.length === 0) {
        //     alert('Select at least one student');
        //     return;
        // }

        // if (!confirm('Download confirm letter(s) for selected student(s)?')) {
        //     return;
        // }
        pageBulkConfirm(ids, 'Download confirm letter(s) for selected student(s)?', function () {

             let isInternship = $('#isInternship').is(':checked') ? 1 : 0;
             let islogoShow = $('#islogoShow').is(':checked') ? 1 : 0;

            // set global hidden value
            $('#isInternshipHidden').val(isInternship);

            // copy value into each form before submit
            $('input[name="is_internship"]').val(isInternship);
            $('input[name="is_monthly"]').val(0);
            $('input[name="is_logo_show"]').val(islogoShow);

            // Put JSON string of IDs into hidden input and submit form
            $('#bulkDownloadIds').val(JSON.stringify(ids));
            $('#bulkDownloadForm').submit();
        });
    });

     $('#downloadissueSelectedMonthWise').click(function () {
        var ids = getSelectedIds();

        // if (ids.length === 0) {
        //     alert('Select at least one student');
        //     return;
        // }

        // if (!confirm('Download confirm letter(s) for selected student(s)?')) {
        //     return;
        // }
        pageBulkConfirm(ids, 'Download confirm letter(s) for selected student(s)?', function () {

             let isInternship = $('#isInternship').is(':checked') ? 1 : 0;
             let islogoShow = $('#islogoShow').is(':checked') ? 1 : 0;

            // set global hidden value
            $('#isInternshipHidden').val(isInternship);

            // copy value into each form before submit
            $('input[name="is_internship"]').val(isInternship);
            $('input[name="is_logo_show"]').val(islogoShow);
            $('input[name="is_monthly"]').val(1);
            // Put JSON string of IDs into hidden input and submit form
            $('#bulkDownloadIds').val(JSON.stringify(ids));
            $('#bulkDownloadForm').submit();
        });
    });

    $('#downloadReceipts').click(function () {
        var ids = getSelectedIds();

        // if (ids.length === 0) {
        //     alert('Select at least one student');
        //     return;
        // }

        
        pageBulkConfirm(ids, 'Download payment receipts for selected students?', function () {

            $('#bulkReceiptIds').val(JSON.stringify(ids));
            $('#bulkReceiptForm').submit();
        });
    });

 

        $('#deleteSelected').click(function() {
            var ids = getSelectedIds();

            // if(ids.length === 0) {
            //     alert('Select at least one student');
            //     return;
            // }
            pageBulkConfirm(ids, 'Delete selected students?', function () {
            // if(confirm('Delete selected students?')) {
                // $('#deleteIds').val(ids);
                $('#deleteIds').val(JSON.stringify(ids));
                $('#bulkDeleteForm').submit();
            });
        });


        $('#blockSelected').click(function () {

            let ids = getSelectedIds();

            console.log('Block Numbers IDs:', JSON.stringify(ids));

            if (ids.length === 0) {

                Swal.fire({
                    icon: 'warning',
                    text: 'Select at least one student'
                });

                return;
            }

            Swal.fire({
                title: 'Block Numbers?',
                text: 'Selected contact numbers will be added to the block list.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Block',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (!result.isConfirmed) {
                    return;
                }

                $('#bulkBlockIds').val(JSON.stringify(ids));

                $('#bulkBlockForm').submit();
            });

        });

        $('#copySelected').on('click', function () {

            let ids = getSelectedIds();

            // ❌ No student selected
            // if (ids.length === 0) {
            //     alert('Please select at least one student first');
            //     return false;
            // }
             if (ids.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    text: 'Select at least one student'
                });
                return;
            }
            // ✅ Student(s) selected
            $('#copyStudentIds').val(JSON.stringify(ids));
            $('#copyStudentsModal').modal('show');
        });


        $('#makeInterns').click(function() {
            var ids = getSelectedIds();

            // if(ids.length === 0) {
            //     alert('Select at least one student');
            //     return;
            // }
            pageBulkConfirm(ids, 'Make Interns?', function () {
            // if(confirm('Make Interns?')) {
                // $('#deleteIds').val(ids);
                $('#bulkmakeInterns').val(JSON.stringify(ids));
                $('#bulkMakeInternForm').submit();
             });
        });

        $('#movedropout').click(function() {
            var ids = getSelectedIds();

            // if(ids.length === 0) {
            //     alert('Select at least one student');
            //     return;
            // }
            pageBulkConfirm(ids, 'Move to Dropout?', function () {
            // if(confirm('Make Interns?')) {
                // $('#deleteIds').val(ids);
                $('#bulkmoveDropout').val(JSON.stringify(ids));
                $('#bulkMoveDropoutForm').submit();
             });
        });

        $('#editBulkStudents').click(function () {

            let ids = getSelectedIds();

            if (ids.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    text: 'Select at least one student'
                });
                return;
            }

            $('#bulkEditIds').val(JSON.stringify(ids));

            $('#bulkEditModal').modal('show');

        });

        // Set referral type in bulk edit modal
        $('#bulkReferredBy').on('change', function () {

            let selectedOption = $(this).find(':selected');

            let referralType = selectedOption.data('type') || '';

            $('#bulkReferredByType').val(referralType);

        });

        // Mark Selected Students as CR
$('#markSelectedAsCR').click(function () {

    const ids = getSelectedIds();

    if (!ids || ids.length === 0) {
        Swal.fire({
            icon: 'warning',
            text: 'Please select at least 1 record.'
        });
        return;
    }

    Swal.fire({
        title: 'Mark selected students as CR?',
        text: 'A separate copy will be added to the CR module. Original Student records will remain unchanged.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, mark as CR',
        cancelButtonText: 'Cancel',
        reverseButtons: false
    }).then((result) => {

        if (!result.isConfirmed) {
            return;
        }

        $('#markStudentsAsCRIds').val(JSON.stringify(ids));

        $('#markStudentsAsCRForm').submit();

    });

});

$('#markCertificateSent').click(function () {

    let ids = getSelectedIds();

    if (ids.length === 0) {

        Swal.fire({
            icon: 'warning',
            text: 'Select at least one student'
        });

        return;
    }

    Swal.fire({
        title: 'Mark as Sent?',
        text: 'Selected students will be marked as confirmation letter sent.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then((result) => {

        if (!result.isConfirmed) return;

        $('#bulkCertificateIds').val(JSON.stringify(ids));

        $('#bulkCertificateStatus').val(1);

        $('#bulkCertificateStatusForm').submit();

    });

});

$('#markCertificateNotSent').click(function () {

    let ids = getSelectedIds();

    if (ids.length === 0) {

        Swal.fire({
            icon: 'warning',
            text: 'Select at least one student'
        });

        return;
    }

    Swal.fire({
        title: 'Mark as Not Sent?',
        text: 'Selected students will be marked as confirmation letter not sent.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then((result) => {

        if (!result.isConfirmed) return;

        $('#bulkCertificateIds').val(JSON.stringify(ids));

        $('#bulkCertificateStatus').val(0);

        $('#bulkCertificateStatusForm').submit();

    });

});
        $('#moveToPlacement').click(function () {

            let ids = getSelectedIds();

            if (ids.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    text: 'Select at least one student'
                });
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: 'Move selected students to Placement?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes'
            }).then((result) => {

                if (!result.isConfirmed) return;

                $('#bulkPlacementIds').val(JSON.stringify(ids));
                $('#bulkPlacementForm').submit();
            });
        });
        // $('.edit_btn').on('click', function () {
            
        //     console.log('Edit clicked');
        //     let table = $('#studentsTable').DataTable();
        //     let page = table.page(); // zero-based index
        //     sessionStorage.setItem('students_datatable_page', page);
        // });

        // $('.edit_btn').on('click', function (e) {

        //     let table = $('#studentsTable').DataTable();
        //     let page = table.page(); // zero-based
        //     alert(page);
        //     let url = $(this).attr('href');

        //     // append ?page_index=#
        //     $(this).attr('href', url + '?datatable_page=' + page);
        // });


});

// ===============================
// BULK CONFIRM HELPER (PAGE ONLY)
// ===============================
function pageBulkConfirm(ids, message, onConfirm, emptyText = 'Select at least one student') {

    if (!ids || ids.length === 0) {
        Swal.fire({
            icon: 'warning',
            text: emptyText
        });
        return;
    }

    Swal.fire({
        title: 'Are you sure?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed && typeof onConfirm === 'function') {
            onConfirm();
        }
    });
}

</script>
 <script>
$(document).ready(function(){

    let timer;

    // Referred By → set its type before filter form submits
    // $('#filter_referred_by').on('change', function () {

    //     const selectedOption = $(this).find('option:selected');
    //     const type = selectedOption.attr('data-type') || '';

    //     $('#filter_referred_by_type').val(type);

    // });

    // $('.filterchange').on('change', function(){
    //     $('#filterForm').submit();
        
    // });

    $('.filterchange').on('change', function () {

        if ($(this).attr('id') === 'filter_referred_by') {

            const selectedOption = $(this).find('option:selected');

            $('#filter_referred_by_type').val(
                selectedOption.attr('data-type') || ''
            );
        }

        $('#filterForm').submit();
    });

    $('.filterchangetext').on('input', function(){
        clearTimeout(timer);

        timer = setTimeout(function(){
            $('#filterForm').submit();
        }, 500); // waits 500ms after typing stops
    });

});

$(document).on('change', '.certificateToggle', function () {

    let toggle = $(this);

    let id = toggle.data('id');

    let status = toggle.is(':checked') ? 1 : 0;

    $.ajax({

        url: "{{ route('students.toggleConfirmationSent') }}",

        type: "POST",

        data: {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status
        },

        success: function (response) {

            toastr.success(response.message);

        },

        error: function () {

            // revert toggle if failed
            toggle.prop('checked', !status);

            toastr.error('Failed to update status');

        }

    });

});

$(document).on('change', '#filter_referred_by', function () {

    let selectedOption = $(this).find('option:selected');

    let type = selectedOption.attr('data-type') || '';

    $('#filter_referred_by_type').val(type);

});

</script>

@endpush
