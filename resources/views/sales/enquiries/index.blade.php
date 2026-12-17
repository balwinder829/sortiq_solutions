@extends('layouts.sales.app')
@section('title', 'My Leads')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/sales-dashboard-mobile.css') }}">
<link rel="stylesheet" href="{{ asset('css/sales-leads-mobile.css') }}">
@endpush
@section('content')
<div class="crm-home crm-lead-page">
    <h1>My Leads</h1>
    <p class="crm-muted">{{ $enquiries->total() }} assigned leads matching your filters</p>
    <form method="GET" action="{{ route('sales.enquiries.index') }}" class="crm-panel mb-3">
        <label for="lead-search" class="visually-hidden">Search by name or mobile</label>
        <div class="d-flex gap-2 mb-2">
            <input id="lead-search" type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or mobile">
            <button class="btn btn-primary" type="submit" aria-label="Search"><i class="fa-solid fa-search"></i></button>
        </div>
        <details @if(request()->filled('quick_date') || request()->filled('college') || request()->filled('lead_status') || request()->filled('followup_filter')) open @endif>
            <summary class="crm-filter-toggle"><i class="fa-solid fa-sliders"></i> Filters</summary>
        <div class="row">

            {{-- QUICK DATE --}}
            <div class="col-12 col-sm-6 col-xl-3 mb-2">
                <label class="fw-semibold">Quick Date</label>
                <select name="quick_date" class="form-select">
                    <option value="">All</option>
                    <option value="today" {{ request('quick_date')=='today' ? 'selected' : '' }}>Today</option>
                    <option value="yesterday" {{ request('quick_date')=='yesterday' ? 'selected' : '' }}>Yesterday</option>
                    <option value="last7" {{ request('quick_date')=='last7' ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="this_month" {{ request('quick_date')=='this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="last_month" {{ request('quick_date')=='last_month' ? 'selected' : '' }}>Last Month</option>
                </select>
            </div>

            {{-- COLLEGE FILTER --}}
            <div class="col-12 col-sm-6 col-xl-3 mb-2">
                <label class="fw-semibold">College</label>
                <select name="college" class="form-select">
                    <option value="">All</option>
                    @foreach($colleges as $college)
                        <option value="{{ $college->id }}"
                            {{ request('college') == $college->id ? 'selected' : '' }}>
                            {{ $college->FullName }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- LEAD STATUS --}}
            <div class="col-12 col-sm-6 col-xl-3 mb-2">
                <label class="fw-semibold">Lead Status</label>
                <select name="lead_status" class="form-select">
                    <option value="">All</option>
                    <option value="new" {{ request('lead_status')=='new' ? 'selected' : '' }}>New</option>
                    <option value="followup" {{ request('lead_status')=='followup' ? 'selected' : '' }}>Follow-up</option>
                    <option value="registered" {{ request('lead_status')=='registered' ? 'selected' : '' }}>Registered</option>
                    <option value="closed" {{ request('lead_status')=='closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            {{-- FOLLOW-UP STATUS --}}
            <div class="col-12 col-sm-6 col-xl-3 mb-2">
                <label class="fw-semibold">Follow-up Status</label>
                <select name="followup_filter" class="form-select">
                    <option value="">All</option>
                    <option value="today" {{ request('followup_filter')=='today' ? 'selected' : '' }}>
                        Due Today
                    </option>
                    <option value="overdue" {{ request('followup_filter')=='overdue' ? 'selected' : '' }}>
                        Overdue
                    </option>
                    <option value="upcoming" {{ request('followup_filter')=='upcoming' ? 'selected' : '' }}>
                        Upcoming
                    </option>
                    <option value="none" {{ request('followup_filter')=='none' ? 'selected' : '' }}>
                        Not Set
                    </option>
                </select>
            </div>


        </div>

        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary">
                <i class="fa fa-search"></i> Apply filters
            </button>

            <a href="{{ route('sales.enquiries.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

        </details>
    </form>
    <div class="crm-leads">
        @forelse($enquiries as $e)
            @include('sales.enquiries.lead-card', ['lead' => $e])
        @empty
            <p class="crm-empty">No enquiries found.</p>
        @endforelse
    </div>
    <nav class="crm-pagination mt-3" aria-label="Lead pages">
        @if($enquiries->hasPages())
            @if($enquiries->onFirstPage())<span class="btn btn-light disabled">Previous</span>@else<a class="btn btn-outline-primary" href="{{ $enquiries->appends(request()->query())->previousPageUrl() }}">Previous</a>@endif
            <span>Page {{ $enquiries->currentPage() }} of {{ $enquiries->lastPage() }}</span>
            @if($enquiries->hasMorePages())<a class="btn btn-outline-primary" href="{{ $enquiries->appends(request()->query())->nextPageUrl() }}">Next</a>@else<span class="btn btn-light disabled">Next</span>@endif
        @endif
    </nav>
</div>
@endsection
