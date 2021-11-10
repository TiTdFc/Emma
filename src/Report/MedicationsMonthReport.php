<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use DateInterval;
use DateTime;

class MedicationsMonthReport
{
    // Used as a placeholder, don't display this value
    const BLANK = 'blank';
    const NO_MEDICATIONS = 'none';
    const SOME_MEDICATIONS = 'some';
    const ALL_MEDICATIONS = 'all';

    const MAX_MEDICATIONS_PER_DAY = 4;

    /**
     * @var array
     */
    private $data;

    /**
     * @var DateTime
     */
    private $start;

    /**
     * @var DateTime
     */
    private $end;

    public function __construct(DateTime $start, DateTime $end)
    {
        $this->start = $start;
        $this->end = $end;

        $this->data = [];

        $oneDay = new DateInterval('P1D');

        $when = clone $start;
        for($i = 1; $i <= $this->getDaysInMonth(); $i++) {
            $this->data[$i] = [
                'day_of_week' => intval($when->format('w')),
                'day_of_month' => $i,
                'value' => self::NO_MEDICATIONS,
                'goal' => self::MAX_MEDICATIONS_PER_DAY,
                'count' => 0,
            ];

            $when->add($oneDay);
        }
    }

    public function getState(int $day): string
    {
        return $this->data[$day];
    }

    public function getDaysInMonth(): int
    {
        return intval($this->start->format('t'));
    }

    public function addEvent(Event $event)
    {
        $dayOfMonth = intval($event->getEventDate()->format('j'));

        if ($event->getAction() === Event::ACTION_DELETE) {
            $this->data[$dayOfMonth]['goal']--;
        } else {
            $this->data[$dayOfMonth]['count']++;

            $count = $this->data[$dayOfMonth]['count'];
            $goal = $this->data[$dayOfMonth]['goal'];
            if ($count >= $goal) {
                $this->data[$dayOfMonth]['value'] = self::ALL_MEDICATIONS;
            } elseif ($count > 0) {
                $this->data[$dayOfMonth]['value'] = self::SOME_MEDICATIONS;
            }
        }
    }

    /**
     * This returns a display friendly data structure so we can iterate over it
     * and display easily.
     *
     * The main points are:
     * * two dimensional - each row is a week, each row has 7 days.
     * * week starts on sunday
     * * each day has properties
     *   * value (the day number, like 5)
     *   * status (blank, none, some, all) - don't display blank
     *
     * @return array
     */
    public function getFormattedData(): array
    {
        $data = [];

        $startDay = intval($this->start->format('w'));
        if ($startDay !== 0) {
            // Add 1 to account for day 0.
            $startDay = -$startDay + 1;
        }

        $daysTillEndOfMonth = $this->getDaysInMonth() - 1;
        $endDay = clone $this->start;
        $endDay->add(new DateInterval("P{$daysTillEndOfMonth}D"));
        $endDay = intval($endDay->format('w'));
        if ($endDay !== 6) {
            $endDay = $this->getDaysInMonth() + 6 - $endDay;
        }

        $count = 0;
        $dayOfWeek = 0;
        $week = 0;
        for($i = $startDay; $i <= $endDay; $i++) {
            if (!array_key_exists($week, $data)) {
                $data[$week] = [];
            }

            if (array_key_exists($i, $this->data)) {
                $data[$week][$dayOfWeek] = $this->data[$i];
            } else {
                $data[$week][$dayOfWeek] = [
                    'day_of_week' => $dayOfWeek,
                    'day_of_month' => $i,
                    'goal' => self::MAX_MEDICATIONS_PER_DAY,
                    'value' => self::BLANK,
                    'count' => 0
                ];
            }

            $dayOfWeek = ($dayOfWeek + 1) % 7;
            $count++;
            if ($count === 7) {
                $week++;
                $count = 0;
            }
        }

        return $data;
    }
}
