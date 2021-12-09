<?php

declare(strict_types=1);

namespace App\Report;

use DateTime;

/**
 * EventWrapper is a utility class to help us with algorithms that require Event objects.
 * Sometimes create "fake" events by formatting the data, so we wrap them with this object so
 * it has a similar API to Events.
 */
class EventWrapper
{
    /**
     * @var DateTime
     */
    private $eventDate;

    private $value;

    public function __construct(DateTime $eventDate, $value)
    {
        $this->eventDate = $eventDate;
        $this->value = $value;
    }

    /**
     * @return DateTime
     */
    public function getEventDate(): DateTime
    {
        return $this->eventDate;
    }

    public function setEventDate(DateTime $eventDate): self
    {
        $this->eventDate = $eventDate;
        return $this;
    }

    public function getValue()
    {
        return $this->value;
    }

    public function setValue($value): self
    {
        $this->value = $value;
        return $this;
    }

    public function getHealthTrackDataFloat()
    {
        return $this->value;
    }
}
