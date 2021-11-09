<?php

namespace App\Report;

use App\Entity\Event;
use App\Utility\BloodPressure;
use DateInterval;
use DateTime;

class DayBloodPressureReport extends DateRangeReport
{
    const DATE_FORMAT = 'n/j/Y';

    public function __construct(DateTime $start, DateTime $end, BloodPressure $goal)
    {
        parent::__construct($start, $end, $goal);

        $oneDay = new DateInterval('P1D');
        $when = clone $start;
        while( $end->getTimestamp() > $when->getTimestamp() ) {
            $this->records[$when->format(self::DATE_FORMAT)] = null;
            $when->add($oneDay);
        }
    }

    public function addEvent(Event $event)
    {
        $dayFormat = $event->getEventDate()->format(self::DATE_FORMAT);

        $this->records[$dayFormat] = $event->getHealthTrackDataBloodPressure();

        return $this;
    }

    public function process()
    {
        // Do nothing
    }

    public function getGoal(): BloodPressure
    {
        return parent::getGoal();
    }

    public function apexGoalSystolic(): array {
        $series = [];

        foreach ($this->getRecords() as $key => $value) {
            $series[] = [
                'x' => $key,
                'y' => $this->getGoal()->getSystolic(),
            ];
        }

        return $series;
    }

    public function apexGoalDiastolic(): array {
        $series = [];

        foreach ($this->getRecords() as $key => $value) {
            $series[] = [
                'x' => $key,
                'y' => $this->getGoal()->getDiastolic(),
            ];
        }

        return $series;
    }

    public function apexSeriesSystolic(): array
    {
        $series = [];

        foreach ($this->getRecords() as $key => $value) {
            $series[] = [
                'x' => $key,
                'y' => $value ? $value->getSystolic() : null,
            ];
        }

        return $series;
    }

    public function apexSeriesDiastolic(): array
    {
        $series = [];

        foreach ($this->getRecords() as $key => $value) {
            $series[] = [
                'x' => $key,
                'y' => $value ? $value->getDiastolic(): null,
            ];
        }

        return $series;
    }
}
