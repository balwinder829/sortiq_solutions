<?php

namespace App\Http\Controllers\Students;
use App\Http\Controllers\Controller;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\StudentSession;
use App\Models\EmailCount;
use Illuminate\Support\Facades\Mail;
use App\Mail\CertificateIssuedMail;
use App\Mail\StudentConfirmationMail;
use App\Models\College;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Department;
use App\Models\Reference;
use App\Models\Duration;
use App\Models\StudentStatus;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\View;
use ZipArchive;
use Mpdf\Mpdf;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Exports\StudentListExport;
use Illuminate\Support\Str;
use App\Imports\StudentsFeeImport;
use App\Exports\StudentsFeeTemplateExport;
use App\Models\Placement;
use App\Rules\NotBlockedNumber;
use App\Models\BlockedNumber;
use App\Models\InternStudent;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;
use Illuminate\Support\Facades\Auth;
use App\Models\CompetitorStudent;

class StudentController extends Controller
{   

    protected string $permissionPrefix = 'students';

    protected array $permissionMap = [
        'index'        => 'view',
        'show'         => 'view',
        'confirmStudent' => 'view',
        'confirmMultiple' => 'view',
        'importForm'      => 'import',
        'import'          => 'import',
        'exportExcel'     => 'import',
        'create'       => 'create',
        'store'        => 'create',
        'edit'         => 'edit',
        'update'       => 'edit',
        'destroy'      => 'delete',
        'bulkDelete'      => 'bulk_deletes',
        'downloadconfirmMultiple'      => 'downloads',
        'downloadMultipleReceipts'      => 'downloads',
        'downloadCertificateMultiple'      => 'downloads',
        'generateIdCard'      => 'downloads',
        'downloadIdStudentCard'      => 'downloads',
        'copyStudents'      => 'copy_to_other_session',
        'copyStudents'      => 'moveToOldStudents',
        'moveMultipleToCertificate'      => 'move_to_certificates',
    ];

    public function __construct()
    {
        $this->middleware('auth');

        // ❌ deny everything by default
        // $this->middleware(function () {
        //     abort(403);
        // });

        // ✅ allow only mapped methods
        foreach ($this->permissionMap as $method => $action) {
            $this->middleware(
                "permission:{$this->permissionPrefix}.{$action}"
            )->only($method);
        }
    }
    // Constructor to apply auth middleware

    // List students
    public function index(Request $request)
    {   
        $notificationMode = $request->notification ?? null;
        $activeSessionId = session('admin_session_id');
        $query = Student::query();
        if ($request->query->has('focus_student')) {
            $input = $request->validate(['focus_student' => ['required', 'integer', 'min:1']]);
            $focusedStudent = Student::query()->where('certificate_status', 0)
                ->findOrFail($input['focus_student']);
            $query->whereKey($focusedStudent->getKey());
            $activeSessionId = $focusedStudent->session;
        }
        if ($notificationMode === 'registered_today') {
            $query->whereDate('created_at', today());
        }else{
            // Filters
            if ($request->filled('student_name')) {
                $query->where('student_name', 'like', '%' . $request->student_name . '%');
            }
            if ($request->filled('f_name')) {
                $query->where('f_name', 'like', '%' . $request->f_name . '%');
            }
            if ($request->filled('sno')) {
                $query->where('sno', $request->sno);
            }
            if ($request->filled('gender')) {
                $query->where('gender', $request->gender);
            }
            if ($request->filled('session')) {
                $query->where('session', $request->session);
            }
            if ($request->filled('college_name')) {
                $query->where('college_name', $request->college_name);
            }
            if ($request->filled('email_id')) {
                $query->where('email_id', 'like', '%' . $request->email_id . '%');
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('is_intern')) {
                $query->where('is_intern', $request->is_intern);
            }
            if ($request->filled('is_online')) {
                $query->where('is_online', $request->is_online);
            }

            // if ($request->filled('referred_by')) {
            //     if ($request->referred_by === 'direct') {
            //         $query->whereNull('referred_by');
            //     } else {
            //         $query->where('referred_by', $request->referred_by);
            //     }
            // }

            if ($request->filled('referred_by')) {

                // Direct
                if ($request->referred_by === 'direct') {

                    $query->whereNull('referred_by');

                } else {

                    // Reference / Sales Staff
                    if ($request->filled('referred_by_type')) {

                        $query->where('referred_by', $request->referred_by)
                              ->where('referred_by_type', $request->referred_by_type);

                    } else {

                        // Backward compatibility
                        $query->where('referred_by', $request->referred_by);
                    }
                }
            }

            if ($request->filled('confirmation_sent')) {
                $query->where('confirmation_sent', $request->confirmation_sent);
            }

            if ($request->filled('registration_fee')) {
                $query->where('reg_fees', $request->registration_fee);
            }
            // if ($request->filled('technology')) {
            //     $query->where('technology', $request->technology);
            // }

            if ($request->filled('technology')) {
                $query->whereRaw(
                    "FIND_IN_SET(?, technology)",
                    [$request->technology]
                );
            }

            // if ($request->filled('department')) {
            //     $query->where('department', $request->department);
            // }
            if ($request->filled('start_date')) {
                $query->whereDate('start_date', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $query->whereDate('end_date', '<=', $request->end_date);
            }
            // Filter by pending fee
            if ($request->filled('pending_fees') && $request->pending_fees == 1) {
                $query->where('pending_fees', '>', 0.00);
            }

            if ($request->filled('part_time_offer')) {
                $query->where('part_time_offer', $request->part_time_offer);
            }

            if ($request->filled('placement_offer')) {
                $query->where('placement_offer', $request->placement_offer);
            }

            if ($request->filled('pg_offer')) {
                $query->where('pg_offer', $request->pg_offer);
            }

            if ($request->filled('fee_filter')) {
                switch ($request->fee_filter) {

                    case 'completed':
                        $query->where('pending_fees', 0);
                        break;
                    case 'not_paid':
                        $query->where('paid_fees', "<", 1);
                        break;
                    case 'pending':
                        $query->where('pending_fees', '>', 0);
                        break;

                    case 'pending_high':
                        // $query->where('pending_fees', '>', 0)
                              $query->orderBy('pending_fees', 'desc');
                        break;

                    case 'pending_low':
                        // $query->where('pending_fees', '>=', 0)
                              $query->orderBy('pending_fees', 'asc');
                        break;

                    case 'fees_high':
                        $query->orderBy('total_fees', 'desc');
                        break;

                    case 'fees_low':
                        $query->orderBy('total_fees', 'asc');
                        break;
                }
            }

            /* =========================
               AMOUNT SLIDER FILTER
               (ONLY for last 4 options)
               ========================= */

            if (
                $request->filled('fee_filter') &&
                in_array($request->fee_filter, [
                    'pending_high',
                    'pending_low',
                    'fees_high',
                    'fees_low'
                ])
            ) {

                $minAmount = $request->amount_min;
                $maxAmount = $request->amount_max;
                // dd($request->amount_min, $request->amount_max,$request->fee_filter);
                // Decide column
                $amountColumn = in_array($request->fee_filter, ['pending_high', 'pending_low'])
                    ? 'pending_fees'
                    : 'total_fees';

                if ($minAmount !== null && $minAmount !== '') {
                    $query->where($amountColumn, '>=', $minAmount);
                }

                if ($maxAmount !== null && $maxAmount !== '') {
                    $query->where($amountColumn, '<=', $maxAmount);
                }
            }


            if ($request->filled('gender')) {
                $query->where('gender', $request->gender);
            }

            if ($request->filled('next_due_date')) {
                $query->whereDate('next_due_date', $request->next_due_date)
                      ->where('pending_fees', '>', 0);
            }
            
            if (auth()->user()->role == 1) {
                $activeSessionId = session('admin_session_id');
                $query->where('session', $activeSessionId);
            }

            $query->where('session', $activeSessionId);
            
        }
        
            
            $query->where('certificate_status', 0);
            if (!$request->filled('fee_filter')) {
                // $query->orderBy('id', 'desc');
                 $query->latest('updated_at');
            } 

            if ($request->filled('limit')) {
                $query->limit($request->limit);
            }
            $students = $query->get();
            // dd($students);
            // $students = $query->orderBy('id', 'desc')->get();

            // $students = $query->paginate(10);

        $sessions = StudentSession::all();
        // $colleges = College::all();
        // $colleges = College::orderBy('college_name')->get();

        $collegeIds = Student::where('session', $activeSessionId)
            ->whereNotNull('college_name')
            ->where('college_name', '!=', '')
            ->where('certificate_status', 0)
            ->distinct()
            ->pluck('college_name');

        $colleges = College::whereIn('id', $collegeIds)
            ->orderBy('college_name')
            ->get();


        $courses = Course::orderBy('course_name')->get();
        // $courses = Course::all();
        $batches = Batch::all();
        $references = Reference::all();
        $departments = Department::all();
        $users = User::all();
        $student_status = StudentStatus::all();

        $salesStaff = DB::table('sales_staff')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        //pending fee
        $dismissed = session('dismiss_pending_fee');
        $activeSessionNo = session('admin_session_id');
            
            $pendingStudents = !$dismissed
                ? Student::where('pending_fees', '>', 0)
                    ->whereDate('next_due_date', '<=', now())
                    ->where('session', $activeSessionNo)
                    ->where('certificate_status', 1)
                    ->orderBy('next_due_date', 'asc')
                    ->take(10)
                    ->get()
                : collect();
        

        return view('students.index', compact('students','sessions','colleges','courses','batches','references','departments','users','student_status','pendingStudents','salesStaff'));
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Show create form
    public function create()
    {   
        $activeSessionId = session('admin_session_id');
        $activeSession = StudentSession::find($activeSessionId);
        $sessions = StudentSession::all();
        // $colleges = College::all();
        // $courses = Course::all();
        // $batches = Batch::all();
        // $department = Department::all();
        // $references = Reference::all();
        // $colleges    = College::orderBy('college_display_name', 'asc')->get();
        $colleges = College::where('status', 'active')
            ->orderBy('college_display_name', 'asc')
            ->get();

        $batches = Batch::where('session_name', $activeSessionId)
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('batch_name', 'asc')
            ->get();


        $courses     = Course::orderBy('course_name', 'asc')->get();
        // $batches     = Batch::orderBy('batch_name', 'asc')->get();        
        // $batches = Batch::where('session_name', $activeSessionId)
        //         ->orderBy('batch_name', 'asc')
        //         ->get();


        $references  = Reference::orderBy('name', 'asc')->get();

        // $users = User::all();
        $course_duration = Duration::all();
        $student_status = StudentStatus::all();
        $lastStudent = Student::orderBy('id', 'desc')->first();
        if(!empty($lastStudent) && !empty($lastStudent->sno)){
            $lastSn = $lastStudent->sno;
            $lastSnArr = explode("-", $lastSn);
            $lastSn = end($lastSnArr);
            $nextSno = !empty($lastSn) ? str_pad($lastSn+1, 5, '0', STR_PAD_LEFT) : 2000;
        } else {
            $nextSno = 1;
        }
        // $nextSno = $lastStudent ? $lastStudent->sno + 1 : 1;

        $defaultTechnology = Course::where('course_name', 'Not Selected')->value('id'); 

        $salesStaff = DB::table('sales_staff')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return view('students.create', compact('sessions','activeSession','colleges','courses','batches','references','course_duration','student_status','nextSno','defaultTechnology','salesStaff'));
    }

    // Store student
    public function store(Request $request)
    {   
        $request->merge([
            'f_name' => 'Mr. ' . ucwords(
                trim(preg_replace('/^(mr\.?\s*)+/i', '', $request->f_name))
            )
        ]);

        $validate= $request->validate([
            'student_name'   => 'required|string|max:255',
            // 'f_name'         => 'required|string|max:255',
            'f_name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    // Remove "Mr." and validate remaining name
                    $nameOnly = trim(preg_replace('/^mr\.?\s*/i', '', $value));

                    if ($nameOnly === '') {
                        $fail('Father name is required.');
                    }
                }
            ],
            'sno'            => 'nullable|string|max:255',

            // 🔽 removed DB unique, handled manually below
            'email_id'       => 'required|email',
            // 'contact'        => 'nullable|string|max:15',
            'contact' => ['nullable', 'string', new NotBlockedNumber],
            'alternative_phone' => ['nullable', 'string', new NotBlockedNumber],

            'address'         => 'nullable|string',
            'gender'         => 'required|string',
            // 'college_name'   => 'required|string',
            'college_name' => 'required_if:is_place,0|nullable|string',
            'place'        => 'required_if:is_place,1|nullable|string',
            'is_place'    => 'nullable',
            'status'         => 'nullable',
            // 'technology'     => 'nullable|string',
            'technology'   => 'nullable|array',
            'technology.*' => 'string',

            'total_fees'     => 'required|numeric',
            'reg_fees'       => 'required|numeric',
            'paid_fees'       => 'required|numeric',
            'next_due_date'  => 'nullable|date',
            'join_date'      => 'nullable|date',
            'duration'       => 'nullable',
            'batch_assign'   => 'nullable|string',
            // 'reference'      => 'string',
            'start_date'     => 'required|date',
            'end_date'       => 'nullable|date',
            'part_time_offer'  => 'nullable|boolean',
            'placement_offer'  => 'nullable|boolean',
            'pg_offer'         => 'nullable|boolean',
            'is_married'         => 'nullable|boolean',
            'is_online'         => 'nullable|boolean',
            // 'referred_by' => 'nullable|exists:sales_staff,id',
            'referred_by' => 'nullable|integer',
            'referred_by_type' => 'nullable|in:staff,reference',
        ]);

        // Student Reference details validation
        if (
            $request->referred_by == 4 &&
            $request->referred_by_type === 'reference'
        ) {
            $request->validate([
                'student_ref_details' => 'required|string',
            ]);
        }

        if (($validate['reg_fees'] + $validate['paid_fees']) > $validate['total_fees']) {
            return back()
                ->withErrors([
                    'paid_fees' => 'Registration fees + Paid fees cannot be greater than Total fees.',
                ])
                ->withInput();
        }
        $activeSessionId = session('admin_session_id');

        $validate['student_name'] = Str::of($validate['student_name'])->trim()->lower();
        $validate['f_name']       = Str::of($validate['f_name'])->trim()->lower();



        if (!empty($validate['contact'])) {
            $contactExists = Student::query()
                ->where('student_name', $validate['student_name'])
                ->where('f_name', $validate['f_name'])
                ->where('contact', $validate['contact'])
                ->where('session', $activeSessionId)
                ->exists();

            if ($contactExists) {
                return back()
                    ->withErrors([
                        // 'contact' => 'This student name with this contact already exists in this session'
                        'contact' => 'A student with the same name, father name and contact already exists in the current session.'
                    ])
                    ->withInput();
            }
        }

                // Validate referred_by according to its type
        if (!empty($validate['referred_by'])) {

            if ($validate['referred_by_type'] === 'staff') {

                $request->validate([
                    'referred_by' => 'exists:sales_staff,id',
                ]);

            } elseif ($validate['referred_by_type'] === 'reference') {

                $request->validate([
                    'referred_by' => 'exists:references,id',
                ]);
            }
        }


         // Direct student — no referral
        if (empty($validate['referred_by'])) {
            $validate['referred_by'] = null;
            $validate['referred_by_type'] = null;
        }
        $lastSno = Student::orderBy('id', 'desc')->value('sno');
        // $newSno = is_numeric($lastSno) ? ((int)$lastSno + 1) : 1;
        if(!empty($lastSno) && !empty($lastSno)){
            $lastSnArr = explode("-", $lastSno);
            $lastSn = end($lastSnArr);
            $newSno = !empty($lastSn) ? ((int) $lastSn + 1) : 2000;
            $newSno = 'SN-' . date('Ym') . '-' . str_pad($newSno, 5, '0', STR_PAD_LEFT);
        } else {
            $newSno = 2000;
            $newSno = 'SN-' . date('Ym') . '-' . str_pad($newSno, 5, '0', STR_PAD_LEFT);
        }
        $validate['sno'] = $newSno;


        /* =================== EXISTING CODE =================== */
        $validate['student_name'] = Str::lower($validate['student_name']);
        $validate['f_name']       = Str::lower($validate['f_name']);
        $validate['pending_fees'] = "0";
        $validate['paid_fees'] = $validate['paid_fees'] ?? 0;

        $validate['pending_fees'] = max(
            $validate['total_fees'] - $validate['reg_fees'] - $validate['paid_fees'],
            0
        );

        $name = strtolower(trim($validate['student_name']));
        $name = preg_replace('/\s+/', '_', $name);

        $validate['plain_password'] = $validate['password'] = $name . $newSno;
        $validate['session'] = $activeSessionId;

        // Student Reference details
        $validate['student_ref_details'] = (
            $validate['referred_by'] == 4 &&
            $validate['referred_by_type'] === 'reference'
        )
            ? $request->student_ref_details
            : null;

        Student::create($validate);

        $activeSession = StudentSession::find($activeSessionId);

        $sessionName = $activeSession
            ? ucwords($activeSession->session_name)
            : 'Unknown Session';

        return redirect()
            ->route('students.index')
            ->with('success', "Student added successfully for session: {$sessionName}");
    }

