<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\TimeUtil;
use App\Utility\GoalProgressBar;
use DateInterval;
use DateTime;

class DayReport {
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

    public function __construct(DateTime $start, DateTime $end, float $goal) {
        $this->startTime = $start;
        $this->endTime = $end;
        $this->goal = $goal;
        $this->records = [];
        $this->total = 0;
    }

    public function getGoal(): float {
        return $this->goal;
    }

    public function addEvent(Event $event) {
        $when = $event->getEventDate();
        $key = $when->format('Y-m-d');
        $amount = $event->getHealthTrackDataFloat();

        if (array_key_exists($key, $this->records)) {
            /** @var DayStatistic $record */
            $record = $this->records[$key];
            $record->add($amount);
        } else {
            $this->records[$key] = new DayStatistic($when, $amount);
        }

        $this->total += $amount;

        return $this;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function goalMet(): bool
    {
        // If a goal is 0.0, we consider that to be no goal set.
        if ($this->goal === 0.0) {
            return false;
        }

        return $this->total >= $this->goal;
    }

    /**
     * Fills in the array so that we have consecutive days
     * e.g. if we have [8/20/2021, 8/23/2021]
     * this will return [8/20/2021, 8/21/2021, 8/22/2021, 8/23/2021]
     * where each DayStatistic will have a value of 0.
     *
     * We start with the first item, and see if the next item is more than 1 day apart.
     * If it is, we create a fake day that is 1 day after the first item and add that.
     * We then repeat the process using the new fake item as the first item.
     *
     * @param array $items
     * @return DayStatistic[]
     */
    private function fillInMissingDays(array $items): array {
        $result = [array_shift($items)];

        $previousWhen = $result[0]->getWhen();
        $previousSeconds = $previousWhen->getTimestamp();
        while(count($items) > 0) {
            /** @var DateTime $when */
            $when = $items[0]->getWhen();
            $currentSeconds = $when->getTimestamp();
            $difference = $currentSeconds - $previousSeconds;

            // If more than one day apart, create a fake item
            if ($difference >= (2 * TimeUtil::SECONDS_IN_DAY)) {
                $nextDay = clone $previousWhen;
                $nextDay->add(new DateInterval('P1D'));
                $newItem = new DayStatistic($nextDay, 0);

                // Add the new fake item to the list of items to consider
                array_unshift($items, $newItem);
            } else { // Entries are consecutive, add the new item
                $newItem = array_shift($items);
                $result[] = $newItem;
                $previousWhen = $newItem->getWhen();
                $previousSeconds = $previousWhen->getTimestamp();
            }
        }

        return $result;
    }

    /**
     * Adds fake entries in day increments to make sure $items starts at $start and ends at $end.
     *
     * @param DateTime $start
     * @param DateTime $end
     * @param DayStatistic[] $items
     */
    private function padDays(DateTime $start, DateTime $end, array $items) {
        $differenceStart = $items[0]->getWhen()->getTimestamp() - $start->getTimestamp();
        if ($differenceStart >= TimeUtil::SECONDS_IN_DAY) {
            $newItem = new DayStatistic($start, 0);
            array_unshift($items, $newItem);
        }

        $lastItem = $items[count($items) - 1];
        $differenceEnd = $end->getTimestamp() - $lastItem->getWhen()->getTimestamp();
        if ($differenceEnd >= TimeUtil::SECONDS_IN_DAY) {
            $newItem = new DayStatistic($end, 0);
            $items[] = $newItem;
        }

        $items = $this->fillInMissingDays($items);

        return $items;
    }

    /**
     * @return DayStatistic[]
     */
    public function getRecords(): array
    {
        /** @var DayStatistic[] $items */
        $items = array_values($this->records);

        if(count($items) === 0) {
            return $items;
        }

        usort($items, function (DayStatistic $a, DayStatistic $b) {
            return $a->getWhen()->getTimestamp() - $b->getWhen()->getTimestamp();
        });

        $items = $this->fillInMissingDays($items);
        $items = $this->padDays($this->startTime, $this->endTime, $items);

        return $items;
    }

    public function apexCategories(): array {
        $categories = [];

        foreach($this->getRecords() as $record) {
            $categories[] = $record->getDisplayName();
        }

        $categories[] = 'Total';

        return $categories;
    }

    public function apexSeries(): array {
        $series = [];

        foreach($this->getRecords() as $record) {
            $series[] = [
                'x' => $record->getDisplayName(),
                'y' => $record->getAmount(),
            ];
        }

        $series[] = [
            'x' => 'Total',
            'y' => 0, // Fake total
        ];

        return $series;
    }

    public function getProgress(): GoalProgressBar
    {
        return new GoalProgressBar($this->total, $this->goal);
    }
}
