<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\AggregateCategoryValue;
use App\Utility\EmotionRating;
use App\Utility\HealthRating;
use DateInterval;
use DateTime;

class EmotionWeeklyReport extends DateRangeReport
{
    private $dayData = [];

    public static function keyDate(DateTime $dateTime): string
    {
        return $dateTime->format('n/j/Y');
    }

    public function __construct(DateTime $start, DateTime $end)
    {
        parent::__construct($start, $end, 0);
        $this->graphMin = 0;
        $this->graphMax = 7;
        $this->setYAxisIncrement(1);
        $this->setRoundTo(1);

        $when = clone $start;
        $dayOfWeek = intval($when->format('w'));
        if ($dayOfWeek !== 0) {
            $when->sub(new DateInterval("P{$dayOfWeek}D"));
        }

        $oneWeek = new DateInterval('P1W');
        while($when < $end) {
            $key = self::keyDate($when);
            $this->records[$key] = 0;
            $when->add($oneWeek);
        }
    }

    public function addEvent(Event $event)
    {
        $value = $event->getHealthTrackCategoryValue();
        if (null === $value) {
            return;
        }

        $category = $value->getTarget();

        $key = self::keyDate($event->getEventDate());

        if (!array_key_exists($category, $this->dayData)) {
            $this->dayData[$category] = [];
        }

        if (!array_key_exists($key, $this->dayData[$category])) {
            $this->dayData[$category][$key] = new AggregateCategoryValue($event->getEventDate());
        }

        $this->dayData[$category][$key]->add($value);
    }

    public function process()
    {
        $this->records = [];

        foreach($this->dayData as $category => $datum) {
            if (!array_key_exists($category, $this->records)) {
                $this->records[$category] = [];
            }

            foreach($datum as $value) {
                $when = clone $value->getWhen();
                $dayOfWeek = intval($when->format('w'));
                if ($dayOfWeek !== 0) {
                    $daysTillSunday = 7 - $dayOfWeek;
                    $when->add(new DateInterval("P${daysTillSunday}D"));
                }

                $key = self::keyDate($when);

                if (!array_key_exists($key, $this->records[$category])) {
                    $this->records[$category][$key] = null;
                }

                $this->records[$category][$key] = $value->getAverage();
            }
        }
    }

    public function apexSeries($category = null): array
    {
        $series = [];

        foreach ($this->records[$category] as $key => $value) {
            $series[] = [
                'x' => $key,
                'y' => $value,
            ];
        }

        return $series;
    }

    public function displayCategory($value): string
    {
        return str_replace(' ', '_', EmotionRating::valueFromInt($value)) ;
    }
}

