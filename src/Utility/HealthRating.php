<?php

declare(strict_types=1);

namespace App\Utility;

use LogicException;

class HealthRating
{
    const CATEGORY_OTHER = 'other';

    public const nameToValue = [
        'Quality Sleep' => 0,
        'Healthy Eating' => 1,
        'Fatigue' => 2,
        'Pain' => 3,
        'Other' => 4
    ];

    public const valueToName = [
        0 => 'Quality Sleep',
        1 => 'Healthy Eating',
        2 => 'Fatigue',
        3 => 'Pain',
        4 => 'Other'
    ];

    public const categories = [
        'mental alertness',
        'healthy eating',
        'fatigue',
        'pain',
        self::CATEGORY_OTHER,
    ];

    public static function valueFromString(string $value): int
    {
        switch ($value)
        {
            case 'mental alertness':
                return 0;
            case 'healthy eating':
                return 1;
            case 'fatigue':
                return 2;
            case 'pain':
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
            case 'mental alertness':
                return '#2d7af6';
            case 'healthy eating':
                return '#FF8000';
            case 'fatigue':
                return '#FF0000';
            case 'pain':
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
                return 'mental alertness';
            case 1:
                return 'healthy eating';
            case 2:
                return 'fatigue';
            case 3:
                return 'pain';
            case 4:
                return 'other';
        }

        throw new LogicException("Unknown health rating '$value'");
    }
}
