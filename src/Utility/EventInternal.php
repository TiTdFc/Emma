<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;

class EventInternal
{
    /** @var Event */
    private $event;

    /**
     * The source recurring event, if applicable
     *
     * @var Event|null
     */
    private $sourceRecurring;

    public function __construct(Event $event, ?Event $sourceRecurring = null)
    {
        $this->event = $event;
        $this->sourceRecurring = $sourceRecurring;
    }

    public function setEvent(Event $event): self
    {
        $this->event = $event;
        return $this;
    }

    public function setSourceRecurring(Event $event): self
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

    public function getEvent(): Event
    {
        return $this->event;
    }
}