    // Show edit form
    public function edit(Student $student)
    {   
        $activeSessionId = session('admin_session_id');
        $activeSession = StudentSession::find($activeSessionId);
        $sessions = StudentSession::all();
        $colleges    = College::orderBy('college_display_name', 'asc')->get();
        $courses     = Course::orderBy('course_name', 'asc')->get();
        // $batches     = Batch::orderBy('batch_name', 'asc')->get();  
        // $batches = Batch::where('session_name', $activeSessionId)
        //         ->orderBy('batch_name', 'asc')
        //         ->get();      
        $references  = Reference::orderBy('name', 'asc')->get();
        // $colleges = College::where('status', 'active')
        //     ->orderBy('college_display_name', 'asc')
        //     ->get();

        $batches = Batch::where('session_name', $activeSessionId)
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('batch_name', 'asc')
            ->get();
            
        $users = User::all();
        $course_duration = Duration::all();
        $student_status = StudentStatus::all();

        $salesStaff = DB::table('sales_staff')
        ->where('status', 'active')
        ->whereNull('deleted_at')
        ->orderBy('name')
        ->get();

        return view('students.edit', compact('student','sessions','colleges','courses','batches','references','users','course_duration','student_status','activeSession','salesStaff'));
        // return view('students.edit', compact('student','sessions','colleges','courses','batches','department','references','users'));
    }

    public function update(Request $request, Student $student)
    {
        // dd($request->all());
        $request->merge([
            'f_name' => 'Mr. ' . ucwords(
                trim(preg_replace('/^(mr\.?\s*)+/i', '', $request->f_name))
            )
        ]);

        if ($request->filled('password')) {
            $request->merge([
                'password' => $request->password
            ]);
        }
        
        $validates = $request->validate([
            'student_name'   => 'required|string|max:255',
            // 'f_name'         => 'required|string|max:255',
            'f_name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    // Remove "Mr." and validate remaining name
                    $nameOnly = trim(preg_replace('/^mr\.?\s*/i', '', $value));

                    if ($nameOnly === '') {
                        $fail('Father name is required.');
                    }
                }
            ],
            'sno'            => 'required|string|max:255',
            // 'email_id'       => 'required|email|unique:students_detail,email_id,'.$student->id,
            'email_id'       => 'nullable',
            // 'contact'        => 'required|string|max:15',
            'contact' => ['nullable', 'string', new NotBlockedNumber],
            'alternative_phone' => ['nullable', 'string', new NotBlockedNumber],

            'address'         => 'nullable|string',
            'gender'         => 'required|string',
            // 'college_name'   => 'required|string',   // not college_id
            // 'session'        => 'required|string',   // not session_id
            // 'technology'     => 'required|string',   // not technology_id
            'college_name' => 'required_if:is_place,0|nullable|string',
            'place'        => 'required_if:is_place,1|nullable|string',
            'is_place'    => 'nullable',
            'technology'   => 'required|array',
            'technology.*' => 'string',

            'batch_assign'   => 'nullable|string',   // not batch_id
            // 'reference'      => 'nullable|string',   // not reference_user
            'status'         => 'required|string',
            'duration'         => 'nullable|string',
            'total_fees'     => 'required|numeric',
            'reg_fees'       => 'required|numeric',
            'paid_fees'       => 'nullable|numeric',
            // 'pending_fees'   => 'nullable|numeric',
            'next_due_date' => 'nullable|date',
            // 'department'     => 'required|string',
            'join_date'      => 'required|date',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date',
            'part_time_offer'  => 'required|boolean',
            'placement_offer'  => 'required|boolean',
            'pg_offer'         => 'required|boolean',
            'is_intern'         => 'required|boolean',
            'is_married'         => 'nullable|boolean',
            'is_online'         => 'nullable|boolean',
            'password' => 'nullable|min:6',
            // 'referred_by' => 'nullable|exists:sales_staff,id',
            'referred_by'      => 'nullable|integer',
            'referred_by_type' => 'nullable|in:staff,reference',
        ]);

        // Student Reference details validation
        if (
            $request->referred_by == 4 &&
            $request->referred_by_type === 'reference'
        ) {
            $request->validate([
                'student_ref_details' => 'required|string',
            ]);
        }
        // dd('Passed validation', $validates);

        if (($validates['reg_fees'] + $validates['paid_fees']) > $validates['total_fees']) {
            return back()
                ->withErrors([
                    'paid_fees' => 'Registration fees + Paid fees cannot be greater than Total fees.',
                ])
                ->withInput();
        }
        // Force lowercase before saving
        

        $validates['student_name'] = Str::of($validates['student_name'])->trim()->lower();
        $validates['f_name']       = Str::of($validates['f_name'])->trim()->lower();
        // Validate referred_by according to its type
        if (!empty($validates['referred_by'])) {

            if ($validates['referred_by_type'] === 'staff') {

                $request->validate([
                    'referred_by' => 'exists:sales_staff,id',
                ]);

            } elseif ($validates['referred_by_type'] === 'reference') {

                $request->validate([
                    'referred_by' => 'exists:references,id',
                ]);
            }
        }

        // Direct student — no referral
        if (empty($validates['referred_by'])) {
            $validates['referred_by'] = null;
            $validates['referred_by_type'] = null;
        }

        $activeSessionId = session('admin_session_id');
        if (!empty($validates['contact'])) {
            $contactExists = Student::query()
                ->where('student_name', $validates['student_name'])
                ->where('f_name', $validates['f_name'])
                ->where('contact', $validates['contact'])
                ->where('session', $activeSessionId)
                ->where('id', '!=', $student->id) // 👈 ignore current record
                ->exists();

            if ($contactExists) {
                return back()
                    ->withErrors([
                        // 'contact' => 'This student name with this contact already exists in this session'
                        'contact' => 'A student with the same name, father name and contact already exists in the current session.'
                    ])
                    ->withInput();
            }
        }

        
        $validates['paid_fees'] = $validates['paid_fees'] ?? 0;
        $validates['reg_fees'] = $validates['reg_fees'] ?? 0;

        $validates['pending_fees'] = max(
            $validates['total_fees'] - $validates['reg_fees'] - $validates['paid_fees'],
            0
        );
        unset($validates['password']);
        if ($request->filled('password')) {
            $validates['plain_password'] = $validates['password'] = trim($request->password);
        }
        // dd($validates);

        // Student Reference details
        $validates['student_ref_details'] = (
            $validates['referred_by'] == 4 &&
            $validates['referred_by_type'] === 'reference'
        )
            ? $request->student_ref_details
            : null;
            
        $student->update($validates);

        return redirect()->route('students.index')
                        ->with('success','Student updated successfully');
    }


    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success','Student deleted successfully');
    }

    public function bulkDelete(Request $request)
    {
        // If no ids sent (GET request or empty payload), DO NOTHING
        // If no valid IDs are sent, ignore GET request
        if (!$request->filled('ids') || is_array($request->ids)) {
            return back()->with('error', 'No students selected.');
        }

        // Now decode properly
        $ids = json_decode($request->ids, true);

        Student::whereIn('id', $ids)->delete();

        return back()->with('success', 'Selected students deleted.');
    }



    // public function import(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|mimes:xlsx,xls,csv'
    //     ]);

    //     Excel::import(new StudentsImport, $request->file('file'));

    //     return back()->with('success', 'Students imported successfully!');
    // }

    public function importForm()
    {
        return view('students.import');
    }
