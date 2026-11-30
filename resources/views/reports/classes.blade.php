@extends('layouts.app')
@section('title', $title)
@section('heading', $title)
@section('content')
<div class="welcome-row"><p class="muted">{{ $summary }}.</p><form class="search" method="get"><label>School year<input name="school_year" value="{{ request('school_year') }}" placeholder="2026-2027"></label><label>From<input type="date" name="date_from" value="{{ request('date_from') }}"></label><label>To<input type="date" name="date_to" value="{{ request('date_to') }}"></label><button class="button secondary">Filter</button></form></div>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>Section</th><th>Grade</th><th>School year</th><th>Students</th><th>Subjects</th><th>Assessments</th><th>Grades entered</th><th>Average score</th></tr></thead><tbody>
@forelse($rows as $class)<tr><td><strong>{{ $class->name }}</strong></td><td>{{ $class->grade_level }}</td><td>{{ $class->school_year }}</td><td>{{ $class->students_count }}</td><td>{{ $class->teachingAssignments->pluck('subject_id')->unique()->count() }}</td><td>{{ $class->teachingAssignments->sum(fn($assignment)=>$assignment->assessments->count()) }}</td><td>{{ $class->teachingAssignments->sum(fn($assignment)=>$assignment->assessments->sum(fn($assessment)=>$assessment->grades->count())) }}</td><td>{{ $class->class_average === null ? '—' : $class->class_average.'%' }}</td></tr>
@empty<tr><td colspan="8" class="empty">No class sections found.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $rows->links() }}</div><div class="print-row"><button class="button secondary" onclick="window.print()">Print report</button></div></div>
@endsection
