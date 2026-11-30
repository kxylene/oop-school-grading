<?php

namespace App\Domain\Grading;

use InvalidArgumentException;

/**
 * Calculates one student's quarterly grade from assessment scores.
 * Assessment weights are normalized inside each component first.
 */
class QuarterlyGradeCalculator
{
    public function calculate(array $assessmentScores, string $subjectCategory): array
    {
        $componentWeights = config('grading.weights.'.$subjectCategory)
            ?? config('grading.weights.other');

        $componentPercentages = [];
        $weightedTotal = 0.0;
        $usedWeight = 0.0;

        foreach ($componentWeights as $component => $componentWeight) {
            $items = array_values(array_filter(
                $assessmentScores,
                fn (array $item): bool => $item['component'] === $component
            ));

            if ($items === []) {
                $componentPercentages[$component] = null;
                continue;
            }

            $assessmentWeightTotal = array_sum(array_column($items, 'weight'));
            if ($assessmentWeightTotal <= 0) {
                throw new InvalidArgumentException('Assessment weights must total more than zero.');
            }

            $componentScore = 0.0;
            foreach ($items as $item) {
                if ($item['max_score'] <= 0 || $item['score'] < 0 || $item['score'] > $item['max_score']) {
                    throw new InvalidArgumentException('An assessment score is outside its valid range.');
                }

                $percentage = ($item['score'] / $item['max_score']) * 100;
                $componentScore += $percentage * ($item['weight'] / $assessmentWeightTotal);
            }

            $componentPercentages[$component] = round($componentScore, 2);
            $weightedTotal += $componentScore * ($componentWeight / 100);
            $usedWeight += (float) $componentWeight;
        }

        if ($usedWeight === 0.0) {
            return ['initial_grade' => null, 'quarterly_grade' => null, 'components' => $componentPercentages];
        }

        // If one category has no assessment yet, calculate only from available categories.
        $initialGrade = round(($weightedTotal / $usedWeight) * 100, 2);

        // DepEd-style transmutation: map an initial grade from 0-100 to 60-100.
        $quarterlyGrade = (int) round(60 + ($initialGrade * 0.40));

        return [
            'initial_grade' => $initialGrade,
            'quarterly_grade' => min(100, max(60, $quarterlyGrade)),
            'components' => $componentPercentages,
        ];
    }
}
