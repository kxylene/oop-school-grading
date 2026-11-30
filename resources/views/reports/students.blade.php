@extends('layouts.app')
@section('title', $title)
@section('heading', $title)
@section('content')
<div class="welcome-row">
    <p class="muted">{{ $summary }}. Filter by student or assessment date.</p>
    <form class="search" method="get">
        <input name="q" value="{{ request('q') }}" placeholder="Student name or ID">
        <label>From<input type="date" name="date_from" value="{{ request('date_from') }}"></label>
        <label>To<input type="date" name="date_to" value="{{ request('date_to') }}"></label>
        <button class="button secondary">Filter</button>
        @if (request()->filled('q') || request()->filled('date_from') || request()->filled('date_to'))
            <a class="button secondary" href="{{ route('reports.students') }}">Clear</a>
        @endif
    </form>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Student</th><th>Grade</th><th>Assessments recorded</th><th>Weighted average</th><th>Standing</th></tr></thead>
            <tbody>
                @forelse ($rows as $student)
                    <tr>
                        <td><strong>{{ $student->full_name }}</strong><small class="subline">{{ $student->student_number }}</small></td>
                        <td>{{ $student->grade_level }}</td>
                        <td>{{ $student->grades->count() }}</td>
                        <td>{{ $student->report_average === null ? '—' : number_format($student->report_average, 2).'%' }}</td>
                        <td>
                            @if ($student->report_average === null)
                                <span class="muted">No grades</span>
                            @elseif ($student->report_passed)
                                <span class="pill active">Passing</span>
                            @else
                                <span class="pill draft">Needs support</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No student records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">@if ($rows->hasPages()){{ $rows->links() }}@endif</div>
    <div class="print-row"><button class="button secondary" onclick="window.print()">Print report</button></div>
</div>

@if ($show_assessment_details)
    <section class="panel assessment-report">
        <div class="panel-head">
            <div>
                <h2>Assessment Details</h2>
                <p class="muted">Individual assessment scores within the selected filters.</p>
            </div>
        </div>
        @forelse ($rows as $student)
            <div class="assessment-report-student">
                <div class="assessment-report-student-heading">
                    <strong>{{ $student->full_name }}</strong>
                    <small class="subline">{{ $student->student_number }}</small>
                </div>
                @if ($student->grades->isNotEmpty())
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Assessment</th><th>Date</th><th>Score</th><th>Percentage</th></tr></thead>
                            <tbody>
                                @foreach ($student->grades->sortBy(fn ($grade) => $grade->assessment->assessed_at->format('Y-m-d'))->values() as $grade)
                                    <tr>
                                        <td><strong>{{ $grade->assessment->title }}</strong></td>
                                        <td>{{ $grade->assessment->assessed_at->format('M j, Y') }}</td>
                                        <td>{{ number_format((float) $grade->score, 2) }} / {{ number_format((float) $grade->assessment->max_score, 2) }}</td>
                                        <td>{{ number_format(((float) $grade->score / max((float) $grade->assessment->max_score, 1)) * 100, 2) }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="assessment-report-empty">No assessment scores match the selected filters.</p>
                @endif
            </div>
        @empty
            <p class="assessment-report-empty">No student records found for these filters.</p>
        @endforelse
    </section>
@endif
@endsection
