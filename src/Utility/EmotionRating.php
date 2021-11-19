<?php

declare(strict_types=1);

namespace App\Utility;

use LogicException;

class EmotionRating
{
    public const nameToValue = [
        'Motivation' => 0,
        'Optimism' => 1,
        'Distress' => 2,
        'Loneliness' => 3,
        'Other' => 4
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
