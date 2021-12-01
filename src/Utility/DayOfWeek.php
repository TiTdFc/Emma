<?php

declare(strict_types=1);

namespace App\Utility;

class DayOfWeek
{
    public const keys = ['Sun', 'Mon', 'Tues', 'Wed', 'Thurs', 'Fri', 'Sat'];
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

    public const valueToShortName = [
        0 => 'Sun',
        1 => 'Mon',
        2 => 'Tues',
        3 => 'Wed',
        4 => 'Thurs',
        5 => 'Fri',
        6 => 'Sat',
    ];

    public static function getShortName(int $value): string
    {
        return self::valueToShortName[$value];
    }
}
