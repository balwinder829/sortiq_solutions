@extends('layouts.app')

@section('title', $details['Name'])

@section('content')
<div class="container">
    <div class="row mb-2 align-items-center">
        <div class="col-md-6">
            <h1 class="page_heading">{{ $details['Name'] }}</h1>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="col-md-6">
            <div class="d-flex justify-content-end gap-2">
                {{-- IMPORT COLLEGES --}}
                <a class="btn btn-primary" href="{{ route('admin.global-search.index', ['q' => $term]) }}">Back</a> 
            </div>
        </div> 
    </div>
     

    <div class="card">
        <div class="card-body">
            <dl class="row g-3 mb-0">
                @foreach ($details as $label => $value)
                    <div class="col-6 col-lg-4">
                        <dt>{{ $label }}</dt>
                        <dd class="mb-0 text-break">{{ $value ?? '—' }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</div>
@endsection
