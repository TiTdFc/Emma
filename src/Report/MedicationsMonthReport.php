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
        $daysInMonth = $this->getDaysInMonth();
        for($i = 1; $i <= $daysInMonth; $i++) {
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
        // There are two parts to this
        // One is where we display each cell of the calendar
        // This has to have a blank for even spacing
        // The other is the actual value, which can't be blank and must use data.
        $now = new DateTime();

        $data = [];

        $when = clone $this->start;
        $startOfData = intval($this->start->format('w'));
        if ($startOfData !== 0) {
            $when->sub(new DateInterval("P{$startOfData}D"));
        }

        $daysInMonth = $this->getDaysInMonth();
        $daysTillEndOfMonth = $daysInMonth - 1;
        $endDay = clone $this->start;
        $endDay->add(new DateInterval("P{$daysTillEndOfMonth}D"));
        $endDay = intval($endDay->format('w'));
        $endDay = $startOfData + $this->getDaysInMonth() + 6 - $endDay;

        $oneDay = new DateInterval("P1D");

        $endOfData = $startOfData + $daysInMonth - 1;

        $count = 0;
        $week = 0;
        for($i = 0; $i <= $endDay; $i++) {
            $dayOfWeek = intval($when->format('w'));
            if (!array_key_exists($week, $data)) {
                $data[$week] = [];
            }

            if ($i >= $startOfData && $i <= $endOfData) {
                $dayOfMonth = $i - $startOfData + 1;
                $data[$week][$dayOfWeek] = new MedicationDay($when, $now);

                if (array_key_exists($dayOfMonth, $this->data)) {
                    $record = $data[$week][$dayOfWeek];
                    /** @var  $medicationDay MedicationDay */
                    foreach($this->data[$dayOfMonth] as $slot => $medicationDay) {
                        $record->addGoal($medicationDay->getGoal());
                        $record->addTaken($medicationDay->getTaken());
                        $record->setDataSet($medicationDay->hasData());
                    }
                }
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
