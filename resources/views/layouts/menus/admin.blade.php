
            {{-- ========================================================= --}}
            {{-- ADMIN MENU (role = 1)                                    --}}
            {{-- ========================================================= --}}
            @if(Auth::check() && Auth::user()->role == 1)
                <li class="nav-label first"></li>

                {{-- Dashboard --}}
                {{-- Dashboard --}}

                <li class="{{ isParent(['dashboard']) }}">

                    <a class="has-arrow" href="javascript:void(0)">

                        <i class="fas fa-tachometer-alt"></i>

                        <span class="nav-text">Dashboard</span>

                    </a>

                    <ul class="{{ showSubmenu(['dashboard']) }}">

                        {{-- Normal Dashboard --}}
                        <li>

                            <a class="{{ isChildActive('dashboard') }}"
                               href="{{ route('dashboard') }}">

                                Dashboard Overview

                            </a>

                        </li>


                        {{-- Private Analytics --}}
                        @if(
                            config('analytics.enabled')
                            && auth('web')->check()
                            && auth('web')->user()->hasRole('Admin')
                            && in_array(
                                (int) auth('web')->id(),
                                config('analytics.owner_ids', []),
                                true
                            )
                        )

                            <li>

                                <a href="{{ route('analytics.index') }}"
                                   target="_blank"
                                   rel="noopener noreferrer">

                                    Analytics
                                    <i class="fas fa-external-link-alt ms-1"
                                       style="font-size: 10px;"></i>

                                </a>

                            </li>

                        @endif

                    </ul>

                </li>
                {{-- Analytics --}}
                <!-- <li class="{{ isParent(['admin.analytics']) }}">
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
                </li> -->

                {{-- Sessions --}}
                <li class="{{ isParent(['sessions*']) }}">
                    <a class="" href="{{ route('sessions.index') }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="nav-text">Sessions</span>
                    </a>
                     
                </li>

                 {{-- Courses --}}
                <li class="{{ isParent(['courses*']) }}">
                    <a  href="{{ route('courses.index') }}">
                        <i class="fas fa-book"></i>
                        <span class="nav-text">Technologies</span>
                    </a>
                     
                </li>

                 {{-- Colleges Locations --}}
                <li class="{{ isParent(['states*','districts*']) }}">
                    <a href="{{ route('states.index') }}">
                        <i class="fas fa-university"></i>
                        <span class="nav-text">Colleges Locations</span>
                    </a>
                </li>

                {{-- Colleges --}}
                <li class="{{ isParent(['colleges*','mous*', 'hods*','admin.final-students.*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fas fa-university"></i>
                        <span class="nav-text">Colleges</span>
                    </a>
                    <ul class="{{ showSubmenu(['colleges*','mous*', 'hods*']) }}">
                       {{-- Colleges --}}
                        <li class="{{ isParent(['colleges*']) }}">
                            <a href="{{ route('colleges.index') }}">
                               
                                <span class="nav-text">Colleges</span>
                            </a>
                             
                        </li>

                        <li>
                            <a class="{{ isChildActive('mous*') }}"
                                href="{{ route('mous.index') }}">
                                College MoU
                            </a>
                        </li> 

                        <li>
                            <a class="{{ isChildActive('hods*') }}"
                               href="{{ route('hods.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                               College Authority
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('college-mistakes*') }}"
                               href="{{ route('college-mistakes.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                               College Mistakes
                            </a>
                        </li> 

                        {{-- College Exams --}}
                            <li class="{{ 
                                (isParent(['tests.*','test-categories.*','attendance-test-options*','admin.final-students.*'])|| request()->is('admin/questions*')  || request()->is('admin/tests*')) 
                                ? 'mm-active' : '' 
                            }}">
                                <a class="has-arrow" href="javascript:void(0)">
                                    <i class="fas fa-pen-to-square"></i>
                                    <span class="nav-text">College Exams</span>
                                </a>
                                <ul class="{{ showSubmenu(['tests*','test-categories.*','attendance-test-options*']) ||  request()->is('admin/tests*')  }}">
                                    <li>
                                        <a class="{{ isChildActive('test-categories.*') }}"
                                            href="{{ route('test-categories.index') }}">
                                            Exam Category
                                        </a>
                                    </li>
                                    <li>
                                        <a class="{{ isChildActive('attendance-test-options.*') }}"
                                            href="{{ route('admin.attendance-test-options.index') }}">
                                            Non Coding
                                        </a>
                                    </li>
                                    <li>
                                          <a class="{{ request()->is('admin/tests*') ? 'mm-active' : '' }}"
                                            href="{{ route('admin.tests.index') }}">
                                            Online Exams
                                        </a>
                                    </li>
                                    <li>
                                        <a class="{{ request()->is('admin/technical-round*') ? 'mm-active' : '' }}"
                                           href="{{ route('admin.technical-round.index') }}">
                                            Technical Round
                                        </a>
                                    </li>

                                    <li>
                                        <a class="{{ request()->is('admin/machine-round*') ? 'mm-active' : '' }}"
                                           href="{{ route('admin.machine-round.index') }}">
                                            Machine Round
                                        </a>
                                    </li>

                                    @php
                                        $isFinalStudentsActive =
                                            request()->routeIs('admin.final-students.*') ||
                                            request()->is('admin/final-students*');
                                    @endphp

                                    <li class="{{ $isFinalStudentsActive ? 'mm-active' : '' }}">
                                        <a class="{{ $isFinalStudentsActive ? 'mm-active' : '' }}"
                                           href="{{ route('admin.final-students.index') }}">
                                            Final Students
                                        </a>
                                    </li>
                                   
                                     <li class="{{ request()->routeIs('admin.external-attendance.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.external-attendance.index') }}">
                                            Attendance
                                        </a>
                                    </li>

                                    
                                    <li class="{{ request()->routeIs('admin.test.analytics') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.test.analytics') }}">
                                            Test Analytics
                                        </a>
                                    </li>
                                    
                                     <!-- <li>
                                        <a class="{{ isChildActive('admin.offline-tests.index') }}"
                                            href="{{ route('admin.offline-tests.index') }}">
                                            Offline Exams
                                        </a>
                                    </li> -->
                                </ul>
                            </li>                             
                    </ul>
                </li>

                 {{-- Workshop --}}
                <li class="{{ isParent(['workshops*','admin.college-emails*', 'admin.college-calls*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fas fa-tools"></i>
                        <span class="nav-text">Workshop</span>
                    </a>
                    <ul class="{{ showSubmenu(['workshops*','admin.college-emails*', 'admin.college-calls*']) }}">
                         
                         <li class="{{ isParent(['workshops*']) }}">
                            <a href="{{ route('workshops.index') }}">
                                <!-- <i class="fa-regular fa-file-lines"></i> -->
                                <span class="nav-text">Workshops</span>
                            </a>
                        </li>

                        <li class="{{ isParent(['workshop-expenses*']) }}">
                            <a href="{{ route('workshop-expenses.index') }}">
                                <!-- <i class="fa-regular fa-file-lines"></i> -->
                                <span class="nav-text">Workshop Expenses</span>
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('admin.college-emails*') }}"
                               href="{{ route('admin.college-emails.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                              Colleges Emails Records
                            </a>
                        </li> 

                        <li>
                            <a class="{{ isChildActive('admin.college-calls*') }}"
                               href="{{ route('admin.college-calls.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                              Colleges Calls Records
                            </a>
                        </li> 

                        <li class="{{ isParent(['admin.seminar-registration*']) }}">
                            <a href="{{ route('admin.seminar-registration.index') }}">
                                <!-- <i class="fa-regular fa-file-lines"></i> -->
                                <span class="nav-text">Seminar Registrations</span>
                            </a>
                        </li>

                        <li class="{{ isParent(['notifications.byType*']) }}">
                            <a href="{{ route('notifications.byType', 'workshop.reminder.week') }}">
                                <!-- <i class="fa-regular fa-file-lines"></i> -->
                                <span class="nav-text">Workshop Notification</span>
                            </a>
                        </li>
                            
                    </ul>
                </li>

               
                 

                 


                 {{-- Leads --}}
                <li class="{{ isParent(['enquiries*','admin.enquiries.dashboard','salespersons*','admin.enquiries.performance','registrations*','admin.calls','sales_staff*','sales-staff-letters*','admin.closed-data.*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-database"></i>
                        <span class="nav-text">Sales Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['enquiries*','admin.enquiries.dashboard','salespersons','admin.enquiries.performance','registrations*','admin.calls','sales_staff*','sales-staff-letters*','admin.closed-data.*']) }}">
                        <li>
                            <a class="{{ isChildActive('enquiries*') }}"
                                href="{{ route('enquiries.index') }}">
                               Manage  Sales Data
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('sales_staff*') }}"
                                href="{{ route('sales_staff.index') }}">
                                Manage Sales Teams
                            </a>
                        </li>
                        <li class="{{ isParent(['sales-staff-letters*']) }}">
                            <a href="{{ route('sales-staff-letters.index') }}">
                                <!-- <i class="fas fa-chalkboard-teacher"></i> -->
                                <span class="nav-text">Sale Staff Letters</span>
                            </a>
                            
                        </li>
                        <li>
                            <a class="{{ isChildActive('salespersons*') }}"
                                href="{{ route('salespersons.list') }}">
                                Sales Teams Assigned Data
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('admin.calls') }}"
                                href="{{ route('admin.calls') }}">
                                Team Status
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('registrations*') }}"
                                href="{{ route('registrations.index') }}">
                                Pending Registrations
                            </a>
                        </li>

                        <li class="{{ request()->route('type') == 'student.registered.summary' ? 'mm-active' : '' }}">
                            <a href="{{ route('notifications.byType', 'student.registered.summary') }}">
                                Pending Registrations Notification
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('notifications.byType', 'sales.leads.low.percent.admin') }}"
                               class="{{ request()->route('type') == 'sales.leads.low.percent.admin' ? 'mm-active' : '' }}">
                                Low Leads Alerts
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.manual_data.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.manual_data.index') }}">
                                Manual Upload Data
                            </a>
                        </li>
                         <li class="{{ request()->routeIs('admin.hard_data.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.hard_data.index') }}">
                                Hard Data
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('old-students.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('old-students.index') }}">
                                Old Students
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('admin.closed-data.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.closed_data.index') }}">
                                Closed Data
                            </a>
                        </li>

                         <!-- <li>
                            <a class="{{ isChildActive('admin.enquiries.performance') }}"
                                href="{{ route('admin.enquiries.performance') }}">
                                Sale Activity
                            </a>
                        </li> -->
                         <!-- <li>
                            <a class="{{ isChildActive('assignments') }}"
                                href="{{ route('assignments.report') }}">
                                Sales Activity
                            </a>
                        </li> -->
                       <!--  <li>
                            <a class="{{ isChildActive('leads') }}"
                                href="{{ route('leads.import.history') }}">
                                Upload History
                            </a>
                        </li> -->
                    </ul>
                </li>
                {{-- Leads --}}
                <li class="{{ isParent(['passouts*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-database"></i>
                        <span class="nav-text">Passout Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['passouts*']) }}">
                        <li>
                            <a class="{{ isChildActive('passouts*') }}"
                                href="{{ route('passouts.index') }}">
                               Manage Passout Data
                            </a>
                        </li>
                                                
                    </ul>
                </li>

                 {{-- Trainers --}}
                <li class="{{ isParent(['trainers*','batches*','trainer-letters*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fas fa-chalkboard-teacher"></i>
                        <span class="nav-text">Mentor Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['trainers*','batches*','trainer-letters*']) }}">
                        {{-- Trainers --}}
                        <li class="{{ isParent(['trainers*']) }}">
                            <a href="{{ route('trainers.index') }}">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span class="nav-text">Mentors</span>
                            </a>
                            
                        </li>


                        {{-- Batches --}}
                        <li class="{{ isParent(['batches*']) }}">
                            <a href="{{ route('batches.index') }}">
                                <i class="fas fa-layer-group"></i>
                                <span class="nav-text">Batches</span>
                            </a>
                             
                        </li>
                        <li class="{{ isParent(['trainer-letters*']) }}">
                            <a href="{{ route('trainer-letters.index') }}">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span class="nav-text">Mentors Letters</span>
                            </a>
                            
                        </li>
                    </ul>
                </li>

                {{-- Student Main Admin --}}
                <li class="{{ isParent(['students*','certificates*','close_student*','student-evaluations*','fee.status','student-additional-letters*','student-accepted-letters*','admin.office-tests*','admin.office-online-tests*','student-custom-letters*','dropout.fee.status','admin.student_feedback*','student-generated-cvs*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-user-check"></i>
                        <span class="nav-text">Student Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['students*','certificates*','close_student*','student-evaluations*','fee.status','student-additional-letters*','student-accepted-letters*','admin.office-tests*','admin.office-online-tests*','student-custom-letters*','dropout.fee.status','admin.student_feedback*','student-generated-cvs*']) }}">
                        

                        
                        {{-- Students Confirmation --}}
                        <li class="{{ isParent(['students*']) }}">
                            <a  href="{{ route('students.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Students Confirmations</span>
                            </a>
                            
                        </li>

                        {{-- Certificates --}}
                        <li class="{{ isParent(['certificates*']) }}">
                            <a href="{{ route('certificates.index') }}">
                                <i class="fas fa-certificate"></i>
                                <span class="nav-text">Students Certifications</span>
                            </a>
                             
                        </li>

                        <li class="{{ request()->routeIs('admin.cr-students.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.cr-students.index') }}">
                                <i class="fas fa-file-signature"></i>
                                CR Students
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('intern-students.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('intern-students.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Intern Students
                            </a>
                        </li>

                         <li class="{{ request()->routeIs('admin.competitor-students.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.competitor-students.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Competitor Students
                            </a>
                        </li>

                        {{-- Close Student --}}
                        <li class="{{ isParent(['close_student*']) }}">
                            <a href="{{ route('close_student.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Close Students</span>
                            </a>
                             
                        </li>  

                        {{-- Dropout Student--}}
                        <li class="{{ isParent(['dropout-students*']) }}">
                            <a href="{{ route('dropout-students.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Dropout Students</span>
                            </a>
                             
                        </li>   
                         <li class="{{ isParent(['student-evaluations*']) }}">
                            <a href="{{ route('student-evaluations.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Students Evaluations</span>
                            </a>
                             
                        </li>    
                        <li class="{{ isParent(['dropout.fee.status']) }}">
                            <a href="{{ route('dropout.fee.status') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Dropout Fee Status</span>
                            </a>
                        </li>

                        <li class="{{ isParent(['fee.status']) }}">
                            <a href="{{ route('fee.status') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Payments (Fee) Status</span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('student-additional-letters*') }}"
                                href="{{ route('student-additional-letters.index') }}">
                                <i class="fas fa-file-signature"></i>
                                <span class="nav-text">Student & Intern Letters</span>
                            </a>
                        </li> 

                        <li>
                            <a class="{{ isChildActive('student-custom-letters*') }}"
                                href="{{ route('student-custom-letters.index') }}">
                                <i class="fas fa-file-signature"></i>
                                <span class="nav-text">Student Custom Letters</span>
                            </a>
                        </li>  

                        <li>
                            <a class="{{ isChildActive('student-accepted-letters*') }}"
                                href="{{ route('student-accepted-letters.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Accepted Letters
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('admin.office-tests.*') ? 'mm-active' : '' }}">
                            <a 
                                href="{{ route('admin.office-tests.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Student Office Exams
                            </a>
                        </li>

                        <!-- <li class="{{ request()->routeIs('admin.office-online-tests.*') ? 'mm-active' : '' }}"> -->
                        <li class="{{ request()->is('admin/office-online-tests*') ? 'mm-active' : '' }}">
                            <a 
                                href="{{ route('admin.office-online-tests.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Student Online Exams
                            </a>
                        </li> 

                        <li>
                            <a class="{{ isChildActive('admin.pending_request.index*') }}"
                                href="{{ route('admin.pending_request.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Registration Request
                            </a>
                        </li> 

                        <li>
                            <a class="{{ isChildActive('admin.student.leave*') }}"
                                href="{{ route('admin.student.leave.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Students Leaves
                            </a>
                        </li> 

                       <li>
                            <a class="{{ isChildActive('admin.student_feedback*') }}"
                               href="{{ route('admin.student_feedback.index') }}">
                                <i class="fas fa-comment-dots"></i>
                                Students Feedback
                            </a>
                        </li>  

                        <li class="{{ request()->route('type') == 'fee.pending.summary' ? 'mm-active' : '' }}">
                            <a href="{{ route('notifications.byType', 'fee.pending.summary') }}">
                                <i class="fas fa-file-signature"></i>
                                Fee Notification
                            </a>
                        </li> 
                        <li class="{{ request()->route('type') == 'bin.ready.summary' ? 'mm-active' : '' }}">
                            <a href="{{ route('notifications.byType', 'bin.ready.summary') }}">
                                <i class="fas fa-file-signature"></i>
                                BIN Ready Notification
                            </a>
                        </li> 
                        {{-- Student help desk start--}}               
                        {{-- Help Desk --}}
                            <li class="{{ request()->routeIs('admin.helpdesk.*') || isParent(['projects*','tutorials*','project-categories*']) ? 'mm-active' : '' }}">
                                <a class="has-arrow" href="javascript:void(0)">
                                    <i class="fas fa-pen-to-square"></i>
                                    <span class="nav-text">Student Help Desk</span>
                                </a>
                                <ul class="{{ request()->routeIs('admin.helpdesk.*') || showSubmenu(['projects*','tutorials*','project-categories*']) ? 'mm-show' : '' }}">
                                    <li>
                                        <a class="{{ isChildActive('project-categories*') }}"
                                           href="{{ route('project-categories.index') }}">
                                            <!-- <i class="fas fa-user-clock me-2"></i> -->
                                            Projects Categories
                                        </a>
                                    </li>
                                     <li>
                                        <a class="{{ isChildActive('projects*') }}"
                                           href="{{ route('projects.index') }}">
                                            <!-- <i class="fas fa-user-clock me-2"></i> -->
                                            Student Projects
                                        </a>
                                    </li>

                                    <li>
                                        <a class="{{ isChildActive('tutorials*') }}"
                                           href="{{ route('tutorials.index') }}">
                                            <!-- <i class="fas fa-bed me-2"></i> -->
                                           Student Tutorials
                                        </a>
                                    </li>

                                    @foreach($helpdeskCategories as $cat)

                                    <li class="{{ request()->get('category') == $cat->id ? 'mm-active' : '' }}">

                                        <a href="{{ route('admin.helpdesk.articles.index',['category'=>$cat->id]) }}">

                                            {{ $cat->name }}

                                        </a>

                                    </li>

                                    @endforeach
                                    <li class="{{ request()->routeIs('admin.helpdesk.categories.index.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.helpdesk.categories.index') }}">
                                            
                                            <span class="nav-text">Helpdesk Categories</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->routeIs('student-projects.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('student-projects.index') }}">
                                            <span class="nav-text">Projects</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->routeIs('student-project-assignments.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('student-project-assignments.index') }}">
                                            <span class="nav-text">Projects Assignments</span>
                                        </a>
                                    </li>

                                     <li class="{{ request()->routeIs('student-project-submissions.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('student-project-submissions.index') }}">
                                            <span class="nav-text">Projects Submissions</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->routeIs('student-project-reviews.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('student-project-reviews.index') }}">
                                            <span class="nav-text">Projects Reviews</span>
                                        </a>
                                    </li>

                                    <!--  <li class="{{ request()->routeIs('admin.student.cv-templates.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.student.cv-templates.index') }}">
                                            <span class="nav-text">CVs Templates</span>
                                        </a>
                                    </li> -->

                                    <li class="{{ request()->routeIs('student-generated-cvs*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('student-generated-cvs.index') }}">
                                            <span class="nav-text">Generated CVs</span>
                                        </a>
                                    </li>
                                    <li class="{{ request()->routeIs('student_ppt.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('student_ppt.index') }}">
                                            <span class="nav-text">Students PPT</span>
                                        </a>
                                    </li> 

                                   <!--  <li class="{{ request()->routeIs('admin.helpdesk.categories.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.helpdesk.articles.index') }}">
                                            
                                            <span class="nav-text">Articles</span>
                                        </a>
                                    </li> -->

                                   
                                </ul>
                            </li>
                        {{-- Student help desk end--}}   

                         {{-- Student Services --}}
                <li class="{{ isParent(['pgs*','part-time-jobs*','placement-companies*','placements*','references*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-tasks"></i>
                        <span class="nav-text">Student Services</span>
                    </a>
                    <ul class="{{ showSubmenu(['pgs*','part-time-jobs*','placement-companies*','placements*','references*']) }}">

                        <li>
                            <a class="{{ isChildActive('placement-companies*') }}"
                               href="{{ route('placement-companies.index') }}">
                                <!-- <i class="fas fa-building me-2"></i> -->
                                Placement Companies
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('part-time-jobs*') }}"
                               href="{{ route('part-time-jobs.index') }}">
                                <!-- <i class="fas fa-user-clock me-2"></i> -->
                                Part-Time Jobs Companies
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('pgs*') }}"
                               href="{{ route('pgs.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                                Paying Guest
                            </a>
                        </li>

                         {{-- Placement --}}
                        <li class="{{ isParent(['placements.*']) }}">
                            <a href="{{ route('placements.index') }}">
                                <!-- <i class="fa-solid fa-photo-film"></i> -->
                                <span class="nav-text">Placed Students</span>
                            </a>
                        </li>


                        {{-- References --}}
                        <li class="{{ isParent(['references.*']) }}">
                            <a href="{{ route('references.index') }}">
                                <!-- <i class="fas fa-address-book"></i> -->
                                <span class="nav-text"> Student References</span>
                            </a>
                            
                        </li>
                    </ul>
                </li>              
                    </ul>
                </li>


                 

               
               <!--  <li class="{{ isParent(['admin.helpdesk.*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Helpdesk</span>
                    </a>
                    <ul class="{{ showSubmenu(['admin.helpdesk.*']) }}">
                        
                    </ul>
                </li> -->

                {{-- Joined Students --}}
                <li class="{{ isParent(['joined_students*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Joined Students</span>
                    </a>
                    <ul class="{{ showSubmenu(['joined_students*']) }}">
                        
                        <li>
                            <a class="{{ isChildActive('admin.joined_students.index') }}"
                                href="{{ route('admin.joining_students.index') }}">
                                Joined Students Lists
                            </a>
                        </li>
                    </ul>
                </li>
                    
                    {{-- Verify Students --}}
                <li class="{{ isParent(['verify-students*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Verify Students</span>
                    </a>
                    <ul class="{{ showSubmenu(['verify-students*']) }}">
                        <li>
                            <a class="{{ isChildActive('verify-students-index.index') }}"
                                href="{{ route('verify-students-index.index') }}">
                                Verify Students Link
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('verify-students.index') }}"
                                href="{{ route('verify-students.index') }}">
                                Verify Students Lists
                            </a>
                        </li>
                    </ul>
                </li>

                  
           

                 {{-- Attendence --}}
                <!-- <li class="{{ isParent(['attendance.employees']) }}">
                    <a href="{{ route('attendance.employees') }}">
                        <i class="fa-regular fa-file-lines"></i>
                        <span class="nav-text">Employee Attendence </span>
                    </a>
                </li> -->

                {{-- HR Management --}}
                <li class="{{ isParent(['attendance*','employees*','letters*','salary-slips*','accepted-letters*','managements_letters*','jd*','admin.visitor_records*','admin.interview_candidates*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fa-regular fa-file-lines"></i>
                        <span class="nav-text">HR Management </span>
                    </a>
                    <ul class="{{ showSubmenu(['attendance*','employees*','letters*','salary-slips*','accepted-letters*','managements_letters*','jd*','admin.visitor_records*','admin.interview_candidates*']) }}">
                        <li>
                            <a class="{{ isChildActive('employees*') }}"
                                href="{{ route('employees.index') }}">
                                Employees Lists 
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('attendance*') }}"
                                href="{{ route('attendance.employees') }}">
                                Employees Attendence 
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.employee-work-reports.index') }}"
                               class="{{ request()->routeIs('admin.employee-work-reports.index') ? 'mm-active' : '' }}">
                                Employees Task Report
                            </a>
                        </li>
                        
                         <li>
                            <a class="{{ isChildActive('letters*') }}"
                                href="{{ route('letters.index') }}">
                                Emp Official Letters
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('managements_letters*') }}"
                                href="{{ route('managements_letters.index') }}">
                                Management Official Letters
                            </a>
                        </li>
                        

                         <li>
                            <a class="{{ isChildActive('accepted-letters*') }}"
                                href="{{ route('accepted-letters.index') }}">
                                Emp Signed Letters
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('salary-slips*') }}"
                                href="{{ route('salary-slips.index') }}">
                                Emp Salary Slips
                            </a>
                        </li>

                         <li>
                            <a class="{{ isChildActive('jd.*') }}"
                                href="{{ route('jd.index') }}">
                                Job Desciptions
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('admin.employee.leave*') }}"
                                href="{{ route('admin.employee.leave.index') }}">
                                Employees Leaves
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('admin.visitor_records*') }}"
                                href="{{ route('admin.visitor_records.index') }}">
                                Visitor's Record
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('admin.interview_candidates*') }}"
                                href="{{ route('admin.interview_candidates.index') }}">
                                Interview Candidates
                            </a>
                        </li>
                        
                         {{-- Interviews --}}
                <li class="{{ isParent(['technologies.*','interview-questions.practice','interview-questions*','interviews*','cvs*','daily-interviews*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Interviews</span>
                    </a>
                    <ul class="{{ showSubmenu(['technologies.*','interview-questions.practice','interview-questions*','interviews*','cvs*','daily-interviews*']) }}">
                        <li>
                            <a class="{{ isChildActive('technologies*') }}"
                                href="{{ route('technologies.index') }}">
                                Technologies
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('interview-questions*') }}"
                                href="{{ route('interview-questions.index') }}">
                                Interview Questions
                            </a>
                        </li>

                         <li>
                            <a class="{{ isChildActive('interview-questions.practice') }}"
                                href="{{ route('interview-questions.practice') }}">
                                Interview Q&As
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('interviews*') }}"
                                href="{{ route('interviews.index') }}">
                                Candidates
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('cvs*') }}"
                               href="{{ route('cvs.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                                CVs or Resumes
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('daily-interviews*') }}"
                               href="{{ route('daily-interviews.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                                Daily Interview Schedules
                            </a>
                        </li>
                        <li class="{{ request()->route('type') == 'admin.interviews.today' ? 'mm-active' : '' }}">
                            <a href="{{ route('notifications.byType', 'admin.interviews.today') }}">
                                Today Interviews Notification
                            </a>
                        </li>
                    </ul>
                </li>

                         
                    </ul>
                </li>

                 

                 
                <li class="{{ isParent(['student.events*','college.events*','upcoming-events*','employee.events.*','company_ppt*','brochures*','company_profile*','scanners*','letter-templates*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fas fa-chalkboard-teacher"></i>
                        <span class="nav-text">Company Uses</span>
                    </a>
                    <ul class="{{ showSubmenu(['student.events*','college.events*','upcoming-events*','employee.events.*','company_ppt*','brochures*','company_profile*','scanners*','letter-templates*']) }}">
                        
                        <li>
                            <a class="{{ isChildActive('upcoming-events.*') }}"
                               href="{{ route('upcoming-events.index') }}">
                              Upcoming Events
                            </a>
                        </li>
                     {{-- College Events --}}
                        <li>
                            <a class="{{ isChildActive('college.events.*') }}"
                               href="{{ route('college.events.index') }}">
                                 College Memory Events
                            </a>
                        </li>

                        {{-- Student Events --}}
                        <li>
                            <a class="{{ isChildActive('student.events.*') }}"
                               href="{{ route('student.events.index') }}">
                               Student Memory  Events
                            </a>
                        </li>

                        {{-- Employee Events --}}
                        <li>
                            <a class="{{ isChildActive('employee.events.*') }}"
                               href="{{ route('employee.events.index') }}">
                              Employee  Memory  Events
                            </a>
                        </li>

                        
                         {{-- Brochures --}}

                    <li class="{{ isParent(['brochures.*']) }}">
                        <a href="{{ route('brochures.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Manage Brochures</span>
                        </a>
                    </li>
                     {{-- Brochures --}}
                    <li class="{{ isParent(['company_profile*']) }}">
                        <a href="{{ route('company_profile.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Company Profile Manage</span>
                        </a>
                    </li>

                    <li class="{{ isParent(['company_ppt.*']) }}">
                        <a href="{{ route('company_ppt.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Company PPT Manage</span>
                        </a>
                    </li>
                    <li class="{{ isParent(['scanners*']) }}">
                        <a href="{{ route('scanners.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Social Share Scanners</span>
                        </a>
                    </li>  

                    <li class="{{ isParent(['letter-templates*']) }}">
                        <a href="{{ route('letter-templates.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Default Letters Template</span>
                        </a>
                    </li>  
                    <li class="{{ request()->route('type') == 'upcoming.event' ? 'mm-active' : '' }}">
                        <a href="{{ route('notifications.byType', 'upcoming.event') }}">
                            Upcoming Events Notification
                        </a>
                    </li>                      
                    </ul>
                </li>


                 {{-- Ads Management --}}
                <li class="{{ isParent(['internship-registrations*','pages*','services-registrations*','products-registrations*','single-product-registrations*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Ads Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['internship-registrations*','pages*','services-registrations*','products-registrations*','single-product-registrations*']) }}">
                        <li>
                            <a class="{{ isChildActive('pages.*') }}"
                                href="{{ route('pages.index') }}">
                                Ads Pages
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('internship-registrations*') }}"
                                href="{{ route('internship-registrations.index') }}">
                                Internship Entries
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('services-registrations*') }}"
                                href="{{ route('services-registrations.index') }}">
                                Services Entries
                            </a>
                        </li>
                        
                        <li>
                            <a class="{{ isChildActive('products-registrations*') }}"
                                href="{{ route('products-registrations.index') }}">
                                Products Entries
                            </a>
                        </li>
                        
                        <li>
                            <a class="{{ isChildActive('single-product-registrations*') }}"
                                href="{{ route('single-product-registrations.index') }}">
                                Single Products Entries
                            </a>
                        </li>
                        
                         <li class="{{ request()->routeIs('testimonials.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('testimonials.index') }}">
                                Testimonials
                            </a>
                        </li>
                         
                    </ul>
                </li>

                 <li class="{{ isParent(['admin.form-entries.*','admin.gmail*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Gmail</span>
                    </a>
                    <ul class="{{ showSubmenu(['admin.form-entries.*','admin.gmail*']) }}">
                        <li class="{{ request()->routeIs('admin.form-entries.*') ? 'mm-active' : '' }}">
                          <a href="{{ route('admin.form-entries.index') }}">
                              <i class="fas fa-file-alt"></i>
                              <span class="nav-text">Gmail Form Entries</span>
                          </a>
                        </li>
                        <li class="{{ isParent(['admin.gmail*']) }}">

                            <a href="{{ route('admin.gmail.index') }}">

                                <i class="fas fa-envelope"></i>

                                <span class="nav-text">Gmail (Queries & HR)</span>

                            </a>

                        </li>
                    </ul>
                </li>

                 {{-- Gmail Form Entries --}}
                
                       

                {{-- Blocked Numbers --}}
                <li class="{{ isParent(['blocked-numbers.*']) }}">
                    <a href="{{ route('admin.blocked-numbers.index') }}">
                        <i class="fas fa-certificate"></i>
                        <span class="nav-text">Blocked Numbers</span>
                    </a>
                     
                </li>

                {{-- Security --}}
                <li class="{{ isParent(['admin.blocked-ips.*','admin.system-activity*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Security</span>
                    </a>
                    <ul class="{{ showSubmenu(['admin.blocked-ips.*','admin.system-activity*']) }}">
                        <li class="{{ request()->routeIs('admin.blocked-ips.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.blocked-ips.index') }}">
                                <i class="fas fa-ban"></i>
                                <span class="nav-text">Blocked IPs</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.allowed-ips.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.allowed-ips.index') }}">
                                <i class="fas fa-check-circle"></i>
                                <span class="nav-text">Allowed IPs (Script Access)</span>
                            </a>
                        </li>

                        {{-- System Activity (logins, page views, IP) --}}
                        <li class="{{ request()->routeIs('admin.system-activity') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.system-activity') }}">
                                <i class="fas fa-history"></i>
                                <span class="nav-text">Activity</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="{{ isParent(['payment-upi-accounts*']) }}">
                    <a href="{{ route('payment-upi-accounts.index') }}">
                        <i class="fas fa-qrcode"></i>
                        <span class="nav-text">Payment UPI Setup</span>
                    </a>
                </li>
                 {{-- Users --}}

                 <li class="{{ isParent(['users*']) }}">
                    <a href="{{ route('users.index') }}">
                         <i class="fas fa-users"></i>
                        <span class="nav-text">User Management</span>
                    </a>
                </li>
                <li class="{{ isParent(['finance*']) }}">
                    <a href="{{ route('finance.index') }}">
                         <i class="fas fa-users"></i>
                        <span class="nav-text">Finanace Tabs</span>
                    </a>
                </li>

                 {{-- Finance --}}
                <li class="{{ isParent(['office-expenses*','pantry-expenses*','event-expenses*','travel-expenses*','office-assets*','recharges*','visiting-cards*','office-paper-expenses*','tea-pantry-expenses*','office-cleaning-expenses*','office-accessories-expenses*','office-cleaning-expenses*','office-accessories-expenses*','sims*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-coins"></i>
                        <span class="nav-text">Finance Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['office-expenses*','pantry-expenses*','event-expenses*','travel-expenses*','office-assets*','recharges*','visiting-cards*','office-paper-expenses*','tea-pantry-expenses*','office-cleaning-expenses*','office-accessories-expenses*','office-cleaning-expenses*','office-accessories-expenses*','sims*']) }}">
                        <li>
                            <a class="{{ isChildActive('office-expenses*') }}"
                               href="{{ route('office-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Electricty Bill
                            </a>
                        </li>
                         <li>
                            <a class="{{ isChildActive('pantry-expenses*') }}"
                               href="{{ route('pantry-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Pantry Expenses
                            </a>
                        </li>
                         
                         <li>
                            <a class="{{ isChildActive('office-paper-expenses*') }}"
                               href="{{ route('office-paper-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Paper Expenses
                            </a>
                        </li>
                        
                         <li>
                            <a class="{{ isChildActive('tea-pantry-expenses*') }}"
                               href="{{ route('tea-pantry-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Tea Pantry Expenses
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('office-cleaning-expenses*') }}"
                               href="{{ route('office-cleaning-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Cleaning Expenses
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('office-accessories-expenses*') }}"
                               href="{{ route('office-accessories-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Accessories Expenses
                            </a>
                        </li>
                        

                         <li>
                            <a class="{{ isChildActive('event-expenses*') }}"
                               href="{{ route('event-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Events Expenses
                            </a>
                        </li>

                         <li>
                            <a class="{{ isChildActive('travel-expenses*') }}"
                               href="{{ route('travel-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Travel Expenses
                            </a>
                        </li>

                         <li>
                            <a class="{{ isChildActive('office-assets*') }}"
                               href="{{ route('office-assets.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Asset Expenses
                            </a>
                        </li>

                        <li>
                            <a class="{{ isChildActive('recharges*') }}"
                               href="{{ route('recharges.index') }}">
                                <!-- <i class="fas fa-building me-2"></i> -->
                                Recharges
                            </a>
                        </li>

                         <li class="{{ isParent(['visiting-cards*']) }}">
                            <a href="{{ route('visiting-cards.index') }}">
                                <!-- <i class="fa-regular fa-file-lines"></i> -->
                                <span class="nav-text">Visiting Cards</span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ isChildActive('sims*') }}"
                               href="{{ route('sims.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Sims
                            </a>
                        </li>


                         
                    </ul>
                </li>

                
                <li>
                    <a href="{{ route('admin.message.setup_whatsapp') }}">
                        <i class="fab fa-whatsapp text-success fs-5"></i>
                        <span class="nav-text">Setup WhatsApp</span>
                    </a>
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

