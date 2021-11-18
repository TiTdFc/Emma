<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use DateTime;
use InvalidArgumentException;

class EmotionWeekReport
{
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

            foreach ($this->getCategories() as $segment) {
                $this->data[$dayOfWeek][$segment] = '';
            }
        }
    }

    public function addEvent(Event $event)
    {
        $value = $event->getHealthTrackCategoryValue();
        if (null === $value) {
            return;
        }

        $category = $value->getTarget();

        $day = intval($event->getEventDate()->format('w'));

        // Database stores it as 0-based. We want 1 to be the lowest value, so we add 1.
        $finalValue = $value->getRating() + 1;

        // TODO make sure newer events trump older ones - right now we depend on ordering of events
        $this->addData($day, $category, $finalValue);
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
    public function getCategories(): array
    {
        // TODO move these into their own class, and upate user too. Same for Health
        return [
            'Motivation' => 0,
            'Optimism' => 1,
            'Distress' => 2,
            'Loneliness' => 3,
            'Other' => 4
        ];
    }

    public function getData(string $dayOfWeek, string $category)
    {
        if (!array_key_exists($dayOfWeek, $this->data)) {
            throw new InvalidArgumentException("Data does not have '$dayOfWeek' key");
        }

        if (!array_key_exists($category, $this->data[$dayOfWeek])) {
            throw new InvalidArgumentException("Data[$dayOfWeek] does not have '$category' key");
        }

        return $this->data[$dayOfWeek][$category];
    }

    private function addData(int $dayOfWeek, $category, $value)
    {
        if (!array_key_exists($dayOfWeek, $this->data)) {
            $this->data[$dayOfWeek] = [];
        }

        if (!array_key_exists($category, $this->data[$dayOfWeek])) {
            $this->data[$dayOfWeek][$category] = $value;
            return;
        }

        $this->data[$dayOfWeek][$category] = $value;
    }

    public function getStart(): DateTime
    {
        return $this->start;
    }

    public function getEnd(): DateTime
    {
        return $this->end;
    }

    public function process() {
        // Do nothing
    }
}
