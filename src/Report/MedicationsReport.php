<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\BaseEvent;
use App\Entity\Event;
use App\Utility\DateRange;
use App\Utility\MedicationDay;
use DateInterval;
use DateTime;
use InvalidArgumentException;

/**
 * We are given a week in particular - [5/1/2022, 5/31/2022]
 * For this week, for each day, find the number of medications they should have taken,
 * and the number they actually took.
 *
 * Each medication can either be
 *  * taken = yes
 *  * taken = no
 *  * no record of taken yes/no yet.
 *
 * If took and all yes == should have taken then display a check
 * if took and all yes < should have taken then display empty
 * if any took have taken == no, display a cross
 */
class MedicationsReport
{
    const CHECK = 'check';
    const CROSS = 'x';
    const EMPTY = '';

    private $categories;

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

    /**
     * @param DateTime $start
     * @param DateTime $end
     * @param Event[] $events
     */
    public function __construct(array $categories, DateTime $start, DateTime $end, $events)
    {
        $now = new DateTime();
        $this->start = $start;
        $this->end = $end;

        $this->categories = $categories;
        $this->data = [];

        $oneDay = new DateInterval('P1D');
        $dayGenerator = DateRange::stepThrough($start, $end, $oneDay);

        foreach($dayGenerator as $when) {
            $dayOfWeek = intval($when->format('w'));
            $this->data[$dayOfWeek] = [];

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
                    if (!array_key_exists($slot, $this->data[$dayOfWeek])) {
                        $this->data[$dayOfWeek][$slot] = new MedicationDay($when,  $now);
                    }

                    $this->data[$dayOfWeek][$slot]->addEvent($event);
                }
            }
        }
    }

    public function addEvent(BaseEvent $event)
    {
        $dayOfWeek = intval($event->getEventDate()->format('w'));

        $medicationSlot = $event->getMedicationSlot();
        if (!array_key_exists($medicationSlot, $this->data[$dayOfWeek])) {
            return;
        }

        $this->data[$dayOfWeek][$medicationSlot]->addEvent($event);
    }

    public function process() {
        $finalData = [];
        foreach($this->data as $dayOfWeek => $datum) {
            $finalData[$dayOfWeek] = [
                0 => self::EMPTY,
                1 => self::EMPTY,
                2 => self::EMPTY,
                3 => self::EMPTY
            ];
            /**
             * @var  $slot string
             * @var  $medicationDay MedicationDay
             */
            foreach($datum as $slot => $medicationDay) {
                $state = $medicationDay->getState();
                if (!array_key_exists($slot, $this->categories)) {
                    continue;
                }

                $slotValue = $this->categories[$slot];
                if ($state === MedicationDay::ALL_MEDICATIONS) {
                    $finalData[$dayOfWeek][$slotValue] = self::CHECK;
                } else if($state === MedicationDay::SOME_MEDICATIONS || $state === MedicationDay::NO_MEDICATIONS) {
                    $finalData[$dayOfWeek][$slotValue] = self::CROSS;
                } else {
                    $finalData[$dayOfWeek][$slotValue] = self::EMPTY;
                }
            }
        }

        $this->data = $finalData;
    }

    /**
     * @return array where the key is the display name and value is what to use for getting data.
     */
    public function getDaysOfWeek(): array
    {
        return [
            'Sun' => 0,
            'Mon' => 1,
            'Tues' => 2,
            'Wed' => 3,
            'Thurs' => 4,
            'Fri' => 5,
            'Sat' => 6
        ];
    }

    /**
     * @return array where the key is the display name and value is what to use for getting data.
     */
    public function getSegmentsOfDay(): array
    {
        return [
            'Time 1' => 0,
            'Time 2' => 1,
            'Time 3' => 2,
            'Time 4' => 3
        ];
    }

    public function getData(string $dayOfWeek, string $daySegment)
    {
        if (!array_key_exists($dayOfWeek, $this->data)) {
            throw new InvalidArgumentException("Data does not have '$dayOfWeek' key");
        }

        if (!array_key_exists($daySegment, $this->data[$dayOfWeek])) {
            throw new InvalidArgumentException("Data[$dayOfWeek] does not have '$daySegment' key");
        }

        return $this->data[$dayOfWeek][$daySegment];
    }


    public function getStart(): DateTime
    {
        return $this->start;
    }

    public function getEnd(): DateTime
    {
        return $this->end;
    }
}
