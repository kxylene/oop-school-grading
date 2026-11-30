<?php
namespace Database\Seeders;
use App\Models\{Assessment, ClassSection, Student, Subject, TeachingAssignment, User};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@school.test'], ['name' => 'School Administrator', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        $teacher = User::updateOrCreate(['email' => 'teacher@school.test'], ['name' => 'Alex Teacher', 'password' => 'password', 'role' => 'teacher', 'is_active' => true]);
        $section = ClassSection::firstOrCreate(['name' => 'Grade 10 - A', 'school_year' => '2026-2027'], ['grade_level' => 'Grade 10', 'adviser_id' => $teacher->id]);
        $subject = Subject::firstOrCreate(['code' => 'MATH10'], ['name' => 'Mathematics 10', 'description' => 'Core mathematics']);
        $assignment = TeachingAssignment::firstOrCreate(['class_section_id' => $section->id, 'subject_id' => $subject->id], ['teacher_id' => $teacher->id]);
        foreach ([['2026-1001', 'Jamie', 'Rivera'], ['2026-1002', 'Taylor', 'Santos'], ['2026-1003', 'Morgan', 'Cruz']] as [$number, $first, $last]) {
            $student = Student::firstOrCreate(['student_number' => $number], ['first_name' => $first, 'last_name' => $last, 'grade_level' => 'Grade 10', 'status' => 'active']);
            $section->students()->syncWithoutDetaching([$student->id => ['school_year' => '2026-2027']]);
        }
        Assessment::firstOrCreate(['teaching_assignment_id' => $assignment->id, 'title' => 'Quarter 1 Quiz'], ['type' => 'quiz', 'assessed_at' => '2026-11-15', 'max_score' => 20, 'weight' => 30, 'status' => 'open', 'created_by' => $admin->id]);
    }
}
