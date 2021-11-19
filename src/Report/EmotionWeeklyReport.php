<?php

declare(strict_types=1);

namespace App\Report;

use App\Utility\EmotionRating;
use DateTime;

class EmotionWeeklyReport extends WeeklyCategoryReport
{
    public function __construct(DateTime $start, DateTime $end)
    {
        parent::__construct($start, $end);
    }

    public function displayCategory($value, $char = '_'): string
    {
        return str_replace(' ', '_', EmotionRating::valueFromInt($value)) ;
    }

    public function getCategories()
    {
        return EmotionRating::nameToValue;
    }
}

