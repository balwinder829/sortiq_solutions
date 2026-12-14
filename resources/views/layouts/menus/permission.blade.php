             @if(auth()->guard('web')->check())
               @hasanyrole('Manager|HR|Custom')

                     <li class="nav-label first"></li>
                    @canany(['dashboard.view'])
                        {{-- Dashboard --}}
                        <li class="{{ isParent(['dashboard','analytics.index']) }}">
                            <a class="has-arrow" href="javascript:void(0)">
                                <i class="fas fa-tachometer-alt"></i>
                                <span class="nav-text">Dashboard</span>
                            </a>
                            <ul class="{{ showSubmenu(['dashboard']) }}">
                                @can('dashboard.view')<li>
                                    <a class="{{ isChildActive('dashboard') }}"
                                        href="{{ route('dashboard') }}">
                                        Dashboard Overview
                                    </a>
                                </li>
                                @endcan
                                 
                            </ul>
                        </li>
                        @endcanany

                        {{-- Analytics --}}
                        @can('all_analytics.view')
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
                @endcan

                        @can('sessions.view')
                            {{-- Sessions --}}
                            <li class="{{ isParent(['sessions*']) }}">
                                <a class="" href="{{ route('sessions.index') }}">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span class="nav-text">Sessions</span>
                                </a>
                                 
                            </li>
                        @endcan

                        @can('courses.view')
                         {{-- Courses --}}
                        <li class="{{ isParent(['courses*']) }}">
                            <a  href="{{ route('courses.index') }}">
                                <i class="fas fa-book"></i>
                                <span class="nav-text">Technologies</span>
                            </a>
                             
                        </li>

                        @endcan
                        @canany(['states.view','districts.view'])

                        <li class="{{ isParent(['states*','districts*']) }}">
                            <a href="{{ route('states.index') }}">
                                <i class="fas fa-university"></i>
                                <span class="nav-text">Colleges Locations</span>
                            </a>
                        </li>

                        @endcanany 

                    @canany(['colleges.view','mous.view','hods.view','tests.view','offline_tests.view','test_categories.view','external_attendance.view','test_analytics.view','student_test_technical.view','student_test_machine_round.view','student_final_students.view'])
                        {{-- Colleges --}}

                        <li class="{{ isParent(['colleges*','mous*', 'hods*','tests*']) }}">
                            <a class="has-arrow" href="javascript:void(0)">
                                 <i class="fas fa-university"></i>
                                <span class="nav-text">Colleges</span>
                            </a>
                            <ul class="{{ showSubmenu(['colleges*','mous*', 'hods*','tests*']) }}">
                               {{-- Colleges --}}
                               @can('colleges.view')
                                <li class="{{ isParent(['colleges*']) }}">
                                    <a href="{{ route('colleges.index') }}">
                                       
                                        <span class="nav-text">Colleges</span>
                                    </a>
                                     
                                </li>
                                @endcan
                                @can('mous.view')
                                <li>
                                    <a class="{{ isChildActive('mous*') }}"
                                        href="{{ route('mous.index') }}">
                                        College MoU
                                    </a>
                                </li> 
                                @endcan
                                @can('hods.view')
                                <li>
                                    <a class="{{ isChildActive('hods*') }}"
                                       href="{{ route('hods.index') }}">
                                        <!-- <i class="fas fa-bed me-2"></i> -->
                                       College Authority
                                    </a>
                                </li>
                                @endcan  
                                 @canany(['tests.view','offline_tests.view','test_categories.view','external_attendance.view','test_analytics.view','student_test_technical.view','student_test_machine_round.view','student_final_students.view'])
                                <li class="{{ isParent(['tests.*','admin.offline-tests*','test-categories.*']) }}">
                                    <a class="has-arrow" href="javascript:void(0)">
                                        <i class="fas fa-pen-to-square"></i>
                                        <span class="nav-text">College Exams</span>
                                    </a>
                                    <ul class="{{ showSubmenu(['tests*','test-categories.*']) }}">

                                         @can('test_categories.view')
                                        <li>
                                            <a class="{{ isChildActive('test-categories.*') }}"
                                                href="{{ route('test-categories.index') }}">
                                                Exam Category
                                            </a>
                                        </li>
                                        @endcan  

                                        <li>
                                            <a class="{{ isChildActive('attendance-test-options.*') }}"
                                                href="{{ route('admin.attendance-test-options.index') }}">
                                                Non Coding
                                            </a>
                                        </li> 
                                        
                                        @can('tests.view')
                                        <li>
                                            <a class="{{ isChildActive('tests.*') }}"
                                                href="{{ route('admin.tests.index') }}">
                                                Online Exams
                                            </a>
                                        </li>
                                        @endcan

                                        @can('student_test_technical.view')
                                        <li>
                                        <a class="{{ request()->is('admin/technical-round*') ? 'mm-active' : '' }}"
                                           href="{{ route('admin.technical-round.index') }}">
                                            Technical Round
                                        </a>
                                    </li>
                                    @endcan
                                    @can('student_test_machine_round.view')
                                    <li>
                                        <a class="{{ request()->is('admin/machine-round*') ? 'mm-active' : '' }}"
                                           href="{{ route('admin.machine-round.index') }}">
                                            Machine Round
                                        </a>
                                    </li>
                                    @endcan

                                    @php
                                        $isFinalStudentsActive =
                                            request()->routeIs('admin.final-students.*') ||
                                            request()->is('admin/final-students*');
                                    @endphp
                                    @can('student_final_students.view')
                                    
                                    <li class="{{ $isFinalStudentsActive ? 'mm-active' : '' }}">
                                        <a class="{{ $isFinalStudentsActive ? 'mm-active' : '' }}"
                                           href="{{ route('admin.final-students.index') }}">
                                            Final Students
                                        </a>
                                    </li>
                                    @endcan

                                        @can('external_attendance.view')
                                        <li class="{{ request()->routeIs('admin.external-attendance.*') ? 'mm-active' : '' }}">
                                            <a href="{{ route('admin.external-attendance.index') }}">
                                                Attendance
                                            </a>
                                        </li>
                                        @endcan
                                        

                                        @can('test_analytics.view')
                                        <li class="{{ request()->routeIs('admin.test.analytics') ? 'mm-active' : '' }}">
                                            <a href="{{ route('admin.test.analytics') }}">
                                                Test Analytics
                                            </a>
                                        </li>
                                         @endcan
                                        
                                         <!-- @can('offline_tests.view')

                                         <li>
                                            <a class="{{ isChildActive('admin.offline-tests.index') }}"
                                                href="{{ route('admin.offline-tests.index') }}">
                                                Offline Exams
                                            </a>
                                        </li>
                                        @endcan   --> 
                                    </ul>
                                </li>
                                @endcanany
                                                                       
                            </ul>
                        </li>
                        @endcanany

                         @canany(['workshop.view','college_emails.view','college_calls.view','seminar_registration.view'])
                        {{-- Workshop --}}

                        <li class="{{ isParent([ 'workshops*','admin.college-emails*', 'admin.college-calls*']) }}">
                            <a class="has-arrow" href="javascript:void(0)">
                                 <i class="fas fa-university"></i>
                                <span class="nav-text">Workshop</span>
                            </a>
                            <ul class="{{ showSubmenu(['workshops*','admin.college-emails*', 'admin.college-calls*']) }}">  
                                @can('workshop.view')
                                <li class="{{ isParent(['workshops*']) }}">
                                    <a href="{{ route('workshops.index') }}">
                                        <!-- <i class="fa-regular fa-file-lines"></i> -->
                                        <span class="nav-text">Workshops</span>
                                    </a>
                                </li> 
                                @endcan 

                                @can('college_emails.view')
                                <li>
                                    <a class="{{ isChildActive('admin.college-emails*') }}"
                                       href="{{ route('admin.college-emails.index') }}">
                                        <!-- <i class="fas fa-bed me-2"></i> -->
                                      Colleges Emails Records
                                    </a>
                                </li> 
                                @endcan

                                @can('college_calls.view')
                                <li>
                                    <a class="{{ isChildActive('admin.college-calls*') }}"
                                       href="{{ route('admin.college-calls.index') }}">
                                        <!-- <i class="fas fa-bed me-2"></i> -->
                                      Colleges Calls Records
                                    </a>
                                </li> 
                                @endcan   
                                @can('seminar_registration.view')
                                <li class="{{ isParent(['admin.seminar-registration*']) }}">
                                    <a href="{{ route('admin.seminar-registration.index') }}">
                                        <!-- <i class="fa-regular fa-file-lines"></i> -->
                                        <span class="nav-text">Seminar Registrations</span>
                                    </a>
                                </li> 
                                @endcan                                    
                            </ul>
                        </li>
                        @endcanany

                          {{-- Tests --}}

                

                @canany(['enquiries.view','salespersons.view','calls.view','registrations.view','manual_data.view','hard_data.view'])
                 {{-- Leads --}}
                <li class="{{ isParent(['enquiries*','admin.enquiries.dashboard','salespersons*','admin.enquiries.performance','registrations*','admin.calls']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-database"></i>
                        <span class="nav-text">Sales Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['enquiries*','admin.enquiries.dashboard','salespersons','admin.enquiries.performance','registrations*','admin.calls']) }}">
                       
                       @can('enquiries.view') <li>
                            <a class="{{ isChildActive('enquiries*') }}"
                                href="{{ route('enquiries.index') }}">
                               Manage  Sales Data
                            </a>
                        </li>
                         @endcan  
                        @can('salespersons.view')
                        <li>
                            <a class="{{ isChildActive('salespersons*') }}"
                                href="{{ route('salespersons.list') }}">
                                Sales Teams
                            </a>
                        </li>
                         @endcan   
                        @can('calls.view')
                        <li>
                            <a class="{{ isChildActive('admin.calls') }}"
                                href="{{ route('admin.calls') }}">
                                Team Status
                            </a>
                        </li>
                         @endcan   
                        @can('registrations.view')
                        <li>
                            <a class="{{ isChildActive('registrations*') }}"
                                href="{{ route('registrations.index') }}">
                                Pending Registrations
                            </a>
                        </li>
                         @endcan   

                         @can('manual_data.view')
                        <li class="{{ request()->routeIs('admin.manual_data.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.manual_data.index') }}">
                                Manual Upload Data
                            </a>
                        </li>
                        @endcan

                        @can('hard_data.view')
                        <li class="{{ request()->routeIs('admin.hard_data.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.hard_data.index') }}">
                                Hard Data
                            </a>
                        </li>
                        @endcan

                        @can('old_students.view')
                        <li class="{{ request()->routeIs('old-students.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('old-students.index') }}">
                                Old Students
                            </a>
                        </li>
                        @endcan
 
                    </ul>
                </li>
                @endcanany

                @canany(['passouts.view'])
                <li class="{{ isParent(['passouts*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-database"></i>
                        <span class="nav-text">Passout Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['passouts*']) }}">
                        @can('passouts.view')
                        <li>
                            <a class="{{ isChildActive('passouts*') }}"
                                href="{{ route('passouts.index') }}">
                               Manage Passout Data
                            </a>
                        </li>
                        @endcan   
                                                
                    </ul>
                </li>
                @endcanany

                @canany(['mentors.view','batches.view'])
                 {{-- Trainers --}}
                <li class="{{ isParent(['trainers*','batches*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fas fa-chalkboard-teacher"></i>
                        <span class="nav-text">Mentor Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['trainers*','batches*']) }}">
                        {{-- Trainers --}}
                        @can('mentors.view')
                        <li class="{{ isParent(['trainers*']) }}">
                            <a href="{{ route('trainers.index') }}">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span class="nav-text">Mentors</span>
                            </a>
                            
                        </li>
                        @endcan   

                        {{-- Batches --}}
                        @can('batches.view')
                        <li class="{{ isParent(['batches*']) }}">
                            <a href="{{ route('batches.index') }}">
                                <i class="fas fa-layer-group"></i>
                                <span class="nav-text">Batches</span>
                            </a>
                             
                        </li>
                        @endcan   
                    </ul>
                </li>
                @endcanany



                @canany(['students.view','certificates.view','close_students.view','student_evaluations.view','fee_status.view','student_letters.view','students_office_test.view','student_request.view','online_exam.view','student_leave.view','projects.view','tutorials.view','latest_tech_articles.view','seo_tips.view','interview_preparation_blogs.view','cpanel_explanation.view','hosting.view','faqs_section.view','helpdesk_categories.view','student_projects.view','student_project_assignments.view','student_project_submissions.view','student_project_reviews.view','cv_templates.view','student_cvs.view','student_ppt.view','placement_companies.view','part_time_jobs.view','pgs.view','placements.view','references.view','intern_students.view'])
                {{-- Student Main Admin --}}
                <li class="{{ isParent(['students*','certificates*','close_student*','student-evaluations*','fee.status','student-additional-letters*','admin.office-tests*', 'dropout.fee.status','student-generated-cvs*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-user-check"></i>
                        <span class="nav-text">Student Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['students*','certificates*','close_student*','student-evaluations*','fee.status','student-additional-letters*','admin.office-tests*', 'dropout.fee.status','student-generated-cvs*']) }}">
                        

                        
                        {{-- Students Confirmation --}}
                         @can('students.view')
                        <li class="{{ isParent(['students*']) }}">
                            <a  href="{{ route('students.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Students Confirmations</span>
                            </a>
                            
                        </li>
                        @endcan   
                        {{-- Certificates --}}
                         @can('certificates.view')
                        <li class="{{ isParent(['certificates*']) }}">
                            <a href="{{ route('certificates.index') }}">
                                <i class="fas fa-certificate"></i>
                                <span class="nav-text">Students Certifications</span>
                            </a>
                             
                        </li>
                        @endcan   

                        @can('intern_students.view')
                        <li class="{{ request()->routeIs('intern-students.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('intern-students.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Intern Students
                            </a>
                        </li>
                        @endcan 
                        {{-- Certificates --}}
                         @can('close_students.view')
                        <li class="{{ isParent(['close_student*']) }}">
                            <a href="{{ route('close_student.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Close Students</span>
                            </a>
                             
                        </li>
                        @endcan  

                         

                        {{-- Certificates --}}
                         @can('dropout_students.view')
                        <li class="{{ isParent(['dropout-students*']) }}">
                            <a href="{{ route('dropout-students.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Dropout Students</span>
                            </a>
                             
                        </li>
                        @endcan      
                         @can('student_evaluations.view')
                         <li class="{{ isParent(['student-evaluations*']) }}">
                            <a href="{{ route('student-evaluations.index') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Students Report Card</span>
                            </a>
                             
                        </li> 
                        @endcan      
                         @can('fee_status.view')
                        <li class="{{ isParent(['dropout.fee.status']) }}">
                            <a href="{{ route('dropout.fee.status') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Dropout Fee Status</span>
                            </a>
                        </li>
                        @endcan 

                        @can('fee_status.view')
                        <li class="{{ isParent(['fee.status']) }}">
                            <a href="{{ route('fee.status') }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Payments (Fee) Status</span>
                            </a>
                        </li>
                        @endcan  

                         @can('student_letters.view')
                        <li>
                            <a class="{{ isChildActive('student-additional-letters*') }}"
                                href="{{ route('student-additional-letters.index') }}">
                                <i class="fas fa-file-signature"></i>
                                <span class="nav-text">Student & Intern Letters</span>
                            </a>
                        </li>
                        @endcan  

                        @can('accepted_letter.view')
                        <li>
                            <a class="{{ isChildActive('student-accepted-letters*') }}"
                                href="{{ route('student-accepted-letters.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Accepted Letters
                            </a>
                        </li>
                        @endcan 
                        @can('students_office_test.view')
                        <li>
                            <a class="{{ isChildActive('admin.office-tests*') }}"
                                href="{{ route('admin.office-tests.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Student Office Exams
                            </a>
                        </li>
                        @endcan

                        @can('online_exam.view')
                        <li>
                            <a class="{{ isChildActive('admin.office-online-tests*') }}"
                                href="{{ route('admin.office-online-tests.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Student Online Exams
                            </a>
                        </li> 


                        @endcan   
                        @can('student_request.view')
                        <li>
                            <a class="{{ isChildActive('admin.pending_request.index*') }}"
                                href="{{ route('admin.pending_request.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Registration Request
                            </a>
                        </li> 
                        @endcan    
                         @can('student_leave.view')
                        <li>
                            <a class="{{ isChildActive('admin.student.leave*') }}"
                                href="{{ route('admin.student.leave.index') }}">
                                <i class="fas fa-file-signature"></i>
                                Students Leaves
                            </a>
                        </li>   
                         @endcan

                          {{-- Help Desk --}}
                 @canany(['projects.view','tutorials.view','latest_tech_articles.view','seo_tips.view','interview_preparation_blogs.view','cpanel_explanation.view','hosting.view','faqs_section.view','helpdesk_categories.view','student_projects.view','student_project_assignments.view','student_project_submissions.view','student_project_reviews.view','cv_templates.view','student_cvs.view','student_ppt.view'])
                <li class="{{ request()->routeIs('admin.helpdesk.*') || isParent(['projects*','tutorials*']) ? 'mm-active' : '' }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Student Help Desk</span>
                    </a>
                    <ul class="{{ request()->routeIs('admin.helpdesk.*') || showSubmenu(['projects*','tutorials*']) ? 'mm-show' : '' }}">
                        @can('projects.view')
                         <li>
                            <a class="{{ isChildActive('projects*') }}"
                               href="{{ route('projects.index') }}">
                                <!-- <i class="fas fa-user-clock me-2"></i> -->
                                Student Projects
                            </a>
                        </li>
                         @endcan   
                         @can('tutorials.view')
                        <li>
                            <a class="{{ isChildActive('tutorials*') }}"
                               href="{{ route('tutorials.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                               Student Tutorials
                            </a>
                        </li>
                         @endcan  
                        
                        @foreach($helpdeskCategories as $cat)

                            @can($cat->slug.'.view')
                                <li class="{{ request()->get('category') == $cat->id ? 'mm-active' : '' }}">
                                    <a href="{{ route('admin.helpdesk.articles.index',['category'=>$cat->id]) }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @endcan

                        @endforeach

                        @can('helpdesk_categories.view')
                        <li class="{{ request()->routeIs('admin.helpdesk.categories.index.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.helpdesk.categories.index') }}">
                                
                                <span class="nav-text">Helpdesk Categories</span>
                            </a>
                        </li>
                        @endcan
                        @can('student_projects.view')
                        <li class="{{ request()->routeIs('student-projects.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('student-projects.index') }}">
                                <span class="nav-text">Projects</span>
                            </a>
                        </li>
                        @endcan
                        @can('student_project_assignments.view')
                        <li class="{{ request()->routeIs('student-project-assignments.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('student-project-assignments.index') }}">
                                <span class="nav-text">Projects Assignments</span>
                            </a>
                        </li>
                        @endcan
                        @can('student_project_submissions.view')
                         <li class="{{ request()->routeIs('student-project-submissions.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('student-project-submissions.index') }}">
                                <span class="nav-text">Projects Submissions</span>
                            </a>
                        </li>
                        @endcan
                        @can('student_project_reviews.view')
                        <li class="{{ request()->routeIs('student-project-reviews.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('student-project-reviews.index') }}">
                                <span class="nav-text">Projects Reviews</span>
                            </a>
                        </li>
                        @endcan
                        @can('cv_templates.view')
                         <!-- <li class="{{ request()->routeIs('admin.student.cv-templates.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.student.cv-templates.index') }}">
                                <span class="nav-text">CVs Templates</span>
                            </a>
                        </li> -->
                        @endcan
                        @can('student_cvs.view')
                        <li class="{{ request()->routeIs('student-generated-cvs.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('student-generated-cvs.index') }}">
                                <span class="nav-text">Generated CVs</span>
                            </a>
                        </li> 
                        @endcan 

                        @can('student_ppt.view')
                        <li class="{{ request()->routeIs('student_ppt.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('student_ppt.index') }}">
                                <span class="nav-text">Students PPT</span>
                            </a>
                        </li> 
                        @endcan                      
                    </ul>
                </li>
                @endcanany    

                {{-- services start--}}           

                 @canany(['placement_companies.view','part_time_jobs.view','pgs.view','placements.view','references.view'])
                {{-- Leads --}}
                <li class="{{ isParent(['pgs*','part-time-jobs*','placement-companies*','placements*','references*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-tasks"></i>
                        <span class="nav-text">Student Services</span>
                    </a>
                    <ul class="{{ showSubmenu(['pgs*','part-time-jobs*','placement-companies*','placements*','references*']) }}">

                         @can('placement_companies.view')
                        <li>
                            <a class="{{ isChildActive('placement-companies*') }}"
                               href="{{ route('placement-companies.index') }}">
                                <!-- <i class="fas fa-building me-2"></i> -->
                                Placement Companies
                            </a>
                        </li>
                            @endcan   
                         @can('part_time_jobs.view')
                        <li>
                            <a class="{{ isChildActive('part-time-jobs*') }}"
                               href="{{ route('part-time-jobs.index') }}">
                                <!-- <i class="fas fa-user-clock me-2"></i> -->
                                Part-Time Jobs Companies
                            </a>
                        </li>
                        @endcan   
                         @can('pgs.view')
                        <li>
                            <a class="{{ isChildActive('pgs*') }}"
                               href="{{ route('pgs.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                                Paying Guest
                            </a>
                        </li>
                        @endcan   
                         @can('placements.view')
                         {{-- Placement --}}
                        <li class="{{ isParent(['placements.*']) }}">
                            <a href="{{ route('placements.index') }}">
                                <!-- <i class="fa-solid fa-photo-film"></i> -->
                                <span class="nav-text">Placed Students</span>
                            </a>
                        </li>
                        @endcan   
                         @can('references.view')

                        {{-- References --}}
                        <li class="{{ isParent(['references.*']) }}">
                            <a href="{{ route('references.index') }}">
                                <!-- <i class="fas fa-address-book"></i> -->
                                <span class="nav-text"> Student References</span>
                            </a>
                            
                        </li>
                        @endcan  
                    </ul>
                </li>
                @endcanany

                {{-- services end--}}           
                    </ul>
                </li>   
                @endcanany
                

        

                

                {{-- Joined Students --}}

                @canany(['joined_students.view'])
                <li class="{{ isParent(['joined_students*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Joined Students</span>
                    </a>
                    <ul class="{{ showSubmenu(['joined_students*']) }}">
                          
                            
                         @can('joined_students.view')
                        <li>
                            <a class="{{ isChildActive('admin.joined_students.index') }}"
                                href="{{ route('admin.joining_students.index') }}">
                                Joined Students Lists
                            </a>
                        </li>
                        @endcan   
                         
                    </ul>
                </li>
                 @endcanany


                    {{-- Verify Students --}}
                    @can('verify_students.view')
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
                @endcan 


             
                



                 {{-- Attendence --}}
              
                @canany(['employees.view','attendance.view','letters.view','accepted_letters.view','salary_slips.view','job_description.view','employee_leave.view','management_letters.view','interview_questions.view','interview_technology.view','interviews.view','cvs.view','daily_interviews.view'])
                {{-- Attendence --}}
                <li class="{{ isParent(['attendance*','employees*','letters*','salary-slips*','accepted-letters*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fa-regular fa-file-lines"></i>
                        <span class="nav-text">HR Management </span>
                    </a>
                    <ul class="{{ showSubmenu(['attendance*','employees*','letters*','salary-slips*','accepted-letters*']) }}">
                        @can('employees.view')
                         <li>
                            <a class="{{ isChildActive('employees*') }}"
                                href="{{ route('employees.index') }}">
                                Employees Lists 
                            </a>
                        </li>
                        @endcan   
                         @can('attendance.view')
                         <li>
                            <a class="{{ isChildActive('attendance*') }}"
                                href="{{ route('attendance.employees') }}">
                                Employees Attendence 
                            </a>
                        </li>
                        @endcan   
                         @can('letters.view')
                         <li>
                            <a class="{{ isChildActive('letters*') }}"
                                href="{{ route('letters.index') }}">
                                Emp Official Letters
                            </a>
                        </li>
                        @endcan  
                         @can('management_letters.view')
                        <li>
                            <a class="{{ isChildActive('managements_letters*') }}"
                                href="{{ route('managements_letters.index') }}">
                                Management Official Letters
                            </a>
                        </li> 
                        @endcan 

                        @can('accepted_letters.view')
                         <li>
                            <a class="{{ isChildActive('accepted-letters*') }}"
                                href="{{ route('accepted-letters.index') }}">
                                Emp Signed Letters
                            </a>
                        </li>
                        @endcan   
                         @can('salary_slips.view')
                        <li>
                            <a class="{{ isChildActive('salary-slips*') }}"
                                href="{{ route('salary-slips.index') }}">
                                Emp Salary Slips
                            </a>
                        </li>
                        @endcan  
                        @can('job_description.view') 
                        <li>
                            <a class="{{ isChildActive('jd.*') }}"
                                href="{{ route('jd.index') }}">
                                Job Desciptions
                            </a>
                        </li>
                        @endcan
                        @can('employee_leave.view')
                        <li>
                            <a class="{{ isChildActive('admin.employee.leave*') }}"
                                href="{{ route('admin.employee.leave.index') }}">
                                Employees Leaves
                            </a>
                        </li>
                        @endcan


                @canany(['interview_questions.view','interview_technology.view','interviews.view','cvs.view','daily_interviews.view'])
                 {{-- Joined Students --}}
                <li class="{{ isParent(['technologies*','interview-questions.practice','interview-questions*','interviews*','cvs*','daily-interviews*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Interviews</span>
                    </a>
                    <ul class="{{ showSubmenu(['technologies*','interview-questions.practice','interview-questions*','interviews*','cvs*','daily-interviews*']) }}">

                         @can('interview_technology.view')
                        <li>
                            <a class="{{ isChildActive('technologies*') }}"
                                href="{{ route('technologies.index') }}">
                                Technologies
                            </a>
                        </li>
                        @endcan   
                         @can('interview_questions.view')
                        <li>
                            <a class="{{ isChildActive('interview-questions*') }}"
                                href="{{ route('interview-questions.index') }}">
                                Interview Questions
                            </a>
                        </li>
                        @endcan   
                         @can('interview_questions.view')
                         <li>
                            <a class="{{ isChildActive('interview-questions.practice') }}"
                                href="{{ route('interview-questions.practice') }}">
                                Interview Q&As
                            </a>
                        </li>
                        @endcan   
                         @can('interviews.view')
                        <li>
                            <a class="{{ isChildActive('interviews*') }}"
                                href="{{ route('interviews.index') }}">
                                Candidates
                            </a>
                        </li>
                        @endcan   
                         @can('cvs.view')
                        <li>
                            <a class="{{ isChildActive('cvs*') }}"
                               href="{{ route('cvs.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                                CVs or Resumes
                            </a>
                        </li>
                        @endcan   
                         @can('daily_interviews.view')
                        <li>
                            <a class="{{ isChildActive('daily-interviews*') }}"
                               href="{{ route('daily-interviews.index') }}">
                                <!-- <i class="fas fa-bed me-2"></i> -->
                                Daily Interview Schedules
                            </a>
                        </li>
                        @endcan   
                         
                    </ul>
                </li>
                @endcanany
                         
                    </ul>
                </li>
                 @endcanany







            @canany(['upcoming_events.view','college_events.view','student_events.view','employee_events.view','brochures.view','company_profile.view','company_ppt.view','scanners.view'])
                 
                <li class="{{ isParent(['student.events*','college.events*','upcoming-events*','employee.events.*','company_ppt*','brochures*','company_profile*','scanners*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                         <i class="fas fa-chalkboard-teacher"></i>
                        <span class="nav-text">Company Uses</span>
                    </a>
                    <ul class="{{ showSubmenu(['student.events*','college.events*','upcoming-events*','employee.events.*','company_ppt*','brochures*','company_profile*','scanners*']) }}">
                        
                         @can('upcoming_events.view')
                        <li>
                            <a class="{{ isChildActive('upcoming-events.*') }}"
                               href="{{ route('upcoming-events.index') }}">
                              Upcoming Events
                            </a>
                        </li>
                        @endcan   
                         @can('college_events.view')
                     {{-- College Events --}}
                        <li>
                            <a class="{{ isChildActive('college.events.*') }}"
                               href="{{ route('college.events.index') }}">
                                 College Memory Events
                            </a>
                        </li>
                        @endcan   
                         @can('student_events.view')

                        {{-- Student Events --}}
                        <li>
                            <a class="{{ isChildActive('student.events.*') }}"
                               href="{{ route('student.events.index') }}">
                               Student Memory  Events
                            </a>
                        </li>
                        @endcan   
                         @can('employee_events.view')

                        {{-- Employee Events --}}
                        <li>
                            <a class="{{ isChildActive('employee.events.*') }}"
                               href="{{ route('employee.events.index') }}">
                              Employee  Memory  Events
                            </a>
                        </li>

                        @endcan   
                         @can('brochures.view')
                         {{-- Brochures --}}

                    <li class="{{ isParent(['brochures.*']) }}">
                        <a href="{{ route('brochures.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Manage Brochures</span>
                        </a>
                    </li>
                    @endcan   
                             @can('company_profile.view')
                     {{-- Brochures --}}
                    <li class="{{ isParent(['company_profile*']) }}">
                        <a href="{{ route('company_profile.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Company Profile Manage</span>
                        </a>
                    </li>
                    @endcan   
                             @can('company_ppt.view')
                    <li class="{{ isParent(['company_ppt.*']) }}">
                        <a href="{{ route('company_ppt.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Company PPT Manage</span>
                        </a>
                    </li>
                    @endcan   
                             @can('scanners.view')
                    <li class="{{ isParent(['scanners*']) }}">
                        <a href="{{ route('scanners.index') }}">
                            <!-- <i class="fa-regular fa-file-lines"></i> -->
                            <span class="nav-text">Social Share Scanners</span>
                        </a>
                    </li>

                    @endcan  
                         
                    </ul>
                </li>

              @endcanany



        
               
               
                 

               
            




                 {{-- Ads Management --}}
                 @canany(['pages.view','internship_registrations.view','services_registrations.view','ads_analytics.view','testimonial.view','single_product_registrations.view','products_registrations.view'])
                <li class="{{ isParent(['internship-registrations*','pages*','services-registrations*','products-registrations*','single-product-registrations*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Ads Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['internship-registrations*','pages*','services-registrations*','products-registrations*','single-product-registrations*']) }}">
                        @can('pages.view')
                        <li>
                            <a class="{{ isChildActive('pages.*') }}"
                                href="{{ route('pages.index') }}">
                                Ads Pages
                            </a>
                        </li>
                        @endcan 

                        @can('internship_registrations.view')
                        <li>
                            <a class="{{ isChildActive('internship-registrations*') }}"
                                href="{{ route('internship-registrations.index') }}">
                                Internship Entries
                            </a>
                        </li>
                        @endcan 
                        
                        @can('services_registrations.view')
                        <li>
                            <a class="{{ isChildActive('services-registrations*') }}"
                                href="{{ route('services-registrations.index') }}">
                                Services Entries
                            </a>
                        </li>
                        @endcan
                        @can('products_registrations.view')
                        <li>
                            <a class="{{ isChildActive('products-registrations*') }}"
                                href="{{ route('products-registrations.index') }}">
                                Products Entries
                            </a>
                        </li>
                        @endcan
                        @can('single_product_registrations.view')
                        <li>
                            <a class="{{ isChildActive('single-product-registrations*') }}"
                                href="{{ route('single-product-registrations.index') }}">
                                Single Products Entries
                            </a>
                        </li>
                        @endcan
                        @can('testimonial.view')
                        <li class="{{ request()->routeIs('testimonials.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('testimonials.index') }}">
                                Testimonials
                            </a>
                        </li> 
                        @endcan
                         
                    </ul>
                </li>
                @endcanany

                {{-- Gmail Form Entries --}}
                    @canany(['gmail_form_entries.view','gmail_queries.view'])    
                  <li class="{{ isParent(['admin.form-entries.*','admin.gmail*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Gmail</span>
                    </a>
                    <ul class="{{ showSubmenu(['admin.form-entries.*','admin.gmail*']) }}">
                        @can('gmail_form_entries.view')
                        <li class="{{ request()->routeIs('admin.form-entries.*') ? 'mm-active' : '' }}">
                          <a href="{{ route('admin.form-entries.index') }}">
                              <i class="fas fa-file-alt"></i>
                              <span class="nav-text">Gmail Form Entries</span>
                          </a>
                        </li>
                        @endcan
                        @can('gmail_queries.view')
                        <li class="{{ isParent(['admin.gmail*']) }}">

                            <a href="{{ route('admin.gmail.index') }}">

                                <i class="fas fa-envelope"></i>

                                <span class="nav-text">Gmail (Queries & HR)</span>

                            </a>

                        </li>
                        @endcan
                    </ul>
                </li>
                 @endcanany
                 @can('gmail_form_entries.view')
                        <!-- <li class="{{ request()->routeIs('admin.form-entries.*') ? 'mm-active' : '' }}">
                          <a href="{{ route('admin.form-entries.index') }}">
                              <i class="fas fa-file-alt"></i>
                              <span class="nav-text">Gmail Form Entries</span>
                          </a>
                        </li> -->
                        @endcan

                     {{-- Security --}}

