@extends('layouts.app')
@section('title', 'Teaching assignments')
@section('heading', 'Teaching assignments')
@section('content')
<div class="welcome-row"><p class="muted">Connect a class section, subject, and teacher. Assignments with existing assessments are protected from accidental changes.</p></div>
<div class="two-column">
    <form class="panel form-panel" method="post" action="{{ route('assignments.store') }}">
        @csrf <h2>New teaching assignment</h2>
        <label>Class section<select name="class_section_id" required><option value="">Choose section</option>@foreach($sections as $section)<option value="{{ $section->id }}" @selected(old('class_section_id')==$section->id)>{{ $section->grade_level }} · {{ $section->name }} · {{ $section->school_year }}</option>@endforeach</select></label>
        <label>Subject<select name="subject_id" required><option value="">Choose subject</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected(old('subject_id')==$subject->id)>{{ $subject->code }} · {{ $subject->name }}</option>@endforeach</select></label>
        <label>Teacher<select name="teacher_id" required><option value="">Choose teacher</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}" @selected(old('teacher_id')==$teacher->id)>{{ $teacher->name }}</option>@endforeach</select></label>
        <button class="button primary">Create assignment</button>
    </form>
    <div class="panel">
        <div class="panel-head"><h2>Assignments</h2><form class="search" method="get"><input name="q" value="{{ request('q') }}" placeholder="Search class, subject, teacher"><button class="button secondary">Search</button></form></div>
        <div class="table-wrap"><table><thead><tr><th>Class / year</th><th>Subject</th><th>Teacher</th><th>Assessments</th><th>Actions</th></tr></thead><tbody>
        @forelse($assignments as $assignment)
            <tr><td><strong>{{ $assignment->classSection->name }}</strong><small class="subline">{{ $assignment->classSection->grade_level }} · {{ $assignment->classSection->school_year }}</small></td><td>{{ $assignment->subject->code }} · {{ $assignment->subject->name }}</td><td>{{ $assignment->teacher->name }}</td><td>{{ $assignment->assessments()->count() }}</td><td><details><summary class="text-link">Manage</summary>
                @if($assignment->assessments()->exists())<p class="muted">This assignment has assessments and is locked against changes.</p>@else
                <form method="post" action="{{ route('assignments.update', $assignment) }}">@csrf @method('put')
                    <label>Section<select name="class_section_id" required>@foreach($sections as $section)<option value="{{ $section->id }}" @selected($assignment->class_section_id==$section->id)>{{ $section->name }} · {{ $section->school_year }}</option>@endforeach</select></label>
                    <label>Subject<select name="subject_id" required>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected($assignment->subject_id==$subject->id)>{{ $subject->code }} · {{ $subject->name }}</option>@endforeach</select></label>
                    <label>Teacher<select name="teacher_id" required>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}" @selected($assignment->teacher_id==$teacher->id)>{{ $teacher->name }}</option>@endforeach</select></label>
                    <button class="button secondary">Save changes</button>
                </form>
                <form method="post" action="{{ route('assignments.destroy', $assignment) }}">@csrf @method('delete')<button class="link-danger" onclick="return confirm('Remove this teaching assignment?')">Remove</button></form>
                @endif
            </details></td></tr>
        @empty<tr><td colspan="5" class="empty">No teaching assignments found.</td></tr>@endforelse
        </tbody></table></div><div class="pagination">{{ $assignments->links() }}</div>
    </div>
</div>
@endsection
