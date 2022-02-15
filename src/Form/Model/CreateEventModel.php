<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\Event;
use App\Entity\User;
use App\Traits\ApiIdentifyParticipantTrait;
use App\Traits\ApiTimestampModelTrait;
use App\Utility\DateUtil;
use DateTime;

class CreateEventModel
{
    use ApiIdentifyParticipantTrait;
    use ApiTimestampModelTrait;

    /** @var int|null */
    private $eventId;

    /** @var string */
    private $eventToken;

    /** @var string */
    private $action;

    /** @var string */
    private $eventType;

    /** @var string */
    private $eventDate;

    /** @var int */
    private $noSpecifiedTime;

    /** @var string|null */
    private $startTime;

    /** @var string|null */
    private $endTime;

    /** @var string */
    private $taskTitle;

    /** @var string */
    private $taskDescription;

    /** @var int */
    private $priority;

    /** @var int */
    private $reminderPrior;

    /** @var int */
    private $reminderPriorSixth;

    /** @var int */
    private $reminderPriorQuarter;

    /** @var int */
    private $reminderPriorHalf;

    /** @var int */
    private $reminderPriorWhole;

    /** @var int */
    private $reminderAtEvent;

    /** @var int */
    private $completed;

    /** @var int */
    private $recurring;

    /** @var string */
    private $recurringStartDate;

    /** @var string|null */
    private $recurringEndDate;

    /** @var string */
    private $recurringFrequency;

    /** @var int */
    private $recurringSunday;

    /** @var int */
    private $recurringMonday;

    /** @var int */
    private $recurringTuesday;

    /** @var int */
    private $recurringWednesday;

    /** @var int */
    private $recurringThursday;

    /** @var int */
    private $recurringFriday;

    /** @var int */
    private $recurringSaturday;

    /** @var int */
    private $recurringHide;

    /** @var int */
    private $isHealthTrack;

    /** @var string|null */
    private $healthTrackGoal;

    /** @var string|null */
    private $healthTrackData;

    /** @var string|null */
    private $healthTrackType;

    public function __construct()
    {
        $this->initializeApiParticipantTrait();
        $this->initializeApiTimestampModelTrait();

        $this->eventId = 0;
        $this->eventToken = '';
        $this->action = '';
        $this->eventType = '';
        $this->eventDate = '';
        $this->noSpecifiedTime = 0;
        $this->startTime = null;
        $this->endTime = null;
        $this->taskTitle = '';
        $this->taskDescription = '';
        $this->priority = 0;
        $this->reminderPrior = 0;
        $this->reminderPriorSixth = 0;
        $this->reminderPriorQuarter = 0;
        $this->reminderPriorHalf = 0;
        $this->reminderPriorWhole = 0;
        $this->reminderAtEvent = 0;
        $this->completed = 0;
        $this->recurring = 0;
        $this->recurringStartDate = null;
        $this->recurringEndDate = null;
        $this->recurringFrequency = Event::RECURRING_NONE;
        $this->recurringSunday = 0;
        $this->recurringMonday = 0;
        $this->recurringTuesday = 0;
        $this->recurringWednesday = 0;
        $this->recurringThursday = 0;
        $this->recurringFriday = 0;
        $this->recurringSaturday = 0;
        $this->recurringHide = 0;
        $this->isHealthTrack = 0;
        $this->healthTrackGoal = null;
        $this->healthTrackData = null;
        $this->healthTrackType = '';
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }

    public function setEventId(?int $eventId): self
    {
        $this->eventId = $eventId;
        return $this;
    }

    public function getEventToken(): string
    {
        return $this->eventToken;
    }

