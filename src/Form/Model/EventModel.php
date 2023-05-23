<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\Event;
use App\Utility\DateUtil;
use DateTime;
use Symfony\Component\Validator\Constraints as Assert;

class EventModel
{
    /** @var DateTime */
    private $date;

    /** @var DateTime|null*/
    private $startTime;

    /** @var DateTime|null */
    private $endTime;

    /**
     * @Assert\NotBlank()
     * @var string
     */
    private $title;

    /**
     * @Assert\NotBlank()
     * @var string
     */
    private $description;

    /** @var bool */
    private $highPriority;

    /**
     * @var string[]
     * Possible values are: {'none', 'start, '10', '15', '30', '60'}
     */
    private $reminders;

    /** @var string */
    private $healthTrackType;

    /** @var EventRepeatModel */
    private $repeat;

    /** @var bool */
    private $recurring;

    /**
     * @var boolean|null
     *
     * This is only applicable to recurring events.
     * When you modify a recurring event, you need to decide what to do with the other events.
     * If you modify all future events, all of the previous ones are left intact, but the uncompleted
     * ones are deleted. If you modify only this event ($modifyAllFutureEvents = false) then only this one is changed.
     *
     * If this value is null, the event should not be recurring.
     */
    private $modifyAllFutureEvents;

    public static function fromEvent(Event $event): self
    {
        $model = new EventModel($event->getEventDate());
        $model->setStartTime($event->getStartTime());
        $model->setEndTime($event->getEndTime());
        $model->setTitle($event->getTaskTitle());
        $model->setDescription($event->getTaskDescription());
        $model->setHighPriority($event->getPriority());
        $model->recurring = $event->isRecurring();

        if ($event->hasReminderAtEvent()) {
            $model->reminders[] = 'start';
        }

        if ($event->getReminderPriorSixth()) {
            $model->reminders[] = '10';
        }

        if ($event->getReminderPriorQuarter()) {
            $model->reminders[] = '15';
        }

        if ($event->getReminderPriorHalf()) {
            $model->reminders[] = '30';
        }

        if ($event->getReminderPriorWhole()) {
            $model->reminders[] = '60';
        }

        if (count($model->reminders) === 0) {
            $model->reminders[] = 'none';
        }

        $model->setHealthTrackType($event->getHealthTrackType());
        
        $model->repeat = EventRepeatModel::fromEvent($event);

        return $model;
    }

    public function __construct(?DateTime $when = null)
    {
        if (null === $when) {
            $when = new DateTime();
        }

        $this->date = DateUtil::removeSecondsFromDate($when);
        $this->title = '';
        $this->description = '';
        $this->highPriority = false;
        $this->startTime = null;
        $this->endTime = null;
        $this->reminders = ['start'];
        $this->healthTrackType = Event::TRACK_TYPE_NONE;
        $this->repeat = new EventRepeatModel();
        $this->modifyAllFutureEvents = null;
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function setDate(DateTime $date): self
    {
        $this->date = $date;
        return $this;
    }

    public function getStartTime(): ?DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(?DateTime $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function getEndTime(): ?DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(?DateTime $endTime): self
    {
        $this->endTime = $endTime;
        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function isHighPriority(): bool
    {
        return $this->highPriority;
    }

    public function setHighPriority(?bool $highPriority): self
    {
        if (null === $highPriority) {
            $highPriority = false;
        }

        $this->highPriority = $highPriority;
        return $this;
    }

    public function getReminders(): array
    {
        return $this->reminders;
    }

    public function setReminders($reminders): self
    {
        $this->reminders = $reminders;
        return $this;
    }

    public function getHealthTrackType(): string
    {
        return $this->healthTrackType;
    }

    public function setHealthTrackType(string $healthTrackType): self
    {
        $this->healthTrackType = $healthTrackType;
        return $this;
    }

    public function getRepeat(): EventRepeatModel
    {
        return $this->repeat;
    }

    public function setRepeat(EventRepeatModel $repeat): self
    {
        $this->repeat = $repeat;
        return $this;
    }

    public function getNoSpecifiedTime(): bool
    {
        return null === $this->startTime && null === $this->endTime;
    }

    public function getModifyAllFutureEvents(): ?bool
    {
        return $this->modifyAllFutureEvents;
    }

    public function setModifyAllFutureEvents(?bool $deleteAllFutureEvents): self
    {
        $this->modifyAllFutureEvents = $deleteAllFutureEvents;
        return $this;
    }

    public function updateEvent(Event $event)
    {
        $event->setEventDate($this->date);
        $event->setStartTime($this->startTime);
        $event->setEndTime($this->endTime);
        $event->setNoSpecifiedTime($this->getNoSpecifiedTime());

        $event->setTaskTitle($this->title);
        $event->setTaskDescription($this->description);
        $event->setPriority($this->highPriority);

        if (null === $this->startTime) {
            $event->setEventType(Event::TYPE_TODO);
        } else {
            $event->setEventType(Event::TYPE_SCHEDULED);
        }

        // Set all the reminders to false at first, in case the event already exists and we are modifying it
        $event->setReminderAtEvent(false);
        $event->setReminderPriorSixth(false);
        $event->setReminderPriorQuarter(false);
        $event->setReminderPriorHalf(false);
        $event->setReminderPriorWhole(false);

        foreach($this->reminders as $reminder) {
            switch ($reminder) {
                case 'none':
                    break; // Do nothing
                case 'start':
                    $event->setReminderAtEvent(true);
                    break;
                case '10':
                    $event->setReminderPriorSixth(true);
                    break;
                case '15':
                    $event->setReminderPriorQuarter(true);
                    break;
                case '30':
                    $event->setReminderPriorHalf(true);
                    break;
                case '60':
                    $event->setReminderPriorWhole(true);
                    break;
            }
        }

        if ($this->healthTrackType === 'none') {
            $event->setHealthTrackType(Event::TRACK_TYPE_NONE);
            $event->setIsHealthTrack(false);
        } else {
            $event->setHealthTrackType($this->healthTrackType);
            $event->setIsHealthTrack(true);
        }

        $allFuture = $this->modifyAllFutureEvents === null ? false : $this->modifyAllFutureEvents;
        $this->repeat->updateEvent($event, $allFuture);
    }

    public function isRecurring(): ?bool
    {
        return $this->recurring;
    }
}
