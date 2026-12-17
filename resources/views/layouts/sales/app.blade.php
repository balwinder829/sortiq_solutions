<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title','Sales CRM')</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/sales-crm.css') }}">
@stack('styles')</head><body class="sales-shell">
@include('layouts.sales.sidebar')
<div class="sales-main">@include('layouts.sales.header')<main class="sales-content">
@foreach(['success','error','warning','info'] as $kind)
@if(session($kind))<div class="alert alert-{{ $kind === 'error' ? 'danger' : $kind }}">{{ session($kind) }}</div>@endif
@endforeach
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@yield('content')</main></div>
@include('layouts.sales.bottom-nav')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/sales-crm.js') }}"></script>@stack('scripts')</body></html>
