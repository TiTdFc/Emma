<?php

declare(strict_types=1);

namespace App\Utility;

class DayOfWeek
{
    public const values = [0,1,2,3,4,5,6];

    public const shortNameToValue = [
        'Sun' => 0,
        'Mon' => 1,
        'Tues' => 2,
        'Wed' => 3,
        'Thurs' => 4,
        'Fri' => 5,
        'Sat' => 6
    ];
}