public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt,xlsx,xls',
    ]);

    $file = $request->file('file');

    \DB::beginTransaction();

    try {

        $importer = new \App\Imports\StudentsImport();
        \Maatwebsite\Excel\Facades\Excel::import($importer, $file);

        // Validation failures
        $failures = $importer->failures();

        if ($failures->isNotEmpty()) {

            \DB::rollBack();

            $messages = [];

            foreach ($failures as $failure) {
                $messages[] =
                    "Row {$failure->row()} – {$failure->attribute()} – " .
                    implode(', ', $failure->errors());
            }

            return back()->withErrors($messages);
        }

        \DB::commit();

        // Final counts
        $total    = $importer->totalRows;
        $inserted = $importer->insertedRows;
        $skipped  = $importer->skippedRows;

        $message = "From {$total} rows: {$inserted} inserted successfully, {$skipped} skipped.";

        // Warnings
        $warnings = $importer->duplicateContacts;

        if (!empty($warnings)) {
            return back()
                ->with('success', $message)
                ->withErrors($warnings);
        }

        return back()->with('success', $message);

    } catch (\Throwable $e) {

        \DB::rollBack();

        return back()->withErrors([
            'Import failed: Something went wrong while importing the file.'
        ]);
    }
}

    public function importw(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt,xlsx,xls',
    ]);

    $file = $request->file('file');

    /** STEP 1: Check file not empty + read headers */
    $data = \Maatwebsite\Excel\Facades\Excel::toArray([], $file);

    if (empty($data) || empty($data[0]) || empty($data[0][0])) {
        return back()->withErrors(['Uploaded file is empty or unreadable.']);
    }

    // Read headers (first row)
    $headers = array_map('strtolower', $data[0][0]);

    // REQUIRED HEADERS (order NOT required)
    $requiredHeaders = [
        'student_name',
        'f_name',
        'email_id',
        'contact',
        'college_name',
        'status',
        'technology',
        'total_fees',
        'reg_fees',
        'start_date',
    ];

    // Check missing headers
    $missing = array_diff($requiredHeaders, $headers);

    if (!empty($missing)) {
        return back()->withErrors([
            "Missing required column(s): " . implode(', ', $missing)
        ]);
    }

    /** STEP 2: FULL VALIDATION + IMPORT (ALL OR NOTHING) */
    \DB::beginTransaction();

    try {

        $importer = new \App\Imports\StudentsImport();

        \Maatwebsite\Excel\Facades\Excel::import($importer, $file);

        // 🔴 VALIDATION FAILURES (wrong phone, empty name, bad fees, bad date, etc.)
        $failures = $importer->failures();

        if ($failures->isNotEmpty()) {

            \DB::rollBack();

            $messages = [];

            foreach ($failures as $failure) {
                $messages[] =
                    "Row {$failure->row()} – {$failure->attribute()} – " .
                    implode(', ', $failure->errors());
            }

            return back()->withErrors($messages);
        }

        // 🟡 DUPLICATE / BLOCKED WARNINGS (rows skipped)
        $warnings = [];

        if (!empty($importer->duplicateContacts)) {
            foreach ($importer->duplicateContacts as $msg) {
                $warnings[] = $msg;
            }
        }

        if (!empty($importer->duplicateEMail)) {
            foreach ($importer->duplicateEMail as $msg) {
                $warnings[] = $msg;
            }
        }

        // ✅ Everything OK → commit
        \DB::commit();

        if (!empty($warnings)) {
            return back()
                ->with('success', 'Students Imported Successfully (some rows skipped).')
                ->withErrors($warnings);   // show warnings
        }

        return back()->with('success', 'Students Imported Successfully!');

    } catch (\Throwable $e) {

        \DB::rollBack();

        return back()->withErrors([
            'Import failed: ' . $e->getMessage()
        ]);
    }
}

    public function import20jan(Request $request)
    {
        $request->validate([
            // 'file' => 'required|file|mimes:xlsx,xls,csv',
            'file' => 'required|mimes:csv,txt,xlsx,xls',
        ]);

        $file = $request->file('file');

        /** STEP 1: Read Excel headers BEFORE actual import */
        $data =  \Maatwebsite\Excel\Facades\Excel::toArray([], $file);
         // dd('here');
        if (empty($data) || empty($data[0]) || empty($data[0][0])) {
            return back()->with('error', 'Uploaded file is empty or unreadable.');
        }

        // lowercase header keys
        $headers = array_map('strtolower', $data[0][0]);

        // REQUIRED COLUMNS (in correct order)
        $requiredHeaders = [
            'student_name',
            'f_name',
            // 'sno',
            'email_id',
            'contact',
            // 'gender',
            'college_name',
            // 'session',
            'status',
            'technology',
            'total_fees',
            'reg_fees',
            // 'pending_fees',
            // 'next_due_date',
            // 'join_date',
            // 'duration',
            // 'batch_assign',
            'start_date',
            // 'end_date',
        ];

        /** 1️⃣ Missing headers? */
        $missing = array_diff($requiredHeaders, $headers);
        if (!empty($missing)) {
            return back()->withErrors([
                "Missing required column(s): " . implode(', ', $missing)
            ]);
        }

        /** 2️⃣ Check required columns order (extra columns allowed) */
        $uploadedRequired = array_values(array_intersect($headers, $requiredHeaders));

        if ($uploadedRequired !== $requiredHeaders) {
            return back()->withErrors([
                "Invalid column order! Required order: " . implode(' → ', $requiredHeaders)
            ]);
        }

        /** STEP 2: Run import */
        try {
            $importer = new \App\Imports\StudentsImport();
             \Maatwebsite\Excel\Facades\Excel::import($importer, $file);

             // Collect duplicate contact errors
            $errors = [];

            if (!empty($importer->duplicateContacts)) {
                foreach ($importer->duplicateContacts as $msg) {
                    $errors[] = $msg;
                }
            }

            if (!empty($importer->duplicateEMail)) {
                foreach ($importer->duplicateEMail as $em) {
                    $errors[] = $em;
                }
            }

            // If importer has other errors (optional)
            if (!empty($importer->errors ?? [])) {
                foreach ($importer->errors as $err) {
                    $errors[] = $err;
                }
            }

            // If any errors exist → show them (but still show success)
            if (!empty($errors)) {
                return back()
                    ->with('success', "Students Imported Successfully!")
                    ->withErrors($errors);
            }

            return back()->with('success', "Students Imported Successfully!");
            // Log file if needed
            $logFile = null;
            if (!empty($importer->errors)) {
                $logFile = 'students-import-log-' . time() . '.txt';
                \Storage::put($logFile, implode("\n", $importer->errors));
            }

            return back()->with('success', "Students Imported Successfully!")
                         ->with('logFile', $logFile);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {

            // Collect all row validation errors
            $messages = [];
            foreach ($e->failures() as $failure) {
                $messages[] =
                    "Row {$failure->row()}: " .
                    implode(', ', $failure->errors());
            }

            return back()->withErrors($messages);
        }
        catch (\Throwable $e) {
            return back()->withErrors([
                'Import failed: ' . $e->getMessage()
            ]);
        }
    }

    public function confirmStudent(Request $request, $id)
    {
        // return redirect()->back()->with('success', 'Cannot send email.');
        // $student = Student::findOrFail($id);
        // $student = Student::with('sessionData')->find($id);
        $isInternship = $request->boolean('is_internship');
        // dd($isInternship);
        $student = Student::with(['sessionData', 'durationData','collegeData'])->find($id);

        // 🔥 1. Check if pending fees exists
        $totalPaid = $student->total_fees - $student->pending_fees;

        // If the student has paid nothing
        if ($totalPaid <= 0) {
            return redirect()->back()
                ->with('error', "Cannot Confirm. No fees submitted yet.");
        }

        // 2. Generate PDF dynamically
        // $filePath = $this->generateConfirmationPdf($student,$isInternship);
        // $receiptPath = $this->generatePaymentReceiptPdf($student);

        // 3. Send email with attachment
        // Mail::to($student->email_id)
        //     ->send(new StudentConfirmationMail($student, $filePath,$receiptPath));

        // 4. Increment student's certificate email count
        // $student->increment('email_count_confirmation');
        // $student->increment('count_receipt_download');

        // 5. Increment global email count
        // $emailCount = EmailCount::firstOrCreate(
        //     ['email' => $student->email_id],
        //     ['count' => 0]
        // );
        // $emailCount->increment('count');

        $student->certificate_status = 0; // confirmed
        $student->save();

        return redirect()->back()->with('success', 'Student sent to certification section.');
        // return redirect()->back()->with('success', 'Student confirm and email sent.');
    }

    public function confirmMultiple(Request $request)
    {

        // return back()->with('success', 'Cannot send to selected students.');
        // Expecting JSON string or array in $request->ids
        $idsPayload = $request->input('ids');
        $isInternship = $request->boolean('is_internship');

        if (empty($idsPayload)) {
            return back()->with('error', 'No students selected.');
        }

        // Decode possible JSON string
        $ids = is_array($idsPayload) ? $idsPayload : json_decode($idsPayload, true);

        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'Invalid selection.');
        }

        // Validate all selected students exist and pending fees = 0
        foreach ($ids as $studentId) {
            // $student = Student::find($studentId);
            $student = Student::with(['sessionData', 'durationData','collegeData'])->find($studentId);
            if (!$student) {
                return back()->with('error', "Student (ID: {$studentId}) not found.");
            }
            // NEW CHECK: Has the student paid anything?
            $totalPaid = $student->total_fees - $student->pending_fees;
             if ($totalPaid <= 0) {
                return back()->with(
                    'error',
                    "Cannot Confirm {$student->student_name}. No payment submitted yet."
                );
            }
        }

        // If we reach here, all students are OK — process each
        foreach ($ids as $studentId) {
            $student = Student::find($studentId);
            if (!$student) continue; // defensive

               // 2. Generate PDF dynamically
            // $filePath = $this->generateConfirmationPdf($student, $isInternship);
            // $receiptPath = $this->generatePaymentReceiptPdf($student);

            // 3. Send email with attachment
            //skip email to student
            // Mail::to($student->email_id)
            //     ->send(new StudentConfirmationMail($student, $filePath, $receiptPath));

            // Increment counters
            // $student->increment('email_count_confirmation');
            // $student->increment('count_receipt_download');
            $student->certificate_status = 0; // confirmed
            $student->save();

            // EmailCount::firstOrCreate(['email' => $student->email_id], ['count' => 0])->increment('count');
        }

        return back()->with('success', 'Selected student send to confirmation section.');
        // return back()->with('success', 'Confimation send to selected students.');
    }


    public function downloadconfirmMultiple(Request $request)
    {
        $ids = json_decode($request->ids, true);

        $isInternship = $request->boolean('is_internship');
        $ismonthly = $request->boolean('is_monthly');
        $is_logo_show = $request->boolean('is_logo_show');

        $collegeName = null;

        if ($request->filled('college_name')) {
            $college = \App\Models\College::find($request->college_name);

            if ($college) {
                $collegeName = strtolower(str_replace(' ', '_', $college->FullName));
            }
        }

        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'No students selected.');
        }

        // Ensure IDs are integers
        $ids = array_map('intval', $ids);

        $students = Student::with(['sessionData', 'collegeData'])
            ->whereIn('id', $ids)
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Selected students not found.');
        }

        /*
        |--------------------------------------------------------------------------
        | Validate all selected students before generating PDFs
        |--------------------------------------------------------------------------
        */

        $validationErrors = [];

        foreach ($students as $student) {

            $missingFields = $this->getMissingConfirmationLetterFields($student);

            if (!empty($missingFields)) {

                $studentName = filled($student->student_name)
                    ? $student->student_name
                    : 'Student ID: ' . $student->id;

                $validationErrors[] = $studentName . ': ' . implode(', ', $missingFields);
            }
        }

        // Stop the entire download if even one student has missing information
        if (!empty($validationErrors)) {

            $message = "Confirmation letters cannot be generated. Please update the following information:\n\n"
                . implode("\n", $validationErrors);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => $message,
                    'errors' => $validationErrors
                ], 422);
            }

            return back()->with('error', $message);
        }

        /*
        |--------------------------------------------------------------------------
        | Existing PDF generation logic
        |--------------------------------------------------------------------------
        */

        $pdfPaths = [];

        foreach ($students as $student) {

            $pdfPath = $this->generateConfirmationPdf(
                $student,
                $isInternship,
                $ismonthly,
                $is_logo_show
            );

            $student->increment('download_count_confirmation');

            if (file_exists($pdfPath)) {
                $pdfPaths[] = $pdfPath;
            }
        }

        // If only one PDF, return it directly
        if (count($pdfPaths) === 1) {

            $singlePath = $pdfPaths[0];
            $downloadName = basename($singlePath);

            return response()->download($singlePath, $downloadName, [
                'Content-Type' => 'application/pdf'
            ]);
        }

        // Otherwise create ZIP
        $date = strtolower(date('d_F'));

        $baseName = $isInternship ? 'internship_letters' : 'confirmation_letters';

        if ($collegeName) {
            $zipFileName = "{$baseName}_{$collegeName}_{$date}.zip";
        } else {
            $zipFileName = "{$baseName}_{$date}.zip";
        }

        $zipFullPath = storage_path('app/' . $zipFileName);

        $zip = new ZipArchive();

        if ($zip->open($zipFullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

            foreach ($pdfPaths as $path) {
                $zip->addFile($path, basename($path));
            }

            $zip->close();

            return response()->download($zipFullPath, $zipFileName)
                ->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Could not create ZIP file.');
    }


    /*
    |--------------------------------------------------------------------------
    | Validate fields actually used in Confirmation Letter Blade templates
    |--------------------------------------------------------------------------
    */

    private function getMissingConfirmationLetterFields($student)
    {
        $missing = [];

        // Student Name
        if ($this->isConfirmationValueMissing($student->student_name)) {
            $missing[] = 'Student Name';
        }

        // Father Name
        if ($this->isConfirmationValueMissing($student->father_name_with_title)) {
            $missing[] = 'Father Name';
        }

        // Gender determines Mr/Miss/Mrs and S/O/D/O/W/O
        if ($this->isConfirmationValueMissing($student->gender)) {
            $missing[] = 'Gender';
        }

        // Student Start Date
        if (
            $this->isConfirmationValueMissing($student->start_date) ||
            !$this->isValidConfirmationDate($student->start_date)
        ) {
            $missing[] = 'Student Start Date';
        }

        // Student End Date
        if (
            $this->isConfirmationValueMissing($student->end_date) ||
            !$this->isValidConfirmationDate($student->end_date)
        ) {
            $missing[] = 'Student End Date';
        }

        // Session Name
        if (
            !$student->sessionData ||
            $this->isConfirmationValueMissing($student->sessionData->session_display_name)
        ) {
            $missing[] = 'Session Name';
        }

        /*
         * The Blade checks these session dates before displaying
         * the student's start_date and end_date.
         */
        if (
            !$student->sessionData ||
            !$this->isValidConfirmationDate($student->sessionData->start_date)
        ) {
            $missing[] = 'Session Start Date (required to display student start date)';
        }

        if (
            !$student->sessionData ||
            !$this->isValidConfirmationDate($student->sessionData->end_date)
        ) {
            $missing[] = 'Session End Date (required to display student end date)';
        }

        // College Name or Place
        if ($student->is_place) {

            if ($this->isConfirmationValueMissing($student->place)) {
                $missing[] = 'Place';
            }

        } else {

            $collegeName = $student->collegeData->college_display_name
                ?? $student->collegeData->college_name
                ?? null;

            if ($this->isConfirmationValueMissing($collegeName)) {
                $missing[] = 'College Name';
            }
        }

        return $missing;
    }


    /*
    |--------------------------------------------------------------------------
    | Check empty values and placeholder values
    |--------------------------------------------------------------------------
    */

    private function isConfirmationValueMissing($value)
    {
        if ($value === null) {
            return true;
        }

        $value = strtolower(trim((string) $value));

        $invalidValues = [
            '',
            '-',
            'na',
            'n/a',
            'nd',
            'n/d',
            'not decided',
            'not selected',
        ];

        return in_array($value, $invalidValues, true);
    }


    /*
    |--------------------------------------------------------------------------
    | Validate date values safely
    |--------------------------------------------------------------------------
    */

    private function isValidConfirmationDate($date)
    {
        if ($this->isConfirmationValueMissing($date)) {
            return false;
        }

        try {
            Carbon::parse($date);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function nov_3_downloadconfirmMultiple(Request $request)
    {
        $ids = json_decode($request->ids, true);
         $isInternship = $request->boolean('is_internship');
         $ismonthly = $request->boolean('is_monthly');
         $is_logo_show = $request->boolean('is_logo_show');

         $collegeName = null;

        if ($request->filled('college_name')) {
            $college = \App\Models\College::find($request->college_name);

            if ($college) {
                $collegeName = strtolower(str_replace(' ', '_', $college->FullName));
            }
        }
         // dd($collegeName, $request->request);
        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'No students selected.');
        }

        // Ensure IDs are integers
        $ids = array_map('intval', $ids);

        $students = Student::whereIn('id', $ids)->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Selected students not found.');
        }

        // Generate (or reuse) PDFs and collect file paths
        $pdfPaths = [];
        foreach ($students as $student) {
            $pdfPath = $this->generateConfirmationPdf($student, $isInternship, $ismonthly, $is_logo_show);
            $student->increment('download_count_confirmation');
            if (file_exists($pdfPath)) {
                $pdfPaths[] = $pdfPath;
            }
        }

        // If only one PDF, return it directly
        if (count($pdfPaths) === 1) {
            $singlePath = $pdfPaths[0];
            $downloadName = basename($singlePath);

            // Return the single PDF with proper headers
            return response()->download($singlePath, $downloadName, [
                'Content-Type' => 'application/pdf'
            ]);
        }

        // Otherwise create ZIP
        $date = strtolower(date('d_F'));

        $baseName = $isInternship ? 'internship_letters' : 'confirmation_letters';

        if ($collegeName) {
            $zipFileName = "{$baseName}_{$collegeName}_{$date}.zip";
        } else {
            $zipFileName = "{$baseName}_{$date}.zip";
        }
        // if($isInternship){
        //     $zipFileName = 'internship_letters_' . date('d_F') . '.zip';
        // }else{
        //     $zipFileName = 'confirmation_letters_' . date('d_F') . '.zip';
        // }
        
        $zipFullPath = storage_path('app/' . $zipFileName);

        $zip = new ZipArchive();
        if ($zip->open($zipFullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($pdfPaths as $path) {
                // Use a friendlier name inside zip (only filename)
                $zip->addFile($path, basename($path));
            }
            $zip->close();

            // Return and delete zip after download
            return response()->download($zipFullPath, $zipFileName)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Could not create ZIP file.');
    }

    public function downloadMultipleReceipts(Request $request)
    {
        $ids = json_decode($request->ids, true);

        if (!$ids || count($ids) == 0) {
            return back()->with('error', 'No students selected.');
        }

        // Fetch students
        $students = Student::whereIn('id', $ids)->get();

        // -------------------------------------------------------
        // 🔥 If only ONE student is selected → download PDF directly
        // -------------------------------------------------------
        if ($students->count() === 1) {

            $student = $students->first();

            // Generate PDF
            $pdfPath = $this->generatePaymentReceiptPdf($student);

            if (!file_exists($pdfPath)) {
                return back()->with('error', 'Receipt could not be generated.');
            }

            $student->increment('count_receipt_download');
            return response()->download(
                $pdfPath,
                basename($pdfPath),
                ['Content-Type' => 'application/pdf']
            );
        }

        // -------------------------------------------------------
        // 🔥 If MULTIPLE students → ZIP all receipts
        // -------------------------------------------------------
        $zipFileName = 'payment_receipts_' . time() . '.zip';
        $zipPath = storage_path('app/' . $zipFileName);

        $zip = new \ZipArchive;

        if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {

            foreach ($students as $student) {

                $pdfPath = $this->generatePaymentReceiptPdf($student);

                if (file_exists($pdfPath)) {
                    $zip->addFile($pdfPath, basename($pdfPath));
                }
            }

            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function downloadCertificateMultiple(Request $request)
{
    $ids = json_decode($request->ids, true);

    $isPursuing = $request->boolean('is_pursuing');
    $isInternship = $request->boolean('is_internship');

    $isMonthName = !empty($request->is_month_name)
        ? $request->is_month_name
        : "no";

    if (empty($ids) || !is_array($ids)) {
        return back()->with('error', 'Please select at least one student.');
    }

    $students = Student::with(['sessionData', 'collegeData'])
        ->whereIn('id', $ids)
        ->get();

    if ($students->isEmpty()) {
        return back()->with('error', 'No students found.');
    }

    /*
    |--------------------------------------------------------------------------
    | Validate all students before generating any PDF
    |--------------------------------------------------------------------------
    */

    $validationErrors = [];

    foreach ($students as $student) {

        $missingFields = $this->getMissingCertificateFields($student);

        if (!empty($missingFields)) {
            $studentName = $student->student_name ?: 'Student ID: ' . $student->id;

            $validationErrors[] = $studentName . ': ' . implode(', ', $missingFields);
        }
    }

    if (!empty($validationErrors)) {

        $message = "Certificate cannot be generated. Please update the following missing information:\n\n"
            . implode("\n", $validationErrors);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => false,
                'message' => $message,
                'errors' => $validationErrors
            ], 422);
        }

        return back()->with('error', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | Existing PDF generation logic
    |--------------------------------------------------------------------------
    */

    $paths = [];

    foreach ($students as $student) {
        $paths[] = $this->generatePdf(
            $student,
            $isPursuing,
            $isInternship,
            $isMonthName
        );
    }

    if (count($paths) === 1) {
        return response()->download($paths[0])->deleteFileAfterSend(true);
    }

    $collegeName = '';

    if ($students->count() > 0 && $students->first()->collegeData) {
        $collegeName = $students->first()->collegeData->college_name;
    }

    if ($isPursuing && $isInternship) {
        $zipFileName = 'pursuing_internship_certificate_letters_';
    } elseif ($isPursuing) {
        $zipFileName = 'pursuing_certificate_letters_';
    } elseif ($isInternship) {
        $zipFileName = 'internship_certificate_letters_';
    } else {
        $zipFileName = 'certificate_letters_';
    }

    $zipFileName .= $collegeName . '_' . date('Y-m-d_H-i-s') . '.zip';

    $zipPath = storage_path('app/public/' . $zipFileName);

    $zip = new \ZipArchive();

    if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {

        foreach ($paths as $path) {
            $zip->addFile($path, basename($path));
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    return back()->with('error', 'Unable to create certificate ZIP file.');
}


/*
|--------------------------------------------------------------------------
| Check required fields used in Certificate Blade templates
|--------------------------------------------------------------------------
*/

private function getMissingCertificateFields($student)
{
    $missing = [];

    // Student details
    if (!filled($student->student_name)) {
        $missing[] = 'Student Name';
    }

    if (!filled($student->father_name_with_title)) {
        $missing[] = 'Father Name';
    }

    if (!filled($student->gender)) {
        $missing[] = 'Gender';
    }

    // Required course information
    $courseName = strtolower(trim($student->course_name ?? ''));

    $invalidCourseValues = [
        '',
        'na',
        'n/a',
        'nd',
        'n/d',
        'not decided',
        'not selected',
    ];

    if (in_array($courseName, $invalidCourseValues, true)) {
        $missing[] = 'Course / Technology';
    }

    if (!filled($student->sno)) {
        $missing[] = 'S.No.';
    }

    // Student dates (NOT session dates)
    if (!filled($student->start_date)) {
        $missing[] = 'Student Start Date';
    }

    if (!filled($student->end_date)) {
        $missing[] = 'Student End Date';
    }

    // Session display name is printed in the certificate
    if (
        !$student->sessionData ||
        !filled($student->sessionData->session_display_name)
    ) {
        $missing[] = 'Session Name';
    }

    // College / place information
    if ($student->is_place) {

        if (!filled($student->place)) {
            $missing[] = 'Place';
        }

    } else {

        $collegeName = $student->collegeData->college_display_name
            ?? $student->collegeData->college_name
            ?? null;

        if (!filled($collegeName)) {
            $missing[] = 'College Name';
        }
    }

    // Female students: marital status affects the printed title
    if (
        strtolower(trim($student->gender ?? '')) === 'female' &&
        is_null($student->is_married)
    ) {
        $missing[] = 'Marital Status';
    }

    return $missing;
}
    public function nov_3_downloadCertificateMultiple_3nov(Request $request)
    {
        // dd($request);
        // dd($request->all());
        $ids = json_decode($request->ids, true);
        $isPursuing = $request->boolean('is_pursuing');
        $isInternship = $request->boolean('is_internship');
        $isMonthName = !empty($request->is_month_name) ? $request->is_month_name : "no";
        // dd($request->request);
        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'No students selected.');
        }

        // Ensure IDs are integers
        $ids = array_map('intval', $ids);
       
        $collegeName = null;

        if ($request->filled('college_name')) {
            $college = \App\Models\College::find($request->college_name);

            if ($college) {
                $collegeName = strtolower(str_replace(' ', '_', $college->FullName));
            }
        }

        $students = Student::whereIn('id', $ids)->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Selected students not found.');
        }

        // Generate (or reuse) PDFs and collect file paths
        $pdfPaths = [];
        // $forceUpdate = $request->force_update == 1;
        
        foreach ($students as $student) {            
             // ✅ Case 1: empty → set
           
            $pdfPath = $this->generatePdf($student, $isPursuing, $isInternship, $isMonthName);

            if (file_exists($pdfPath)) {
                $pdfPaths[] = $pdfPath;
            }
        }

        // If only one PDF, return it directly
        if (count($pdfPaths) === 1) {
            $singlePath = $pdfPaths[0];
            $downloadName = basename($singlePath);

            // Return the single PDF with proper headers
            return response()->download($singlePath, $downloadName, [
                'Content-Type' => 'application/pdf'
            ]);
        }

         $date = strtolower(date('d_F'));

         if ($isPursuing && !$isInternship) {

            $baseName = 'pursuing_certificate_letters_';

        } elseif ($isPursuing && $isInternship) {

            $baseName = 'pursuing_internship_certificate_letters_';

        } elseif (!$isPursuing && $isInternship) {

            $baseName = 'internship_certificate_letters_';

        } else {

            $baseName = 'certificate_letters_';
        }
        // dd($baseName, $isPursuing, $isInternship);
        // $baseName = $isPursuing ? 'pursuing_certificate_letters_' : 'certificate_letters_';
        if ($collegeName) {
            $zipFileName = "{$baseName}_{$collegeName}_{$date}.zip";
        } else {
            $zipFileName = "{$baseName}_{$date}.zip";
        }
        // Otherwise create ZIP
        // $zipFileName = 'certificate_letters_' . time() . '.zip';
        $zipFullPath = storage_path('app/' . $zipFileName);

        $zip = new ZipArchive();
        if ($zip->open($zipFullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($pdfPaths as $path) {
                // Use a friendlier name inside zip (only filename)
                $zip->addFile($path, basename($path));
            }
            $zip->close();

            // Return and delete zip after download
            return response()->download($zipFullPath, $zipFileName)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Could not create ZIP file.');
    }

    public function updateCertificateIssueDateMultiple(Request $request)
    {
       
        // dd($request->all());
        $ids = json_decode($request->ids, true);
       

        // dd($request->request);
        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'No students selected.');
        }

        // Ensure IDs are integers
        $ids = array_map('intval', $ids);
        $issueDate = $request->issue_date;
        $forceUpdate = $request->force_update;
        
        $students = Student::whereIn('id', $ids)->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Selected students not found.');
        }

        $forceUpdate = $request->boolean('force_update'); // best way

        $field = 'certificate_issue_date';
        foreach ($students as $student) {            
             // ✅ Case 1: empty → set
            if (empty($student->$field)) {
                 
                $student->$field = $issueDate;
                $student->save();
                continue;
            }

            // ✅ Case 2: force update → overwrite
            if ($forceUpdate) {
                 
                $student->$field = $issueDate;
                $student->save();
            }
             
            $student->save();
           
        }
            return redirect()
            ->route('certificates.index')
            ->with('success', "Issue Date Updated successfully.");
          
    }

    public function moveMultipleToCertificate(Request $request)
    {
        // Expecting JSON string or array in $request->ids
        $idsPayload = $request->input('ids');

        if (empty($idsPayload)) {
            return back()->with('error', 'No students selected.');
        }

        // Decode possible JSON string
        $ids = is_array($idsPayload) ? $idsPayload : json_decode($idsPayload, true);

        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'Invalid selection.');
        }

        // Validate all selected students exist and pending fees = 0
        foreach ($ids as $studentId) {
            // $student = Student::find($studentId);
            $student = Student::with(['sessionData', 'durationData','collegeData'])->find($studentId);
            if (!$student) {
                return back()->with('error', "Student (ID: {$studentId}) not found.");
            }
            // NEW CHECK: Has the student paid anything?
            // $totalPaid = $student->total_fees - $student->pending_fees;
            if ($student->pending_fees > 0) {
                return back()->with(
                    'error',
                    "Cannot Shift {$student->student_name}. Showing pending fee in record."
                );
            }

            // if ($totalPaid <= 0) {
            //     return back()->with(
            //         'error',
            //         "Cannot Shift {$student->student_name}. No payment submitted yet."
            //     );
            // }

            // if($student->count_receipt_download == 0){
            //     return back()->with(
            //         'error',
            //         "Cannot Shift {$student->student_name}. No payment slip downloaded yet."
            //     );
            // }

            // if($student->email_count_confirmation == 0){
            //     return back()->with(
            //         'error',
            //         "Cannot Shift {$student->student_name}. No Confirmation Letter downloaded yet."
            //     );
            // }
        }

        // If we reach here, all students are OK — process each
        foreach ($ids as $studentId) {
            $student = Student::find($studentId);
            if (!$student) continue; // defensive

            $student->certificate_status = 1; // confirmed
            $student->save();
        }

        return back()->with('success', 'Student send to Certificate Section.');
    }

    public function moveMultipleToConfirmation(Request $request)
    {
        // Expecting JSON string or array in $request->ids
        $idsPayload = $request->input('ids');
        // dd($idsPayload);
        if (empty($idsPayload)) {
            return back()->with('error', 'No students selected.');
        }

        // Decode possible JSON string
        $ids = is_array($idsPayload) ? $idsPayload : json_decode($idsPayload, true);

        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'Invalid selection.');
        }

        // Validate all selected students exist and pending fees = 0
        foreach ($ids as $studentId) {
            // $student = Student::find($studentId);
            $student = Student::with(['sessionData', 'durationData','collegeData'])->find($studentId);
            if (!$student) {
                return back()->with('error', "Student (ID: {$studentId}) not found.");
            }
        }

        // If we reach here, all students are OK — process each
        foreach ($ids as $studentId) {
            $student = Student::find($studentId);
            if (!$student) continue; // defensive

            $student->certificate_status = 0; // confirmation
            $student->save();
        }

        return back()->with('success', 'Student sent back to Confirmation Section.');
    }


    public function issueCertificate($id)
    {
        // $student = Student::findOrFail($id);
        $student = Student::with(['sessionData', 'durationData','collegeData'])->find($id);

        // 🔥 1. Check if pending fees exists
        if ($student->pending_fees > 0) {
            return redirect()->back()->with('error', "Cannot Confirm. Pending fees: ₹{$student->pending_fees}");
        }

        // 2. Generate PDF dynamically
        $filePath = $this->generatePdf($student);

        // 3. Send email with attachment
        // Mail::to($student->email_id)
        //     ->send(new CertificateIssuedMail($student, $filePath));

        // 4. Increment student's certificate email count
        // $student->increment('email_count_certificate');

        // 5. Increment global email count
        // $emailCount = EmailCount::firstOrCreate(
        //     ['email' => $student->email_id],
        //     ['count' => 0]
        // );
        // $emailCount->increment('count');

        $student->certificate_status = 2; // certificate send
        $student->certificate_send_date = now();
        $student->close_date = now();
        $student->save();

        return redirect()->back()->with('success', 'Certificate issued and email sent.');
    }

    public function issueMultiple(Request $request)
    {
        // Expecting JSON string or array in $request->ids
        $idsPayload = $request->input('ids');

        if (empty($idsPayload)) {
            return back()->with('error', 'No students selected.');
        }

        // Decode possible JSON string
        $ids = is_array($idsPayload) ? $idsPayload : json_decode($idsPayload, true);

        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'Invalid selection.');
        }

        // Validate all selected students exist and pending fees = 0
        foreach ($ids as $studentId) {
            // $student = Student::find($studentId);
            $student = Student::with(['sessionData', 'durationData','collegeData'])->find($studentId);
            if (!$student) {
                return back()->with('error', "Student (ID: {$studentId}) not found.");
            }
            if ($student->pending_fees > 0) {
                return back()->with('error', "Cannot Confirm {$student->student_name}. Pending fees: ₹{$student->pending_fees}");
            }
        }

        // If we reach here, all students are OK — process each
        foreach ($ids as $studentId) {
            $student = Student::find($studentId);
            if (!$student) continue; // defensive

            //return view('pdf.student_certificate', compact('student'));
            $filePath = $this->generatePdf($student);
            //die();
            // Send email
            // Mail::to($student->email_id)->send(new CertificateIssuedMail($student, $filePath));

            // Increment counters
            // $student->increment('email_count_certificate');
            $student->certificate_status = 2; // certificate send
            $student->certificate_send_date = now();
            // Only set close_date if it is currently NULL
            if (is_null($student->close_date)) {
                $student->close_date = now();
            }
            $student->save();

            EmailCount::firstOrCreate(['email' => $student->email_id], ['count' => 0])->increment('count');
        }

        return back()->with('success', 'Certificates issued to selected students.');
    }

    private function generateConfirmationPdf($student, $isInternship = false, $ismonthly = false, $is_logo_show = false)
    {
        // dd($isInternship, $ismonthly, $is_logo_show);
     // Create folder path for today
        $date = Carbon::now()->format('Y-m-d');
        $folderPath = public_path("studentConfirmation/{$date}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        // Create PDF file name
        // $fileName = $student->id . '_' . preg_replace('/\s+/', '_', $student->student_name) . '.pdf';
        $studentName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->student_name));
        $fatherName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->f_name));
        // $collegeName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->CollegeData->FullName));
        $collegeOrPlace = optional($student->CollegeData)->FullName ?: $student->place;

        // sanitize
        $collegeName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($collegeOrPlace));

        $dateFormatted = Carbon::now()->format('d_F_Y'); // 26_March_2015

        if($isInternship){
            $fileName = "{$studentName}_{$fatherName}_{$collegeName}_{$dateFormatted}_internship_letter.pdf";
        }else{
            $fileName = "{$studentName}_{$fatherName}_{$collegeName}_{$dateFormatted}_confirmation_letter.pdf";    
        }
        

        $filePath = $folderPath . '/' . $fileName;

        $regenerate = true;

        // Check if file exists and whether student data changed
        if (file_exists($filePath)) {
            $fileModified = filemtime($filePath);
            $studentUpdated = strtotime($student->updated_at);

            // Only skip regeneration if PDF is newer than student update
            if ($studentUpdated <= $fileModified) {
                //$regenerate = false;
            }
        }

        // Generate or overwrite PDF if needed

        if ($regenerate) {
            
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'P',
                'margin_left' => 0,
                'margin_right' => 0,
                'margin_top' => 0,
                'margin_bottom' => 0,
            ]);
        
            $mpdf->SetHTMLHeader($this->getPDFHeader());
            $mpdf->SetHTMLFooter($this->getPDFFooter());

            if($isInternship){
                $view = "pdf.internship_detail";
            }else{
                $view = "pdf.confirmation_detail";
            }

            $html = view($view, compact('student','isInternship','ismonthly','is_logo_show'))->render();
        
            $mpdf->WriteHTML($html);
            $mpdf->Output($filePath, 'F');
            //return response()->download($filePath);
        }

         return $filePath;
        // if ($regenerate) {
        //     $pdf = Pdf::loadView('pdf.confirmation_detail', ['student' => $student])
        //               ->setPaper('a4', 'portrait')  // or 'portrait'
        //               ->setOption('dpi', 150)        // higher resolution
        //               ->setOption('defaultFont', 'sans-serif');

        //     $pdf->save($filePath);
        // }
        return $filePath;
    }


    function getPDFHeader()
    {
        return '<div style="position: fixed; top: -35px;" class="head-shape">
            <img src="'. public_path('images/confirmation_images/head-shape.png').'"/>
        </div>';
    }



    function getPDFFooter()
    {
        return '<div style="position: fixed; bottom: -35px;" class="ct-footer-shape">
                    <img src="'.public_path('images/confirmation_images/footer-shape-11.png').'"/>
                </div>';
    }


