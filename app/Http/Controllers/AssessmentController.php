<?php
namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\TeachingAssignment;
use App\Services\GradebookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => 'nullable|string|max:120', 'status' => 'nullable|in:draft,open,closed', 'type' => 'nullable|in:quiz,exam,project,activity', 'quarter' => 'nullable|integer|between:1,4', 'date_from' => 'nullable|date', 'date_to' => 'nullable|date|after_or_equal:date_from']);
        $assignmentsQuery = TeachingAssignment::with('subject', 'classSection');
        $assessmentQuery = Assessment::with('teachingAssignment.subject', 'teachingAssignment.classSection');
        if ($request->user()->isTeacher()) {
            $assignmentsQuery->where('teacher_id', $request->user()->id);
            $assessmentQuery->whereHas('teachingAssignment', fn ($q) => $q->where('teacher_id', $request->user()->id));
        }
        $assessmentQuery
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q')->toString().'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('quarter'), fn ($q) => $q->where('quarter', $request->integer('quarter')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('assessed_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('assessed_at', '<=', $request->input('date_to')));
        $assessments = $assessmentQuery->latest('assessed_at')->paginate(15)->withQueryString();
        $assignments = $assignmentsQuery->get();
        return view('assessments.index', compact('assessments', 'assignments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['teaching_assignment_id' => 'required|exists:teaching_assignments,id', 'title' => 'required|string|max:120', 'type' => 'required|in:quiz,exam,project,activity', 'quarter' => 'required|integer|between:1,4', 'component' => 'required|in:written_work,performance_task,quarterly_assessment', 'max_score' => 'required|numeric|min:1|max:100000', 'weight' => 'required|numeric|min:0.01|max:100', 'assessed_at' => 'required|date']);
        $assignment = TeachingAssignment::findOrFail($data['teaching_assignment_id']);
        abort_unless($request->user()->isAdmin() || $assignment->teacher_id === $request->user()->id, 403);
        DB::transaction(function () use ($data, $request): void {
            $assessment = Assessment::create($data + ['created_by' => $request->user()->id, 'status' => 'draft']);
            AuditLog::create(['user_id' => $request->user()->id, 'action' => 'assessment.created', 'record_type' => 'Assessment', 'record_id' => $assessment->id, 'details' => ['title' => $assessment->title, 'status' => 'draft']]);
        });
        return back()->with('success', 'Assessment created in draft.');
    }

    public function open(Assessment $assessment, Request $request): RedirectResponse
    {
        $this->authorizeAssignment($assessment, $request);
        abort_unless($assessment->status === 'draft', 409, 'Only a draft assessment can be opened.');
        $this->changeStatus($assessment, 'draft', 'open', $request);
        return back()->with('success', 'Assessment opened for grade entry.');
    }

    public function close(Assessment $assessment, Request $request): RedirectResponse
    {
        $this->authorizeAssignment($assessment, $request);
        abort_unless($assessment->status === 'open', 409, 'Only an open assessment can be closed.');
        $this->changeStatus($assessment, 'open', 'closed', $request);
        return back()->with('success', 'Assessment closed.');
    }

    public function gradebook(Assessment $assessment, Request $request): View|RedirectResponse
    {
        $this->authorizeAssignment($assessment, $request);
        if ($assessment->status !== 'open') return redirect()->route('assessments.index')->with('error', 'This assessment is '.strtolower($assessment->status).'. Open it from the assessment list before entering grades.');
        $students = $assessment->teachingAssignment->classSection->students()->where('students.status', 'active')->orderBy('last_name')->get();
        $grades = $assessment->grades()->get()->keyBy('student_id');
        return view('assessments.gradebook', compact('assessment', 'students', 'grades'));
    }

    public function saveGrades(Request $request, Assessment $assessment, GradebookService $service): RedirectResponse
    {
        $this->authorizeAssignment($assessment, $request);
        $data = $request->validate(['scores' => 'required|array|min:1', 'scores.*.score' => 'required|numeric|min:0|max:'.$assessment->max_score, 'scores.*.remarks' => 'nullable|string|max:500']);
        $service->recordScores($assessment, $data['scores'], $request->user());
        return back()->with('success', 'Grades saved together.');
    }

    private function changeStatus(Assessment $assessment, string $expectedStatus, string $status, Request $request): void
    {
        DB::transaction(function () use ($assessment, $expectedStatus, $status, $request): void {
            $locked = Assessment::query()->lockForUpdate()->findOrFail($assessment->id);
            abort_unless($locked->status === $expectedStatus, 409, 'This assessment status has already changed. Refresh and try again.');
            $locked->update(['status' => $status]);
            AuditLog::create(['user_id' => $request->user()->id, 'action' => 'assessment.status_changed', 'record_type' => 'Assessment', 'record_id' => $locked->id, 'details' => ['from' => $expectedStatus, 'to' => $status]]);
        });
    }

    private function authorizeAssignment(Assessment $assessment, Request $request): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $assessment->teachingAssignment->teacher_id === $user->id, 403);
    }
}