    public function setEventToken(string $eventToken): self
    {
        $this->eventToken = $eventToken;
        return $this;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function setAction(string $action): self
    {
        $this->action = $action;
        return $this;
    }

    public function getEventType(): string
    {
        return $this->eventType;
    }

    public function setEventType(string $eventType): self
    {
        $this->eventType = $eventType;
        return $this;
    }

    public function getEventDate(): string
    {
        return $this->eventDate;
    }

    public function setEventDate(string $eventDate): self
    {
        $this->eventDate = $eventDate;
        return $this;
    }

    public function getNoSpecifiedTime(): int
    {
        return $this->noSpecifiedTime;
    }

    public function setNoSpecifiedTime(int $noSpecifiedTime): self
    {
        $this->noSpecifiedTime = $noSpecifiedTime;
        return $this;
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function setStartTime(?string $startTime)
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function getEndTime(): string
    {
        return $this->endTime;
    }

    public function setEndTime(?string $endTime)
    {
        $this->endTime = $endTime;
        return $this;
    }

    public function getTaskTitle(): string
    {
        return $this->taskTitle;
    }

    public function setTaskTitle(string $taskTitle): self
    {
        $this->taskTitle = $taskTitle;
        return $this;
    }

    public function getTaskDescription(): string
    {
        return $this->taskDescription;
    }

    public function setTaskDescription(?string $taskDescription): self
    {
        if (null === $taskDescription) {
            $taskDescription = '';
        }
        
        $this->taskDescription = $taskDescription;
        return $this;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function setPriority(int $priority): self
    {
        $this->priority = $priority;
        return $this;
    }

    public function getReminderPrior(): int
    {
        return $this->reminderPrior;
    }

    public function setReminderPrior(int $reminderPrior): self
    {
        $this->reminderPrior = $reminderPrior;
        return $this;
    }

    public function getReminderPriorSixth(): int
    {
        return $this->reminderPriorSixth;
    }

    public function setReminderPriorSixth(int $reminderPriorSixth): self
    {
        $this->reminderPriorSixth = $reminderPriorSixth;
        return $this;
    }

    public function getReminderPriorQuarter(): int
    {
        return $this->reminderPriorQuarter;
    }

    public function setReminderPriorQuarter(int $reminderPriorQuarter): self
    {
        $this->reminderPriorQuarter = $reminderPriorQuarter;
        return $this;
    }

    public function getReminderPriorHalf(): int
    {
        return $this->reminderPriorHalf;
    }

    public function setReminderPriorHalf(int $reminderPriorHalf): self
    {
        $this->reminderPriorHalf = $reminderPriorHalf;
        return $this;
    }

    public function getReminderPriorWhole(): int
    {
        return $this->reminderPriorWhole;
    }

    public function setReminderPriorWhole(int $reminderPriorWhole): self
    {
        $this->reminderPriorWhole = $reminderPriorWhole;
        return $this;
    }

    public function getReminderAtEvent(): int
    {
        return $this->reminderAtEvent;
    }

    public function setReminderAtEvent(int $reminderAtEvent): self
    {
        $this->reminderAtEvent = $reminderAtEvent;
        return $this;
    }

    public function getCompleted(): int
    {
        return $this->completed;
    }

    public function setCompleted(int $completed): self
    {
        $this->completed = $completed;
        return $this;
    }

    public function getRecurring(): int
    {
        return $this->recurring;
    }

    public function setRecurring(int $recurring): self
    {
        $this->recurring = $recurring;
        return $this;
    }

    public function getRecurringStartDate(): ?string
    {
        return $this->recurringStartDate;
    }

    public function setRecurringStartDate(?string $recurringStartDate): self
    {
        $this->recurringStartDate = $recurringStartDate;
        return $this;
    }

    public function getRecurringEndDate(): ?string
    {
        return $this->recurringEndDate;
    }

    public function setRecurringEndDate(?string $recurringEndDate): self
    {
        $this->recurringEndDate = $recurringEndDate;
        return $this;
    }

    public function getRecurringFrequency(): string
    {
        return $this->recurringFrequency;
    }

    public function setRecurringFrequency(string $recurringFrequency): self
    {
        $this->recurringFrequency = $recurringFrequency;
        return $this;
    }

    public function getRecurringSunday(): int
    {
        return $this->recurringSunday;
    }

    public function setRecurringSunday(int $recurringSunday): self
    {
        $this->recurringSunday = $recurringSunday;
        return $this;
    }

    public function getRecurringMonday(): int
    {
        return $this->recurringMonday;
    }

    public function setRecurringMonday(int $recurringMonday): self
    {
        $this->recurringMonday = $recurringMonday;
        return $this;
    }

    public function getRecurringTuesday(): int
    {
        return $this->recurringTuesday;
    }

    public function setRecurringTuesday(int $recurringTuesday): self
    {
        $this->recurringTuesday = $recurringTuesday;
        return $this;
    }

    public function getRecurringWednesday(): int
    {
        return $this->recurringWednesday;
    }

    public function setRecurringWednesday(int $recurringWednesday): self
    {
        $this->recurringWednesday = $recurringWednesday;
        return $this;
    }

    public function getRecurringThursday(): int
    {
        return $this->recurringThursday;
    }

    public function setRecurringThursday(int $recurringThursday): self
    {
        $this->recurringThursday = $recurringThursday;
        return $this;
    }

    public function getRecurringFriday(): int
    {
        return $this->recurringFriday;
    }

    public function setRecurringFriday(int $recurringFriday): self
    {
        $this->recurringFriday = $recurringFriday;
        return $this;
    }

    public function getRecurringSaturday(): int
    {
        return $this->recurringSaturday;
    }

    public function setRecurringSaturday(int $recurringSaturday): self
    {
        $this->recurringSaturday = $recurringSaturday;
        return $this;
    }

    public function getRecurringHide(): int
    {
        return $this->recurringHide;
    }

    public function setRecurringHide(int $recurringHide): self
    {
        $this->recurringHide = $recurringHide;
        return $this;
    }

    public function getIsHealthTrack(): int
    {
        return $this->isHealthTrack;
    }

    public function setIsHealthTrack(int $isHealthTrack): self
    {
        $this->isHealthTrack = $isHealthTrack;
        return $this;
    }

    public function getHealthTrackGoal(): ?string
    {
        return $this->healthTrackGoal;
    }

    public function setHealthTrackGoal(?string $healthTrackGoal): self
    {
        $this->healthTrackGoal = $healthTrackGoal;
        return $this;
    }

    public function getHealthTrackData(): ?string
    {
        return $this->healthTrackData;
    }

    public function setHealthTrackData(?string $healthTrackData): self
    {
        $this->healthTrackData = $healthTrackData;
        return $this;
    }

    public function getHealthTrackType(): string
    {
        if (null === $this->healthTrackType) {
            return '';
        }

        return $this->healthTrackType;
    }

    public function setHealthTrackType(?string $healthTrackType): self
    {
        $this->healthTrackType = $healthTrackType;
        return $this;
    }

    public function toEntity(User $user): Event
    {
        $event = new Event($user);
        $event->setEventToken($this->getEventToken());
        $event->setAction($this->action);
        $event->setTimestampLocal($this->getTimestampLocalAsDate());
        $event->setTimestampUtcOffset($this->getTimestampUtcOffset());
        $event->setEventType($this->eventType);
        $event->setEventDate(new DateTime($this->eventDate));
        $event->setNoSpecifiedTime($this->noSpecifiedTime === 1);
        $event->setStartTime(DateUtil::fromString($this->startTime));
        $event->setEndTime(DateUtil::fromString($this->endTime));
        $event->setTaskTitle($this->taskTitle);
        $event->setTaskDescription($this->taskDescription);
        $event->setPriority($this->priority === 1);
        $event->setReminderPrior($this->reminderPrior);
        $event->setReminderPriorSixth($this->reminderPriorSixth === 1);
        $event->setReminderPriorQuarter($this->reminderPriorQuarter === 1);
        $event->setReminderPriorHalf($this->reminderPriorHalf === 1);
        $event->setReminderPriorWhole($this->reminderPriorWhole === 1);
        $event->setReminderAtEvent($this->reminderAtEvent === 1);
        $event->setCompleted($this->completed === 1);
        $event->setRecurring($this->recurring === 1);
        $event->setRecurringStartDate(DateUtil::fromString($this->recurringStartDate));
        $event->setRecurringEndDate(DateUtil::fromString($this->recurringEndDate));
        $event->setRecurringFrequency($this->recurringFrequency);
        $event->setRecurringSunday($this->recurringSunday === 1);
        $event->setRecurringMonday($this->recurringMonday === 1);
        $event->setRecurringTuesday($this->recurringTuesday === 1);
        $event->setRecurringWednesday($this->recurringWednesday === 1);
        $event->setRecurringThursday($this->recurringThursday === 1);
        $event->setRecurringFriday($this->recurringFriday === 1);
        $event->setRecurringSaturday($this->recurringSaturday === 1);
        $event->setRecurringHide($this->recurringHide === 1);
        $event->setIsHealthTrack($this->isHealthTrack === 1);
        $event->setHealthTrackGoal($this->healthTrackGoal);
        $event->setHealthTrackData($this->healthTrackData);
        $event->setHealthTrackType($this->getHealthTrackType());

        return $event;
    }
}
