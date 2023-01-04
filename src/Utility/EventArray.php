<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;
use App\Entity\TrainingEvent;
use DateTime;

class EventArray
{
    /** @var Event|TrainingEvent[] */
    private $events;

    public function __construct()
    {
        $this->events = [];
    }

    /**
     * Removes all events from the list that have the specified token.
     *
     * @param string $token
     * @return $this
     */
    public function removeByToken(string $token): self
    {
        $indicesToRemove = [];

        foreach($this->events as $index => $event) {
            if ($event->getToken() === $token) {
                $indicesToRemove[] = $index;
            }
        }

        foreach($indicesToRemove as $indexToRemove) {
            unset($this->events[$indexToRemove]);
        }

        return $this;
    }

    /**
     * Remove all events that have the input token and same Year/Month/Day for event date.
     *
     * @param string $token
     * @param DateTime $dateTime
     * @return $this
     */
    public function removeByTokenAndDate(string $token, DateTime $dateTime): self
    {
        $indicesToRemove = [];

        $inputYearMonthDay = $dateTime->format('Y-m-d');

        foreach($this->events as $index => $event)
        {
            if ($event->getToken() !== $token) {
                continue;
            }

            $eventYearMonthDay = $event->getEventDate()->format('Y-m-d');

            if ($inputYearMonthDay !== $eventYearMonthDay) {
                continue;
            }

            $indicesToRemove[] = $index;
        }

        foreach($indicesToRemove as $indexToRemove) {
            unset($this->events[$indexToRemove]);
        }

        return $this;
    }

    /**
     * @param Event|TrainingEvent $event
     * @return $this
     */
    public function append($event): self
    {
        $this->events[] = $event;

        return $this;
    }

    /**
     * @return Event[]
     */
    public function toArray(): array {
        return $this->events;
    }
}