private function generatePdf($student, $isPursuing = false, $isInternship = false, $isMonthName = "no")
    {
        
     // Create folder path for today
        $date = Carbon::now()->format('Y-m-d');
        $folderPath = public_path("student_certificate/{$date}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        // Create PDF file name
        // $fileName = $student->id . '_' . preg_replace('/\s+/', '_', $student->student_name) . '.pdf';
        $studentName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->student_name));
        $fatherName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->f_name));
        // $collegeName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->CollegeData->FullName));
        $collegeOrPlace = optional($student->CollegeData)->FullName ?: $student->place;

        // sanitize
        $collegeName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($collegeOrPlace));

        $dateFormatted = Carbon::now()->format('d_F_Y'); // 26_March_2015

        if ($isPursuing && !$isInternship) {

            $certificateType = 'pursuing_certificate';

        } elseif ($isPursuing && $isInternship) {

            $certificateType = 'pursuing_internship_certificate';

        } elseif (!$isPursuing && $isInternship) {

            $certificateType = 'internship_certificate';

        } else {

            $certificateType = 'certificate';
        }

        $fileName = "{$studentName}_{$fatherName}_{$collegeName}_{$dateFormatted}_{$certificateType}.pdf";

        // $fileName = "{$studentName}_{$fatherName}_{$collegeName}_{$dateFormatted}_certificate.pdf";
        $filePath = $folderPath . '/' . $fileName;

        $regenerate = true;

        // Check if file exists and whether student data changed
        if (file_exists($filePath)) {
            $fileModified = filemtime($filePath);
            $studentUpdated = strtotime($student->updated_at);

            // Only skip regeneration if PDF is newer than student update
            if ($studentUpdated <= $fileModified) {
                //$regenerate = false;
            }
        }
        // echo $filePath;
        // Generate or overwrite PDF if needed
        if ($regenerate) {
            
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'P',
                'margin_left' => 0,
                'margin_right' => 0,
                'margin_top' => 0,
                'margin_bottom' => 0,
            ]);
        
            $mpdf->SetHTMLHeader($this->getPDFHeader());

            $mpdf->SetHTMLFooter($this->getPDFFooter());
            
            if($isPursuing && $isInternship == false){
                $view = "pdf.student_pursuing_certificate";
            } else if($isPursuing == true && $isInternship == true){
                $view = "pdf.student_pursuing_internship_certificate";
            } else if($isPursuing == false && $isInternship == true){
                $view = "pdf.student_internship_certificate";
            } else{
                $view = "pdf.student_certificate";
            }

            $html = view($view, compact('student', 'isMonthName'))->render();
        
            $mpdf->WriteHTML($html);
            $mpdf->Output($filePath, 'F');
            //return response()->download($filePath);
        }

        return $filePath;
    }
    
    private function gsaeneratePdf_old($student)
    {
     // Create folder path for today
        $date = Carbon::now()->format('Y-m-d');
        $folderPath = public_path("student_certificate/{$date}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        // Create PDF file name
        $fileName = $student->id . '_' . preg_replace('/\s+/', '_', $student->student_name) . '.pdf';
        $filePath = $folderPath . '/' . $fileName;

        $regenerate = true;

        // Check if file exists and whether student data changed
        if (file_exists($filePath)) {
            $fileModified = filemtime($filePath);
            $studentUpdated = strtotime($student->updated_at);

            // Only skip regeneration if PDF is newer than student update
            if ($studentUpdated <= $fileModified) {
                //$regenerate = false;
            }
        }

        // $html = view('pdf.certificate_detail', [
        //     'student' => $student
        // ])->render();
        // echo $html;die;
        // dd($html);
        // Generate or overwrite PDF if needed
        if ($regenerate) {
            // $pdf = Pdf::loadView('pdf.student_certificate', ['student' => $student])
            //           ->setPaper('a4', 'portrait')  // or 'portrait'
            //           ->setOption('dpi', 150)        // higher resolution
            //           ->setOption('defaultFont', 'sans-serif');
            // return $pdf->stream('student-certificate.pdf');
            // return $pdf->download('student-certificate.pdf');
            $pdf->save($filePath);
        }

        return $filePath;
    }


   private function generatePaymentReceiptPdf($student)
    {
        $date = \Carbon\Carbon::now()->format('Y-m-d');
        $folderPath = public_path("paymentReceipts/{$date}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        // Receipt No.
        $receiptNumber = strtoupper(uniqid("RCT"));

        $amount = $student->reg_fees + ($student->paid_fees ?? 0);
        $AmountInWords = ucwords(
            (new \NumberFormatter('en', \NumberFormatter::SPELLOUT))->format($amount)
        );

        // Payment amount (you can change this)
        // $amount = $student->reg_fees;
        $PaidFees = $student->paid_fees ?? 0;
        // Convert amount to words
        $PaidFeesAmountInWords = ucwords(
            (new \NumberFormatter('en', \NumberFormatter::SPELLOUT))->format($PaidFees)
        );

        $RegFeesAamount = ($student->reg_fees ?? 0);
        // Convert amount to words
        $RegFeeAmountInWords = ucwords(
            (new \NumberFormatter('en', \NumberFormatter::SPELLOUT))->format($RegFeesAamount)
        );
        
        $TotalFeesAamount = ($student->total_fees ?? 0);
        // Convert amount to words
        $TotalFeesAmountInWords = ucwords(
            (new \NumberFormatter('en', \NumberFormatter::SPELLOUT))->format($TotalFeesAamount)
        );
        
        $PendingFeesAmount = ($student->pending_fees ?? 0);
        // Convert amount to words
        $PendingFeesAmountInWords = ucwords(
            (new \NumberFormatter('en', \NumberFormatter::SPELLOUT))->format($PendingFeesAmount)
        );

        // PDF Name
        // $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $student->student_name);
        // $fileName = $student->id . '_' . $safeName . '_receipt.pdf';
        
        $studentName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->student_name));
        $fatherName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->f_name));
        // $collegeName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($student->CollegeData->FullName));
        $collegeOrPlace = optional($student->CollegeData)->FullName ?: $student->place;

        // sanitize
        $collegeName = preg_replace('/[^A-Za-z0-9]+/', '_', trim($collegeOrPlace));

        $dateFormatted = Carbon::now()->format('d_F_Y'); // 26_March_2015

        $fileName = "{$studentName}_{$fatherName}_{$collegeName}_{$dateFormatted}_receipt.pdf";

        $filePath = $folderPath . '/' . $fileName;

        // Render PDF with ALL dynamic values
        // $pdf = \PDF::loadView('pdf.payment_receipt', [
        //     'student'        => $student,
        //     'receiptNumber'  => $receiptNumber,
        //     'amount'         => $amount,
        //     'amountInWords'  => $amountInWords,
        //     'payment_mode'   => 'Cash',   // default
        //     'transaction_no' => 'N/A',    // default
        // ])
        // ->setPaper('a4')
        // ->setOption('dpi', 150)
        // ->setOption('defaultFont', 'sans-serif');

        // $pdf->save($filePath);


        $mpdf = new Mpdf([
            'mode'           => 'utf-8',
            'format'         => 'A5',
            'orientation'    => 'L',
            'margin_left'    => 10,
            'margin_right'   => 10,
            'margin_top'     => 5,
            'margin_bottom'  => 5,
            'default_font'   => 'sans-serif',
            'dpi'            => 150,
        ]);

        // Render Blade view to HTML
        $html = view('pdf.payment_receipt', [
            'student'        => $student,
            'receiptNumber'  => $receiptNumber,
            'PaidFees' => $PaidFees,
            'PaidFeesAmountInWords' => $PaidFeesAmountInWords,
            'RegFeesAamount' => $RegFeesAamount,
            'RegFeeAmountInWords' => $RegFeeAmountInWords,
            'TotalFeesAamount' => $TotalFeesAamount,
            'TotalFeesAmountInWords' => $TotalFeesAmountInWords,
            'PendingFeesAmount' => $PendingFeesAmount,
            'PendingFeesAmountInWords' => $PendingFeesAmountInWords,
            'mode' => $student->is_online ? 'Online' : 'Offline', // online/Offline
            'amount'         => $amount,
            'amountInWords'  => $AmountInWords,
            'payment_mode'   => 'Cash',
            'transaction_no' => 'N/A',
        ])->render();

        // Write HTML to PDF
        $mpdf->WriteHTML($html);

        // Save PDF to file path
        $mpdf->Output($filePath, 'F');


        return $filePath;
    }

    private function generatePaymentReceiptPdf22dec($student)
    {
        $date = \Carbon\Carbon::now()->format('Y-m-d');
        $folderPath = public_path("paymentReceipts/{$date}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        // Receipt No.
        $receiptNumber = strtoupper(uniqid("RCT"));

        // Payment amount (you can change this)
        $amount = $student->reg_fees;

        // Convert amount to words
        $amountInWords = ucwords(
            (new \NumberFormatter('en', \NumberFormatter::SPELLOUT))->format($amount)
        );

        // PDF Name
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $student->student_name);
        $fileName = $student->id . '_' . $safeName . '_receipt.pdf';
        $filePath = $folderPath . '/' . $fileName;

        // Render PDF with ALL dynamic values
        $pdf = \PDF::loadView('pdf.payment_receipt', [
            'student'        => $student,
            'receiptNumber'  => $receiptNumber,
            'amount'         => $amount,
            'amountInWords'  => $amountInWords,
            'payment_mode'   => 'Cash',   // default
            'transaction_no' => 'N/A',    // default
        ])
        ->setPaper('a4')
        ->setOption('dpi', 150)
        ->setOption('defaultFont', 'sans-serif');

        $pdf->save($filePath);

        return $filePath;
    }


    public function managerIndex(Request $request)
    {
        $query = Student::query();

        // Filters
        if ($request->filled('student_name')) {
            $query->where('student_name', 'like', '%' . $request->student_name . '%');
        }

        if ($request->filled('f_name')) {
            $query->where('f_name', 'like', '%' . $request->f_name . '%');
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('session')) {
            $query->where('session', $request->session); // use 'session' not session_id
        }

        if ($request->filled('college_name')) {
            $query->where('college_name', $request->college_name);
        }

        if ($request->filled('email_id')) {
            $query->where('email_id', 'like', '%' . $request->email_id . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // if ($request->filled('technology')) {
        //     $query->where('technology', $request->technology);
        // }

        if ($request->filled('technology')) {
            $query->whereRaw(
                "FIND_IN_SET(?, technology)",
                [$request->technology]
            );
        }


        // if ($request->filled('department')) {
        //     $query->where('department', $request->department);
        // }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }
        if ($request->filled('pending_fees') && $request->pending_fees == 1) {
            $query->where('pending_fees', '>', 0.00);
        }



        $students = $query->paginate(10);

        return view('manager.student', [
            'students'    => $students, // use pagination
            'colleges'    => College::all(),
            'sessions'    => StudentSession::all(),
            'courses'     => Course::all(),
            'batches'     => Batch::all(),
            'users'       => User::all(),
            'departments' => Department::all(),
            'reference'   => Reference::all(),
        ]);
    }

    public function salesIndex(Request $request)
    {
        $query = Student::query();

        // Filters
        if ($request->filled('student_name')) {
            $query->where('student_name', 'like', '%' . $request->student_name . '%');
        }

        if ($request->filled('f_name')) {
            $query->where('f_name', 'like', '%' . $request->f_name . '%');
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('session')) {
            $query->where('session', $request->session); // use 'session' not session_id
        }

        if ($request->filled('college_name')) {
            $query->where('college_name', $request->college_name);
        }

        if ($request->filled('email_id')) {
            $query->where('email_id', 'like', '%' . $request->email_id . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // if ($request->filled('technology')) {
        //     $query->where('technology', $request->technology);
        // }

        if ($request->filled('technology')) {
            $query->whereRaw(
                "FIND_IN_SET(?, technology)",
                [$request->technology]
            );
        }


        // if ($request->filled('department')) {
        //     $query->where('department', $request->department);
        // }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }
        if ($request->filled('pending_fees') && $request->pending_fees == 1) {
            $query->where('pending_fees', '>', 0.00);
        }



        $students = $query->paginate(10);

        return view('sales.student', [
            'students'    => $students, // use pagination
            'colleges'    => College::all(),
            'sessions'    => StudentSession::all(),
            'courses'     => Course::all(),
            'batches'     => Batch::all(),
            'users'       => User::all(),
            'departments' => Department::all(),
            'reference'   => Reference::all(),
        ]);
    }

    public function pendingFees()
    {
        $activeSessionId = session('admin_session_id');

        $students = Student::where('pending_fees', '>', 0)
                           
                           ->where('certificate_status', 1)
                           ->where('session', $activeSessionId)
                           ->paginate(50);
                           
        return view('pending_fees', compact('students'));
    }

    public function closingList()
    {
        $activeSessionId = session('admin_session_id');

        $students = Student::where('pending_fees', 0)
                           ->where('certificate_status', 2)
                           ->where('email_count_certificate','>' ,0)
                           ->where('session', $activeSessionId)
                           ->paginate(50);

        return view('closing_list', compact('students'));
    }

    public function pendingFeesold()
    {

        $students = Student::where('pending_fees', '>', 0)
                           ->whereDate('next_due_date', '<=', now())
                           ->paginate(10);

        return view('pending_fees', compact('students'));
    }


    //Pending STudent whose session not added
     public function pendingStudents(Request $request)
    {   
        $notificationMode = $request->notification ?? null;

        $query = Student::query();
        
        $query->where(function ($q) {
            $q->whereNull('session')
              ->orWhere('session', '');
        });
        
        $students = $query->paginate(100);

        $sessions = StudentSession::all();
        $colleges = College::all();
        $courses = Course::all();
        $batches = Batch::all();
        $references = Reference::all();
        $departments = Department::all();
        $users = User::all();
        $student_status = StudentStatus::all();

        //pending fee
        $dismissed = session('dismiss_pending_fee');
        $activeSessionNo = session('admin_session_id');
            
            $pendingStudents = !$dismissed
                ? Student::where('pending_fees', '>', 0)
                    ->whereDate('next_due_date', '<=', now())
                    ->where('session', $activeSessionNo)
                    ->where('certificate_status', 1)
                    ->orderBy('next_due_date', 'asc')
                    ->take(10)
                    ->get()
                : collect();
        

        return view('students.pending_student_index', compact('students','sessions','colleges','courses','batches','references','departments','users','student_status','pendingStudents'));
    }

    private function generateIdCard($student): string
    {
        $mpdf = new Mpdf([
            'format' => [54, 85.6],
            // 'format' => [85.6, 54],
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 0,
        ]);

         // Footer HTML
        

        $html = View::make('students.id-card-pdf', compact('student'))->render();
        $mpdf->WriteHTML($html);

        return $mpdf->Output('', 'S');
    }

    public function downloadIdStudentCard(Student $student)
    {
        $pdf = $this->generateIdCard($student);
        $name = strtoupper(str_replace(' ', '_', $student->student_name));

        // return response(
        //     $this->generateIdCard($student),
        //     200,
        //     [
        //         'Content-Type' => 'application/pdf',
        //         'Content-Disposition' => 'inline; filename="id-card.pdf"',
        //     ]
        // );
        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="ID_CARD_'.$name.'.pdf"');
    }

    public function verifyStudents()
    {
        $students = Student::latest()->get();
        return view('verify_students.index', compact('students'));
    }

    public function verifyStudentsLink()
    {
        return view('verify_students.link_index');
    }

    public function exportExcel(Request $request)
    {
         // dd($request);
        // $date = strtolower(now()->format('d_F'));

        // default filename
        // $fileName = 'students_list_' . $date;
        // if ($request->filled('technology')) {

        //     $fileName = 'students_technology_' . $date;
        // }
        // if ($request->filled('gender')) {

        //     $fileName = 'students_' . $request->gender . '_' . $date;
        // }
        // // change filename based on fee filter
        // if ($request->filled('fee_filter')) {

        //     $fileName = 'students_' . $request->fee_filter . '_' . $date;
        // }

        $date = strtolower(now()->format('d_F'));

        $parts = ['students'];

        // Basic filters
        if ($request->filled('student_name')) {
            $parts[] = Str::slug($request->student_name, '_');
        }

        if ($request->filled('f_name')) {
            $parts[] = 'fname_' . Str::slug($request->f_name, '_');
        }

        if ($request->filled('sno')) {
            $parts[] = 'sno_' . $request->sno;
        }

        if ($request->filled('gender')) {
            $parts[] = strtolower($request->gender);
        }

        if ($request->filled('session')) {
            $parts[] = 'session_' . $request->session;
        }

        if ($request->filled('college_name')) {
            $parts[] = Str::slug($request->college_name, '_');
        }

        if ($request->filled('email_id')) {
            $parts[] = 'email';
        }

        // Status / flags
        if ($request->filled('status')) {
            $parts[] = strtolower($request->status);
        }

        if ($request->filled('is_intern')) {
            $parts[] = $request->is_intern ? 'intern' : 'non_intern';
        }

        if ($request->filled('is_online')) {
            $parts[] = $request->is_online ? 'online' : 'offline';
        }

        // Fees
        if ($request->filled('registration_fee')) {
            $parts[] = 'fee_' . $request->registration_fee;
        }

        if ($request->filled('fee_filter')) {
            $parts[] = $request->fee_filter;
        }

        if ($request->filled('pending_fees') && $request->pending_fees == 1) {
            $parts[] = 'pendingfees';
        }

        // Technology
        if ($request->filled('technology')) {
            $parts[] = Str::slug($request->technology, '_');
        }

         

        // Offers
        if ($request->filled('part_time_offer')) {
            $parts[] = 'parttime';
        }

        if ($request->filled('placement_offer')) {
            $parts[] = 'placement';
        }

        if ($request->filled('pg_offer')) {
            $parts[] = 'pg';
        }

        if ($request->filled('confirmation_sent')) {
            $parts[] = 'confirmation_sent';
        }

        if ($request->filled('certificate_sent')) {
            $parts[] = 'certificate_sent';
        }

         

         
        // Final filename
        $fileName = implode('_', $parts) . '_' . $date . '.xlsx';

        // Prevent too long filename
        $fileName = substr($fileName, 0, 150);


        // Selected checkbox IDs take priority over applied filters.
        $selectedIds = $request->input('selected_ids', []);

        if (is_string($selectedIds)) {
            $selectedIds = json_decode($selectedIds, true) ?? [];
        }

        if (!is_array($selectedIds)) {
            $selectedIds = [];
        }

        $selectedIds = array_values(array_unique(array_filter(
            $selectedIds,
            function ($id) {
                return filter_var($id, FILTER_VALIDATE_INT) !== false && (int) $id > 0;
            }
        )));
        // dd($selectedIds);
        if (!empty($selectedIds)) {
            $request->merge([
                'selected_ids' => $selectedIds,
            ]);
        }


        return Excel::download(
            new StudentListExport($request),
             $fileName
        );
    }

    public function copyStudents(Request $request)
    {
        $request->validate([
            'student_ids' => 'required',
            'session' => 'required|exists:student_sessions,id',
        ]);

        $ids = json_decode($request->student_ids, true);

        $students = Student::whereIn('id', $ids)->get();

        foreach ($students as $student) {

            // OPTIONAL safety: prevent same student + same session duplicate
            $exists = Student::where('contact', $student->contact)
                ->where('session', $request->session)
                ->exists();

            if ($exists) {
                continue;
            }

            // 🔴 PURE COPY
            $newStudent = $student->replicate();

            // 🔴 ONLY CHANGE SESSION
            $newStudent->session = $request->session;

            // 🔴 NOTHING ELSE TOUCHED
            $newStudent->save();
        }

        return redirect()->back()->with('success', 'Students copied successfully.');
    }

    public function makeInterns(Request $request)
    {
        // dd($request);
        $request->validate([
            'ids' => 'required'
        ]);

        // Decode safely
        $ids = json_decode($request->ids, true);
        // dd($ids);
        // If empty / invalid JSON
        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'No students selected.');
        }

        // Get only existing IDs
        $validIds = Student::whereIn('id', $ids)->pluck('id')->toArray();

        // If no valid students found
        if (empty($validIds)) {
            return back()->with('error', 'Selected students do not exist.');
        }

        // Update interns
        Student::whereIn('id', $validIds)->update([
            'is_intern' => 1
        ]);

        return back()->with('success', 'Students marked as intern successfully.');
    }


    // Add to dropout
    public function moveToDropout(Request $request)
    {
        // dd($request);
        $request->validate([
            'ids' => 'required'
        ]);

        // Decode safely
        $ids = json_decode($request->ids, true);
        // dd($ids);
        // If empty / invalid JSON
        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'No students selected.');
        }

        // Get only existing IDs
        $validIds = Student::whereIn('id', $ids)->pluck('id')->toArray();

        // If no valid students found
        if (empty($validIds)) {
            return back()->with('error', 'Selected students do not exist.');
        }

        // Update interns
        Student::whereIn('id', $validIds)->update([
            'certificate_status' => 4,
             'deleted_at' => now(),
        ]);

        return back()->with('success', 'Students moved to dropout successfully.');
    }

    /*---Edit Bulk Students-----*/
    
