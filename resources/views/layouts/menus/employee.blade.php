            @if(Auth::guard('employee')->check())

            
                

                {{-- Attendence --}}
                <li class="{{ isParent(['attendance.employee','attendance.myDetail']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fa-regular fa-file-lines"></i>
                        <span class="nav-text">Attendence</span>
                    </a>
                    <ul class="{{ showSubmenu(['attendance.employee','attendance.myDetail']) }}">
                        <li>
                            <a class="{{ isChildActive('attendance.employee') }}"
                                href="{{ route('attendance.employee') }}">
                                Add Attendence
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('attendance.myDetail') }}"
                                href="{{ route('attendance.myDetail') }}">
                                Attendence History
                            </a>
                        </li>
                    </ul>
                </li>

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