@canany(['blocked_ip.view','allowed_ip.view','activity.view'])
                <li class="{{ isParent(['admin.blocked-ips.*','admin.system-activity*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-pen-to-square"></i>
                        <span class="nav-text">Security</span>
                    </a>
                    <ul class="{{ showSubmenu(['admin.blocked-ips.*','admin.system-activity*']) }}">
                        @can('blocked_ip.view')
                        <li class="{{ request()->routeIs('admin.blocked-ips.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.blocked-ips.index') }}">
                                <i class="fas fa-ban"></i>
                                <span class="nav-text">Blocked IPs</span>
                            </a>
                        </li>
                        @endcan
                        @can('allowed_ip.view')
                        <li class="{{ request()->routeIs('admin.allowed-ips.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.allowed-ips.index') }}">
                                <i class="fas fa-check-circle"></i>
                                <span class="nav-text">Allowed IPs (Script Access)</span>
                            </a>
                        </li>
                        @endcan

                        {{-- System Activity (logins, page views, IP) --}}
                        @can('activity.view')
                        <li class="{{ request()->routeIs('admin.system-activity') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.system-activity') }}">
                                <i class="fas fa-history"></i>
                                <span class="nav-text">Activity</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                @can('blocked_numbers.view')
                <li class="{{ isParent(['blocked-numbers.*']) }}">
                    <a href="{{ route('admin.blocked-numbers.index') }}">
                        <i class="fas fa-certificate"></i>
                        <span class="nav-text">Blocked Numbers</span>
                    </a>
                     
                </li>
            @endcan



                        

                {{-- Users --}}    
                @can('users.view')
                 <li class="{{ isParent(['users*']) }}">
                    <a href="{{ route('users.index') }}">
                         <i class="fas fa-users"></i>
                        <span class="nav-text">User Management</span>
                    </a>
                </li>
                @endcan


