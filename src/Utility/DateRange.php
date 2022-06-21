<?php

declare(strict_types=1);

namespace App\Utility;

use DateInterval;
use DateTime;
use DateTimeZone;

class DateRange
{
    private $start;
    private $end;

    public static function stepThrough(DateTime $start, DateTime $end, DateInterval $interval)
    {
        $when = clone $start;

        while($when <= $end) {
            yield $when;

            $when->add($interval);
        }
    }

    public static function generateDateRangeKeys(DateTime $start, DateTime $end, DateInterval $interval, string $format)
    {
        $result = [];

        foreach(self::stepThrough($start, $end, $interval) as $when)
        {
            $result[] = $when->format($format);
        }

        return $result;
    }

    public static function dayFromDateTime(DateTime $dateTime): DateRange
    {
        $start = clone $dateTime;
        $start->setTime(0, 0, 0, 0);

        $end = clone $dateTime;
        $end->setTime(23, 59, 59);

        return new DateRange($start, $end);
    }

    public static function weekFromDateTime(DateTime $dateTime = null): DateRange
    {
        if(null === $dateTime) {
            $dateTime = new DateTime();
        }

        $start = clone $dateTime;
        $start->setTime(0, 0, 0, 0);

        // 0 = sunday, 6 = saturday
        $dayOfWeek = intval($start->format('w'));
        if ($dayOfWeek != 0) {
            $start->sub(new DateInterval("P${dayOfWeek}D"));
        }

        $end = clone $dateTime;
        $end->setTime(23, 59, 59);
        $endDayOfWeek = intval($end->format('w'));
        if ($endDayOfWeek != 6) {
            $daysToAdd = 6 - $endDayOfWeek;
            $end->add(new DateInterval("P${daysToAdd}D"));
        }

        return new DateRange($start, $end);
    }

    public static function monthFromDateTime(DateTime $dateTime = null): DateRange
    {
        if(null === $dateTime) {
            $dateTime = new DateTime();
        }

        $start = clone $dateTime;
        $start->setTime(0, 0, 0, 0);

        $dayOfMonth = intval($start->format('j'));
        if ($dayOfMonth > 1) {
            $tillFirst = $dayOfMonth - 1;
            $start->sub(new DateInterval("P{$tillFirst}D"));
        }

        $end = clone $dateTime;
        $end->setTime(23, 59, 59);
        $end->setDate(intval($end->format('Y')), intval($end->format('n')) + 1, 1);

        return new DateRange($start, $end);
    }

    public static function yearFromDateTime(DateTime $dateTime): DateRange
    {
        $year = $dateTime->format('y');
        $start = new DateTime("$year-1-1");

        // Depending on where a day of week falls, it may be counted as the previous year's or not.
        // So that week would be 53. We want week 1, which might not be day 1 of the year.
        while(intval($start->format('W')) !== 1) {
            $start->add(new DateInterval('P1D'));
        }

        $end = new DateTime("$year-12-1");
        while(intval($end->format('W')) !== 52) {
            $end->add(new DateInterval('P1D'));
        }

        return new DateRange($start, $end);
    }

    /**
     * Create a date range given a start time and an interval as a string.
     * If start is not supplied, a new date time is created - so "now" is used.
     *
     * @param DateTime|null $start
     * @param string $interval
     * @return DateRange
     * @throws \Exception
     */
    public static function fromInterval(?DateTime $start, string $interval): DateRange
    {
        if (null === $start) {
            $start = new DateTime();
        }

        $end = clone $start;
        $end->add(new DateInterval($interval));

        return new DateRange($start, $end);
    }

    public function __construct(DateTime $start, DateTime $end)
    {
        $this->start = $start;
        $this->end = $end;
    }

    public function getStart(): DateTime
    {
        return clone $this->start;
    }

    public function getEnd(): DateTime
    {
        return clone $this->end;
    }

    public function contains(DateTime $when, bool $includeEnd = true): bool
    {
        $whenTimestamp = $when->getTimestamp();

        if ($this->start->getTimestamp() > $whenTimestamp) {
            return false;
        }

        if ($includeEnd) {
            return $whenTimestamp <= $this->end->getTimestamp();
        }

        return $whenTimestamp < $this->end->getTimestamp();
    }

    public function setTimezone(DateTimeZone $dateTimeZone): self
    {
        $this->start->setTimezone($dateTimeZone);
        $this->end->setTimezone($dateTimeZone);

        return $this;
    }

    public static function containsDate(DateTime $start, ?DateTime $end, DateTime $when, bool $includeEnd = true): bool
    {
        $whenTimestamp = $when->getTimestamp();

        if ($start->getTimestamp() > $whenTimestamp) {
            return false;
        }

        if (null === $end) {
            return true;
        }

        if ($includeEnd) {
            return $whenTimestamp <= $end->getTimestamp();
        }

        return $whenTimestamp < $end->getTimestamp();
    }
}
