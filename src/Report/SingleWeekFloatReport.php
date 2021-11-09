<?php

namespace App\Report;

use App\Entity\Event;
use DateTime;

/**
 * SingleWeekFloatReport is any report for a given week, Sunday through Saturday.
 * The values and goal are floating point - like 140.3.
 */
class SingleWeekFloatReport extends DateRangeReport
{
    public function __construct(DateTime $start, DateTime $end, float $goal)
    {
        parent::__construct($start, $end, $goal);

        for($i = 0; $i < 7; $i++) {
            $this->records[$i] = 0.0;
        }
    }

    public function addEvent(Event $event)
    {
        $dayOfWeek = $event->getEventDate()->format('w');

        $this->records[$dayOfWeek] = $event->getHealthTrackDataFloat();

        $this->total += $event->getHealthTrackDataFloat();

        return $this;
    }

    public function process()
    {
        ksort($this->records);
    }
}
