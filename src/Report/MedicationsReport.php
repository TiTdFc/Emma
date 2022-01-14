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

    public function __construct($categories, DateTime $start, DateTime $end)
    {
        $this->categories = $categories;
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
        $day = intval($event->getEventDate()->format('w'));
        if (array_key_exists($event->getToken(), $this->categories)) {
            $hourValue = $this->categories[$event->getToken()];
            $value = $event->getHealthTrackData();
        } else {
            $valueData = $event->getHealthTrackData();
            if (null === $valueData) {
                return;
            }

            $jsonData = json_decode($valueData, true);

            if (!is_array($jsonData)) {
                return;
            }

            if (!array_key_exists('slot', $jsonData)) {
                return;
            }

            $slot = $jsonData['slot'];
            if (!array_key_exists($slot, $this->categories)) {
                return;
            }

            $hourValue = $this->categories[$slot];
            if (!array_key_exists('value', $jsonData)) {
                $value = null;
            } else {
                $value = $jsonData['value'] == 'true' ? '1' : '0';
            }
        }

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
