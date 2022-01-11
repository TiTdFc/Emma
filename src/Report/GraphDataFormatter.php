<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\DateRange;
use App\Utility\DateUtil;
use App\Utility\DayOfWeek;
use App\Utility\EmotionRating;
use App\Utility\HealthRating;
use DateInterval;
use DateTime;

class GraphDataFormatter
{
    public static function key(DateTime $when): string
    {
        return $when->format('n/j/Y');
    }

    public static function dateRangeToValue(DateTime $start, DateTime $end, $value): array
    {
        $result = [];

        $oneDay = new DateInterval('P1D');
        foreach(DateRange::stepThrough($start, $end, $oneDay) as $when)
        {
            $result[] = [
                'x' => self::key($when),
                'y' => $value
            ];
        }

        return $result;
    }

    public static function mergeByX(array $source, array $override): array
    {
        $overrideMap = [];
        foreach($override as $value) {
            $overrideMap[$value['x']] = $value['y'];
        }

        $result = [];
        foreach($source as $value)
        {
            $x = $value['x'];
            $y = $value['y'];

            if (array_key_exists($x, $overrideMap)) {
                $y = $overrideMap[$x];
            }

            $result[] = [
                'x' => $x,
                'y' => $y
            ];
        }

        return $result;
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function aggregateEventsByDate($events): array
    {
        $results = [];

        foreach($events as $event) {
            $key = self::key($event->getEventDate());

            if (!array_key_exists($key, $results)) {
                $results[$key] = new AggregateEvent($event);
            } else {
                $results[$key]->addEvent($event);
            }
        }

        return $results;
    }

    // TODO rename
    /**
     * @param Event[] $events
     * @return array
     */
    public static function processDateToValue($events)
    {
        $result = [];

        foreach($events as $event)
        {
            $result[] = [
                'x' => self::key($event->getEventDate()),
                'y' => $event->getHealthTrackDataFloat()
            ];
        }

        return $result;
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function processAverageStartOfWeek($events)
    {
        $results = [];

        $stats = [];
        foreach($events as $event) {
            $startOfWeek = DateUtil::getStartOfWeek($event->getEventDate());
            $key = self::key($startOfWeek);

            if (!array_key_exists($key, $stats)) {
                $stats[$key] = [
                    'key' => $key,
                    'total' => 0,
                    'count' => 0
                ];
            }

            $stats[$key]['total'] += $event->getHealthTrackDataFloat();
            $stats[$key]['count']++;
        }

        foreach($stats as $key => $data) {
            $results[] = [
                'x' => $key,
                'y' => $data['total'] / $data['count']
            ];
        }

        return $results;
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function processSumStartOfWeek($events)
    {
        $results = [];

        $stats = [];
        foreach($events as $event) {
            $startOfWeek = DateUtil::getStartOfWeek($event->getEventDate());
            $key = self::key($startOfWeek);

            if (!array_key_exists($key, $stats)) {
                $stats[$key] = [
                    'key' => $key,
                    'total' => 0,
                    'count' => 0
                ];
            }

            $stats[$key]['total'] += $event->getHealthTrackDataFloat();
            $stats[$key]['count']++;
        }

        foreach($stats as $key => $data) {
            $results[] = [
                'x' => $key,
                'y' => $data['total']
            ];
        }

        return $results;
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function processSumPerDay($events)
    {
        $results = [];

        $stats = [];
        foreach($events as $event) {
            $key = self::key($event->getEventDate());

            if (!array_key_exists($key, $stats)) {
                $stats[$key] = 0;
            }

            $stats[$key] += $event->getHealthTrackDataFloat();
        }

        foreach($stats as $key => $data) {
            $results[] = [
                'x' => $key,
                'y' => $data
            ];
        }

        return $results;
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function processSumPerDayOfWeek($events, $default = null, $includeTotal = false)
    {
        $results = [];

        $stats = [];
        foreach(DayOfWeek::keys as $key) {
            $stats[$key] = 0;
        }

        $total = 0;
        foreach($events as $event) {
            $dayOfWeekValue = intval($event->getEventDate()->format('w'));
            $key = DayOfWeek::getShortName($dayOfWeekValue);

            $value = $event->getHealthTrackDataFloat();
            $total += $value;
            $stats[$key] += $value;
        }

        foreach($stats as $key => $data) {
            $results[] = [
                'x' => $key,
                'y' => $data === 0 ? $default : $data
            ];
        }

        if ($includeTotal) {
            $results[] = [
                'x' => 'Total',
                'y' => $total
            ];
        }

        return $results;
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function processBloodPressureSystolicWeek($events)
    {
        $result = [];

        foreach($events as $event)
        {
            $result[] = [
                'x' => self::key($event->getEventDate()),
                'y' => $event->getHealthTrackDataBloodPressure()->getSystolic()
            ];
        }

        return $result;
    }


    /**
     * @param Event[] $events
     * @return array
     */
    public static function processBloodPressureDiastolicWeek($events)
    {
        $result = [];

        foreach($events as $event)
        {
            $result[] = [
                'x' => self::key($event->getEventDate()),
                'y' => $event->getHealthTrackDataBloodPressure()->getDiastolic()
            ];
        }

        return $result;
    }

    public static function goal(DateTime $start, DateTime $end, $value)
    {
        return [
            ['x' => self::key($start), 'y' => $value],
            ['x' => self::key($end), 'y' => $value],
        ];
    }

    public static function fakeData(DateTime $start, DateTime $end, $value)
    {
        return [
            ['x' => self::key($start), 'y' => $value],
            ['x' => self::key($end), 'y' => $value],
        ];
    }

    public static function fakeExpandData(DateTime $start, DateTime $end, $value, $interval = 'P1D')
    {
        $before = clone $start;
        $before->sub(new DateInterval($interval));

        $after = clone $end;
        $after->add(new DateInterval($interval));

        return [
            ['x' => self::key($before), 'y' => $value],
            ['x' => self::key($after), 'y' => $value],
        ];
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function processCognitiveTestingWeek($events, $default = null)
    {
        $results = [];

        $stats = [];
        foreach(DayOfWeek::keys as $key) {
            $stats[$key] = 0;
        }

        $max = 0;
        $sum = 0;
        $count = 0;

        foreach($events as $event) {
            $dayOfWeekValue = intval($event->getEventDate()->format('w'));
            $key = DayOfWeek::getShortName($dayOfWeekValue);

            $cognitiveTest = $event->getHealthTrackDataCognitiveTest();
            $value = $cognitiveTest->getCountCorrect();

            if ($cognitiveTest->getCountShapes() > $max) {
                $max = $cognitiveTest->getCountShapes();
            }

            $stats[$key] = $value;
            $sum += $value;
            $count++;
        }

        foreach($stats as $key => $data) {
            $results[] = [
                'x' => $key,
                'y' => $data === 0 ? $default : $data
            ];
        }

        $average = null;
        if ($count !== 0) {
            $average = $sum / $count;
        }

        $results[] = [
            'x' => 'Average',
            'y' => $average
        ];

        return [
            'data' => $results,
            'max' => $max,
        ];
    }

    /**
     * @param Event[] $events
     * @return array
     */
    public static function processCognitiveTestingPerDay($events)
    {
        $results = [];

        $max = 0;

        foreach($events as $event)
        {
            $cognitiveTest = $event->getHealthTrackDataCognitiveTest();
            $value = $cognitiveTest->getCountCorrect();

            if ($cognitiveTest->getCountShapes() > $max) {
                $max = $cognitiveTest->getCountShapes();
            }

            $results[] = [
                'x' => self::key($event->getEventDate()),
                'y' => $value
            ];
        }

        return [
            'data' => $results,
            'max' => $max,
        ];
    }

    /**
     * @param Event[] $events
     * @return array where each key is a category target and each value an EventWrapper
     */
    public static function splitForHealthCategoryValue($events): array
    {
        $result = [];
        foreach(HealthRating::categories as $category) {
            $result[$category] = [];
        }

        foreach($events as $event) {
            $value = $event->getHealthTrackCategoryValue();
            if (null === $value) {
                continue;
            }
            $category = HealthRating::valueFromInt(intval($value->getTarget()));
            $rating = $value->getRating() + 1;

            if (!array_key_exists($category, $result)) {
                continue;
            }

            $result[$category][] = new EventWrapper($event->getEventDate(), $rating);
        }

        // Client Request: If there is no data for Other - don't display it at all.
        if (array_key_exists(HealthRating::CATEGORY_OTHER, $result)) {
            $otherData = $result[HealthRating::CATEGORY_OTHER];
            if (count($otherData) === 0) {
                unset($result[HealthRating::CATEGORY_OTHER]);
            }
        }

        return $result;
    }

    /**
     * @param Event[] $events
     * @return array where each key is a category target and each value an EventWrapper
     */
    public static function splitForEmotionCategoryValue($events): array
    {
        $result = [];
        foreach(EmotionRating::categories as $category) {
            $result[$category] = [];
        }

        foreach($events as $event) {
            $value = $event->getHealthTrackCategoryValue();
            if (null === $value) {
                continue;
            }
            $category = EmotionRating::valueFromInt(intval($value->getTarget()));
            $rating = $value->getRating() + 1;

            if (!array_key_exists($category, $result)) {
                continue;
            }

            $result[$category][] = new EventWrapper($event->getEventDate(), $rating);
        }

        return $result;
    }
}