public function bulkUpdate(Request $request)
{
    // Decode selected student IDs
    $ids = json_decode($request->ids, true);

    // Validate selected IDs
    if (empty($ids) || !is_array($ids)) {
        return back()->with('error', 'Please select at least one student.');
    }

    $data = [];

    /*
    |--------------------------------------------------------------------------
    | Existing Bulk Update Fields
    |--------------------------------------------------------------------------
    */

    if ($request->filled('college_id')) {
        $data['college_name'] = $request->college_id;
    }

    if ($request->filled('technology')) {
        $data['technology'] = $request->technology;
    }

    if ($request->filled('start_date')) {
        $data['start_date'] = $request->start_date;
    }

    if ($request->filled('end_date')) {
        $data['end_date'] = $request->end_date;
    }

    // Placement Offer
    if ($request->filled('placement_offer')) {
        $request->validate([
            'placement_offer' => 'required|in:0,1',
        ]);

        $data['placement_offer'] = $request->placement_offer;
    }

    // PG Offer
    if ($request->filled('pg_offer')) {
        $request->validate([
            'pg_offer' => 'required|in:0,1',
        ]);

        $data['pg_offer'] = $request->pg_offer;
    }

    /*
    |--------------------------------------------------------------------------
    | Bulk Confirmation / Certificate Status Update
    |--------------------------------------------------------------------------
    */

    if ($request->filled('document_status')) {

        $request->validate([
            'bulk_source' => 'required|in:student,certificate',
            'document_status' => 'required|in:0,1',
        ]);

        // Students page
        if ($request->bulk_source === 'student') {
            $data['confirmation_sent'] = (int) $request->document_status;
        }

        // Certificates page
        elseif ($request->bulk_source === 'certificate') {
            $data['certificate_sent'] = (int) $request->document_status;
        }
    }
    /*
    |--------------------------------------------------------------------------
    | Bulk Referred By Update
    |--------------------------------------------------------------------------
    */

    if ($request->has('referred_by')) {

        $referredBy = $request->input('referred_by');

        // Keep Existing: do not change either referral column
        if ($referredBy === '__keep__') {
            // No changes to referred_by or referred_by_type
        }

        // Direct: clear both referral columns
        elseif ($referredBy === '__direct__') {
            $data['referred_by'] = null;
            $data['referred_by_type'] = null;
        }

        // Reference or Sales Staff
        elseif ($referredBy !== null && $referredBy !== '') {

            $request->validate([
                'referred_by' => 'required|integer',
                'referred_by_type' => 'required|in:reference,staff',
            ]);

            $data['referred_by'] = $referredBy;
            $data['referred_by_type'] = $request->referred_by_type;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Update Selected Students
    |--------------------------------------------------------------------------
    */

    if (empty($data)) {
        return back()->with('info', 'No changes were selected.');
    }

    Student::whereIn('id', $ids)->update($data);

    return back()->with('success', 'Students updated successfully.');
}

    public function bulkUpdate_5nov(Request $request)
    {
        $ids = json_decode($request->ids, true);

        $data = [];

        // dd($request);

        if ($request->filled('college_id')) {
            $data['college_name'] = $request->college_id;
        }

        if ($request->filled('technology')) {
            $data['technology'] = $request->technology;
        }

        if ($request->filled('start_date')) {
            $data['start_date'] = $request->start_date;
        }

        if ($request->filled('end_date')) {
            $data['end_date'] = $request->end_date;
        }

        Student::whereIn('id', $ids)->update($data);

        return back()->with('success', 'Students updated successfully.');
    }


    public function importFeeForm()
    {
        return view('students.import_fee');
    }

    public function importFee(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls',
        ]);

        $file = $request->file('file');

        \DB::beginTransaction();

        try {

            $importer = new \App\Imports\StudentsFeeImport();
            \Maatwebsite\Excel\Facades\Excel::import($importer, $file);

            // Validation failures
            $failures = $importer->failures();
            if ($failures->isNotEmpty()) {

                \DB::rollBack();

                $messages = [];

                foreach ($failures as $failure) {
                    $messages[] =
                        "Row {$failure->row()} – {$failure->attribute()} – " .
                        implode(', ', $failure->errors());
                }

                return back()->withErrors($messages);
            }

            \DB::commit();

            // Final counts
            $total    = $importer->totalRows;
            $inserted = $importer->insertedRows;
            $skipped  = $importer->skippedRows;

            $message = "From {$total} records: {$inserted} records updated successfully, {$skipped} skipped.";

            // Warnings
            $warnings = $importer->duplicateContacts;

            if (!empty($warnings)) {
                return back()
                    ->with('success', $message)
                    ->withErrors($warnings);
            }

            return back()->with('success', $message);

        } catch (\Throwable $e) {
            dd($e);
            \DB::rollBack();

            return back()->withErrors([
                'Import failed: Something went wrong while importing the file.'
            ]);
        }
    }

    // public function downloadActiveSessionStudents()
    // {
    //     $activeSessionNo = session('admin_session_id');

    //     return Excel::download(
    //         new ActiveSessionStudentsExport($activeSessionNo),
    //         'active_session_students_fee_upload.xlsx'
    //     );
    // }
    public function downloadActiveSessionStudents()
    {
        $activeSessionNo = session('admin_session_id');

        if (!$activeSessionNo) {
            abort(403, 'Active session not found.');
        }

        return Excel::download(
            new StudentsFeeTemplateExport($activeSessionNo),
            'active_session_students_fee_upload.xlsx'
        );
    }


    public function moveToPlacement(Request $request)
    {
        $ids = json_decode($request->ids, true);

        if (empty($ids)) {
            return back()->with('error', 'No students selected');
        }

        DB::beginTransaction();

        try {

            $students = Student::whereIn('id', $ids)->get();

            if ($students->isEmpty()) {
                return back()->with('error', 'No valid students found');
            }

            $movedCount = 0; // 🔥 IMPORTANT

            foreach ($students as $student) {

                // Skip already placed
                if ($student->is_placed == 1) {
                    continue;
                }

                // Prevent duplicate placement entry
                $exists = Placement::where('student_id', $student->id)->exists();
                if ($exists) {
                    continue;
                }

                // Handle tech
                $tech = null;

                if (!empty($student->technology)) {
                    if (is_array($student->technology)) {
                        $tech = $student->technology[0] ?? null;
                    } else {
                        $tech = explode(',', $student->technology)[0] ?? null;
                    }
                }

                // Insert placement
                Placement::create([
                    'student_id'     => $student->id,
                    'student_name'   => $student->student_name,
                    'tech'           => $tech,
                    'placement_date' => now(),
                    'college_name'   => $student->college_name,
                    'phone_no'       => $student->contact,
                    'location'       => $student->place,
                    'session_id'     => $student->session,
                ]);

                // Update student
                $student->is_placed = 1;
                $student->save();
                $student->delete();

                $movedCount++; // 🔥 track success
            }

            // ❌ NOTHING MOVED
            if ($movedCount === 0) {
                DB::rollBack();
                return back()->with('error', 'All selected students are already placed');
            }

            DB::commit();

            return back()->with('success', "$movedCount students moved to placement successfully");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function toggleConfirmationSent(Request $request)
    {
        $student = Student::findOrFail($request->id);

        $student->confirmation_sent = $request->status;

        $student->save();

        return response()->json([
            'success' => true,
            'message' => $request->status
                ? 'Confirmation Letter marked as sent'
                : 'Confirmation Letter marked as not sent'
        ]);
    }

    public function bulkConfirmationStatus(Request $request)
    {
        // Expecting JSON string or array in $request->ids
        $idsPayload = $request->input('ids');

        if (empty($idsPayload)) {

            return back()->with(
                'error',
                'No students selected.'
            );
        }

        // Decode possible JSON string
        $ids = is_array($idsPayload)
            ? $idsPayload
            : json_decode($idsPayload, true);

        if (!is_array($ids) || count($ids) === 0) {

            return back()->with(
                'error',
                'Invalid selection.'
            );
        }

        Student::whereIn('id', $ids)
            ->update([
                'confirmation_sent' => $request->status
            ]);

        return back()->with(
            'success',
            $request->status
                ? 'Confirmation Letter marked as sent.'
                : 'Confirmation Letter marked as not sent.'
        );
    }

    public function bulkBlockNumbers(Request $request)
    {
        $request->validate([
            'ids' => 'required|json',
        ]);

        $ids = json_decode($request->ids, true);

        if (!is_array($ids) || empty($ids)) {
            return back()->with('error', 'No students selected.');
        }

        // Get selected students
        $students = Student::whereIn('id', $ids)
            ->whereNotNull('contact')
            ->where('contact', '!=', '')
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No valid contact numbers found.');
        }

        // Get unique contact numbers
        $numbers = $students
            ->pluck('contact')
            ->map(function ($number) {
                return trim($number);
            })
            ->filter()
            ->unique()
            ->values();

        $blockedCount = 0;
        $alreadyBlockedCount = 0;

        foreach ($numbers as $number) {

            // Already blocked → skip and continue
            if (BlockedNumber::where('number', $number)->exists()) {
                $alreadyBlockedCount++;
                continue;
            }

            // Only add to blocked_numbers
            BlockedNumber::create([
                'number'           => $number,
                'occurrence_count' => 0,
                'blocked_at'       => now(),
            ]);

            $blockedCount++;
        }

        $message = "{$blockedCount} number(s) added to block list.";

        if ($alreadyBlockedCount > 0) {
            $message .= " {$alreadyBlockedCount} number(s) already blocked and skipped.";
        }

        return back()->with('success', $message);
    }

    public function clearDues(Request $request)
    {
        $ids = json_decode($request->ids, true);

        if (!is_array($ids) || empty($ids)) {
            return back()->with('error', 'No students selected.');
        }

        DB::beginTransaction();

        try {
            $students = Student::whereIn('id', $ids)
                ->lockForUpdate()
                ->get();

            foreach ($students as $student) {
                $pendingFee = (float) ($student->pending_fees ?? 0);

                if ($pendingFee > 0) {
                    $student->paid_fees =
                        (float) ($student->paid_fees ?? 0) + $pendingFee;

                    $student->pending_fees = 0;

                    $student->save();
                }
            }

            DB::commit();

            return back()->with(
                'success',
                'Dues cleared successfully for selected students.'
            );

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with(
                'error',
                'Unable to clear dues. Please try again.'
            );
        }
    }

public function moveToCompetitor(Request $request)
{
    $validated = $request->validate([
        'student_id' => ['nullable', 'integer', 'min:1'],
        'ids'        => ['nullable'],
        'mode'       => ['nullable', 'in:move,copy'],
    ]);

    $mode = $validated['mode'] ?? 'move';

    $ids = [];

    if (!empty($validated['student_id'])) {
        $ids[] = (int) $validated['student_id'];
    }

    if ($request->filled('ids')) {
        $submittedIds = $request->input('ids');

        if (is_string($submittedIds)) {
            $submittedIds = json_decode($submittedIds, true);
        }

        if (!is_array($submittedIds)) {
            return back()->with('error', 'Invalid student selection.');
        }

        $ids = array_merge($ids, array_map('intval', $submittedIds));
    }

    $ids = array_values(array_unique(array_filter($ids)));

    if (empty($ids) || count($ids) > 200) {
        return back()->with('error', 'Select between 1 and 200 students.');
    }

    $successCount = 0;
    $skipped = [];
    $failed = [];

    $destinationColumns = Schema::getColumnListing('competitor_students');

    if (!in_array('source_student_id', $destinationColumns, true)) {
        return back()->with(
            'error',
            'The source_student_id column is missing from competitor_students.'
        );
    }

    foreach ($ids as $id) {

        try {

            $result = DB::transaction(function () use (
                $id,
                $mode,
                $destinationColumns
            ) {

                $student = Student::where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$student) {
                    return [
                        'status' => 'skipped',
                        'message' => "Student ID {$id} not found."
                    ];
                }

                $existingCompetitor = CompetitorStudent::withTrashed()
                    ->where('source_student_id', $student->id)
                    ->lockForUpdate()
                    ->first();

                // COPY: Do not create a duplicate.
                if ($existingCompetitor && $mode === 'copy') {
                    return [
                        'status' => 'skipped',
                        'message' => "{$student->student_name} already exists in Competitor Students."
                    ];
                }

                // Use raw stored values rather than accessor-modified values.
                $data = collect($student->getAttributes())
                    ->except([
                        'id',
                        'deleted_at',
                        'password',
                        'plain_password',
                        'remember_token',
                        'last_login',
                        'next_due_date',
                        'reg_due_amount',
                        'due_date',
                        'moved_to_intern',
                        'moved_to_competitor',
                    ])
                    ->all();

                $data = array_intersect_key(
                    $data,
                    array_flip($destinationColumns)
                );

                $data['source_student_id'] = $student->id;

                if (in_array('updated_at', $destinationColumns, true)) {
                    $data['updated_at'] = now();
                }

                if ($existingCompetitor) {

                    // MOVE: Update the existing Competitor Student record.
                    unset($data['created_at']);

                    if ($existingCompetitor->trashed()) {
                        $existingCompetitor->restore();
                    }

                    $existingCompetitor->fill($data);
                    $existingCompetitor->save();

                } else {

                    // Create a new Competitor Student record.
                    if (in_array('created_at', $destinationColumns, true)) {
                        $data['created_at'] = now();
                    }

                    CompetitorStudent::create($data);
                }

                // Only MOVE marks and deletes the original student.
                if ($mode === 'move') {

                    if (in_array('moved_to_competitor', Schema::getColumnListing('students'), true)) {
                        $student->moved_to_competitor = true;
                        $student->save();
                    }

                    $student->delete();
                }

                return [
                    'status' => 'success'
                ];

            });

            if ($result['status'] === 'success') {
                $successCount++;
            } else {
                $skipped[] = $result['message'];
            }

        } catch (Throwable $e) {

            Log::error('Move student to competitor failed.', [
                'student_id' => $id,
                'mode' => $mode,
                'error' => $e->getMessage(),
            ]);

            $failed[] = "Student ID {$id}: Something went wrong.";
        }
    }

    $action = $mode === 'copy' ? 'copied' : 'moved';

    $response = back();

    if ($successCount > 0) {
        $response->with(
            'success',
            "{$successCount} student(s) {$action} to Competitor Students successfully."
        );
    }

    $messages = array_merge($skipped, $failed);

    if (!empty($messages)) {
        $response->with('error', implode(' ', $messages));
    }

    if ($successCount === 0 && empty($messages)) {
        $response->with('error', 'No students were processed.');
    }

    return $response;
}


