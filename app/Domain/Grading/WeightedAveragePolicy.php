<?php

namespace App\Domain\Grading;

/** Calculates a final grade using each assessment's percentage and weight. */
class WeightedAveragePolicy extends GradePolicy
{
    public function finalPercentage(array $weightedScores): float
    {
        $totalWeight = array_sum(array_column($weightedScores, 'weight'));

        if ($totalWeight <= 0) {
            return 0.0;
        }

        $weightedTotal = 0.0;

        foreach ($weightedScores as $item) {
            $percentage = (float) $item['percentage'];
            $weight = (float) $item['weight'];
            $weightedTotal += ($percentage * $weight) / $totalWeight;
        }

        return round($weightedTotal, 2);
    }
}
