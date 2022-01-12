<?php

namespace App\Utility;

use DateInterval;
use DateTime;
use DateTimeZone;
use Symfony\Component\Validator\Constraints\Date;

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

    /**
     * Gets the timezone from the given date and formats it according to app format, which is
     * something like -0800.
     */
    public static function formatAppTimezone(DateTime $when): string
    {
        // timezone offset in seconds
        $seconds = intval($when->format('Z'));

        // 0 is positive, arbitrary.
        $sign = $seconds < 0 ? '-' : '+';

        $seconds = abs($seconds);

        $hours = floor($seconds / 3600);
        $seconds = $seconds / 3600;
        $minutes = floor($seconds / 60);

        $hoursString = strval($hours);
        if (strlen($hoursString) < 2) {
            $hoursString = '0' . $hoursString;
        }

        $minutesString = strval($minutes);
        if (strlen($minutesString) < 2) {
            $minutesString = '0' . $minutesString;
        }

        return "{$sign}{$hoursString}{$minutesString}";
    }

    public static function utcFromStrings(string $timestampLocal, string $timestampUTC): DateTime {
        $timeString = $timestampLocal . ' ' . $timestampUTC;

        return DateTime::createFromFormat("Y-m-d H:i:s O", $timeString);
    }

    public static function compareDateTimeTimeZone(DateTime $left, DateTime $right): int
    {
        return ($left->getTimestamp() + $left->getOffset()) -
               ($right->getTimestamp() + $right->getOffset())
        ;
    }

    public static function isSameYearMonthDay(DateTime $left, DateTime $right): bool
    {
        return $left->format('n/j/Y') === $right->format('n/j/Y');
    }

    /**
     * Returns a DateTime that is the previous Sunday from the input $dateTime.
     *
     * @param DateTime $dateTime
     * @return DateTime
     */
    public static function getStartOfWeek(DateTime $dateTime): DateTime
    {
        $when = clone $dateTime;

        $dayOfWeek = intval($when->format('w'));
        if ($dayOfWeek !== 0) {
            $when->sub(new DateInterval("P{$dayOfWeek}D"));
        }

        return $when;
    }

    public static function dateTimeWithTimezoneOffset(DateTime $when, $offset): DateTime {
        $when = clone $when;

        $when->setTimezone(new DateTimeZone($offset));

        return $when;
    }

    /**
     * Removes seconds from input dateTime
     */
    public static function removeSecondsFromDate(DateTime $dateTime): DateTime
    {
        $dateTimeFormatted = $dateTime->format('Y-m-d H:i');
        return DateTime::createFromFormat('Y-m-d H:i', $dateTimeFormatted);
    }

    public static function fromString(?string $value): ?DateTime
    {
        if (null === $value) {
            return null;
        }

        return new DateTime($value);
    }
}
