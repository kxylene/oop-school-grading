@extends('layouts.app')
@section('title', 'Class sections')
@section('heading', 'Class sections')
@section('content')
<div class="welcome-row"><p class="muted">@if(auth()->user()->isTeacher())Enroll active students in the sections assigned to you.@else Organize students by section and school year.@endif</p></div>
<div class="two-column">
    <div class="panel">
        <div class="panel-head"><h2>Sections</h2><span class="pill active">{{ $classes->total() }} total</span></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Section</th><th>Grade</th><th>School year</th><th>Students</th><th>Manage</th></tr></thead>
                <tbody>
                    @forelse($classes as $class)
                        <tr>
                            <td><strong>{{ $class->name }}</strong></td>
                            <td>{{ $class->grade_level }}</td>
                            <td>{{ $class->school_year }}</td>
                            <td>{{ $class->students_count }}</td>
                            <td class="actions">
                                <details>
                                    <summary class="text-link">Roster / enroll</summary>
                                    <div class="roster-list">
                                        @forelse($class->students as $student)
                                            <div class="roster-student">
                                                <span>{{ $student->full_name }} <small class="subline">{{ $student->student_number }}</small></span>
                                                @can('manage-school')
                                                    <form method="post" action="{{ route('classes.students.remove', [$class, $student]) }}">
                                                        @csrf @method('delete')
                                                        <button class="link-danger" onclick="return confirm('Remove this student from the section?')">Remove</button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @empty
                                            <p class="muted">No students enrolled yet.</p>
                                        @endforelse
                                    </div>
                                    @can('enter-grades')
                                        <form method="post" action="{{ route('classes.students.assign', $class) }}">
                                            @csrf
                                            <label>Enroll active {{ $class->grade_level }} student
                                                <select name="student_id" required @disabled($class->availableStudents->isEmpty())>
                                                    <option value="">{{ $class->availableStudents->isEmpty() ? 'No eligible students' : 'Choose a student' }}</option>
                                                    @foreach($class->availableStudents as $student)
                                                        <option value="{{ $student->id }}">{{ $student->full_name }} · {{ $student->student_number }}</option>
                                                    @endforeach
                                                </select>
                                            </label>
                                            <button class="button secondary" @disabled($class->availableStudents->isEmpty())>Enroll in section</button>
                                        </form>
                                    @endcan
                                </details>
                                @can('manage-school')
                                    <details>
                                        <summary class="text-link">Edit</summary>
                                        <form method="post" action="{{ route('classes.update', $class) }}">
                                            @csrf @method('put')
                                            <input name="name" value="{{ $class->name }}" required>
                                            <input name="grade_level" value="{{ $class->grade_level }}" required>
                                            <input name="school_year" value="{{ $class->school_year }}" required>
                                            <button class="button secondary">Save</button>
                                        </form>
                                        <form method="post" action="{{ route('classes.destroy', $class) }}">
                                            @csrf @method('delete')
                                            <button class="link-danger" onclick="return confirm('Remove section?')">Remove section</button>
                                        </form>
                                    </details>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No class sections yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $classes->links() }}</div>
    </div>
    @can('manage-school')
        <form class="panel form-panel" method="post" action="{{ route('classes.store') }}">
            @csrf
            <h2>Create section</h2>
            <label>Section name<input name="name" placeholder="Grade 10 - B" required></label>
            <label>Grade level<input name="grade_level" placeholder="Grade 10" required></label>
            <label>School year<input name="school_year" placeholder="2026-2027" required></label>
            <button class="button primary">Create section</button>
        </form>
    @endcan
</div>
@endsection
