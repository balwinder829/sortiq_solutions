<?php

namespace App\Http\Controllers\Students;

use App\Http\Controllers\Controller;
use App\Models\CompetitorStudent;
use App\Models\Student;
use App\Models\College;
use App\Models\Batch;
use App\Models\Course;
use App\Models\StudentSession;
use App\Exports\CompetitorStudentListExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Rules\NotBlockedNumber;
use Throwable;

class CompetitorStudentController extends Controller
{
    protected string $permissionPrefix = 'competitor_students';

    protected array $permissionMap = [
        'index'             => 'view',
        'create'            => 'create',
        'store'             => 'create',
        'edit'              => 'edit',
        'update'            => 'edit',
        'destroy'           => 'delete',
        'bulkDelete'        => 'delete',
        'exportExcel'       => 'view',
        'moveToCompetitor'  => 'view',
    ];

    public function __construct()
    {
        $this->middleware('auth');

        foreach ($this->permissionMap as $method => $action) {
            $this->middleware(
                "permission:{$this->permissionPrefix}.{$action}"
            )->only($method);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Fields excluded when transferring a source student
    |--------------------------------------------------------------------------
    */

    private array $excludedFields = [
        'id',
        'deleted_at',
        'password',
        'plain_password',
        'remember_token',
        'last_login',
        'moved_to_intern',
        'moved_to_competitor',
    ];

    /*
    |--------------------------------------------------------------------------
    | Listing filters
    |--------------------------------------------------------------------------
    */

    private function filteredQuery(Request $request)
    {
        $query = CompetitorStudent::query();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                    ->orWhere('f_name', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%")
                    ->orWhere('email_id', 'like', "%{$search}%")
                    ->orWhere('sno', 'like', "%{$search}%")
                    ->orWhere('college_name', 'like', "%{$search}%");
            });
        }

        foreach ([
            'student_name',
            'f_name',
            'contact',
            'email_id',
        ] as $field) {
            if ($request->filled($field)) {
                $query->where(
                    $field,
                    'like',
                    '%' . trim($request->input($field)) . '%'
                );
            }
        }

        foreach ([
            'sno',
            'gender',
            'session',
            'college_name',
            'status',
            'department',
            'reference',
            'referred_by',
        ] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }

        if ($request->filled('technology')) {
            $technology = $request->technology;

            if (is_array($technology)) {
                $query->where(function ($q) use ($technology) {
                    foreach ($technology as $item) {
                        $q->orWhereRaw(
                            'FIND_IN_SET(?, technology)',
                            [$item]
                        );
                    }
                });
            } else {
                $query->whereRaw(
                    'FIND_IN_SET(?, technology)',
                    [$technology]
                );
            }
        }

        if ($request->filled('start_date')) {
            $query->whereDate(
                'start_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $query->whereDate(
                'end_date',
                '<=',
                $request->end_date
            );
        }

        if ($request->filled('join_date')) {
            $query->whereDate('join_date', $request->join_date);
        }

        foreach ([
            'is_intern',
            'is_online',
            'is_married',
            'is_place',
            'certificate_status',
            'certificate_sent',
            'confirmation_sent',
            'student_consent',
        ] as $flag) {
            if ($request->filled($flag)) {
                $query->where($flag, $request->input($flag));
            }
        }

        if ($request->filled('referred_by_type')) {
            $query->where(
                'referred_by_type',
                $request->referred_by_type
            );
        }

        // Keep records scoped to the currently selected admin session.
        // $query->where(
        //     'session',
        //     session('admin_session_id')
        // );

        if ($request->filled('limit')) {
            $limit = (int) $request->limit;

            if ($limit > 0) {
                $query->limit(min($limit, 5000));
            }
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $competitorStudents = $this->filteredQuery($request)
            ->with(['collegeData', 'batchData'])
            ->orderByDesc('id')
            ->get();

        // $collegeSessionId = $request->filled('session')
        //     ? $request->session
        //     : session('admin_session_id');

        $collegeIds = CompetitorStudent::query()
            // ->where('session', $collegeSessionId)
            ->whereNotNull('college_name')
            ->where('college_name', '!=', '')
            ->distinct()
            ->pluck('college_name')
            ->filter()
            ->unique()
            ->values();

        $colleges = College::query()
            ->whereIn('id', $collegeIds)
            ->orderBy('college_name')
            ->get();

        $technologyIds = CompetitorStudent::query()
            // ->where('session', $collegeSessionId)
            ->whereNotNull('technology')
            ->where('technology', '!=', '')
            ->pluck('technology')
            ->flatMap(function ($value) {
                return array_map('trim', explode(',', $value));
            })
            ->filter(fn ($id) => $id !== '' && is_numeric($id))
            ->unique()
            ->values();

        $technologies = Course::query()
            ->whereIn('id', $technologyIds)
            ->orderBy('course_name')
            ->get(['id', 'course_name']);

        return view('competitor-students.index', compact(
            'competitorStudents',
            'colleges',
            'technologies'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $activeSessionId = session('admin_session_id');

        $activeSession = StudentSession::find($activeSessionId);
        $sessions = StudentSession::all();

        $colleges = College::where('status', 'active')
            ->orderBy('college_display_name')
            ->get();

        $batches = Batch::where('session_name', $activeSessionId)
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('batch_name')
            ->get();

        $courses = Course::orderBy('course_name')->get();

        $references = \App\Models\Reference::orderBy('name')->get();

        $course_duration = \App\Models\Duration::all();

        $student_status = \App\Models\StudentStatus::all();

        $departments = \App\Models\Department::orderBy('name')->get();

        $lastStudent = Student::orderByDesc('id')->first();

        if ($lastStudent && $lastStudent->sno) {
            $lastSnArr = explode('-', $lastStudent->sno);
            $lastSn = end($lastSnArr);

            $nextSno = !empty($lastSn)
                ? str_pad(
                    ((int) $lastSn) + 1,
                    5,
                    '0',
                    STR_PAD_LEFT
                )
                : 2000;
        } else {
            $nextSno = 1;
        }

        $defaultTechnology = Course::where(
            'course_name',
            'Not Selected'
        )->value('id');

        $salesStaff = DB::table('sales_staff')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return view('competitor-students.create', compact(
            'sessions',
            'activeSession',
            'colleges',
            'courses',
            'batches',
            'references',
            'course_duration',
            'student_status',
            'nextSno',
            'defaultTechnology',
            'salesStaff',
            'departments'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */
    /**
 * Store a manually added competitor student.
 */
public function store(Request $request)
{
    $activeSessionId = session('admin_session_id');
    $validated = $request->validate($this->studentRules());
    // $validated['session'] = $activeSessionId;
    $data = $this->prepareManualData($validated);

    $data['session'] = $activeSessionId;

    CompetitorStudent::create($data);

    return redirect()
        ->route('admin.competitor-students.index')
        ->with('success', 'Competitor student added successfully.');
}

/**
 * Update competitor student.
 */
public function update(Request $request, CompetitorStudent $competitorStudent)
{
    $validated = $request->validate($this->studentRules());

    $data = $this->prepareManualData($validated);

    // Preserve the original source-student link and session.
    unset($data['source_student_id'], $data['session']);

    $competitorStudent->update($data);

    return redirect()
        ->route('admin.competitor-students.index')
        ->with('success', 'Competitor student updated successfully.');
}
    public function store_1dec(Request $request)
    {
        $request->merge([
            'f_name' => 'Mr. ' . ucwords(
                trim(preg_replace(
                    '/^(mr\.?\s*)+/i',
                    '',
                    $request->input('f_name', '')
                ))
            ),
        ]);

        $validated = $request->validate($this->studentRules());

        $activeSessionId = session('admin_session_id');

        if (!$activeSessionId) {
            return back()
                ->withErrors([
                    'session' => 'No active session found. Please select an active session.',
                ])
                ->withInput();
        }

        $validated['student_name'] = Str::lower(
            trim($validated['student_name'])
        );

        if (isset($validated['f_name'])) {
            $validated['f_name'] = Str::lower(
                trim($validated['f_name'])
            );
        }

        if (!empty($validated['contact'])) {
            $duplicate = CompetitorStudent::query()
                ->where('student_name', $validated['student_name'])
                ->where('f_name', $validated['f_name'] ?? null)
                ->where('contact', $validated['contact'])
                ->where('session', $activeSessionId)
                ->exists();

            if ($duplicate) {
                return back()
                    ->withErrors([
                        'contact' => 'A competitor student with the same name, father name and contact already exists in this session.',
                    ])
                    ->withInput();
            }
        }

        $this->validateReferral($request, $validated);

        $data = $this->prepareManualData($validated);

        $data['session'] = $activeSessionId;

        DB::transaction(function () use ($data) {
            CompetitorStudent::create($data);
        });

        return redirect()
            ->route('admin.competitor-students.index')
            ->with('success', 'Competitor student added successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(CompetitorStudent $competitorStudent)
    {
        $activeSessionId = session('admin_session_id');

        $activeSession = StudentSession::find($activeSessionId);
        $sessions = StudentSession::all();

        $colleges = College::where('status', 'active')
            ->orderBy('college_display_name')
            ->get();

        $batches = Batch::where('session_name', $activeSessionId)
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('batch_name')
            ->get();

        $courses = Course::orderBy('course_name')->get();

        $references = \App\Models\Reference::orderBy('name')->get();

        $course_duration = \App\Models\Duration::all();

        $student_status = \App\Models\StudentStatus::all();

        $defaultTechnology = Course::where(
            'course_name',
            'Not Selected'
        )->value('id');

        $salesStaff = DB::table('sales_staff')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        $departments = \App\Models\Department::orderBy('name')->get();

        return view('competitor-students.edit', compact(
            'competitorStudent',
            'sessions',
            'activeSession',
            'colleges',
            'courses',
            'batches',
            'references',
            'course_duration',
            'student_status',
            'defaultTechnology',
            'salesStaff',
            'departments'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update_1dec(
        Request $request,
        CompetitorStudent $competitorStudent
    ) {
        $request->merge([
            'f_name' => 'Mr. ' . ucwords(
                trim(preg_replace(
                    '/^(mr\.?\s*)+/i',
                    '',
                    $request->input('f_name', '')
                ))
            ),
        ]);

        $validated = $request->validate($this->studentRules());

        $validated['student_name'] = Str::lower(
            trim($validated['student_name'])
        );

        if (isset($validated['f_name'])) {
            $validated['f_name'] = Str::lower(
                trim($validated['f_name'])
            );
        }

        if (!empty($validated['contact'])) {
            $duplicate = CompetitorStudent::query()
                ->where('student_name', $validated['student_name'])
                ->where('f_name', $validated['f_name'] ?? null)
                ->where('contact', $validated['contact'])
                ->where('session', $competitorStudent->session)
                ->where('id', '!=', $competitorStudent->id)
                ->exists();

            if ($duplicate) {
                return back()
                    ->withErrors([
                        'contact' => 'A competitor student with the same name, father name and contact already exists in this session.',
                    ])
                    ->withInput();
            }
        }

        $this->validateReferral($request, $validated);

        // Do not allow the edit form to change the original session
        // or the source student relationship.
        unset(
            $validated['session'],
            $validated['source_student_id']
        );

        $data = $this->prepareManualData($validated);

        DB::transaction(function () use ($competitorStudent, $data) {
            $competitorStudent->update($data);
        });

        return redirect()
            ->route('admin.competitor-students.index')
            ->with('success', 'Competitor student updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Excel Export
    |--------------------------------------------------------------------------
    */

    public function exportExcel(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'limit' => [
                'nullable',
                'integer',
                'min:1',
                'max:5000',
            ],
        ]);

        $parts = ['competitor_students'];

        foreach ([
            'student_name',
            'f_name',
            'sno',
            'gender',
            'session',
            'college_name',
            'status',
            'department',
        ] as $filter) {
            if ($request->filled($filter)) {
                $parts[] = Str::slug(
                    $filter . '_' . $request->input($filter),
                    '_'
                );
            }
        }

        if ($request->filled('search')) {
            $parts[] = 'search_' . Str::slug($request->search, '_');
        }

        $fileName = substr(
            implode('_', $parts)
                . '_' . now()->format('d_F_Y')
                . '.xlsx',
            0,
            150
        );

        return Excel::download(
            new CompetitorStudentListExport(
                $this->filteredQuery($request)
            ),
            $fileName
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Move / Copy from Students
    |--------------------------------------------------------------------------
    */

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
                return back()->with(
                    'error',
                    'Invalid student selection.'
                );
            }

            $ids = array_merge(
                $ids,
                array_map('intval', $submittedIds)
            );
        }

        $ids = array_values(array_unique(array_filter($ids)));

        if (empty($ids) || count($ids) > 200) {
            return back()->with(
                'error',
                'Select between 1 and 200 students.'
            );
        }

        $successCount = 0;
        $skipped = [];
        $failed = [];

        $destinationColumns = Schema::getColumnListing(
            'competitor_students'
        );

        if (!in_array('source_student_id', $destinationColumns, true)) {
            return back()->with(
                'error',
                'The source_student_id column is missing from competitor_students.'
            );
        }

        $sourceColumns = Schema::getColumnListing('students_detail');

        foreach ($ids as $id) {
            try {
                $result = DB::transaction(function () use (
                    $id,
                    $mode,
                    $destinationColumns,
                    $sourceColumns
                ) {
                    $student = Student::where('id', $id)
                        ->lockForUpdate()
                        ->first();

                    if (!$student) {
                        return [
                            'status' => 'skipped',
                            'message' => "Student ID {$id} not found.",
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
                            'message' => "{$student->student_name} already exists in Competitor Students.",
                        ];
                    }

                    // Use raw stored values, not accessor-modified values.
                    $data = collect($student->getAttributes())
                        ->except($this->excludedFields)
                        ->all();

                    $data = array_intersect_key(
                        $data,
                        array_flip($destinationColumns)
                    );

                    unset(
                        $data['id'],
                        $data['deleted_at'],
                        $data['moved_to_intern'],
                        $data['moved_to_competitor']
                    );

                    $data['source_student_id'] = $student->id;

                    if (in_array('updated_at', $destinationColumns, true)) {
                        $data['updated_at'] = now();
                    }

                    if ($existingCompetitor) {
                        // MOVE: Update the existing Competitor Student.
                        unset($data['created_at']);

                        if ($existingCompetitor->trashed()) {
                            $existingCompetitor->restore();
                        }

                        $existingCompetitor->fill($data);
                        $existingCompetitor->save();
                    } else {
                        if (in_array('created_at', $destinationColumns, true)) {
                            $data['created_at'] = now();
                        }

                        CompetitorStudent::create($data);
                    }

                    // Only MOVE changes and soft-deletes the source student.
                    if ($mode === 'move') {
                        if (in_array(
                            'moved_to_competitor',
                            $sourceColumns,
                            true
                        )) {
                            $student->moved_to_competitor = true;
                            $student->save();
                        }

                        $student->delete();
                    }

                    return ['status' => 'success'];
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
                "{$successCount} student(s) {$action} successfully."
            );
        }

        $messages = array_merge($skipped, $failed);

        if (!empty($messages)) {
            $response->with('error', implode(' ', $messages));
        }

        if ($successCount === 0 && empty($messages)) {
            $response->with(
                'error',
                'No students were processed.'
            );
        }

        return $response;
    }

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function destroy(CompetitorStudent $competitorStudent)
    {
        $competitorStudent->delete();

        return back()->with(
            'success',
            'Competitor student deleted successfully.'
        );
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('competitor_students', 'id'),
            ],
        ]);

        $count = CompetitorStudent::whereIn(
            'id',
            $validated['ids']
        )->delete();

        return back()->with(
            'success',
            "{$count} competitor student(s) deleted successfully."
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation Rules
    |--------------------------------------------------------------------------
    */

    private function studentRules(): array
    {
        return [
            'student_name' => ['required', 'string', 'max:255'],
            'f_name' => ['nullable', 'string', 'max:255'],
            'sno' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', 'string', 'max:50'],
            'contact' => ['nullable', 'string', new NotBlockedNumber],
            'email_id' => ['nullable', 'email', 'max:255'],
            'alternative_phone' => [
                'nullable',
                'string',
                new NotBlockedNumber,
            ],
            'address' => ['nullable', 'string'],
            'college_name' => ['nullable'],
            'place' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:100'],
            'technology' => ['nullable'],
            'technology.*' => ['nullable', 'string', 'max:255'],
            'batch_assign' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'join_date' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:100'],
            'reference' => ['nullable', 'string', 'max:255'],
            'referred_by' => ['nullable', 'integer'],
            'referred_by_type' => [
                'nullable',
                Rule::in(['staff', 'reference']),
            ],
            'is_intern' => ['nullable', 'boolean'],
            'is_married' => ['nullable', 'boolean'],
            'is_online' => ['nullable', 'boolean'],
            'is_place' => ['nullable', 'boolean'],
            'certificate_status' => ['nullable', 'boolean'],
            'certificate_sent' => ['nullable', 'boolean'],
            'confirmation_sent' => ['nullable', 'boolean'],
            'student_consent' => ['nullable', 'boolean'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Referral Validation
    |--------------------------------------------------------------------------
    */

    private function validateReferral(
        Request $request,
        array &$validated
    ): void {
        if (!empty($validated['referred_by'])) {
            if (($validated['referred_by_type'] ?? '') === 'staff') {
                $request->validate([
                    'referred_by' => ['exists:sales_staff,id'],
                ]);
            } elseif (($validated['referred_by_type'] ?? '') === 'reference') {
                $request->validate([
                    'referred_by' => ['exists:references,id'],
                ]);
            } else {
                abort(
                    redirect()->back()
                        ->withErrors([
                            'referred_by_type' => 'Please select a valid referral type.',
                        ])
                        ->withInput()
                );
            }
        } else {
            $validated['referred_by'] = null;
            $validated['referred_by_type'] = null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Prepare Manual Data
    |--------------------------------------------------------------------------
    */

    private function prepareManualData(array $validated): array
    {
        if (
            isset($validated['technology'])
            && is_array($validated['technology'])
        ) {
            $validated['technology'] = implode(
                ',',
                $validated['technology']
            );
        }

        foreach ([
            'is_intern',
            'is_married',
            'is_online',
            'is_place',
            'certificate_status',
            'certificate_sent',
            'confirmation_sent',
            'student_consent',
        ] as $field) {
            $validated[$field] = request()->boolean($field);
        }

        unset(
            $validated['id'],
            $validated['source_student_id'],
            $validated['deleted_at'],
            $validated['password'],
            $validated['plain_password'],
            $validated['remember_token'],
            $validated['last_login']
        );

        $columns = Schema::getColumnListing('competitor_students');

        return array_intersect_key(
            $validated,
            array_flip($columns)
        );
    }
}
