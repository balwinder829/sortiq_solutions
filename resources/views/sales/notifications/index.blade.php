@extends('layouts.sales.app')
@section('title','Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Notifications</h3><form method="POST" action="{{ route('sales.notifications.readAll') }}">@csrf<button class="btn btn-outline-primary btn-sm">Mark all read</button></form></div>
@forelse($items as $item)
<article class="card p-3 mb-2"><div class="d-flex justify-content-between gap-2"><strong>{{ $item->data['title'] ?? $item->data['template_key'] ?? 'Notification' }}</strong>@if(!$item->read_at)<span class="badge bg-primary">New</span>@endif</div><p class="mb-1">{{ $item->data['message'] ?? '' }}</p><small class="text-muted">{{ $item->created_at?->format('j M Y, h:i A') }}</small><div class="d-flex gap-2 mt-2 flex-wrap">
@if(($item->data['template_key'] ?? '') === 'lead.assigned' && isset($item->data['lead_id']))<a class="btn btn-sm btn-outline-primary" href="{{ route('sales.enquiries.show',$item->data['lead_id']) }}">View lead</a>@elseif(in_array($item->data['template_key'] ?? '', ['sales.followups.today','sales.followups.missed','sales.leads.low.percent']))<a class="btn btn-sm btn-outline-primary" href="{{ route('sales.enquiries.index') }}">View leads</a>@endif
@if(!$item->read_at)<form method="POST" action="{{ route('sales.notifications.read',$item->id) }}">@csrf<button class="btn btn-sm btn-light">Mark read</button></form>@endif</div></article>
@empty<p>No notifications.</p>@endforelse
<nav class="d-flex gap-3 mt-3">@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>@if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Next</a>@endif</nav>
@endsection
