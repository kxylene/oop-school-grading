<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\ClassSection;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TeachingAssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $assignments = TeachingAssignment::query()
            ->with(['classSection', 'subject', 'teacher'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = $request->string('q')->toString();
                $query->whereHas('classSection', fn ($q) => $q->where('name', 'like', "%{$term}%"))
                    ->orWhereHas('subject', fn ($q) => $q->where('name', 'like', "%{$term}%"))
                    ->orWhereHas('teacher', fn ($q) => $q->where('name', 'like', "%{$term}%"));
            })
            ->latest()->paginate(15)->withQueryString();

        return view('assignments.index', [
            'assignments' => $assignments,
            'sections' => ClassSection::orderBy('grade_level')->orderBy('name')->get(),
            'subjects' => Subject::where('is_active', true)->orderBy('name')->get(),
            'teachers' => User::where('role', 'teacher')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'class_section_id' => 'required|exists:class_sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
        ]);
        if (! User::whereKey($data['teacher_id'])->where('role', 'teacher')->where('is_active', true)->exists()) {
            return back()->withErrors(['teacher_id' => 'Choose an active teacher account.'])->withInput();
        }
        if (TeachingAssignment::where('class_section_id', $data['class_section_id'])->where('subject_id', $data['subject_id'])->exists()) {
            return back()->withErrors(['subject_id' => 'This subject is already assigned to this section.'])->withInput();
        }
        DB::transaction(function () use ($data, $request): void {
            $assignment = TeachingAssignment::create($data);
            AuditLog::create(['user_id' => $request->user()->id, 'action' => 'teaching_assignment.created', 'record_type' => 'TeachingAssignment', 'record_id' => $assignment->id, 'details' => $data]);
        });
        return back()->with('success', 'Teaching assignment created.');
    }

    public function update(Request $request, TeachingAssignment $teachingAssignment): RedirectResponse
    {
        abort_if($teachingAssignment->assessments()->exists(), 409, 'An assignment with assessments cannot be changed.');
        $data = $request->validate([
            'class_section_id' => 'required|exists:class_sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
        ]);
        if (! User::whereKey($data['teacher_id'])->where('role', 'teacher')->where('is_active', true)->exists()) {
            return back()->withErrors(['teacher_id' => 'Choose an active teacher account.'])->withInput();
        }
        $duplicate = TeachingAssignment::where('class_section_id', $data['class_section_id'])->where('subject_id', $data['subject_id'])->where('id', '<>', $teachingAssignment->id)->exists();
        if ($duplicate) return back()->withErrors(['subject_id' => 'This subject is already assigned to this section.'])->withInput();
        DB::transaction(function () use ($data, $request, $teachingAssignment): void {
            $teachingAssignment->update($data);
            AuditLog::create(['user_id' => $request->user()->id, 'action' => 'teaching_assignment.updated', 'record_type' => 'TeachingAssignment', 'record_id' => $teachingAssignment->id, 'details' => $data]);
        });
        return back()->with('success', 'Teaching assignment updated.');
    }

    public function destroy(Request $request, TeachingAssignment $teachingAssignment): RedirectResponse
    {
        abort_if($teachingAssignment->assessments()->exists(), 409, 'Delete or archive its assessments before removing this assignment.');
        DB::transaction(function () use ($request, $teachingAssignment): void {
            $id = $teachingAssignment->id;
            $teachingAssignment->delete();
            AuditLog::create(['user_id' => $request->user()->id, 'action' => 'teaching_assignment.deleted', 'record_type' => 'TeachingAssignment', 'record_id' => $id]);
        });
        return back()->with('success', 'Teaching assignment removed.');
    }
}
