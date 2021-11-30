<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\DateRange;
use App\Utility\DateUtil;
use DateInterval;
use DateTime;

class GraphDataFormatter
{
    public static function key(DateTime $when): string
    {
        return $when->format('n/j/Y');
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
}