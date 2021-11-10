<?php

namespace App\Report;

use App\Entity\Event;
use DateTime;

abstract class DateRangeReport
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
     * A goal can be anything. Usually it's a floating value like exercise 45 minutes.
     * But it can be something like blood pressure with two values - systolic and diastolic.
     *
     * @var mixed
     */
    private $goal;

    /**
     * @var float
     */
    protected $total;

    /**
     * @var Event[]
     */
    protected $records;

    /**
     * @var float
     */
    protected $graphMin;

    /**
     * @var float
     */
    protected $graphMax;

    /**
     * @var int
     */
    private $roundTo;

    /**
     * @var int
     */
    private $yAxisIncrement;

    public function __construct(DateTime $start, DateTime $end, $goal)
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

    public function getStartTime(): DateTime
    {
        return $this->startTime;
    }

    public function getEndTime(): DateTime
    {
        return $this->endTime;
    }

    public function getRoundTo(): int
    {
        return $this->roundTo;
    }

    public function getYAxisIncrement(): int
    {
        return $this->yAxisIncrement;
    }

    /**
     * @return mixed
     */
    public function getGoal()
    {
        return $this->goal;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getRecords(): array
    {
        return $this->records;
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

    public abstract function process();
    public abstract function addEvent(Event $event);
}