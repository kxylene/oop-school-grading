<?php

/*
|--------------------------------------------------------------------------
| Quarterly grading weights
|--------------------------------------------------------------------------
| Adjust these values to the official subject category used by your school.
| Values in each category must total 100.
*/
return [
    'weights' => [
        'languages' => ['written_work' => 30, 'performance_task' => 50, 'quarterly_assessment' => 20],
        'math' => ['written_work' => 40, 'performance_task' => 40, 'quarterly_assessment' => 20],
        'science' => ['written_work' => 40, 'performance_task' => 40, 'quarterly_assessment' => 20],
        'ap' => ['written_work' => 30, 'performance_task' => 50, 'quarterly_assessment' => 20],
        'mapeh' => ['written_work' => 20, 'performance_task' => 60, 'quarterly_assessment' => 20],
        'tle' => ['written_work' => 20, 'performance_task' => 60, 'quarterly_assessment' => 20],
        'other' => ['written_work' => 30, 'performance_task' => 50, 'quarterly_assessment' => 20],
    ],
    'transmutation' => [
        'minimum_grade' => 60,
        'maximum_grade' => 100,
        'passing_grade' => 75,
    ],
];
