<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\DateUtil;
use DateInterval;
use DateTime;

class WeekReport
{
    /**
     * @var DateTime
     */
    private $startTime;

    /**
     * @var DateTime
     */
    private $endTime;

    /**
     * @var float
     */
    private $goal;

    /**
     * @var float
     */
    private $total;

    /**
     * @var Event[]
     */
    private $records;

    /**
     * @var float
     */
    private $graphMin;

    /**
     * @var float
     */
    private $graphMax;

    /**
     * Cached version of records, ready for displaying data.
     *
     * @var array
     */
    private $finalRecords;

    /**
     * @var int
     */
    private $roundTo;

    /**
     * @var int
     */
    private $yAxisIncrement;

    public function __construct(DateTime $start, DateTime $end, float $goal)
    {
        $this->startTime = $start;
        $this->endTime = $end;
        $this->goal = $goal;
        $this->records = [];
        $this->total = 0;
        $this->graphMin = 0;
        $this->graphMax = 0;
        $this->roundTo = 1;
        $this->yAxisIncrement = 10;
    }

    public function getGoal(): float
    {
        return $this->goal;
    }

    public function addEvent(Event $event)
    {
        $this->records[] = $event;

        $this->total += $event->getHealthTrackDataFloat();

        return $this;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getRecords(): array
    {
        if (!is_null($this->finalRecords)) {
            return $this->finalRecords;
        }

        $dateFormat = 'n/j/Y';

        $results = [$this->startTime->format($dateFormat) => null];

        $oneDay = new DateInterval('P1D');
        $when = clone $this->startTime;
        $week = $when->format('W');
        while($week === $when->format('W')) {
            $when->add($oneDay);
        }
        $when->sub($oneDay);
        $results[$when->format($dateFormat)] = 0;

        $oneWeek = new DateInterval('P1W');
        while($when < $this->endTime) {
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

        $this->finalRecords = $results;

        return $this->finalRecords;
    }

    public function calculateStats() {
        $this->finalRecords = $this->getRecords();

        if (count($this->finalRecords) === 0) {
            return;
        }

        $firstKey = array_key_first($this->finalRecords);
        $min = $this->finalRecords[$firstKey];
        $max = $this->finalRecords[$firstKey];
        foreach($this->finalRecords as $key => $value) {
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

    public function apexSeries(): array
    {
        $series = [];

        foreach ($this->getRecords() as $key => $value) {
            $series[] = [
                'x' => $key,
                'y' => $value,
            ];
        }

        return $series;
    }

    public function apexGoal(): array {
        $series = [];

        foreach ($this->getRecords() as $key => $value) {
            $series[] = [
                'x' => $key,
                'y' => $this->goal,
            ];
        }

        return $series;
    }

    public function getGraphMin(): float {
        return $this->graphMin;
    }

    public function setGraphMin($graphMin)
    {
        $this->graphMin = $graphMin;
        return $this;
    }

    public function getGraphMax(): float {
        $roundTo = $this->roundTo;

        $max = intval($this->graphMax);

        if ($max < $roundTo) {
            return $roundTo;
        }

        if ($max === $roundTo) {
            return $max + $roundTo;
        }

        $differenceFromRound = $max % $roundTo;
        if ($differenceFromRound === 0) {
            return $max;
        }

        return $max + ($roundTo - $differenceFromRound);
    }

    public function setGraphMax($graphMax)
    {
        $this->graphMax = $graphMax;
        return $this;
    }

    public function setRoundTo(int $roundTo): self
    {
        $this->roundTo = $roundTo;
        return $this;
    }

    public function setYAxisIncrement(int $yAxisIncrement): self
    {
        $this->yAxisIncrement = $yAxisIncrement;
        return $this;
    }

    public function ticks() {
        return intval($this->getGraphMax() / $this->yAxisIncrement);
    }
}
