<?php

namespace App\Entity;

use App\Util\DateUtil;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use LogicException;

/**
 * Event
 *
 * @ORM\Table(name="events")
 * @ORM\Entity
 */
class Event
{
    const TRACK_TYPE_PHYSICAL = 'phex';
    const TRACK_TYPE_MENTAL = 'meex';
    const TRACK_TYPE_WELLBEING = 'wellx';

    const ACTION_CREATE = 'create';
    const ACTION_EDIT = 'edit';
    const ACTION_DELETE = 'delete';
    const ACTION_COMPLETE = 'complete';

    const TYPE_SCHEDULED = 'scheduled';
    const TYPE_TODO = 'todo';

    public static function isValidTrackType(string $trackType): bool
    {
        return in_array($trackType, [
            self::TRACK_TYPE_PHYSICAL,
            self::TRACK_TYPE_MENTAL,
            self::TRACK_TYPE_WELLBEING
          ]
        );
    }

	/**
	* @var int
	*
	* @ORM\Column(name="eventId", type="integer", nullable=false)
	* @ORM\Id
	* @ORM\GeneratedValue(strategy="IDENTITY")
	*/
	private $eventId;

    public function getEventId(): int
	{
		return $this->eventId;
	}

    public function getId(): ?int
    {
        return $this->eventId;
    }

    /**
     * @var string|null
     *
     * @ORM\Column(name="healthTrackData", type="string", length=255, nullable=true)
     */
    private $healthTrackData;

	/**
	 * @var int
	 *
	 * @ORM\Column(name="participantId", type="integer", nullable=false)
	 */
	private $participantId;
	
	public function getParticipantId(): int
	{
		return $this->participantId;
	}
	
	public function setParticipantId(int $val): self
	{
		$this->participantId = $val;
		
		return $this;
	}

    /**
     * @var string|null
     *
     * @ORM\Column(name="healthTrackType", type="string", length=255, nullable=true)
     */
    private $healthTrackType;

    public function getHealthTrackType(): ?string
    {
        return $this->healthTrackType;
    }

    /**
     * Returns a display-friendly version of the health track type.
     *
     * @return string|null
     */
    public function getHealthTrackTypeDisplay(): ?string
    {
        switch($this->healthTrackType) {
            case 'wellx':
                return 'Well-being Exercise';
            case 'meex':
                return 'Cognitive Exercise';
            case 'phex':
                return 'Physical Exercise';
        }

        return null;
    }

    public function setHealthTrackType(string $healthTrackType): self
    {
        $this->healthTrackType = $healthTrackType;

        return $this;
    }

    public function getHealthTrackDataFloat(): float
    {
        return floatval($this->healthTrackData);
    }

