<?php

namespace App\Entity;

use App\Traits\LocalTimestampableTrait;
use App\Utility\DateRange;
use App\Utility\DateUtil;
use App\Utility\OpenDateRange;
use App\Utility\Uuid;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Event
 *
 * @ORM\Table(name="training_events")
 * @ORM\Entity
 */
class TrainingEvent
{
    use LocalTimestampableTrait;

    /**
	* @var int
	*
	* @ORM\Column(name="eventId", type="integer", nullable=false)
	* @ORM\Id
	* @ORM\GeneratedValue(strategy="IDENTITY")
	*/
	private $eventId;

    /**
     * @var int
     *
     * @ORM\Column(name="participantId", type="integer", nullable=false)
     */
    private $participantId;

    /**
     * @var int
     *
     * @ORM\Column(name="isHealthTrack", type="integer", nullable=false)
     */
    private $isHealthTrack;

	/**
	 * @var string
	 *
	 * @ORM\Column(name="eventToken", type="text", length=255, nullable=false)
	 */
	private $eventToken;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringHide", type="integer", nullable=false)
     */
    private $recurringHide;
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="action", type="text", length=255, nullable=false)
	 */
	private $action;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringSunday", type="integer", nullable=false)
     */
    private $recurringSunday;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringMonday", type="integer", nullable=false)
     */
    private $recurringMonday;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringTuesday", type="integer", nullable=false)
     */
    private $recurringTuesday;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringWednesday", type="integer", nullable=false)
     */
    private $recurringWednesday;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringThursday", type="integer", nullable=false)
     */
    private $recurringThursday;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringFriday", type="integer", nullable=false)
     */
    private $recurringFriday;

    /**
     * @var int
     *
     * @ORM\Column(name="recurringSaturday", type="integer", nullable=false)
     */
    private $recurringSaturday;
	
	/**
	 * @var datetime
	 *
	 * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
	 */
	private $timestamp_local;

    /**
     * @var int
     *
     * @ORM\Column(name="completed", type="integer", nullable=false)
     */
    private $completed;

    /**
     * @var int
     *
     * @ORM\Column(name="recurring", type="integer", nullable=false)
     */
    private $recurring;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="recurringStartDate", type="date", nullable=true)
     */
    private $recurringStartDate;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="recurringEndDate", type="date", nullable=true)
     */
    private $recurringEndDate;

    /**
     * @var string
     *
     * @ORM\Column(name="recurringFrequency", type="text", length=255, nullable=false)
     */
    private $recurringFrequency;

    /**
     * @var string
     *
     * @ORM\Column(name="timestamp_utcoffset", type="text", length=5, nullable=false)
     */
    private $timestamp_utcoffset;

    /**
     * @var string
     *
     * @ORM\Column(name="eventType", type="text", length=255, nullable=false)
     */
    private $eventType;

    /**
     * @var datetime
     *
     * @ORM\Column(name="eventDate", type="date", nullable=false)
     */
    private $eventDate;

    /**
     * @var int
     *
     * @ORM\Column(name="noSpecifiedTime", type="integer", nullable=false)
     */
    private $noSpecifiedTime;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="startTime", type="time", nullable=true)
     */
    private $startTime;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="endTime", type="time", nullable=true)
     */
    private $endTime;

    /**
     * @var string
     *
     * @ORM\Column(name="taskTitle", type="text", length=65535, nullable=false)
     */
    private $taskTitle;

    /**
     * @var string
     *
     * @ORM\Column(name="taskDescription", type="text", length=65535, nullable=false)
     */
    private $taskDescription;

    /**
     * @var int
     *
     * @ORM\Column(name="priority", type="integer", nullable=false)
     */
    private $priority;

    /**
     * @var int
     *
     * @ORM\Column(name="reminderPriorSixth", type="integer", nullable=false)
     */
    private $reminderPriorSixth;

    /**
     * @var int
     *
     * @ORM\Column(name="reminderPriorQuarter", type="integer", nullable=false)
     */
    private $reminderPriorQuarter;

    /**
     * @var int
     *
     * @ORM\Column(name="reminderPriorHalf", type="integer", nullable=false)
     */
    private $reminderPriorHalf;

    /**
     * @var int
     *
     * @ORM\Column(name="reminderPriorWhole", type="integer", nullable=false)
     */
    private $reminderPriorWhole;

    /**
     * @var int
     *
     * @ORM\Column(name="reminderAtEvent", type="integer", nullable=false)
     */
    private $reminderAtEvent;

    /**
     * @var string|null
     *
     * Possible values are
     *  * floating point values, like 23.45
     *  * JSON objects, like blood pressure: {"s": "120", "d": "88"} (s = systolic, d = diastolic)
     *
     * @ORM\Column(name="healthTrackData", type="string", length=255, nullable=true)
     */
    private $healthTrackData;

    /**
     * @var string|null
     *
     * @ORM\Column(name="healthTrackType", type="string", length=255, nullable=true)
     */
    private $healthTrackType;

    public function __construct()
    {
        $now = new DateTime();
        $this->setEventToken(Uuid::guidv4());
        $this->recurringHide = 0;
        $this->action = Event::ACTION_CREATE;
        $this->recurring = 0;
        $this->recurringSunday = 0;
        $this->recurringMonday = 0;
        $this->recurringTuesday = 0;
        $this->recurringWednesday = 0;
        $this->recurringThursday = 0;
        $this->recurringFriday = 0;
        $this->recurringSaturday = 0;
        $this->timestamp_local = $now;
        $this->completed = 0;
        $this->recurringFrequency = 'daily';
        $this->recurringStartDate = null;
        $this->recurringEndDate = null;
        $this->set_timestamp_utcoffset(DateUtil::formatAppTimezone($now));
        $this->setEventType(Event::TYPE_SCHEDULED);
        $this->eventDate = $now;
        $this->noSpecifiedTime = 1;
        $this->priority = 0;
        $this->reminderPriorHalf = 0;
        $this->reminderPriorQuarter = 0;
        $this->reminderPriorSixth = 0;
        $this->reminderPriorWhole = 0;
        $this->reminderAtEvent = 1;
        $this->startTime = null;
        $this->endTime = null;
        $this->taskTitle = '';
        $this->taskDescription = '';
        $this->isHealthTrack = 0;
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }

    public function get_timestamp_local(): DateTime
	{
		return $this->timestamp_local;
	}
	
	public function set_timestamp_local(DateTime $val): void
	{
		$this->timestamp_local = $val;
	}

	
	public function get_timestamp_utcoffset(): string
	{
		return $this->timestamp_utcoffset;
	}
	
	public function set_timestamp_utcoffset(string $val): self
	{
		$this->timestamp_utcoffset = $val;
		
		return $this;
	}
	
	public function getEventType(): string
	{
		return $this->eventType;
	}
	
	public function setEventType(string $val): self
	{
		$this->eventType = $val;
		
		return $this;
	}
	
	public function getEventDate(): DateTime
	{
		return $this->eventDate;
	}
	
	public function setEventDate(DateTime $val): void
	{
		$this->eventDate = $val;
	}
	
	public function getNoSpecifiedTime(): int
	{
		return $this->noSpecifiedTime;
	}
	
	public function setNoSpecifiedTime(int $val): self
	{
		$this->noSpecifiedTime = $val;
		
		return $this;
	}

	public function getStartTime(): ?DateTime
	{
		return $this->startTime;
	}
	
	public function setStartTime(?DateTime $val): void
	{
		$this->startTime = $val;
	}
	
	public function getEndTime(): ?DateTime
	{
		return $this->endTime;
	}
	
	public function setEndTime(?DateTime $val): void
	{
		$this->endTime = $val;
	}
	
	public function getTaskTitle(): string
	{
		return $this->taskTitle;
	}
	
	public function setTaskTitle(string $val): self
	{
		$this->taskTitle = $val;
		
		return $this;
	}
	
	public function getTaskDescription(): string
	{
		return $this->taskDescription;
	}
	
	public function setTaskDescription(string $val): self
	{
		$this->taskDescription = $val;
		
		return $this;
	}
	
	public function getPriority(): int
	{
		return $this->priority;
	}
	
	public function setPriority(int $val): self
	{
		$this->priority = $val;
		
		return $this;
	}
	
	public function getReminderPriorSixth(): int
	{
		return $this->reminderPriorSixth;
	}
	
	public function setReminderPriorSixth(int $val): self
	{
		$this->reminderPriorSixth = $val;
		
		return $this;
	}
	
	public function getReminderPriorQuarter(): int
	{
		return $this->reminderPriorQuarter;
	}
	
	public function setReminderPriorQuarter(int $val): self
	{
		$this->reminderPriorQuarter = $val;
		
		return $this;
	}
	
	public function getReminderPriorHalf(): int
	{
		return $this->reminderPriorHalf;
	}
	
	public function setReminderPriorHalf(int $val): self
	{
		$this->reminderPriorHalf = $val;
		
		return $this;
	}
	
	public function getReminderPriorWhole(): int
	{
		return $this->reminderPriorWhole;
	}
	
	public function setReminderPriorWhole(int $val): self
	{
		$this->reminderPriorWhole = $val;
		
		return $this;
	}
	
	public function getReminderAtEvent(): int
	{
		return $this->reminderAtEvent;
	}
	
	public function setReminderAtEvent(int $val): self
	{
		$this->reminderAtEvent = $val;
		
		return $this;
	}
	
	public function getCompleted(): int
	{
		return $this->completed;
	}
	
	public function setCompleted(int $val): self
	{
		$this->completed = $val;
		
		return $this;
	}
	
	public function getRecurring(): int
	{
		return $this->recurring;
	}
	
	public function setRecurring(int $val): self
	{
		$this->recurring = $val;
		
		return $this;
	}

	public function getRecurringStartDate(): ?DateTime
	{
		return $this->recurringStartDate;
	}
	
	public function setRecurringStartDate(?DateTime $val): void
	{
		$this->recurringStartDate = $val;
	}
	
	public function getRecurringEndDate(): ?DateTime
	{
		return $this->recurringEndDate;
	}
	
	public function setRecurringEndDate(?DateTime $val): void
	{
		$this->recurringEndDate = $val;
	}

    public function getAction(): string
    {
        return $this->action;
    }

    public function setAction(string $val): self
    {
        $this->action = $val;

        return $this;
    }
	
	public function getRecurringFrequency(): string
	{
		return $this->recurringFrequency;
	}
	
	public function setRecurringFrequency(string $val): self
	{
		$this->recurringFrequency = $val;
		
		return $this;
	}

	public function getRecurringSunday(): int
	{
		return $this->recurringSunday;
	}
	
	public function setRecurringSunday(int $val): self
	{
		$this->recurringSunday = $val;
		
		return $this;
	}
	
	public function getRecurringMonday(): int
	{
		return $this->recurringMonday;
	}
	
	public function setRecurringMonday(int $val): self
	{
		$this->recurringMonday = $val;
		
		return $this;
	}
	
	public function getRecurringTuesday(): int
	{
		return $this->recurringTuesday;
	}
	
	public function setRecurringTuesday(int $val): self
	{
		$this->recurringTuesday = $val;
		
		return $this;
	}
	
	public function getRecurringWednesday(): int
	{
		return $this->recurringWednesday;
	}
	
	public function setRecurringWednesday(int $val): self
	{
		$this->recurringWednesday = $val;
		
		return $this;
	}
	
	public function getRecurringThursday(): int
	{
		return $this->recurringThursday;
	}
	
	public function setRecurringThursday(int $val): self
	{
		$this->recurringThursday = $val;
		
		return $this;
	}
	
	public function getRecurringFriday(): int
	{
		return $this->recurringFriday;
	}
	
	public function setRecurringFriday(int $val): self
	{
		$this->recurringFriday = $val;
		
		return $this;
	}

    public function getEventToken(): string
    {
        return $this->eventToken;
    }

    public function setEventToken(string $val): self
    {
        $this->eventToken = $val;

        return $this;
    }
	
	public function getRecurringSaturday(): int
	{
		return $this->recurringSaturday;
	}
	
	public function setRecurringSaturday(int $val): self
	{
		$this->recurringSaturday = $val;
		
		return $this;
	}
	
	public function getRecurringHide(): int
	{
		return $this->recurringHide;
	}
	
	public function setRecurringHide(int $val): self
	{
		$this->recurringHide = $val;
		
		return $this;
	}

    public function getParticipantId(): int
    {
        return $this->participantId;
    }

    public function setParticipantId(int $val): self
    {
        $this->participantId = $val;

        return $this;
    }

    public function getIsHealthTrack(): int
    {
        return $this->isHealthTrack;
    }

    public function setIsHealthTrack(int $val): self
    {
        $this->isHealthTrack = $val;

        return $this;
    }

    public function hasHealthTrackData(): bool
    {
        return null !== $this->healthTrackData &&
            '' !== $this->healthTrackData
        ;
    }

    public function getMedicationsData() {
        $existingData = json_decode($this->healthTrackData, true);
        if (null === $existingData) {
            return null;
        }

        return [
            'slot' => $existingData['slot'],
            'value' => $existingData['value']
        ];
    }

    public function setMedicationData(string $slot, bool $on) {
        $this->healthTrackData = json_encode([
            'slot' => $slot,
            'value' => $on
        ]);
    }

    public function setMedication() {
        $this->healthTrackType = Event::TRACK_TYPE_MEDICATION;
    }

    public function getHealthTrackType(): ?string {
        return $this->healthTrackType;
    }

    public function isCompleteAction(): bool
    {
        return $this->action === Event::ACTION_COMPLETE;
    }

    public function isCompleted(): bool
    {
        return $this->completed;
    }

    /**
     * Creates a copy of this event.
     * The timestampLocal is updated to now (when the method is called)
     *
     * @return TrainingEvent
     */
    public function copy(): TrainingEvent
    {
        $when = new DateTime();

        $copy = clone $this;
        $copy->eventId = null;
        $copy->set_timestamp_local(new DateTime());
        $copy->set_timestamp_utcoffset(DateUtil::formatAppTimezone($when));

        return $copy;
    }

    public function complete($healthTrackData = null, ?DateTime $when = null): TrainingEvent
    {
        $copy = $this->copy();
        $copy->setRecurring(false);
        $copy->action = Event::ACTION_COMPLETE;

        if ($copy->isHealthTrack) {
            $copy->completed = true;
        } else {
            $copy->completed = !$this->completed;
            return $copy;
        }

        if (null === $when) {
            $when = new DateTime();
        }
        $copy->setEventDate($when);

        if ($copy->isHealthTrack) {
            $copy->completed = true;
        } else {
            $copy->completed = !$this->completed;
            return $copy;
        }

        $copy->healthTrackData = $healthTrackData;

        return $copy;
    }

    public function getTimestampLocal()
    {
        return $this->get_timestamp_local();
    }

    public function getTimestampUtcOffset()
    {
        return $this->get_timestamp_utcoffset();
    }

    public function isRecurring(): bool
    {
        return $this->recurring;
    }

    public function getToken(): string
    {
        return $this->eventToken;
    }

    /**
     * Returns true if this event covers the given date, which means:
     * If event is non-recurring or completion, then event.eventDate = date (ignoring time)
     * If event is recurring, then date must be between event.eventDate and event.stopRepeatDate (if non-nil), and
     * if event.repeatFrequency == weekly, then date's weekday must match one of the true recurring-weekdays
     * if event.repeatFrequency == monthly, then date's day must match eventDate's day
     * if event.repeatFrequency == yearly, then date's month and day must match eventDate's month and day
     *
     * @param DateTime $date
     * @return bool
     */
    public function coversDate(DateTime $date): bool
    {
        $eventDate = $this->getEventDate();
        if ($this->action !== Event::ACTION_COMPLETE && $this->isRecurring()) {
            if (null !== $this->recurringStartDate) {
                $eventDate = $this->recurringStartDate;
            }
        }

        $eventDateString = $eventDate->format('Y-m-d');
        $dateString = $date->format('Y-m-d');

        if (!$this->isRecurring() || $this->isCompleteAction()) {
            return $eventDateString === $dateString;
        } else {
            // First check if it's within the time range.

            // This shouldn't happen, but we have some bad data left
            if (null === $this->recurringStartDate) {
                return false;
            }
            $zeroStart = clone $this->recurringStartDate;
            $zeroStart->setTime(0, 0, 0, 0);

            // startRecurringDate <= date < endRecurringDate
            if (null !== $this->recurringEndDate) {
                $zeroEnd = clone $this->recurringEndDate;
                $zeroEnd->setTime(0, 0, 0, 0);
                $range = new DateRange($zeroStart, $zeroEnd);
            } else {
                $range = new OpenDateRange($zeroStart, null);
            }

            if (!$range->contains($date, false)) {
                return false;
            }

            if ($this->recurringFrequency === Event::RECURRING_WEEKLY) {
                $dayOfWeek = intval($date->format('w'));

                return $this->getRecurringDayOfWeek($dayOfWeek);
            }

            if ($this->recurringFrequency === Event::RECURRING_MONTHLY) {
                return $date->format('j') === $eventDate->format('j');
            }

            if ($this->recurringFrequency === Event::RECURRING_YEARLY) {
                return $date->format('m-j') === $eventDate->format('m-j');
            }
        }

        return true;
    }

    public function isDeleteAction(): bool
    {
        return $this->action === Event::ACTION_DELETE;
    }

    public function isScheduled(): bool
    {
        return $this->eventType === Event::EVENT_TYPE_SCHEDULED;
    }

    /**
     * Gets the seconds of the hours and minutes since the startTime - ignores the seconds field.
     */
    public function secondsSinceStart(): int
    {
        if (null === $this->startTime) {
            return 0;
        }

        $hours = intval($this->startTime->format('H'));
        $minutes = intval($this->startTime->format('i'));

        return $hours * 3600 + $minutes * 60;
    }

    public function setHealthTrackType($value) {
        $this->healthTrackType = $value;
    }
}
