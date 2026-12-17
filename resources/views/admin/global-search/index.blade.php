@extends('layouts.app')

@section('title', 'Global Search')

@section('content')
<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-12"><h1 class="page_heading">Global Search</h1></div>
    </div>

    <form method="GET" action="{{ route('admin.global-search.index') }}" class="mb-4" role="search">
        <label for="global-search-page-input" class="form-label">Search by name or mobile</label>
        <div class="input-group">
            <input id="global-search-page-input" name="q" type="search" class="form-control"
                   value="{{ $term }}" minlength="3" maxlength="80" required>
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
        @error('q') <div class="text-danger">{{ $message }}</div> @enderror
    </form>

    @if (mb_strlen($term) >= 3)
        @foreach ([
            ['students', 'Students', $students, $canViewStudents],
            ['employees', 'Employees', $employees, $canViewEmployees],
        ] as [$group, $title, $records, $allowed])
            @continue(!$allowed)
            <h2 class="h5">{{ $title }}</h2>
            @if ($records->count() > 50)
                <p class="text-muted">Showing the first 50 matches. Enter more of the name or mobile number to narrow the results.</p>
            @endif
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>{{ $group === 'students' ? 'Session' : 'Position' }}</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records->take(50) as $record)
                            <tr>
                                <td>{{ $group === 'students' ? $record->student_name : $record->emp_name }}</td>
                                <td>{{ ($group === 'students' ? $record->contact : $record->phone) ?: ($record->alternative_phone ?: '—') }}</td>
                                <td>{{ ($group === 'students' ? $record->sessionData?->display_name : $record->position) ?? '—' }}</td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-primary" style="background-color:#6b51df;color:#fff;"
                                       href="{{ route('admin.global-search.show', ['group' => $group, 'id' => $record->id, 'q' => $term]) }}">View full info</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No matches found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif
</div>
@endsection
