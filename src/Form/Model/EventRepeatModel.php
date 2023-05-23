<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\Event;
use App\Utility\DayOfWeek;
use DateTime;

/**
 * EventRepeatModel represents the options for how often the event repeats.
 */
class EventRepeatModel
{
    /**
     * One of the RECURRING constants from App\Entity\Event.
     * @var string
     */
    private $repeatInterval;

    /**
     * Days of the week the event repeats. Only applicable if repeatInterval is 'weekly'
     * Values are from the @see DayOfWeek class
     * 0 -> Sunday
     * 6 -> Saturday
     *
     * @var int[]
     */
    private $daysOfWeek;

    /**
     * When the repeat should stop, if any.
     * Only a Date is applicable, time is ignored.
     *
     * @var DateTime|null
     */
    private $endRepeat;

    /**
     * If true, hide the repeated event from the calendar.
     * @var bool
     */
    private $hideOnCalendar;

    public static function fromEvent(Event $event): self
    {
        $model = new EventRepeatModel();

        $model->setRepeatInterval($event->getRecurringFrequency());
        $model->setDaysOfWeek($event->getRecurringDaysOfWeek());
        $model->setEndRepeat($event->getRecurringEndDate());
        $model->setHideOnCalendar($event->getRecurringHide());

        return $model;
    }

    public function __construct()
    {
        $this->repeatInterval = Event::RECURRING_NONE;
        $this->daysOfWeek = [];
        $this->endRepeat = null;
        $this->hideOnCalendar = true;
    }

    public function getRepeatInterval(): string
    {
        return $this->repeatInterval;
    }

    public function setRepeatInterval(string $repeatInterval): self
    {
        $this->repeatInterval = $repeatInterval;
        return $this;
    }

    /**
     * @return int[]
     */
    public function getDaysOfWeek(): array
    {
        return $this->daysOfWeek;
    }

    public function setDaysOfWeek(array $daysOfWeek): self
    {
        $this->daysOfWeek = $daysOfWeek;
        return $this;
    }

    public function getEndRepeat(): ?DateTime
    {
        return $this->endRepeat;
    }

    public function setEndRepeat(?DateTime $endRepeat): self
    {
        $this->endRepeat = $endRepeat;
        return $this;
    }

    public function isHideOnCalendar(): bool
    {
        return $this->hideOnCalendar;
    }

    public function setHideOnCalendar(bool $hideOnCalendar): self
    {
        $this->hideOnCalendar = $hideOnCalendar;
        return $this;
    }

    public function updateEvent(Event $event, bool $allFuture = false)
    {
        $event->setRecurringFrequency($this->repeatInterval);

        if ($allFuture) {
            $event->setRecurringStartDate($event->getEventDate());
        }

        if ($this->repeatInterval === Event::RECURRING_NONE) {
            $event->setRecurring(false);
            $event->setRecurringEndDate(null);
            $event->setRecurringHide(false);
            $event->setRecurringDaysOfWeek([]);
            return;
        }

        $event->setRecurring(true);
        $event->setRecurringDaysOfWeek($this->daysOfWeek);
        $event->setRecurringEndDate($this->endRepeat);
        $event->setRecurringHide($this->hideOnCalendar);
    }
}