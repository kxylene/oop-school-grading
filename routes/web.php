<?php

use App\Http\Controllers\{AssessmentController, AuthController, ClassSectionController, ProfileController, ReportController, StudentController, SubjectController, TeachingAssignmentController, UserController};
use App\Models\{Assessment, ClassSection, Student, Subject};
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('guest');
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', function () {
        $user = request()->user();
        $assessmentQuery = Assessment::query();
        if ($user->isTeacher()) $assessmentQuery->whereHas('teachingAssignment', fn ($query) => $query->where('teacher_id', $user->id));
        $recent = (clone $assessmentQuery)->with('teachingAssignment.subject', 'teachingAssignment.classSection')->latest()->take(5)->get();
        return view('dashboard', [
            'students' => $user->isAdmin() ? Student::count() : Student::whereHas('classSections.teachingAssignments', fn ($query) => $query->where('teacher_id', $user->id))->count(),
            'subjects' => $user->isAdmin() ? Subject::count() : Subject::whereHas('teachingAssignments', fn ($query) => $query->where('teacher_id', $user->id))->count(),
            'classes' => $user->isAdmin() ? ClassSection::count() : ClassSection::whereHas('teachingAssignments', fn ($query) => $query->where('teacher_id', $user->id))->count(),
            'assessments' => $assessmentQuery->count(),
            'recent' => $recent,
        ]);
    })->name('dashboard');
    Route::middleware('can:manage-school')->group(function (): void {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/assignments', [TeachingAssignmentController::class, 'index'])->name('assignments.index');
        Route::post('/assignments', [TeachingAssignmentController::class, 'store'])->name('assignments.store');
        Route::put('/assignments/{teachingAssignment}', [TeachingAssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('/assignments/{teachingAssignment}', [TeachingAssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/active', [UserController::class, 'toggleActive'])->name('users.active');
        Route::resource('students', StudentController::class)->except(['show']);
        Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
        Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
        Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
        Route::post('/classes', [ClassSectionController::class, 'store'])->name('classes.store');
        Route::delete('/classes/{classSection}/students/{student}', [ClassSectionController::class, 'removeStudent'])->name('classes.students.remove');
        Route::put('/classes/{classSection}', [ClassSectionController::class, 'update'])->name('classes.update');
        Route::delete('/classes/{classSection}', [ClassSectionController::class, 'destroy'])->name('classes.destroy');
    });
    Route::get('/classes', [ClassSectionController::class, 'index'])->name('classes.index');
    Route::post('/classes/{classSection}/students', [ClassSectionController::class, 'assignStudent'])->middleware('can:enter-grades')->name('classes.students.assign');
    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::middleware('can:enter-grades')->group(function (): void {
        Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
        Route::post('/assessments/{assessment}/open', [AssessmentController::class, 'open'])->name('assessments.open');
        Route::post('/assessments/{assessment}/close', [AssessmentController::class, 'close'])->name('assessments.close');
        Route::get('/assessments/{assessment}/gradebook', [AssessmentController::class, 'gradebook'])->name('assessments.gradebook');
        Route::put('/assessments/{assessment}/grades', [AssessmentController::class, 'saveGrades'])->name('assessments.grades');
    });
    Route::get('/reports/students', [ReportController::class, 'students'])->name('reports.students');
    Route::get('/reports/classes', [ReportController::class, 'classes'])->name('reports.classes');
    Route::get('/audit', fn () => view('audit.index', ['logs' => \App\Models\AuditLog::with('user')->latest()->paginate(25)]))->middleware('can:manage-school')->name('audit.index');
});
