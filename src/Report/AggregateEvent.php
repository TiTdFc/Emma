<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use DateTime;

class AggregateEvent
{
    private $when;
    private $value;

    public function __construct(Event $event)
    {
        $this->when = $event->getEventDate();
        $this->value = $event->getHealthTrackDataFloat();
    }

    public function addEvent(Event $event)
    {
        $this->value += $event->getHealthTrackDataFloat();
    }

    public function getEventDate(): DateTime
    {
        return $this->when;
    }

    public function getHealthTrackDataFloat(): float
    {
        return $this->value;
    }
}
