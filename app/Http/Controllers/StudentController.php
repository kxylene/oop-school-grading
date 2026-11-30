<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class StudentController extends Controller
{
    public function index(Request $request): View { $students = Student::query()->when($request->q, fn ($q, $term) => $q->where(fn ($query) => $query->where('student_number', 'like', "%{$term}%")->orWhere('first_name', 'like', "%{$term}%")->orWhere('last_name', 'like', "%{$term}%")))->orderBy('last_name')->paginate(15)->withQueryString(); return view('students.index', compact('students')); }
    public function create(): View { return view('students.form', ['student' => new Student()]); }
    public function store(Request $request): RedirectResponse { $data = $this->validated($request); DB::transaction(function () use ($data, $request): void { $student = Student::create($data); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'student.created', 'record_type' => 'Student', 'record_id' => $student->id, 'details' => ['student_number' => $student->student_number]]); }); return redirect()->route('students.index')->with('success', 'Student added.'); }
    public function edit(Student $student): View { return view('students.form', compact('student')); }
    public function update(Request $request, Student $student): RedirectResponse { $data = $this->validated($request, $student); if ($student->enrollments()->exists() && $data['grade_level'] !== $student->grade_level) { throw \Illuminate\Validation\ValidationException::withMessages(['grade_level' => 'A student with enrollment history cannot change grade level until the enrollment is transferred or removed.']); } DB::transaction(function () use ($data, $request, $student): void { $student->update($data); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'student.updated', 'record_type' => 'Student', 'record_id' => $student->id, 'details' => ['student_number' => $student->student_number, 'status' => $student->status]]); }); return redirect()->route('students.index')->with('success', 'Student updated.'); }
public function destroy(Request $request, Student $student): RedirectResponse
{
    abort_if(
        ! $request->user()->isAdmin()
            && ($student->grades()->exists() || $student->enrollments()->exists()),
        409,
        'Only an administrator can delete a student with records.'
    );

    DB::transaction(function () use ($request, $student): void {
        $id = $student->id;
        $student->delete();
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'student.deleted',
            'record_type' => 'Student',
            'record_id' => $id,
        ]);
    });

    return back()->with('success', 'Student removed.');
}
    private function validated(Request $request, ?Student $student = null): array { return $request->validate(['student_number' => ['required', 'string', 'max:40', 'unique:students,student_number,'.$student?->id], 'first_name' => ['required', 'string', 'max:100'], 'last_name' => ['required', 'string', 'max:100'], 'email' => ['nullable', 'email'], 'grade_level' => ['required', 'string', 'max:30'], 'status' => ['required', 'in:active,inactive']]); }
}
