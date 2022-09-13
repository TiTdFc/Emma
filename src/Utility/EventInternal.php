<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;
use App\Entity\TrainingEvent;

class EventInternal
{
    /** @var Event|TrainingEvent */
    private $event;

    /**
     * The source recurring event, if applicable
     *
     * @var Event|null
     */
    private $sourceRecurring;

    /**
     * @param Event|TrainingEvent $event
     * @param Event|TrainingEvent|null $sourceRecurring
     */
    public function __construct($event, $sourceRecurring = null)
    {
        $this->event = $event;
        $this->sourceRecurring = $sourceRecurring;
    }

    /**
     * @param Event|TrainingEvent $event
     * @return $this
     */
    public function setEvent($event): self
    {
        $this->event = $event;
        return $this;
    }

    /**
     * @param Event|TrainingEvent $event
     * @return $this
     */
    public function setSourceRecurring($event): self
    {
        $this->sourceRecurring = $event;
        return $this;
    }

    public function basedOnRecurringEvent(): bool
    {
        if ($this->event->isRecurring()) {
            return true;
        }

        if (null === $this->sourceRecurring) {
            return false;
        }

        return $this->sourceRecurring->isRecurring();
    }

    public function completed(): bool
    {
        return $this->event->isCompleted();
    }

    /**
     * @return Event|TrainingEvent
     */
    public function getEvent()
    {
        return $this->event;
    }
}