    public function getHealthTrackDataInt(): int
    {
        return (int)$this->healthTrackData;
    }
        
    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="events")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

	/**
	 * @var string
	 *
	 * @ORM\Column(name="eventToken", type="text", length=255, nullable=false)
	 */
	private $eventToken;
	
	public function getEventToken(): string
	{
		return $this->eventToken;
	}
	
	public function setEventToken(string $val): self
	{
		$this->eventToken = $val;
		
		return $this;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="action", type="text", length=255, nullable=false)
	 */
	private $action;
	
	public function getAction(): string
	{
		return $this->action;
	}
	
	public function setAction(string $val): self
	{
		$this->action = $val;
		
		return $this;
	}
	
	/**
	 * @var Datetime
	 *
	 * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
	 */
	private $timestampLocal;
	
	public function getTimestampLocal(): ?DateTime
	{
		return $this->timestampLocal;
	}
	
	public function settimestampLocal(DateTime $val): void
	{
		$this->timestampLocal = $val;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="timestamp_utcoffset", type="text", length=5, nullable=false)
	 */
	private $timestamp_utcoffset;
	
	public function get_timestamp_utcoffset(): string
	{
		return $this->timestamp_utcoffset;
	}
	
	public function set_timestamp_utcoffset(string $val): self
	{
		$this->timestamp_utcoffset = $val;
		
		return $this;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="eventType", type="text", length=255, nullable=false)
	 */
	private $eventType;
	
	public function getEventType(): string
	{
		return $this->eventType;
	}
	
	public function setEventType(string $val): self
	{
		$this->eventType = $val;
		
		return $this;
	}
	
	/**
	 * @var Datetime
	 *
	 * @ORM\Column(name="eventDate", type="date", nullable=false)
	 */
	private $eventDate;
	
	public function getEventDate(): DateTime
	{
		return $this->eventDate;
	}
	
	public function setEventDate(DateTime $val): void
	{
		$this->eventDate = $val;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="noSpecifiedTime", type="integer", nullable=false)
	 */
	private $noSpecifiedTime;
	
	public function getNoSpecifiedTime(): int
	{
		return $this->noSpecifiedTime;
	}
	
	public function setNoSpecifiedTime(int $val): self
	{
		$this->noSpecifiedTime = $val;
		
		return $this;
	}
	
	/**
	 * @var datetime
	 *
	 * @ORM\Column(name="startTime", type="time", nullable=true)
	 */
	private $startTime;
	
	public function getStartTime(): ?DateTime
	{
		return $this->startTime;
	}

    public function getStartMinutesFromMidnight(): int {
        if (!$this->hasStartTime()) {
            throw new LogicException('No start time');
        }

        return DateUtil::minutesFromMidnight($this->startTime);
    }

    public function hasStartTime(): bool
    {
        return null !== $this->startTime;
    }

	public function setStartTime(?DateTime $val): void
	{
		$this->startTime = $val;
	}

	/**
	 * @var datetime
	 *
	 * @ORM\Column(name="endTime", type="time", nullable=true)
	 */
	private $endTime;
	
	public function getEndTime(): ?DateTime
	{
		return $this->endTime;
	}

    public function hasEndTime(): bool
    {
        return null !== $this->endTime;
    }

    public function getEndMinutesFromMidnight(): int {
        if (!$this->hasEndTime()) {
            throw new LogicException('No end time');
        }

        return DateUtil::minutesFromMidnight($this->endTime);
    }

	public function setEndTime(?DateTime $val): void
	{
		$this->endTime = $val;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="taskTitle", type="text", length=65535, nullable=false)
	 */
	private $taskTitle;
	
	public function getTaskTitle(): string
	{
		return $this->taskTitle;
	}
	
	public function setTaskTitle(string $val): self
	{
		$this->taskTitle = $val;
		
		return $this;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="taskDescription", type="text", length=65535, nullable=false)
	 */
	private $taskDescription;
	
	public function getTaskDescription(): string
	{
		return $this->taskDescription;
	}
	
	public function setTaskDescription(string $val): self
	{
		$this->taskDescription = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="priority", type="integer", nullable=false)
	 */
	private $priority;

    // TODO is this an int, or a bool?
	public function getPriority(): int
	{
		return $this->priority;
	}
	
	public function setPriority(int $val): self
	{
		$this->priority = $val;
		
		return $this;
	}

    /**
     * @var int
     *
     * @ORM\Column(name="reminderPrior", type="integer", nullable=false)
     */
    private $reminderPrior;

    /**
     * @return int
     */
    public function getReminderPrior(): int
    {
        return $this->reminderPrior;
    }

    public function setReminderPrior(int $reminderPrior): self
    {
        $this->reminderPrior = $reminderPrior;
        return $this;
    }

	/**
	 * @var int
	 *
	 * @ORM\Column(name="reminderPriorSixth", type="integer", nullable=false)
	 */
	private $reminderPriorSixth;
	
	public function getReminderPriorSixth(): int
	{
		return $this->reminderPriorSixth;
	}
	
	public function setReminderPriorSixth(int $val): self
	{
		$this->reminderPriorSixth = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="reminderPriorQuarter", type="integer", nullable=false)
	 */
	private $reminderPriorQuarter;
	
	public function getReminderPriorQuarter(): int
	{
		return $this->reminderPriorQuarter;
	}
	
	public function setReminderPriorQuarter(int $val): self
	{
		$this->reminderPriorQuarter = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="reminderPriorHalf", type="integer", nullable=false)
	 */
	private $reminderPriorHalf;
	
	public function getReminderPriorHalf(): int
	{
		return $this->reminderPriorHalf;
	}
	
	public function setReminderPriorHalf(int $val): self
	{
		$this->reminderPriorHalf = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="reminderPriorWhole", type="integer", nullable=false)
	 */
	private $reminderPriorWhole;
	
	public function getReminderPriorWhole(): int
	{
		return $this->reminderPriorWhole;
	}
	
	public function setReminderPriorWhole(int $val): self
	{
		$this->reminderPriorWhole = $val;
		
		return $this;
	}
	
	/**
	 * @var bool
	 *
	 * @ORM\Column(name="reminderAtEvent", type="boolean", nullable=false)
	 */
	private $reminderAtEvent;
	
	public function hasReminderAtEvent(): bool
	{
		return $this->reminderAtEvent;
	}
	
	public function setReminderAtEvent(bool $val): self
	{
		$this->reminderAtEvent = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="completed", type="boolean", nullable=false)
	 */
	private $completed;
	
	public function isCompleted(): bool
	{
		return $this->completed;
	}
	
	public function setCompleted(bool $val): self
	{
		$this->completed = $val;
		return $this;
	}

    public function complete(float $healthTrackData): self
    {
        $this->completed = true;
        $this->action = self::ACTION_COMPLETE;
        $this->healthTrackData = "$healthTrackData";

        return $this;
    }
	
	/**
	 * @var bool
	 *
	 * @ORM\Column(name="recurring", type="boolean", nullable=false)
	 */
	private $recurring;
	
	public function isRecurring(): bool
	{
		return $this->recurring;
	}
	
	public function setRecurring(bool $val): self
	{
		$this->recurring = $val;
		return $this;
	}
	
	/**
	 * @var datetime
	 *
	 * @ORM\Column(name="recurringStartDate", type="date", nullable=true)
	 */
	private $recurringStartDate;
	
	public function getRecurringStartDate(): ?DateTime
	{
		return $this->recurringStartDate;
	}
	
	public function setRecurringStartDate(?DateTime $val): void
	{
		$this->recurringStartDate = $val;
	}
	
	/**
	 * @var datetime
	 *
	 * @ORM\Column(name="recurringEndDate", type="date", nullable=true)
	 */
	private $recurringEndDate;
	
	public function getRecurringEndDate(): ?DateTime
	{
		return $this->recurringEndDate;
	}
	
	public function setRecurringEndDate(?DateTime $val): void
	{
		$this->recurringEndDate = $val;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="recurringFrequency", type="text", length=255, nullable=false)
	 */
	private $recurringFrequency;
	
	public function getRecurringFrequency(): string
	{
		return $this->recurringFrequency;
	}
	
	public function setRecurringFrequency(string $val): self
	{
		$this->recurringFrequency = $val;
		
		return $this;
	}
	
	
	///
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringSunday", type="integer", nullable=false)
	 */
	private $recurringSunday;
	
	public function getRecurringSunday(): int
	{
		return $this->recurringSunday;
	}
	
	public function setRecurringSunday(int $val): self
	{
		$this->recurringSunday = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringMonday", type="integer", nullable=false)
	 */
	private $recurringMonday;
	
	public function getRecurringMonday(): int
	{
		return $this->recurringMonday;
	}
	
	public function setRecurringMonday(int $val): self
	{
		$this->recurringMonday = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringTuesday", type="integer", nullable=false)
	 */
	private $recurringTuesday;
	
	public function getRecurringTuesday(): int
	{
		return $this->recurringTuesday;
	}
	
	public function setRecurringTuesday(int $val): self
	{
		$this->recurringTuesday = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringWednesday", type="integer", nullable=false)
	 */
	private $recurringWednesday;
	
	public function getRecurringWednesday(): int
	{
		return $this->recurringWednesday;
	}
	
	public function setRecurringWednesday(int $val): self
	{
		$this->recurringWednesday = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringThursday", type="integer", nullable=false)
	 */
	private $recurringThursday;
	
	public function getRecurringThursday(): int
	{
		return $this->recurringThursday;
	}
	
	public function setRecurringThursday(int $val): self
	{
		$this->recurringThursday = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringFriday", type="integer", nullable=false)
	 */
	private $recurringFriday;
	
	public function getRecurringFriday(): int
	{
		return $this->recurringFriday;
	}
	
	public function setRecurringFriday(int $val): self
	{
		$this->recurringFriday = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringSaturday", type="integer", nullable=false)
	 */
	private $recurringSaturday;
	
	public function getRecurringSaturday(): int
	{
		return $this->recurringSaturday;
	}
	
	public function setRecurringSaturday(int $val): self
	{
		$this->recurringSaturday = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="recurringHide", type="integer", nullable=false)
	 */
	private $recurringHide;
	
	public function getRecurringHide(): int
	{
		return $this->recurringHide;
	}
	
	public function setRecurringHide(int $val): self
	{
		$this->recurringHide = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="isHealthTrack", type="integer", nullable=false)
	 */
	private $isHealthTrack;

    // TODO is this an int or a bool?
	public function getIsHealthTrack(): int
	{
		return $this->isHealthTrack;
	}
	
	public function setIsHealthTrack(int $val): self
	{
		$this->isHealthTrack = $val;
		
		return $this;
	}

    public function __construct(User $user)
    {
        $now = new DateTime();

        $this->setUser($user);
        $this->setEventToken('');
        $this->setAction('create');
        $this->setEventType('');
        $this->setTimestampLocal($now);
        $this->set_timestamp_utcoffset('UTCo');
        $this->setEventDate($now);
        $this->setNoSpecifiedTime(0);
        $this->setStartTime(NULL);
        $this->setEndTime(NULL);
        $this->setTaskTitle('');
        $this->setTaskDescription('');
        $this->setPriority(0);
        $this->setReminderPrior(0);
        $this->setReminderPriorSixth(0);
        $this->setReminderPriorQuarter(0);
        $this->setReminderPriorHalf(0);
        $this->setReminderPriorWhole(0);
        $this->setReminderAtEvent(0);
        $this->setCompleted(0);
        $this->setRecurring(0);
        $this->setRecurringStartDate(NULL);
        $this->setRecurringEndDate(NULL);
        $this->setRecurringFrequency('');
        $this->setRecurringSunday(0);
        $this->setRecurringMonday(0);
        $this->setRecurringTuesday(0);
        $this->setRecurringWednesday(0);
        $this->setRecurringThursday(0);
        $this->setRecurringFriday(0);
        $this->setRecurringSaturday(0);
        $this->setRecurringHide(0);
        $this->setIsHealthTrack(0);
    }
}
