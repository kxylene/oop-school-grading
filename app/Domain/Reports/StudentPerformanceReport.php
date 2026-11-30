<?php
namespace App\Domain\Reports;

use App\Domain\Grading\WeightedAveragePolicy;
use App\Models\Student;

class StudentPerformanceReport implements ReportGeneratorInterface
{
    public function generate(array $filters = []): array
    {
        $showAssessmentDetails = collect($filters)->only(['q', 'date_from', 'date_to'])->contains(fn ($value): bool => filled($value));
        $students = Student::query()
            ->with(['grades' => function ($query) use ($filters, $showAssessmentDetails): void {
                $query->with($showAssessmentDetails
                    ? ['assessment.teachingAssignment.subject', 'assessment.teachingAssignment.classSection']
                    : ['assessment'])
                    ->whereHas('assessment', function ($assessment) use ($filters): void {
                    $assessment->when($filters['teacher_id'] ?? null, fn ($q, $teacherId) => $q->whereHas('teachingAssignment', fn ($assignment) => $assignment->where('teacher_id', $teacherId)))
                        ->when($filters['date_from'] ?? null, fn ($q, $date) => $q->whereDate('assessed_at', '>=', $date))
                        ->when($filters['date_to'] ?? null, fn ($q, $date) => $q->whereDate('assessed_at', '<=', $date));
                });
            }])
            ->when($filters['teacher_id'] ?? null, fn ($q, $teacherId) => $q->whereHas('classSections.teachingAssignments', fn ($assignment) => $assignment->where('teacher_id', $teacherId)))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($query) => $query->where('first_name', 'like', "%{$term}%")->orWhere('last_name', 'like', "%{$term}%")->orWhere('student_number', 'like', "%{$term}%")))
            ->orderBy('last_name')->paginate(15)->withQueryString();
        $policy = new WeightedAveragePolicy();
        foreach ($students as $student) {
            $weightedScores = $student->grades->map(fn ($grade): array => ['percentage' => ((float) $grade->score / max((float) $grade->assessment->max_score, 1)) * 100, 'weight' => (float) $grade->assessment->weight])->all();
            $average = $weightedScores === [] ? null : $policy->finalPercentage($weightedScores);
            $student->setAttribute('report_average', $average);
            $student->setAttribute('report_passed', $average !== null && $policy->passed($average));
        }
        return ['title' => 'Student performance', 'rows' => $students, 'summary' => 'Performance by student', 'show_assessment_details' => $showAssessmentDetails];
    }
}
