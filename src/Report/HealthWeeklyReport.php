<?php

declare(strict_types=1);

namespace App\Report;

use App\Utility\HealthRating;
use DateTime;

class HealthWeeklyReport extends WeeklyCategoryReport
{
    public function __construct(DateTime $start, DateTime $end)
    {
        parent::__construct($start, $end);
    }

    public function displayCategory($value, $char = '_'): string
    {
        return str_replace(' ', $char, HealthRating::valueFromInt($value)) ;
    }

    public function getCategories() {
        return HealthRating::nameToValue;
    }
}