public function moveToIntern(Request $request)
{
    $validated = $request->validate([
        'student_id' => ['nullable', 'integer', 'min:1'],
        'ids'        => ['nullable'],
        'mode'       => ['nullable', 'in:move,copy'],
    ]);

    $mode = $validated['mode'] ?? 'move';

    $ids = [];

    if (!empty($validated['student_id'])) {
        $ids[] = (int) $validated['student_id'];
    }

    if ($request->filled('ids')) {
        $submittedIds = $request->input('ids');

        if (is_string($submittedIds)) {
            $submittedIds = json_decode($submittedIds, true);
        }

        if (!is_array($submittedIds)) {
            return back()->with('error', 'Invalid student selection.');
        }

        $ids = array_merge($ids, array_map('intval', $submittedIds));
    }

    $ids = array_values(array_unique(array_filter($ids)));

    if (empty($ids) || count($ids) > 200) {
        return back()->with('error', 'Select between 1 and 200 students.');
    }

    $successCount = 0;
    $skipped = [];
    $failed = [];

    $destinationColumns = Schema::getColumnListing('intern_students');

    if (!in_array('source_student_id', $destinationColumns, true)) {
        return back()->with(
            'error',
            'The source_student_id column is missing from intern_students.'
        );
    }

    foreach ($ids as $id) {

        try {

            $result = DB::transaction(function () use (
                $id,
                $mode,
                $destinationColumns
            ) {

                $student = Student::where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$student) {
                    return [
                        'status' => 'skipped',
                        'message' => "Student ID {$id} not found."
                    ];
                }

                // if ((bool) $student->moved_to_intern) {
                //     return [
                //         'status' => 'skipped',
                //         'message' => "{$student->student_name} is already marked as Intern."
                //     ];
                // }

                // $existingIntern = InternStudent::withTrashed()
                //     ->where('source_student_id', $student->id)
                //     ->lockForUpdate()
                //     ->first();

                $existingIntern = InternStudent::where('source_student_id', $student->id)
                    ->lockForUpdate()
                    ->first();

                // Skip only if the student was already moved.
                // if ((bool) $student->moved_to_intern) {
                //     return [
                //         'status' => 'skipped',
                //         'message' => "{$student->student_name} is already marked as Intern."
                //     ];
                // }
                    // dd('here');
                    // Skip only when moving an already-moved student.
                // if ($mode === 'move' && (bool) $student->moved_to_intern) {
                //     return [
                //         'status' => 'skipped',
                //         'message' => "{$student->student_name} is already marked as Intern."
                //     ];
                // }
                

                // COPY: Do not create a duplicate.
                if ($existingIntern && $mode === 'copy') {
                    return [
                        'status' => 'skipped',
                        'message' => "{$student->student_name} already exists in Intern Students."
                    ];
                }

                // Use raw stored values rather than accessor-modified values.
                $data = collect($student->getAttributes())
                    ->except([
                        'id',
                        'deleted_at',
                        'password',
                        'plain_password',
                        'remember_token',
                        'last_login',
                        
                        'next_due_date',
                        'reg_due_amount',
                        'due_date',
                        'moved_to_intern',
                    ])
                    ->all();

                $data = array_intersect_key(
                    $data,
                    array_flip($destinationColumns)
                );

                $data['source_student_id'] = $student->id;

                if (in_array('updated_at', $destinationColumns, true)) {
                    $data['updated_at'] = now();
                }

                if ($existingIntern) {

                    // MOVE: Update the existing Intern Student record.
                    unset($data['created_at']);

                    if ($existingIntern->trashed()) {
                        $existingIntern->restore();
                    }

                    $existingIntern->fill($data);
                    $existingIntern->save();

                } else {

                    // Create a new Intern Student record.
                    if (in_array('created_at', $destinationColumns, true)) {
                        $data['created_at'] = now();
                    }

                    InternStudent::create($data);
                }

                // Only MOVE marks and deletes the original student.
                if ($mode === 'move') {
                    $student->moved_to_intern = true;
                    $student->save();
                    $student->delete();
                }

                return [
                    'status' => 'success'
                ];

            });

            if ($result['status'] === 'success') {
                $successCount++;
            } else {
                $skipped[] = $result['message'];
            }

        } catch (Throwable $e) {

            Log::error('Move student to intern failed.', [
                'student_id' => $id,
                'mode' => $mode,
                'error' => $e->getMessage(),
            ]);

            $failed[] = "Student ID {$id}: Something went wrong.";
        }
    }

    $action = $mode === 'copy' ? 'copied' : 'moved';

    $response = back();

    if ($successCount > 0) {
        $response->with(
            'success',
            "{$successCount} student(s) {$action} successfully."
        );
    }

    $messages = array_merge($skipped, $failed);

    if (!empty($messages)) {
        $response->with('error', implode(' ', $messages));
    }

    if ($successCount === 0 && empty($messages)) {
        $response->with('error', 'No students were processed.');
    }

    return $response;
}

    public function moveToIntern_27nov(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['nullable', 'integer', 'min:1'],
            'ids'        => ['nullable'],
            'mode'       => ['nullable', 'in:move,copy'],
        ]);

        $mode = $validated['mode'] ?? 'move';

        // Support a single student or multiple selected students.
        $ids = [];

        if (!empty($validated['student_id'])) {
            $ids[] = (int) $validated['student_id'];
        }

        if ($request->filled('ids')) {
            $submittedIds = $request->input('ids');

            if (is_string($submittedIds)) {
                $submittedIds = json_decode($submittedIds, true);
            }

            if (!is_array($submittedIds)) {
                return back()->with('error', 'Invalid student selection.');
            }

            $ids = array_merge($ids, array_map('intval', $submittedIds));
        }

        $ids = array_values(array_unique(array_filter($ids)));

        if (empty($ids) || count($ids) > 200) {
            return back()->with('error', 'Select between 1 and 200 students.');
        }

        try {
            $count = DB::transaction(function () use ($ids, $mode) {
                $students = Student::whereIn('id', $ids)
                    ->lockForUpdate()
                    ->get();

                if ($students->count() !== count($ids)) {
                    throw new \RuntimeException(
                        'One or more students were not found.'
                    );
                }

                $destinationColumns = Schema::getColumnListing(
                    'intern_students'
                );

                if (!in_array('source_student_id', $destinationColumns, true)) {
                    throw new \RuntimeException(
                        'The source_student_id column is missing from intern_students.'
                    );
                }

                foreach ($students as $student) {
                    if ((bool) $student->moved_to_intern) {
                        throw new \RuntimeException(
                            "{$student->student_name} is already marked as Intern."
                        );
                    }

                    $alreadyTransferred = InternStudent::withTrashed()
                        ->where('source_student_id', $student->id)
                        ->exists();

                    if ($alreadyTransferred) {
                        throw new \RuntimeException(
                            "{$student->student_name} already exists in Intern Students."
                        );
                    }

                    // Use raw stored values rather than accessor-modified values.
                    $data = collect($student->getAttributes())
                        ->except([
                            'id',
                            'deleted_at',
                            'password',
                            'plain_password',
                            'remember_token',
                            'last_login',
                            'total_fees',
                            'reg_fees',
                            'paid_fees',
                            'pending_fees',
                            'next_due_date',
                            'reg_due_amount',
                            'due_date',
                            'moved_to_intern',
                        ])
                        ->all();

                    $data = array_intersect_key(
                        $data,
                        array_flip($destinationColumns)
                    );

                    $data['source_student_id'] = $student->id;

                    if (in_array('created_at', $destinationColumns, true)) {
                        $data['created_at'] = now();
                    }

                    if (in_array('updated_at', $destinationColumns, true)) {
                        $data['updated_at'] = now();
                    }

                    // Create the intern record first.
                    InternStudent::create($data);

                    // Mark the original record and soft-delete it.
                    // $student->moved_to_intern = true;
                    // $student->save();
                    // $student->delete();

                    // Only mark and soft-delete the original record when moving.
                    $student->moved_to_intern = true;
                    $student->save();
                    if ($mode === 'move') {
                        
                        $student->delete();
                    }
                }

                return $students->count();
            });

            $message = $mode === 'copy'
                ? "{$count} student(s) copied to Intern Students successfully."
                : "{$count} student(s) moved to Intern Students successfully.";

            return back()->with('success', $message);
            

        } catch (Throwable $e) {
            Log::error('Move student to intern failed.', [
                'ids' => $ids,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Transfer failed. No partial transfer was committed. Check the application log.'
            );
        }
    }


