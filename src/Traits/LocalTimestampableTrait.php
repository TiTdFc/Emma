<?php

declare(strict_types=1);

namespace App\Traits;

use App\Utility\DateUtil;
use DateTime;
use DateTimeZone;

trait LocalTimestampableTrait
{
    public abstract function getTimestampLocal();
    public abstract function getTimestampUtcOffset();

    public function getTimestampWithTimezone(): ?DateTime
    {
        $timestampLocal = $this->getTimestampLocal();
        if (null === $timestampLocal) {
            return null;
        }

        $when = clone $timestampLocal;

        if ($this->getTimestampUtcOffset() !== 'UTCo') {
            $offset = $this->getTimestampUtcOffset();
            if ($offset[0] === '+') {
                $offset[0] = '-';
            } else {
                $offset[0] = '+';
            }
            $when->setTimezone(new DateTimeZone($offset));
        }

        return $when;
    }

    public function compareByTimestamp($that): int
    {
        if (null === $this->getTimestampLocal()) {
            return 1;
        }

        if (null === $that->getTimestampLocal()) {
            return 1;
        }

        return DateUtil::compareDateTimeTimeZone(
            $this->getTimestampWithTimezone(),
            $that->getTimestampWithTimezone()
        );
    }

    public function isBefore($that): bool
    {
        if (null === $this->getTimestampLocal()) {
            return false;
        }

        if (null === $that->getTimestampLocal()) {
            return false;
        }

        return DateUtil::compareDateTimeTimeZone(
            $this->getTimestampWithTimezone(),
            $that->getTimestampWithTimezone()
        ) < 0;
    }

    public function isAfter($that): bool
    {
        if (null === $this->getTimestampLocal()) {
            return false;
        }

        if (null === $that->getTimestampLocal()) {
            return true;
        }

        return DateUtil::compareDateTimeTimeZone(
            $this->getTimestampWithTimezone(),
            $that->getTimestampWithTimezone()
        ) > 0;
    }
}
