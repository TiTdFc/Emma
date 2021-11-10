<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\DateUtil;
use DateInterval;
use DateTime;

class WeekReport extends DateRangeReport
{
    public function __construct(DateTime $start, DateTime $end, float $goal)
    {
        parent::__construct($start, $end, $goal);
    }

    private function groupRecords()
    {
        $dateFormat = 'n/j/Y';
        $startTime = $this->getStartTime();
        $endTime = $this->getEndTime();

        $results = [$startTime->format($dateFormat) => null];

        $oneDay = new DateInterval('P1D');
        $when = clone $startTime;
        $week = $when->format('W');
        while($week === $when->format('W')) {
            $when->add($oneDay);
        }
        $when->sub($oneDay);
        $results[$when->format($dateFormat)] = 0;

        $oneWeek = new DateInterval('P1W');
        while($when < $endTime) {
            $results[$when->format($dateFormat)] = 0;
            $when->add($oneWeek);
        }

        /** @var Event $record */
        foreach($this->records as $record) {
            $when = clone $record->getEventDate();
            $dayOfWeek = intval($record->getEventDate()->format('w'));
            if ($dayOfWeek !== 0) {
                $daysTillSunday = 7 - $dayOfWeek;
                $when->add(new DateInterval("P${daysTillSunday}D"));
            }

            $results[$when->format($dateFormat)] += $record->getHealthTrackDataFloat();
        }

        $this->records = $results;
    }

    private function calculateStats() {
        $records = $this->getRecords();

        if (count($records) === 0) {
            return;
        }

        $firstKey = array_key_first($records);
        $min = $records[$firstKey];
        $max = $records[$firstKey];
        foreach($records as $key => $value) {
            if ($value < $min) {
                $min = $value;
            }

            if ($value > $max) {
                $max = $value;
            }
        }

        $this->graphMin = $min;
        $this->graphMax = $max;
    }

    public function addEvent(Event $event)
    {
        $this->records[] = $event;

        $this->total += $event->getHealthTrackDataFloat();

        return $this;
    }

    public function process()
    {
        $this->groupRecords();
        $this->calculateStats();
    }
}
