@include('layouts.menus.helpers')
@include('layouts.menus.styles')

@php
    $isAnalyticsDomain = request()->getHost() === config('analytics.domain');
    $hasAnalyticsAccess = config('analytics.enabled')
        && auth('web')->check()
        && in_array((int) auth('web')->id(), config('analytics.owner_ids', []), true);
@endphp


<div class="quixnav">
    <div class="sidebar-collapse-btn" id="sidebarToggle">
    <i class="fas fa-chevron-left"></i>
</div>
    <!-- Mobile Close Button -->
<div class="sidebar-close d-lg-none">
    <span>&times;</span>
</div>

    <div class="quixnav-scroll">
        <ul class="metismenu" id="menu">

            @if($isAnalyticsDomain)
                @if($hasAnalyticsAccess)
                    @include('layouts.menus.analytics')
                @endif
            @else
                @include('layouts.menus.admin')
                @include('layouts.menus.permission')
                @include('layouts.menus.trainer')
                @include('layouts.menus.sales-staff')
                @include('layouts.menus.employee')
            @endif

        </ul>
    </div>
</div>