@canany(['office_expenses.view','pantry_expenses.view','event_expenses.view','travel_expenses.view','office_assets.view','recharges.view','visiting_cards.view','office_paper_expenses.view','tea_pantry_expenses.view'])
               {{-- Finance --}}
                <li class="{{ isParent(['office-expenses*','pantry-expenses*','tea-pantry-expenses*','office-paper-expenses','event-expenses*','travel-expenses*','office-assets*','recharges*','visiting-cards*']) }}">
                    <a class="has-arrow" href="javascript:void(0)">
                        <i class="fas fa-coins"></i>
                        <span class="nav-text">Finance Management</span>
                    </a>
                    <ul class="{{ showSubmenu(['office-expenses*','pantry-expenses*','tea-pantry-expenses*','office-paper-expenses','event-expenses*','travel-expenses*','office-assets*','recharges*','visiting-cards*']) }}">

                         @can('office_expenses.view')
                        <li>
                            <a class="{{ isChildActive('office-expenses*') }}"
                               href="{{ route('office-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Electricty Bill
                            </a>
                        </li>
                        @endcan   
                         @can('pantry_expenses.view')
                         <li>
                            <a class="{{ isChildActive('pantry-expenses*') }}"
                               href="{{ route('pantry-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Pantry Expenses
                            </a>
                        </li>
                        @endcan   
                         @can('office_paper_expenses.view')
                         <li>
                            <a class="{{ isChildActive('office-paper-expenses*') }}"
                               href="{{ route('office-paper-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Paper Expenses
                            </a>
                        </li>
                        @endcan   
                         @can('tea_pantry_expenses.view')
                         <li>
                            <a class="{{ isChildActive('tea-pantry-expenses*') }}"
                               href="{{ route('tea-pantry-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Tea Pantry Expenses
                            </a>
                        </li>
                        @endcan  
                        @can('office_cleaning_expenses.view')
                        <li>
                            <a class="{{ isChildActive('office-cleaning-expenses*') }}"
                               href="{{ route('office-cleaning-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Cleaning Expenses
                            </a>
                        </li>
                        @endcan  
                        @can('office_accessories_expenses.view')
                        <li>
                            <a class="{{ isChildActive('office-accessories-expenses*') }}"
                               href="{{ route('office-accessories-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Accessories Expenses
                            </a>
                        </li> 
                        @endcan  
                         @can('event_expenses.view')
                         <li>
                            <a class="{{ isChildActive('event-expenses*') }}"
                               href="{{ route('event-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Events Expenses
                            </a>
                        </li>
                        @endcan   
                         @can('travel_expenses.view')

                         <li>
                            <a class="{{ isChildActive('travel-expenses*') }}"
                               href="{{ route('travel-expenses.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Travel Expenses
                            </a>
                        </li>
                        @endcan   
                         @can('office_assets.view')

                         <li>
                            <a class="{{ isChildActive('office-assets*') }}"
                               href="{{ route('office-assets.index') }}">
                                <!-- <i class="fas fa-file-invoice-dollar me-2"></i> -->
                                Office Asset Expenses
                            </a>
                        </li>

                        @endcan   
                         @can('recharges.view')
                        <li>
                            <a class="{{ isChildActive('recharges*') }}"
                               href="{{ route('recharges.index') }}">
                                <!-- <i class="fas fa-building me-2"></i> -->
                                Recharges
                            </a>
                        </li>
                        @endcan   
                         @can('visiting_cards.view')

                         <li class="{{ isParent(['visiting-cards*']) }}">
                            <a href="{{ route('visiting-cards.index') }}">
                                <!-- <i class="fa-regular fa-file-lines"></i> -->
                                <span class="nav-text">Visiting Cards</span>
                            </a>
                        </li>
                        @endcan 

                         
                    </ul>
                </li>

                @endcanany
                         
            @can('gmail_queries.view')
            <!--  <li class="{{ isParent(['admin.gmail*']) }}">

                    <a href="{{ route('admin.gmail.index') }}">

                        <i class="fas fa-envelope"></i>

                        <span class="nav-text">Gmail (Queries & HR)</span>

                    </a>

                </li> -->
               @endcan 

                <li>
                    <a href="{{ route('admin.message.setup_whatsapp') }}">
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
               


                @endhasrole
            @endif



