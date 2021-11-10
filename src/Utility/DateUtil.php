<?php

namespace App\Utility;

use DateTime;

class DateUtil {
    static function minutesFromMidnight(DateTime $when): int {
        // H returns 0-23 format of an hour. Multiply by 60 to get minutes
        // i returns minutes
        // add these together to get minutes from midnight

        return ((int)$when->format('H') * 60) +
                (int)$when->format('i')
        ;
    }

    static function differenceInYears(DateTime $start, DateTime $end): int
    {
        return $end->diff($start)->y;
    }
}
