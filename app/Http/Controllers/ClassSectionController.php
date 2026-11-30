<?php
namespace App\Http\Controllers;
use App\Models\ClassSection;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
class ClassSectionController extends Controller
{
    public function index(Request $request): View { $classQuery = ClassSection::query(); if ($request->user()->isTeacher()) { $classQuery->whereHas('teachingAssignments', fn ($query) => $query->where('teacher_id', $request->user()->id)); } $classes = $classQuery->with(['students' => fn ($query) => $query->orderBy('last_name')])->withCount('students')->orderBy('grade_level')->paginate(15)->withQueryString(); foreach ($classes as $class) { $class->setRelation('availableStudents', Student::query()->where('status', 'active')->where('grade_level', $class->grade_level)->whereDoesntHave('enrollments', fn ($query) => $query->where('school_year', $class->school_year))->orderBy('last_name')->get()); } return view('classes.index', compact('classes')); }
    public function store(Request $request): RedirectResponse { $data = $request->validate(['name' => 'required|string|max:80', 'grade_level' => 'required|string|max:30', 'school_year' => 'required|string|max:20', 'adviser_id' => 'nullable|exists:users,id']); DB::transaction(function () use ($data, $request): void { $section = ClassSection::create($data); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'class_section.created', 'record_type' => 'ClassSection', 'record_id' => $section->id, 'details' => $data]); }); return back()->with('success', 'Class section created.'); }
    public function update(Request $request, ClassSection $classSection): RedirectResponse { $data = $request->validate(['name' => 'required|string|max:80', 'grade_level' => 'required|string|max:30', 'school_year' => 'required|string|max:20', 'adviser_id' => 'nullable|exists:users,id']); if ($classSection->enrollments()->exists() && ($data['grade_level'] !== $classSection->grade_level || $data['school_year'] !== $classSection->school_year)) { throw ValidationException::withMessages(['grade_level' => 'A section with enrolled students cannot change grade level or school year. Remove or transfer enrollments first.']); } DB::transaction(function () use ($data, $request, $classSection): void { $classSection->update($data); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'class_section.updated', 'record_type' => 'ClassSection', 'record_id' => $classSection->id, 'details' => $data]); }); return back()->with('success', 'Class section updated.'); }
    public function destroy(Request $request, ClassSection $classSection): RedirectResponse { abort_if($classSection->teachingAssignments()->exists() || $classSection->enrollments()->exists(), 409, 'Remove its enrollments and teaching assignments before deleting this section.'); DB::transaction(function () use ($request, $classSection): void { $id = $classSection->id; $classSection->delete(); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'class_section.deleted', 'record_type' => 'ClassSection', 'record_id' => $id]); }); return back()->with('success', 'Class section removed.'); }
    public function assignStudent(Request $request, ClassSection $classSection): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isTeacher() && $classSection->teachingAssignments()->where('teacher_id', $user->id)->exists()), 403);

        $data = $request->validate(['student_id' => 'required|exists:students,id']);
        $student = Student::findOrFail($data['student_id']);
        if ($student->status !== 'active' || $student->grade_level !== $classSection->grade_level) { throw ValidationException::withMessages(['student_id' => 'Choose an active student in '.$classSection->grade_level.'.']); }
        if (Enrollment::query()->where('student_id', $student->id)->where('school_year', $classSection->school_year)->exists()) { throw ValidationException::withMessages(['student_id' => 'This student is already assigned to a section for '.$classSection->school_year.'.']); }
        try {
            DB::transaction(function () use ($request, $student, $classSection): void {
                if (Enrollment::where('student_id', $student->id)->where('school_year', $classSection->school_year)->exists()) {
                    throw ValidationException::withMessages(['student_id' => 'This student is already assigned to a section for '.$classSection->school_year.'.']);
                }
                $enrollment = Enrollment::create(['student_id' => $student->id, 'class_section_id' => $classSection->id, 'school_year' => $classSection->school_year]);
                AuditLog::create(['user_id' => $request->user()->id, 'action' => 'student.section_assigned', 'record_type' => 'Enrollment', 'record_id' => $enrollment->id, 'details' => ['student_id' => $student->id, 'class_section_id' => $classSection->id, 'school_year' => $classSection->school_year]]);
            });
        } catch (QueryException $exception) {
            throw ValidationException::withMessages(['student_id' => 'This student is already assigned to a section for '.$classSection->school_year.'.']);
        }
        return back()->with('success', $student->full_name.' assigned to '.$classSection->name.'.');
    }
    public function removeStudent(Request $request, ClassSection $classSection, Student $student): RedirectResponse
    {
        $enrollment = Enrollment::query()->where('student_id', $student->id)->where('class_section_id', $classSection->id)->where('school_year', $classSection->school_year)->firstOrFail();
        $enrollmentDetails = ['student_id' => $student->id, 'class_section_id' => $classSection->id, 'class_section' => $classSection->name, 'school_year' => $classSection->school_year];
        DB::transaction(function () use ($request, $enrollment, $enrollmentDetails): void {
            $enrollment->delete();
            AuditLog::create(['user_id' => $request->user()->id, 'action' => 'student.section_removed', 'record_type' => 'Enrollment', 'record_id' => $enrollment->id, 'details' => $enrollmentDetails]);
        });
        return back()->with('success', $student->full_name.' removed from '.$classSection->name.'.');
    }
}
