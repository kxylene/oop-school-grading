<?php

namespace App\Domain\Grading;

/** Parent class for grading policies. */
abstract class GradePolicy
{
    public function __construct(protected readonly float $passingPercentage = 75.0)
    {
    }

    // Child classes decide how the final percentage is calculated.
    abstract public function finalPercentage(array $weightedScores): float;

    public function passed(float $percentage): bool
    {
        return $percentage >= $this->passingPercentage;
    }
}
