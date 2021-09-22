<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Util\DateUtil;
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
     * @var array maps date yyyy-mm-dd to a DayStatistic
     * We track the date so it is easy to find if there is already a record for that day.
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
        $when = $event->getEventDate();
        $yearWeeks = DateUtil::differenceInYears($this->startTime, $when) * 52;
        // $key is the week number
        $key = intval($when->format('W')) + $yearWeeks;
        $amount = $event->getHealthTrackDataFloat();

        if (array_key_exists($key, $this->records)) {
            $this->records[$key] += $amount;
        } else {
            $this->records[$key] = $amount;
        }

        $this->total += $amount;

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

        $results = [];

        ksort($this->records);

        $firstKey = intval($this->startTime->format('W'));
        $results[$firstKey] = 0;

        $key = $firstKey;

        $lastWeekNumber = $firstKey;
        foreach($this->records as $weekNumber => $value) {
            $difference = $weekNumber - $key;
            for($i = 1; $i < $difference; $i++) {
                $key++;
                $results["$key"] = 0;
            }

            $results[$weekNumber] = $value;
            $lastWeekNumber = $weekNumber;
            $key = $weekNumber;
        }

        $years = DateUtil::differenceInYears($this->startTime, $this->endTime);
        $endWeekNumber = intval($this->endTime->format('W')) + (52 * $years);
        for($i = $lastWeekNumber + 1; $i < $endWeekNumber; $i++) {
            $results["$i"] = 0;
        }

        $month = intval($this->startTime->format('n'));
        $year = (new DateTime())->format('Y');
        $startString = $month . '/1/' . $year;
        $when = new DateTime($startString);
        $this->finalRecords[$startString] = null;

        $oneWeek = new DateInterval('P1W');
        foreach($results as $weekNumber => $value) {
            $when->add($oneWeek);
            $key = $when->format('n/j/Y');
            $this->finalRecords[$key] = $value;
        }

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
