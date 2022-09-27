<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\BaseEvent;
use App\Entity\Event;
use App\Utility\DatedValue;
use App\Utility\DayOfWeek;
use DateTime;

class WeekCategoryReport
{
    private $records;

    /**
     * @var DateTime
     */
    private $start;

    /**
     * @var DateTime
     */
    private $end;

    private $categories;

    public function __construct(DateTime $start, DateTime $end, array $categories)
    {
        $this->start = clone $start;
        $this->end = clone $end;
        $this->categories = $categories;

        foreach($categories as $categoryName => $categoryValue) {
            $this->records[$categoryValue] = [];

            foreach(DayOfWeek::values as $dayOfWeek) {
                $this->records[$categoryValue][$dayOfWeek] = new DatedValue();
            }
        }
    }

    public function getStart(): DateTime
    {
        return $this->start;
    }

    public function getEnd(): DateTime
    {
        return $this->end;
    }

    public function addEvent(BaseEvent $event)
    {
        $value = $event->getHealthTrackCategoryValue();
        if (null === $value) {
            return;
        }

        $category = $value->getTarget();

        $dayOfWeek = intval($event->getEventDate()->format('w'));

        /** @var DatedValue $current */
        $current = $this->records[$category][$dayOfWeek];
        if ($current->isBefore($event->getTimestampWithTimezone())) {
            // Database stores it as 0-based. We want 1 to be the lowest value, so we add 1.
            $datedValue = new DatedValue($event->getTimestampWithTimezone(), $value->getRating() + 1);
            $this->records[$category][$dayOfWeek] = $datedValue;
        }
    }

    public function process()
    {
        // Do nothing
    }

    public function apexSeries(): array
    {
        $series = [];

        foreach ($this->records as $category => $categoryData) {
            $series[$category]  = [];

            /**
             * @var string $dayKey
             * @var DatedValue $data
             */
            foreach($categoryData as $dayKey => $data) {
                $series[$category][] = [
                    'x' => $dayKey,
                    'y' => $data->getValue()
                ];
            }
        }

        return $series;
    }

    public function getData($category, $dayOfWeek)
    {
        return $this->records[$category][$dayOfWeek]->getValue();
    }

    public function getDaysOfWeek()
    {
        return DayOfWeek::shortNameToValue;
    }

    /**
     * @return array where the key is the display name and value is what to use for getting data.
     */
    public function getCategories()
    {
        return $this->categories;
    }
}

