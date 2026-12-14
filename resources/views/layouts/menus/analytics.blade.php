{{-- ========================================================= --}}
{{-- PRIVATE ANALYTICS MENU                                   --}}
{{-- ========================================================= --}}

<li class="nav-label first"></li>


{{-- Dashboard --}}

<li class="{{ isParent(['analytics.dashboard','analytics.index']) }}">

    <a class="has-arrow" href="javascript:void(0)">

        <i class="fas fa-tachometer-alt"></i>

        <span class="nav-text">Dashboard</span>

    </a>

    <ul class="{{ showSubmenu(['analytics.dashboard','analytics.index']) }}">

        <li>

            <a class="{{ isChildActive('analytics.dashboard') }}"
               href="{{ route('analytics.dashboard') }}">

                Dashboard Overview

            </a>

        </li>

        <li>

            <a class="{{ isChildActive('analytics.index') }}"
               href="{{ route('analytics.index') }}">

                Analytics

            </a>

        </li>



    </ul>

</li>

 {{-- Analytics --}}
                <li class="{{ isParent(['admin.analytics']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-chart-line"></i>
                        <span class="nav-text">Analytics</span>
                    </a>

                    <ul class="{{ showSubmenu(['admin.analytics']) }}">

                        {{-- Overview --}}
                        <li>
                            <a href="{{ route('admin.analytics') }}"
                               class="{{ request()->routeIs('admin.analytics') && !request('tab') ? 'mm-active' : '' }}">
                                Overview
                            </a>
                        </li>

                         {{-- Sales --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'leads']) }}"
                               class="{{ request('tab') == 'leads' ? 'mm-active' : '' }}">
                                Sales
                            </a>
                        </li>

                        {{-- Mentors --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'trainers']) }}"
                               class="{{ request('tab') == 'trainers' ? 'mm-active' : '' }}">
                                Mentors
                            </a>
                        </li>

                        {{-- Students --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'students']) }}"
                               class="{{ request('tab') == 'students' ? 'mm-active' : '' }}">
                                Students
                            </a>
                        </li>

                        {{-- Company General --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'company']) }}"
                               class="{{ request('tab') == 'company' ? 'mm-active' : '' }}">
                                Company General
                            </a>
                        </li>


                        {{-- Ads Management --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'ads']) }}"
                               class="{{ request('tab') == 'ads' ? 'mm-active' : '' }}">
                                Ads Management
                            </a>
                        </li>

                        {{-- HR Management --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'hr']) }}"
                               class="{{ request('tab') == 'hr' ? 'mm-active' : '' }}">
                                HR Management
                            </a>
                        </li>

                         {{-- Security --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'security']) }}"
                               class="{{ request('tab') == 'security' ? 'mm-active' : '' }}">
                                Security
                            </a>
                        </li>

                        {{-- Tests --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'tests']) }}"
                               class="{{ request('tab') == 'tests' ? 'mm-active' : '' }}">
                                Tests
                            </a>
                        </li>

                        {{-- Workshops --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'workshops']) }}"
                               class="{{ request('tab') == 'workshops' ? 'mm-active' : '' }}">
                                Workshops
                            </a>
                        </li>
                        {{-- Student Finance --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'student-finance']) }}"
                               class="{{ request('tab') == 'student-finance' ? 'mm-active' : '' }}">
                                Student Finance
                            </a>
                        </li>

                        {{-- Dropout Students and Finance --}}
                        <li>
                            <a href="{{ route('admin.analytics', ['tab' => 'dropout-students']) }}"
                               class="{{ request('tab') == 'dropout-students' ? 'mm-active' : '' }}">
                                Dropout Students
                            </a>
                        </li>
                    </ul>
                </li>
{{-- Sales Analytics --}}

<li class="{{ isParent(['admin.sales-analytics.*']) }}">

    <a href="{{ route('admin.sales-analytics.index') }}">

        <i class="fas fa-chart-line"></i>

        <span class="nav-text">Sales Analytics</span>

    </a>

</li>

{{-- Ads Analytics --}}

<li class="{{ isParent(['ads.analytics']) }}">

    <a href="{{ route('ads.analytics') }}">

        <i class="fas fa-chart-bar"></i>

        <span class="nav-text">Ads Analytics</span>

    </a>

</li>


{{-- Future Analytics Menus --}}