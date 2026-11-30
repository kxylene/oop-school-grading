@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="welcome-row">
        <div>
            <h2>Welcome, {{ strtok(auth()->user()->name, ' ') }}!</h2>
            <p class="muted">Here is a quick look at your assessment and grading records.</p>
        </div>
        <a class="button primary" href="{{ route('assessments.index') }}">Go to assessments</a>
    </div>

    <div class="stat-grid">
        <article class="stat-card">
            <div class="stat-top"><span>Students</span></div>
            <strong>{{ number_format($students) }}</strong>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span>Class sections</span></div>
            <strong>{{ number_format($classes) }}</strong>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span>Subjects</span></div>
            <strong>{{ number_format($subjects) }}</strong>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span>Assessments</span></div>
            <strong>{{ number_format($assessments) }}</strong>
        </article>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Recent assessments</h2>
                <p class="muted">The latest assessments in your classes.</p>
            </div>
            <a class="text-link" href="{{ route('assessments.index') }}">View all</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Assessment</th>
                        <th>Subject</th>
                        <th>Class</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent as $assessment)
                        <tr>
                            <td>{{ $assessment->title }}</td>
                            <td>{{ $assessment->teachingAssignment->subject->name }}</td>
                            <td>{{ $assessment->teachingAssignment->classSection->name }}</td>
                            <td>{{ $assessment->assessed_at->format('M j, Y') }}</td>
                            <td><span class="pill {{ $assessment->status }}">{{ ucfirst($assessment->status) }}</span></td>
                            <td>
                                @if ($assessment->status === 'open')
                                    <a class="text-link" href="{{ route('assessments.gradebook', $assessment) }}">Open gradebook</a>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No assessments have been created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
