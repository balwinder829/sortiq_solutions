<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user('web');
        $canViewStudents = $user->can('students.view');
        $canViewEmployees = $user->can('employees.view');
        abort_unless($canViewStudents || $canViewEmployees, 403);

        $term = trim($this->searchTerm($request));
        $students = $employees = collect();

        if (mb_strlen($term) >= 3) {
            if ($canViewStudents) {
                $students = $this->matching(Student::query(), 'student_name', 'contact', $term)
                    ->with('sessionData', fn ($query) => $query->withoutGlobalScope('normalSession')->withTrashed())
                    ->get();
            }

            if ($canViewEmployees) {
                $employees = $this->matching(Employee::query(), 'emp_name', 'phone', $term)->get();
            }
        }

        return view('admin.global-search.index', compact(
            'term', 'students', 'employees', 'canViewStudents', 'canViewEmployees'
        ));
    }

    public function show(Request $request, string $group, string $id): View
    {
        $user = $request->user('web');
        $term = $this->searchTerm($request);
        abort_unless(in_array($group, ['students', 'employees'], true), 404);
        abort_unless($user->can($group . '.view'), 403);
        $links = [];

        if ($group === 'students') {
            $student = Student::with([
                'sessionData' => fn ($query) => $query->withoutGlobalScope('normalSession')->withTrashed(),
                'collegeData',
            ])->findOrFail($id);

            $details = [
                'Name' => $student->student_name,
                'Serial number' => $student->sno,
                'Mobile' => $student->contact,
                'Alternate mobile' => $student->alternative_phone,
                'Session' => $student->sessionData?->display_name,
                'College' => $student->collegeData?->college_name,
                'Email' => $student->email_id,
                'Joined' => $this->formatDate($student->join_date),
                'Status' => $student->status,
                'Certificate sent' => $student->certificate_sent ? 'Yes' : 'No',
                'Confirmation sent' => $student->confirmation_sent ? 'Yes' : 'No',
            ];

            if ((string) $student->certificate_status === '0') {
                $links['Open Confirmation'] = route('students.index', ['focus_student' => $student->id]);
            } elseif (
                in_array((int) $student->certificate_status, [1, 2], true)
                && (string) $student->send_to_close === '0'
                && $user->can('certificates.view')
            ) {
                $links['Open Certificates'] = route('certificates.index', ['focus_student' => $student->id]);
            }

            $links['Open Student Profile'] = route('students.show', $student);
        } else {
            $employee = Employee::findOrFail($id);
            $details = [
                'Name' => $employee->emp_name,
                'Employee code' => $employee->emp_code,
                'Mobile' => $employee->phone,
                'Alternate mobile' => $employee->alternative_phone,
                'Position' => $employee->position,
                'Department' => $employee->department,
                'Email' => $employee->email,
                'Joined' => $this->formatDate($employee->joining_date),
                'Status' => $employee->status,
            ];
            $links['Open Employees'] = route('employees.index', ['focus_employee' => $employee->id]);
        }

        return view('admin.global-search.show', compact('details', 'links', 'term'));
    }

    private function searchTerm(Request $request): string
    {
        $input = $request->validate(['q' => ['nullable', 'string', 'max:80']]);

        return $input['q'] ?? '';
    }

    private function matching(Builder $query, string $name, string $mobile, string $term): Builder
    {
        $digits = preg_replace('/\D/', '', $term);

        if (strlen($digits) >= 3 && preg_match('/^[0-9+().\s-]+$/', $term)) {
            if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
                $digits = substr($digits, 2);
            }

            $primary = $this->phoneExpression($mobile);
            $alternate = $this->phoneExpression('alternative_phone');
            $pattern = '%' . $digits . '%';

            $query->where(fn ($matches) => $matches->whereRaw("{$primary} LIKE ?", [$pattern])
                ->orWhereRaw("{$alternate} LIKE ?", [$pattern]))
                ->orderByRaw("CASE WHEN {$primary} = ? OR {$alternate} = ? THEN 0 ELSE 1 END", [$digits, $digits]);
        } else {
            $pattern = '%' . strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $query->whereRaw("`{$name}` LIKE ? ESCAPE '!'", [$pattern])
                ->orderByRaw("CASE WHEN `{$name}` = ? THEN 0 ELSE 1 END", [$term]);
        }

        return $query->orderBy($name)->orderBy('id')->limit(51);
    }

    private function phoneExpression(string $column): string
    {
        $normalized = "`{$column}`";
        foreach (['+', ' ', '-', '(', ')', '.'] as $character) {
            $normalized = "REPLACE({$normalized}, '{$character}', '')";
        }

        return "CASE WHEN CHAR_LENGTH({$normalized}) = 12 AND LEFT({$normalized}, 2) = '91'
                     THEN SUBSTRING({$normalized}, 3) ELSE {$normalized} END";
    }

    private function formatDate($value): ?string
    {
        if (!$value || $value === '0000-00-00') {
            return null;
        }

        return rescue(fn () => \Illuminate\Support\Carbon::parse($value)->format('j M Y'), null, false);
    }
}
