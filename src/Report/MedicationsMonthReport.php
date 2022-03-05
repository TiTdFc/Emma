<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\DateRange;
use App\Utility\MedicationDay;
use DateInterval;
use DateTime;

class MedicationsMonthReport
{
    /**
     * @var MedicationDay[]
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

    /**
     * @param DateTime $start
     * @param DateTime $end
     * @param Event[] $events
     */
    public function __construct(DateTime $start, DateTime $end, $events)
    {
        $now = new DateTime();
        $this->start = $start;
        $this->end = $end;

        $this->data = [];

        $oneDay = new DateInterval('P1D');

        $when = clone $start;
        for($i = 1; $i <= $this->getDaysInMonth(); $i++) {
            $dayOfMonth = $when->format('j');
            $this->data[$dayOfMonth] = [];

            foreach($events as $event) {
                $zeroStart = clone $event->getRecurringStartDate();
                $zeroStart->setTime(0, 0, 0, 0);

                $zeroEnd = null;
                if (null !== $event->getRecurringEndDate()) {
                    $zeroEnd = clone $event->getRecurringEndDate();
                    $zeroEnd->setTime(0, 0, 0, 0);
                }

                if (DateRange::containsDate($zeroStart, $zeroEnd, $when)) {
                    $slot = $event->getMedicationSlot();
                    if (!array_key_exists($slot, $this->data[$dayOfMonth])) {
                        $this->data[$dayOfMonth][$slot] = new MedicationDay($when,  $now);
                    }

                    $this->data[$dayOfMonth][$slot]->addEvent($event);
                }
            }

            $when->add($oneDay);
        }
    }

    public function getDaysInMonth(): int
    {
        return intval($this->start->format('t'));
    }

    public function addEvent(Event $event)
    {
        $dayOfMonth = intval($event->getEventDate()->format('j'));

        $medicationSlot = $event->getMedicationSlot();
        if (!array_key_exists($medicationSlot, $this->data[$dayOfMonth])) {
            return;
        }

        $this->data[$dayOfMonth][$medicationSlot]->addEvent($event);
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
        $now = new DateTime();

        $data = [];

        $when = clone $this->start;
        $startDay = intval($this->start->format('w'));
        if ($startDay !== 0) {
            $when->sub(new DateInterval("P{$startDay}D"));

            // Add 1 to account for day 0.
            $startDay = -$startDay + 1;
        }

        $daysTillEndOfMonth = $this->getDaysInMonth() - 1;
        $endDay = clone $this->start;
        $endDay->add(new DateInterval("P{$daysTillEndOfMonth}D"));
        $endDay = intval($endDay->format('w'));
        $endDay = $this->getDaysInMonth() + 6 - $endDay;

        $oneDay = new DateInterval("P1D");

        $count = 0;
        $week = 0;
        for($i = $startDay; $i <= $endDay; $i++) {
            $dayOfWeek = intval($when->format('w'));

            if (!array_key_exists($week, $data)) {
                $data[$week] = [];
            }

            if (array_key_exists($i, $this->data)) {
                $record = new MedicationDay($when, $now);
                /** @var  $medicationDay MedicationDay */
                foreach($this->data[$i] as $slot => $medicationDay) {
                    $record->addGoal($medicationDay->getGoal());
                    $record->addTaken($medicationDay->getTaken());
                    $record->setDataSet($medicationDay->hasData());
                }

                $data[$week][$dayOfWeek] = $record;
            } else {
                $data[$week][$dayOfWeek] = null;
            }

            $count++;
            if ($count === 7) {
                $week++;
                $count = 0;
            }
            $when->add($oneDay);
        }

        return $data;
    }
}
