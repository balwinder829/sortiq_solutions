
            {{-- ========================================================= --}}
            {{-- SALES MENU (role = 3)                                    --}}
            {{-- ========================================================= --}}
            @if(Auth::guard('sales_staff')->check())

                
                {{-- Dashboard --}}
                
               

                {{-- Leads --}}
                <li class="nav-label first"></li>
                <li class="{{ isParent(['sales.enquiries']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-database"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                    <ul class="{{ showSubmenu(['sales.enquiries']) }}">
                        <li>
                            <a class="{{ isChildActive('sales.enquiries') }}"
                                href="{{ route('sales.enquiries.index') }}">
                                Assigned Data
                            </a>
                        </li>

                         <li>
                            <a class="{{ isChildActive('sales.dashboard') }}"
                                href="{{ route('sales.dashboard') }}">
                                My Dashboard
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Attendence --}}
           <!--      <li class="{{ isParent(['attendance.employee','attendance.myDetail']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fa-regular fa-file-lines"></i>
                        <span class="nav-text">Calling Status</span>
                    </a>
                    <ul class="{{ showSubmenu(['attendance.employee','attendance.myDetail']) }}">
                        <li>
                            <a class="{{ isChildActive('attendance.employee') }}"
                                href="{{ route('attendance.employee') }}">
                                Calling Timing
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('attendance.myDetail') }}"
                                href="{{ route('attendance.myDetail') }}">
                                Calling History
                            </a>
                        </li>
                    </ul>
                </li> -->

                {{-- Logout --}}
                <li>
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="nav-text">Logout</span>
                    </a>

                    <form id="sidebar-logout-form"
                          action="{{ route('logout') }}"
                          method="POST"
                          class="d-none">
                        @csrf
                    </form>
                </li>


            @endif


