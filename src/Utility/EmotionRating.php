<?php

declare(strict_types=1);

namespace App\Utility;

use LogicException;

class EmotionRating
{
    public const nameToValue = [
        'Happiness' => 0,
        'Stress' => 2,
        'Optimism' => 1,
        'Loneliness' => 3,
        'Other' => 4
    ];

    public const valueToName = [
        0 => 'Happiness',
        2 => 'Stress',
        1 => 'Optimism',
        3 => 'Loneliness',
        4 => 'Other'
    ];

    public const categories = [
        'motivation', // Renamed to happiness
        'optimism',
        'distress', // Renamed to stress
        'loneliness',
        'other'
    ];

    public static function valueFromString(string $value): int
    {
        switch ($value)
        {
            case 'motivation':
                return 0;
            case 'optimism':
                return 1;
            case 'distress':
                return 2;
            case 'loneliness':
                return 3;
            case 'other':
                return 4;
        }

        throw new LogicException("Unknown health rating '$value'");
    }

    public static function colorFromString(string $value): string
    {
        switch ($value)
        {
            case 'motivation':
                return '#2d7af6';
            case 'optimism':
                return '#FF8000';
            case 'distress':
                return '#FF0000';
            case 'loneliness':
                return '#00b507';
            case 'other':
                return '#9C27B0';
        }

        throw new LogicException("Unknown health rating '$value'");
    }

    public static function valueFromInt(int $value): string
    {
        switch ($value)
        {
            case 0:
                return 'motivation';
            case 1:
                return 'optimism';
            case 2:
                return 'distress';
            case 3:
                return 'loneliness';
            case 4:
                return 'other';
        }

        throw new LogicException("Unknown health rating '$value'");
    }
}
