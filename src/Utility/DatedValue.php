<?php

namespace App\Utility;

use DateTime;

class DatedValue
{
    /** @var DateTime */
    private $when;
    private $value;

    public function __construct(?DateTime $when = null, $value = null)
    {
        if (null === $when) {
            $when = new DateTime('1960-1-1'); // random date from the past
        }

        $this->when = $when;
        $this->value = $value;
    }

    public function getWhen(): DateTime
    {
        return $this->when;
    }

    public function getValue()
    {
        return $this->value;
    }

    public function hasValue(): bool
    {
        return null !== $this->value;
    }

    public function isBefore(DateTime $that): bool
    {
        return DateUtil::compareDateTimeTimeZone($this->when, $that) < 0;
    }
}