/*
|--------------------------------------------------------------------------
| Move Selected Students to Old Students
|--------------------------------------------------------------------------
|
| This operation COPIES records from students_detail to old_students.
| Original student records are never deleted or modified.
|
*/

public function moveToOldStudents(Request $request)
{
    $validated = $request->validate([
        'student_ids' => 'required|array|min:1|max:500',
        'student_ids.*' => 'required|integer|distinct',
        'destination_session' => 'required|string|max:255',
    ]);

    $studentIds = $validated['student_ids'];
    $destinationSession = trim($validated['destination_session']);

    $result = DB::transaction(function () use (
        $studentIds,
        $destinationSession
    ) {

        /*
        |--------------------------------------------------------------------------
        | Get selected original students
        |--------------------------------------------------------------------------
        */

        $students = DB::table('students_detail')
            ->whereIn('id', $studentIds)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->get();

        if ($students->count() !== count($studentIds)) {
            throw ValidationException::withMessages([
                'student_ids' => 'Some selected student records are unavailable.'
            ]);
        }

        $copied = 0;
        $skipped = 0;

        /*
        |--------------------------------------------------------------------------
        | Fields to copy (Fee and login fields excluded)
        |--------------------------------------------------------------------------
        */

        $studentFields = [
            'source_type',
            'source_id',
            'enquiry_id',
            'start_date',
            'end_date',
            'student_name',
            'f_name',
            'sno',
            'gender',
            'contact',
            'email_id',
            'alternative_phone',
            'address',
            'college_name',
            'place',
            'duration',
            'technology',
            'department',
            'join_date',
            'status',
            'certificate_status',
            'certificate_sent',
            'confirmation_sent',
            'student_consent',
            'email_count_confirmation',
            'email_count_certificate',
            'count_receipt_download',
            'download_count_confirmation',
            'download_count_certificate',
            'download_count_receipt',
            'batch_assign',
            'reference',
            'referred_by',
            'referred_by_type',
            'certificate_send_date',
            'certificate_issue_date',
            'confirmation_issue_date',
            'internship_issue_date',
            'pursuing_issue_date',
            'close_date',
            'part_time_offer',
            'placement_offer',
            'pg_offer',
            'is_placed',
            'is_intern',
            'is_married',
            'is_online',
            'is_place',
            'send_to_close',
        ];

        /*
        |--------------------------------------------------------------------------
        | Copy each selected student
        |--------------------------------------------------------------------------
        */

        foreach ($students as $student) {

            // Do not copy into the same session.
            if (
                trim((string) $student->session) ===
                $destinationSession
            ) {
                $skipped++;
                continue;
            }

            /*
            | Check existing records including soft-deleted records.
            */

            $alreadyExists = DB::table('old_students')
                ->where('source_student_id', $student->id)
                ->where('session', $destinationSession)
                ->exists();

            if ($alreadyExists) {
                $skipped++;
                continue;
            }

            /*
            | Prepare copied student data.
            */

            $data = [];

            foreach ($studentFields as $field) {
                $data[$field] = $student->$field;
            }

            // Original student reference
            $data['source_student_id'] = $student->id;

            // Session tracking
            $data['from_session'] = $student->session;
            $data['session'] = $destinationSession;

            // Transfer tracking
            $data['transferred_at'] = now();
            $data['transferred_by'] = Auth::id();

            // New destination record timestamps
            $data['created_at'] = now();
            $data['updated_at'] = now();

            /*
            | Insert while respecting the unique source/session key.
            */

            $inserted = DB::table('old_students')
                ->insertOrIgnore($data);

            if ($inserted) {
                $copied++;
            } else {
                $skipped++;
            }
        }

        return [
            'copied' => $copied,
            'skipped' => $skipped,
        ];
    });

    return response()->json([
        'success' => true,
        'message' => 'Student transfer process completed.',
        'copied' => $result['copied'],
        'skipped' => $result['skipped'],
    ]);
}


}