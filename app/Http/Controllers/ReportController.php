<?php
namespace App\Http\Controllers;

use App\Domain\Reports\ClassPerformanceReport;
use App\Domain\Reports\ReportGeneratorInterface;
use App\Domain\Reports\StudentPerformanceReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function students(Request $request, StudentPerformanceReport $report): View
    {
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'date_from' => 'nullable|date', 'date_to' => 'nullable|date|after_or_equal:date_from']);
        if ($request->user()->isTeacher()) $filters['teacher_id'] = $request->user()->id;
        return $this->renderReport($report, $filters, 'reports.students');
    }

    public function classes(Request $request, ClassPerformanceReport $report): View
    {
        $filters = $request->validate(['school_year' => 'nullable|string|max:20', 'date_from' => 'nullable|date', 'date_to' => 'nullable|date|after_or_equal:date_from']);
        if ($request->user()->isTeacher()) $filters['teacher_id'] = $request->user()->id;
        return $this->renderReport($report, $filters, 'reports.classes');
    }

    private function renderReport(ReportGeneratorInterface $report, array $filters, string $view): View
    {
        return view($view, $report->generate($filters));
    }
}
