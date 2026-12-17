<aside class="sales-sidebar"><h5>Sales CRM</h5><nav>@foreach([['sales.dashboard','fa-house','Home'],['sales.enquiries.index','fa-address-book','Leads'],['sales.notifications.index','fa-bell','Alerts']] as [$route,$icon,$label])
<a href="{{ route($route) }}" class="{{ request()->routeIs($route === 'sales.enquiries.index' ? 'sales.enquiries.*' : $route) ? 'active' : '' }}"><i class="fa-solid {{ $icon }}"></i><span>{{ $label }}</span></a>
@endforeach</nav></aside>
