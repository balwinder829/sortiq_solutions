@extends('layouts.sales.app')
@section('title', 'My Dashboard')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/sales-dashboard-mobile.css') }}">
@endpush
@section('content')
<div class="crm-home">
    <h1>My Dashboard</h1>
    <p class="crm-muted">{{ now()->format('j M Y') }} · Today's overview</p>
    <div class="crm-metrics">
        <a class="crm-metric crm-blue" href="#assigned-today"><i class="fa-solid fa-user-plus"></i><strong>{{ $todaysAssigned }}</strong><span>Today's Assigned</span></a>
        <a class="crm-metric crm-amber" href="#followups-today"><i class="fa-solid fa-calendar-check"></i><strong>{{ $todayFollowups->count() }}</strong><span>Today's Follow-ups</span></a>
        <div class="crm-metric crm-green"><i class="fa-solid fa-circle-check"></i><strong>{{ $todayRegistered }}</strong><span>Today Registered</span></div>
        <div class="crm-metric crm-red"><i class="fa-solid fa-phone-slash"></i><strong>{{ $notPickedCount }}</strong><span>Not Picked</span></div>
    </div>
    <section id="assigned-today" class="crm-section">
        <div class="crm-section-head"><h2>Today's Assigned Leads <span>{{ $todaysAssigned }}</span></h2><a href="{{ route('sales.enquiries.index') }}">All leads</a></div>
        <div class="crm-leads">
            @forelse($todaysAssignedLeads as $lead)
                @include('sales.partials.dashboard-lead', ['lead' => $lead, 'followup' => null])
            @empty
                <p class="crm-empty">No leads assigned today.</p>
            @endforelse
        </div>
    </section>
    @foreach([['followups-today', "Today's Follow-ups", $todayFollowups], ['followups-upcoming', 'Upcoming Follow-ups', $upcomingFollowups]] as [$sectionId, $heading, $items])
        <section id="{{ $sectionId }}" class="crm-section">
            <div class="crm-section-head"><h2>{{ $heading }} <span>{{ $items->count() }}</span></h2></div>
            <div class="crm-leads">
                @forelse($items as $followup)
                    @if($followup->enquiry)
                        @include('sales.partials.dashboard-lead', ['lead' => $followup->enquiry, 'followup' => $followup])
                    @endif
                @empty
                    <p class="crm-empty">No follow-ups scheduled.</p>
                @endforelse
            </div>
        </section>
    @endforeach
    <section class="crm-section">
        <h2>Overall summary</h2>
        <div class="crm-metrics">
            <a class="crm-metric" href="{{ route('sales.enquiries.index') }}"><strong>{{ $totalAssigned }}</strong><span>Total Assigned</span></a>
            <div class="crm-metric"><strong>{{ $statusCount['followup'] ?? 0 }}</strong><span>Active Follow-ups</span></div>
            <div class="crm-metric"><strong>{{ $statusCount['closed'] ?? 0 }}</strong><span>Closed Leads</span></div>
            <div class="crm-metric"><strong>{{ $statusCount['registered'] ?? 0 }}</strong><span>Registered Leads</span></div>
        </div>
    </section>
    <section class="crm-section">
        <h2>College-wise Assigned Leads</h2>
        <div class="crm-colleges">
            @forelse($collegeWiseAssigned as $row)
                <a href="{{ route('sales.enquiries.index', ['college' => $row->college]) }}"><span>{{ $row->collegeData->FUllName ?? 'Unknown College' }}</span><strong>{{ $row->total }} <i class="fa-solid fa-chevron-right"></i></strong></a>
            @empty
                <p class="crm-empty">No college data available.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
