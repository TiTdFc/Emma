<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\AggregateCategoryValue;
use App\Utility\DateUtil;
use DateTime;

abstract class WeeklyCategoryReport extends DateRangeReport
{
    public static function keyDate(DateTime $dateTime): string
    {
        return $dateTime->format('n/j/Y');
    }

    public function __construct(DateTime $start, DateTime $end)
    {
        parent::__construct($start, $end, 0);
        $this->graphMin = 0;
        $this->graphMax = 5;
        $this->setYAxisIncrement(1);
        $this->setRoundTo(1);

        $startOfPeriod = DateUtil::getStartOfWeek($start);
        $start = self::keyDate($startOfPeriod);

        $endOfPeriod = DateUtil::getStartOfWeek($end);
        $end = self::keyDate($endOfPeriod);

        foreach($this->getCategories() as $categoryName => $categoryValue) {
            $this->records[$categoryValue] = [
                $start => new AggregateCategoryValue($startOfPeriod),
                $end => new AggregateCategoryValue($endOfPeriod)
            ];
        }
    }

    public function addEvent(Event $event)
    {
        $value = $event->getHealthTrackCategoryValue();
        if (null === $value) {
            return;
        }

        $category = intval($value->getTarget());

        $startOfWeek = DateUtil::getStartOfWeek($event->getEventDate());
        $key = self::keyDate($startOfWeek);

        if (!array_key_exists($key, $this->records[$category])) {
            $this->records[$category][$key] = new AggregateCategoryValue($startOfWeek);
        }

        $this->records[$category][$key]->add($value);
    }

    public function process()
    {
        // Do nothing
    }

    public function apexSeries(): array
    {
        $series = [];

        foreach($this->records as $categoryName => $data) {
            uasort($this->records[$categoryName], function(AggregateCategoryValue $a, AggregateCategoryValue $b) {
                // Sort by date so the resulting data is sorted in ascending date order
                return DateUtil::compareDateTimeTimeZone($a->getWhen(), $b->getWhen());
            });
        }

        foreach ($this->records as $category => $categoryData) {
            $series[$category]  = [];

            /**
             * @var string $dayKey
             * @var AggregateCategoryValue $data
             */
            foreach($categoryData as $dayKey => $data) {
                $series[$category][] = [
                    'x' => $dayKey,
                    'y' => $data->hasData() ? $data->getAverage() : null
                ];
            }
        }

        return $series;
    }

    public abstract function displayCategory($value, $char = '_'): string;
    public abstract function getCategories();
}

