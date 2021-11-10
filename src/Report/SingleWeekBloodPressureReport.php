<?php

namespace App\Report;

use App\Entity\Event;
use App\Utility\BloodPressure;
use DateTime;

/**
 * SingleWeekBloodPressureReport is any report for a given week, Sunday through Saturday.
 * The values and goal are of BloodPressure type.
 */
class SingleWeekBloodPressureReport extends DateRangeReport
{
    public function __construct(DateTime $start, DateTime $end, BloodPressure $goal)
    {
        parent::__construct($start, $end, $goal);

        for($i = 0; $i < 7; $i++) {
            $this->records[$i] = new BloodPressure(0,0);
        }
    }

    public function addEvent(Event $event)
    {
        $dayOfWeek = $event->getEventDate()->format('w');

        $value = $event->getHealthTrackDataBloodPressure();
        $this->records[$dayOfWeek] = $value;

        if ($this->graphMax < $value->getMax()) {
            $this->graphMax = $value->getMax();
        }

        if ($this->graphMin > $value->getMin()) {
            $this->graphMin = $value->getMin();
        }

        return $this;
    }

    public function process()
    {
        ksort($this->records);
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
                'y' => $value->getSystolic(),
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
                'y' => $value->getDiastolic(),
            ];
        }

        return $series;
    }
}
