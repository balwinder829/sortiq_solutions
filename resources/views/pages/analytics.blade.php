@extends('layouts.app')

@section('content')

@php
    $adsRedirectUrl = rtrim(config('analytics.ads_redirect_url'), '/');

    $mainRoute = function ($routeName, $parameters = []) use ($adsRedirectUrl) {
        return $adsRedirectUrl . route($routeName, $parameters, false);
    };
@endphp

<div class="container mt-4">

    <h4 class="mb-4">📊 Ads Analytics Dashboard</h4>

    <div class="row g-3">

        <!-- Total Pages -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('pages.index') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Total Pages</h6>
                        <h3>{{ $totalPages }}</h3>
                    </div>
                </div>

            </a>
        </div>


        <!-- Internship Pages -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('pages.index', ['type' => 'internship']) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Internship Pages</h6>
                        <h3>{{ $internshipPages }}</h3>
                    </div>
                </div>

            </a>
        </div>


        <!-- Service Pages -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('pages.index', ['type' => 'service']) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Service Pages</h6>
                        <h3>{{ $servicePages }}</h3>
                    </div>
                </div>

            </a>
        </div>


        <!-- Internship Leads -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('internship-registrations.index') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Internship Leads</h6>
                        <h3>{{ $totalInternshipLeads }}</h3>
                    </div>
                </div>

            </a>
        </div>


        <!-- Service Leads -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('services-registrations.index') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Service Leads</h6>
                        <h3>{{ $totalServiceLeads }}</h3>
                    </div>
                </div>

            </a>
        </div>


        <!-- Top Internship Page -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('internship-registrations.index', [
                'slug' => $topInternshipPage->slug ?? ''
            ]) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Top Internship Page</h6>
                        <h5>{{ $topInternshipPage->slug ?? '-' }}</h5>
                        <small>{{ $topInternshipPage->total ?? 0 }} leads</small>
                    </div>
                </div>

            </a>
        </div>


        <!-- Top Service Page -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('services-registrations.index', [
                'slug' => $topServicePage->slug ?? ''
            ]) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Top Service Page</h6>
                        <h5>{{ $topServicePage->slug ?? '-' }}</h5>
                        <small>{{ $topServicePage->total ?? 0 }} leads</small>
                    </div>
                </div>

            </a>
        </div>


        <!-- Least Performing Page -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('internship-registrations.index', [
                'slug' => $leastPage->slug ?? ''
            ]) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Least Performing Page</h6>
                        <h5>{{ $leastPage->slug ?? '-' }}</h5>
                        <small>{{ $leastPage->total ?? 0 }} leads</small>
                    </div>
                </div>

            </a>
        </div>


        <!-- Top College -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('internship-registrations.index', [
                'college' => $topCollege->college ?? ''
            ]) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Top College</h6>
                        <h5>{{ $topCollege->collegeData->college_name ?? '-' }}</h5>
                        <small>{{ $topCollege->total ?? 0 }} students</small>
                    </div>
                </div>

            </a>
        </div>


        <!-- Top Location -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('services-registrations.index', [
                'location' => $topLocation->location ?? ''
            ]) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Top Location</h6>
                        <h5>{{ $topLocation->location ?? '-' }}</h5>
                        <small>{{ $topLocation->total ?? 0 }} leads</small>
                    </div>
                </div>

            </a>
        </div>


        <!-- Top Course -->
        <div class="col-md-4">
            <a href="{{ $mainRoute('internship-registrations.index', [
                'technology' => $topCourse->technology ?? ''
            ]) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none text-dark">

                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Top Course</h6>
                        <h5>{{ $topCourse->courseData->course_name ?? '-' }}</h5>
                        <small>{{ $topCourse->total ?? 0 }} students</small>
                    </div>
                </div>

            </a>
        </div>

    </div>

</div>

@endsection