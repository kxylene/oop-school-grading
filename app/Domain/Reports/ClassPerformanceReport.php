<?php
namespace App\Domain\Reports;

use App\Models\ClassSection;

class ClassPerformanceReport implements ReportGeneratorInterface
{
    public function generate(array $filters = []): array
    {
        $classes = ClassSection::query()->withCount('students')->with([
            'teachingAssignments' => function ($query) use ($filters): void {
                $query->when($filters['teacher_id'] ?? null, fn ($q, $teacherId) => $q->where('teacher_id', $teacherId))
                    ->with(['subject', 'assessments' => function ($assessments) use ($filters): void {
                        $assessments->with('grades')
                            ->when($filters['date_from'] ?? null, fn ($q, $date) => $q->whereDate('assessed_at', '>=', $date))
                            ->when($filters['date_to'] ?? null, fn ($q, $date) => $q->whereDate('assessed_at', '<=', $date));
                    }]);
            },
        ])->when($filters['teacher_id'] ?? null, fn ($q, $teacherId) => $q->whereHas('teachingAssignments', fn ($assignment) => $assignment->where('teacher_id', $teacherId)))
            ->when($filters['school_year'] ?? null, fn ($q, $year) => $q->where('school_year', $year))
            ->orderBy('grade_level')->paginate(15)->withQueryString();

        foreach ($classes as $class) {
            $scores = $class->teachingAssignments->flatMap(fn ($assignment) => $assignment->assessments->flatMap(fn ($assessment) => $assessment->grades->map(fn ($grade) => ((float) $grade->score / max((float) $assessment->max_score, 1)) * 100)));
            $class->setAttribute('class_average', $scores->isEmpty() ? null : round($scores->avg(), 2));
        }

        return ['title' => 'Class performance', 'rows' => $classes, 'summary' => 'Assessment activity and performance by class'];
    }
}
