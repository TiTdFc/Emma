<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use DateTime;
use InvalidArgumentException;

class MedicationsReport
{
    const CHECK = 'check';
    const CROSS = 'x';
    const EMPTY = '';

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
        foreach ($this->getDaysOfWeek() as $dayOfWeek) {
            $this->data[$dayOfWeek] = [];

            foreach ($this->getSegmentsOfDay() as $segment) {
                $this->data[$dayOfWeek][$segment] = self::EMPTY;
            }
        }
    }

    private function createFakeData() {
        $result = [];
        foreach($this->getDaysOfWeek() as $key => $dayOfWeek) {
            $result[$dayOfWeek] = [];

            foreach($this->getSegmentsOfDay() as $day => $segment) {
                $rand = random_int(0, 2);

                $result[$dayOfWeek][$segment] = [self::CHECK, self::CROSS, self::EMPTY][$rand];
            }
        }

        return $result;
    }

    public function addEvent(Event $event)
    {
        if ($event->getAction() !== 'tracked') {
            return;
        }

        $day = intval($event->getEventDate()->format('w'));
        $hour = $event->getStartTime()->format('G');

        $hourValue = 0;

        if ($hour === '8') {
            $hourValue = 0;
        } elseif($hour === '12') {
            $hourValue = 1;
        } elseif($hour === '17') {
            $hourValue = 2;
        } elseif($hour === '20') {
            $hourValue = 3;
        }

        $value = $event->getHealthTrackData();
        if (null === $value) {
            $value = self::EMPTY;
        } elseif ($value === '0') {
            $value = self::CROSS;
        } elseif ($value === '1') {
            $value = self::CHECK;
        }

        $this->addData($day, $hourValue, $value);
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
            '8:00 AM' => 0,
            '12:00 PM' => 1,
            '5:00 PM' => 2,
            '8:00 PM' => 3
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

    private function addData(int $dayOfWeek, int $daySegment, string $value)
    {
        if (!array_key_exists($dayOfWeek, $this->data)) {
            $this->data[$dayOfWeek] = [];
        }

        if (!array_key_exists($daySegment, $this->data[$dayOfWeek])) {
            $this->data[$dayOfWeek][$daySegment] = $value;
            return;
        }

        $this->data[$dayOfWeek][$daySegment] = $value;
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
