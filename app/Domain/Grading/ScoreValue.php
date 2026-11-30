<?php

namespace App\Domain\Grading;

use InvalidArgumentException;

/** Stores one valid score and protects the score range. */
final class ScoreValue
{
    private float $score;

    public function __construct(float $score, private readonly float $maximum)
    {
        if ($maximum <= 0) {
            throw new InvalidArgumentException('The maximum score must be greater than zero.');
        }

        if ($score < 0 || $score > $maximum) {
            throw new InvalidArgumentException('Score must be between zero and the maximum score.');
        }

        $this->score = round($score, 2);
    }

    public function score(): float
    {
        return $this->score;
    }

    public function maximum(): float
    {
        return $this->maximum;
    }

    public function percentage(): float
    {
        return round(($this->score / $this->maximum) * 100, 2);
    }
}
