<?php

namespace App\Utility;

use DateTime;

/**
 * OpenDateRange allows null values for start/end. These indicate "forever" or "no start" or "no end"
 */
class OpenDateRange
{
    /** @var DateTime|null */
    private $start;

    /** @var DateTime|null */
    private $end;

    public function __construct(?DateTime $start, ?DateTime $end)
    {
        $this->start = $start;
        $this->end = $end;
    }

    public function getStartTimestamp(): int
    {
        if (null === $this->start) {
            return PHP_INT_MIN;
        }

        return $this->start->getTimestamp() + $this->start->getOffset();
    }

    public function getEndTimestamp(): int
    {
        if (null === $this->end) {
            return PHP_INT_MAX;
        }

        return $this->end->getTimestamp() + $this->end->getOffset();
    }

    public function contains(DateTime $when, bool $includeEnd = true): bool
    {
        // An open interval both ways contains everything
        if (null === $this->start && null === $this->end) {
            return true;
        }

        $whenTimestamp = $when->getTimestamp() + $when->getOffset();

        $start = $this->getStartTimestamp();
        $end = $this->getEndTimestamp();

        if ($start > $whenTimestamp) {
            return false;
        }

        if ($includeEnd) {
            return $whenTimestamp <= $end;
        }

        return $whenTimestamp < $end;
    }

    public function containsRange(OpenDateRange $range): bool
    {
        return $this->getStartTimestamp() <= $range->getStartTimestamp() &&
               $this->getEndTimestamp() >= $range->getEndTimestamp();
    }
}