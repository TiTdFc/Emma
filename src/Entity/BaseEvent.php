<?php

namespace App\Entity;

use App\Traits\LocalTimestampableTrait;
use App\Utility\BloodPressure;
use App\Utility\CategoryValue;
use App\Utility\CognitiveTestResult;
use App\Utility\DateRange;
use App\Utility\DateUtil;
use App\Utility\EmotionRating;
use App\Utility\HealthRating;
use App\Utility\OpenDateRange;
use App\Utility\Uuid;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use LogicException;

/**
 * Base class for Events. Contains all of the logic.
 * This is created so we can separate regular events and training events, which are practically identical.
 * Each class just extends this one and gets all of the functionality.
 *
 * @ORM\MappedSuperclass()
 */
abstract class BaseEvent
{
    use LocalTimestampableTrait;

    const TRACK_TYPE_NONE = '';
    const TRACK_TYPE_PHYSICAL = 'phex';
    const TRACK_TYPE_MENTAL = 'meex';
    const TRACK_TYPE_WELLBEING = 'wellx';
    const TRACK_TYPE_WEIGHT = 'weight';
    const TRACK_TYPE_BLOOD_PRESSURE = 'bp';
    const TRACK_TYPE_MEDICATION = 'meds';
    const TRACK_TYPE_COGNITIVE = 'cogt';
    const TRACK_TYPE_HEALTH = 'hrt';
    const TRACK_TYPE_EMOTION = 'ert';

    const ACTION_CREATE = 'create';
    const ACTION_EDIT = 'edit';
    const ACTION_DELETE = 'delete';
    const ACTION_COMPLETE = 'complete';
    const ACTION_TRACKED = 'tracked';

    const TYPE_SCHEDULED = 'scheduled';
    const TYPE_TODO = 'todo';

    const RECURRING_NONE = 'none';
    const RECURRING_DAILY = 'daily';
    const RECURRING_DAY = 'day';
    const RECURRING_WEEKLY = 'weekly';
    const RECURRING_MONTHLY = 'monthly';
    const RECURRING_YEARLY = 'yearly';

    const EVENT_TYPE_BLANK = '';
    const EVENT_TYPE_SCHEDULED = 'scheduled';
    const EVENT_TYPE_TODO = 'todo';

    public static function isValidTrackType(string $trackType): bool
    {
        return in_array($trackType, [
                self::TRACK_TYPE_PHYSICAL,
                self::TRACK_TYPE_MENTAL,
                self::TRACK_TYPE_WELLBEING,
                self::TRACK_TYPE_WEIGHT,
                self::TRACK_TYPE_BLOOD_PRESSURE,
                self::TRACK_TYPE_MEDICATION,
                self::TRACK_TYPE_COGNITIVE,
                self::TRACK_TYPE_HEALTH,
                self::TRACK_TYPE_EMOTION
            ]
        );
    }

    /**
     * @var int|null
     *
     * @ORM\Column(name="eventId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $eventId;

    /**
     * @var string|null
     *
     * Possible values are
     *  * floating point values, like 23.45
     *  * JSON objects, like blood pressure: {"s": "120", "d": "88"} (s = systolic, d = diastolic)
     *
     * @ORM\Column(name="healthTrackData", type="string", length=255, nullable=true)
     */
    protected $healthTrackData;

    /**
     * @var string|null
     *
     * @ORM\Column(name="healthTrackGoal", type="string", length=255, nullable=true)
     */
    protected $healthTrackGoal;

    /**
     * @var string|null
     *
     * @ORM\Column(name="healthTrackType", type="string", length=255, nullable=true)
     */
    protected $healthTrackType;

    /**
     * @var string
     *
     * @ORM\Column(name="eventToken", type="string", length=255, nullable=false)
     */
    protected $eventToken;

    /**
     * @var string
     *
     * @ORM\Column(name="action", type="text", length=255, nullable=false)
     */
    protected $action;

    /**
     * @var string
     *
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    protected $timestampUtcOffset;

    /**
     * @var string
     *
     * @ORM\Column(name="eventType", type="text", length=255, nullable=false)
     */
    protected $eventType;

    /**
     * @var Datetime
     *
     * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
     */
    protected $timestampLocal;

    /**
     * @var Datetime
     *
     * @ORM\Column(name="eventDate", type="date", nullable=false)
     */
    protected $eventDate;

    /**
     * @var bool
     *
     * @ORM\Column(name="noSpecifiedTime", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $noSpecifiedTime;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="startTime", type="time", nullable=true)
     */
    protected $startTime;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="endTime", type="time", nullable=true)
     */
    protected $endTime;

    /**
     * @var string
     *
     * @ORM\Column(name="taskTitle", type="text", nullable=false)
     */
    protected $taskTitle;

    /**
     * @var string
     *
     * @ORM\Column(name="taskDescription", type="text", nullable=false)
     */
    protected $taskDescription;

    /**
     * @var bool
     *
     * @ORM\Column(name="priority", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $priority;

    /**
     * @var int
     *
     * @ORM\Column(name="reminderPrior", type="integer", nullable=false, options={"unsigned"=true})
     */
    protected $reminderPrior;

    /**
     * @var bool
     *
     * @ORM\Column(name="reminderPriorSixth", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $reminderPriorSixth;

    /**
     * @var bool
     *
     * @ORM\Column(name="reminderPriorQuarter", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $reminderPriorQuarter;

    /**
     * @var bool
     *
     * @ORM\Column(name="reminderPriorHalf", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $reminderPriorHalf;

    /**
     * @var bool
     *
     * @ORM\Column(name="reminderPriorWhole", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $reminderPriorWhole;

    /**
     * @var bool
     *
     * @ORM\Column(name="reminderAtEvent", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $reminderAtEvent;

    /**
     * @var bool
     *
     * @ORM\Column(name="completed", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $completed;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurring", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurring;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="recurringStartDate", type="date", nullable=true)
     */
    protected $recurringStartDate;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="recurringEndDate", type="date", nullable=true)
     */
    protected $recurringEndDate;

    /**
     * @var string
     *
     * @ORM\Column(name="recurringFrequency", type="text", length=255, nullable=false)
     */
    protected $recurringFrequency;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringSunday", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringSunday;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringMonday", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringMonday;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringTuesday", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringTuesday;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringWednesday", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringWednesday;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringThursday", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringThursday;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringFriday", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringFriday;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringSaturday", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringSaturday;

    /**
     * @var bool
     *
     * @ORM\Column(name="recurringHide", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $recurringHide;

    /**
     * @var bool
     *
     * @ORM\Column(name="isHealthTrack", type="boolean", nullable=false, options={"unsigned"=true})
     */
    protected $isHealthTrack;

    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="events")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    protected $user;

    public function __construct(User $user)
    {
        $now = new DateTime();

        $this->setUser($user);
        $this->setEventToken(Uuid::guidv4());
        $this->setAction('create');
        $this->setEventType('todo');
        $this->setTimestampLocal($now);
        $this->setTimestampUtcOffset(DateUtil::formatAppTimezone($now));
        $this->setEventDate($now);
        $this->setNoSpecifiedTime(false);
        $this->setStartTime(NULL);
        $this->setEndTime(NULL);
        $this->setTaskTitle('');
        $this->setTaskDescription('');
        $this->setPriority(false);
        $this->setReminderPrior(0);
        $this->setReminderPriorSixth(false);
        $this->setReminderPriorQuarter(false);
        $this->setReminderPriorHalf(false);
        $this->setReminderPriorWhole(false);
        $this->setReminderAtEvent(false);
        $this->setCompleted(false);
        $this->setRecurring(false);
        $this->setRecurringStartDate(null);
        $this->setRecurringEndDate(null);
        $this->setRecurringFrequency(self::RECURRING_NONE);
        $this->setRecurringSunday(false);
        $this->setRecurringMonday(false);
        $this->setRecurringTuesday(false);
        $this->setRecurringWednesday(false);
        $this->setRecurringThursday(false);
        $this->setRecurringFriday(false);
        $this->setRecurringSaturday(false);
        $this->setRecurringHide(false);
        $this->setIsHealthTrack(false);
        $this->setHealthTrackGoal(null);
        $this->setHealthTrackData('');
        $this->setHealthTrackType(self::TRACK_TYPE_NONE);
    }

    public function getEventId(): int
    {
        return $this->eventId;
    }

    public function getId(): ?int
    {
        return $this->eventId;
    }

    public function getHealthTrackType(): ?string
    {
        return $this->healthTrackType;
    }

    public function getHealthTrackData(): ?string
    {
        return $this->healthTrackData;
    }

    public function hasHealthTrackData(): bool
    {
        return null !== $this->healthTrackData &&
            '' !== $this->healthTrackData
            ;
    }

    public function setHealthTrackData(?string $healthTrackData): void
    {
        $this->healthTrackData = $healthTrackData;
    }

    public function getHealthTrackGoal(): ?string
    {
        return $this->healthTrackGoal;
    }

    public function setHealthTrackGoal(?string $healthTrackGoal): void
    {
        $this->healthTrackGoal = $healthTrackGoal;
    }

    /**
     * Returns a display-friendly version of the health track type.
     *
     * @return string|null
     */
    public function getHealthTrackTypeDisplay(): ?string
    {
        switch($this->healthTrackType) {
            case self::TRACK_TYPE_WELLBEING:
                return 'Well-being Exercise';
            case self::TRACK_TYPE_MENTAL:
                return 'Cognitive Exercise';
            case self::TRACK_TYPE_PHYSICAL:
                return 'Physical Exercise';
            case self::TRACK_TYPE_WEIGHT:
                return 'Weight';
            case self::TRACK_TYPE_BLOOD_PRESSURE:
                return 'Blood Pressure';
            case self::TRACK_TYPE_MEDICATION:
                return 'Medications';
            case self::TRACK_TYPE_HEALTH:
                return 'Health Rating';
            case self::TRACK_TYPE_EMOTION:
                return 'Emotion Rating';
            case self::TRACK_TYPE_COGNITIVE:
                return 'Cognitive Testing';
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

    public function getHealthTrackDataBloodPressure(): ?BloodPressure
    {
        if (null === $this->healthTrackData) {
            return null;
        }

        if ($this->healthTrackType !== self::TRACK_TYPE_BLOOD_PRESSURE) {
            throw new LogicException("Event is not tracking blood pressure, unable to convert '{$this->healthTrackType}' to blood pressure.");
        }

        $data = json_decode($this->healthTrackData, true);

        return new BloodPressure($data['s'], $data['d']);
    }

    public function getHealthTrackDataCognitiveTest(): ?CognitiveTestResult
    {
        if (null === $this->healthTrackData || '' === $this->healthTrackData) {
            return null;
        }

        if ($this->healthTrackType !== self::TRACK_TYPE_COGNITIVE) {
            throw new LogicException("Event is not tracking cognitive, unable to convert '{$this->healthTrackType}' to cognitive.");
        }

        $data = json_decode($this->healthTrackData, true);

        return new CognitiveTestResult(
            intval($data['cs']),
            intval($data['cc']),
            floatval($data['pc']),
            floatval($data['ar'])
        );
    }

    public function getHealthTrackCategoryValue(): ?CategoryValue
    {
        if (!$this->hasHealthTrackData()) {
            return null;
        }

        if ($this->healthTrackType !== self::TRACK_TYPE_HEALTH &&
            $this->healthTrackType !== self::TRACK_TYPE_EMOTION) {
            throw new LogicException("Event is not tracking health or emotion, unable to convert '{$this->healthTrackType}' to category value.");
        }

        $data = json_decode($this->healthTrackData, true);

        if (!is_array($data)) {
            // old data was just an integer, we can't know what the target was, so use a default.
            return new CategoryValue(0, intval($data));
        }

        if ($this->healthTrackType === self::TRACK_TYPE_HEALTH) {
            $target = HealthRating::valueFromString($data['target']);
        } else {
            $target = EmotionRating::valueFromString($data['target']);
        }

        return new CategoryValue($target, intval($data['rating']));
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getEventToken(): string
    {
        return $this->eventToken;
    }

    public function getToken(): string
    {
        return $this->eventToken;
    }

    public function setEventToken(string $val): self
    {
        $this->eventToken = $val;

        return $this;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function isDeleteAction(): bool
    {
        return $this->action === self::ACTION_DELETE;
    }

    public function isCompleteAction(): bool
    {
        return $this->action === self::ACTION_COMPLETE;
    }

    public function setAction(string $val): self
    {
        $this->action = $val;

        return $this;
    }

    public function getTimestampLocal(): ?DateTime
    {
        return $this->timestampLocal;
    }

    public function setTimestampLocal(DateTime $val): void
    {
        $this->timestampLocal = $val;
    }

    public function getTimestampUtcOffset(): string
    {
        return $this->timestampUtcOffset;
    }

    public function setTimestampUtcOffset(string $val): self
    {
        $this->timestampUtcOffset = $val;
        return $this;
    }

    public function getEventType(): string
    {
        return $this->eventType;
    }

    public function setEventType(string $val): self
    {
        if (!in_array($val, [self::EVENT_TYPE_BLANK, self::EVENT_TYPE_TODO, self::EVENT_TYPE_SCHEDULED])) {
            throw new LogicException("Unsupported Event Type '$val'");
        }

        $this->eventType = $val;
        return $this;
    }

    public function getEventDate(): DateTime
    {
        return $this->eventDate;
    }

    public function getEventDateTimeFormatted(): string
    {
        $result = $this->getEventDate()->format("F j, Y");
        if ($this->eventType === self::EVENT_TYPE_SCHEDULED) {
            if ($this->getStartTime() || $this->getEndTime()) {
                $result .= ":";
            }

            if ($this->getStartTime()) {
                $result .= " " . $this->getStartTime()->format("g:i A");
            }

            if ($this->getEndTime()) {
                $result .= " - " . $this->getEndTime()->format("g:i A");
            }
        }

        return $result;
    }

    public function getTimeRangeString(): string
    {
        $result = "";

        if ($this->getStartTime()) {
            $result .= " " . $this->getStartTime()->format("g:i A");
        }

        if ($this->getEndTime()) {
            $result .= " - " . $this->getEndTime()->format("g:i A");
        }

        return $result;
    }

    public function setEventDate(DateTime $val): void
    {
        $this->eventDate = $val;
    }

    public function getNoSpecifiedTime(): bool
    {
        return $this->noSpecifiedTime;
    }

    public function setNoSpecifiedTime(bool $val): self
    {
        $this->noSpecifiedTime = $val;
        return $this;
    }

    public function getStartTime(): ?DateTime
    {
        return $this->startTime;
    }

    public function getStartMinutesFromMidnight(): int
    {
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

    public function getEndTime(): ?DateTime
    {
        return $this->endTime;
    }

    public function hasEndTime(): bool
    {
        return null !== $this->endTime;
    }

    public function getEndMinutesFromMidnight(): int
    {
        if (!$this->hasEndTime()) {
            throw new LogicException('No end time');
        }

        return DateUtil::minutesFromMidnight($this->endTime);
    }

    public function setEndTime(?DateTime $val): self
    {
        $this->endTime = $val;
        return $this;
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

    public function getPriority(): bool
    {
        return $this->priority;
    }

    public function setPriority(bool $val): self
    {
        $this->priority = $val;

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

    public function getReminderPriorSixth(): bool
    {
        return $this->reminderPriorSixth;
    }

    public function setReminderPriorSixth(bool $val): self
    {
        $this->reminderPriorSixth = $val;
        return $this;
    }

    public function getReminderPriorQuarter(): bool
    {
        return $this->reminderPriorQuarter;
    }

    public function setReminderPriorQuarter(bool $val): self
    {
        $this->reminderPriorQuarter = $val;
        return $this;
    }

    public function getReminderPriorHalf(): bool
    {
        return $this->reminderPriorHalf;
    }

    public function setReminderPriorHalf(bool $val): self
    {
        $this->reminderPriorHalf = $val;
        return $this;
    }

    public function getReminderPriorWhole(): bool
    {
        return $this->reminderPriorWhole;
    }

    public function setReminderPriorWhole(bool $val): self
    {
        $this->reminderPriorWhole = $val;
        return $this;
    }

    public function hasReminderAtEvent(): bool
    {
        return $this->reminderAtEvent;
    }

    public function setReminderAtEvent(bool $val): self
    {
        $this->reminderAtEvent = $val;
        return $this;
    }

    public function isCompleted(): bool
    {
        return $this->completed;
    }

    public function setCompleted(bool $val): self
    {
        $this->completed = $val;
        return $this;
    }

    /**
     * @param $healthTrackData
     * @param DateTime|null $when
     * @return static
     */
    public function complete($healthTrackData = null, ?DateTime $when = null)
    {
        $copy = $this->copy();
        $copy->setRecurring(false);
        $copy->action = self::ACTION_COMPLETE;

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

        // Some health track types store the data differently, so we check each and format accordingly.
        if ($this->getHealthTrackType() === self::TRACK_TYPE_BLOOD_PRESSURE) {
            if (!is_array($healthTrackData)) {
                throw new LogicException('incorrect format for blood pressure data');
            }

            $healthTrackData = json_encode([
                's' => $healthTrackData['systolic'],
                'd' => $healthTrackData['diastolic']
            ]);
        } elseif($this->getHealthTrackType() === self::TRACK_TYPE_HEALTH) {
            $targetNumber = intval($this->getUser()->getGoalHealth());

            $healthTrackData = json_encode([
                'target' => HealthRating::valueFromInt($targetNumber),
                'rating' => strval($healthTrackData)
            ]);
        } elseif($this->getHealthTrackType() === self::TRACK_TYPE_EMOTION) {
            $targetNumber = intval($this->getUser()->getGoalEmotion());

            $healthTrackData = json_encode([
                'target' => EmotionRating::valueFromInt($targetNumber),
                'rating' => strval($healthTrackData)
            ]);
        } elseif($this->getHealthTrackType() === self::TRACK_TYPE_MEDICATION) {
            $existingData = json_decode($this->getHealthTrackData(), true);
            if (null !== $existingData && array_key_exists('slot', $existingData)) {
                $slot = $existingData['slot'];

                $newData = [
                    'slot' => $slot,
                    'value' => strtolower($healthTrackData) === "true"
                ];

                $healthTrackData = json_encode($newData);
            } else {
                $healthTrackData = strtolower($healthTrackData) === "true";
            }
        }

        $copy->healthTrackData = $healthTrackData;

        return $copy;
    }

    public function isRecurring(): bool
    {
        return $this->recurring;
    }

    public function setRecurring(bool $val): self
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

    public function getRecurringFrequency(): string
    {
        return $this->recurringFrequency;
    }

    public function setRecurringFrequency(string $val): self
    {
        if (!in_array($val, [self::RECURRING_NONE, self::RECURRING_DAILY, self::RECURRING_DAY, self::RECURRING_WEEKLY, self::RECURRING_MONTHLY, self::RECURRING_YEARLY])) {
            throw new LogicException("Unknown Event Recurring Frequency: '$val'");
        }

        $this->recurringFrequency = $val;
        return $this;
    }

    public function getRecurringSunday(): bool
    {
        return $this->recurringSunday;
    }

    public function setRecurringSunday(bool $val): self
    {
        $this->recurringSunday = $val;
        return $this;
    }

    public function getRecurringMonday(): bool
    {
        return $this->recurringMonday;
    }

    public function setRecurringMonday(bool $val): self
    {
        $this->recurringMonday = $val;
        return $this;
    }

    public function getRecurringTuesday(): bool
    {
        return $this->recurringTuesday;
    }

    public function setRecurringTuesday(bool $val): self
    {
        $this->recurringTuesday = $val;
        return $this;
    }

    public function getRecurringWednesday(): bool
    {
        return $this->recurringWednesday;
    }

    public function setRecurringWednesday(bool $val): self
    {
        $this->recurringWednesday = $val;
        return $this;
    }

    public function getRecurringThursday(): bool
    {
        return $this->recurringThursday;
    }

    public function setRecurringThursday(bool $val): self
    {
        $this->recurringThursday = $val;

        return $this;
    }

    public function getRecurringFriday(): bool
    {
        return $this->recurringFriday;
    }

    public function setRecurringFriday(bool $val): self
    {
        $this->recurringFriday = $val;
        return $this;
    }

    public function getRecurringSaturday(): bool
    {
        return $this->recurringSaturday;
    }

    public function setRecurringSaturday(bool $val): self
    {
        $this->recurringSaturday = $val;
        return $this;
    }

    public function getRecurringHide(): bool
    {
        return $this->recurringHide;
    }

    public function setRecurringHide(bool $val): self
    {
        $this->recurringHide = $val;
        return $this;
    }

    /**
     * Sets the recurring value for the given day
     * 0 -> Sunday
     * 1 -> Monday
     * ..
     * 6 -> Saturday
     *
     * @param int $day
     * @param bool $value
     * @return void
     */
    public function setRecurringDayOfWeek(int $day, bool $value)
    {
        if ($day < 0 || $day > 6) {
            throw new LogicException("Unsupported day of week '$day'. Use a value in [0,6]");
        }

        switch ($day) {
            case 0:
                $this->setRecurringSunday($value);
                break;
            case 1:
                $this->setRecurringMonday($value);
                break;
            case 2:
                $this->setRecurringTuesday($value);
                break;
            case 3:
                $this->setRecurringWednesday($value);
                break;
            case 4:
                $this->setRecurringThursday($value);
                break;
            case 5:
                $this->setRecurringFriday($value);
                break;
            case 6:
                $this->setRecurringSaturday($value);
                break;
        }
    }

    /**
     * Gets the recurring value for the given day
     * 0 -> Sunday
     * 1 -> Monday
     * ..
     * 6 -> Saturday
     *
     * @param int $day
     * @return bool
     */
    public function getRecurringDayOfWeek(int $day): bool
    {
        if ($day < 0 || $day > 6) {
            throw new LogicException("Unsupported day of week '$day'. Use a value in [0,6]");
        }

        switch ($day) {
            case 0:
                return $this->getRecurringSunday();
            case 1:
                return $this->getRecurringMonday();
            case 2:
                return $this->getRecurringTuesday();
            case 3:
                return $this->getRecurringWednesday();
            case 4:
                return $this->getRecurringThursday();
            case 5:
                return $this->getRecurringFriday();
            case 6:
                return $this->getRecurringSaturday();
        }

        return false;
    }

    /**
     * @return int[]
     */
    public function getRecurringDaysOfWeek(): array
    {
        $result = [];

        for($i = 0; $i < 7; $i++) {
            if ($this->getRecurringDayOfWeek($i)) {
                $result[] = $i;
            }
        }

        return $result;
    }

    /**
     * Sets the recurring variables given a list of the days of the week
     * 0 -> Sunday
     * 1 -> Monday
     * ..
     * 6 -> Saturday
     *
     * If a value is in this list, it is set to true. Otherwise, false.
     * You can set all values to false by passing in an empty array.
     *
     * @param int[] $days
     * @return $this
     */
    public function setRecurringDaysOfWeek(array $days): self
    {
        for($i = 0; $i < 7; $i++) {
            $this->setRecurringDayOfWeek($i, false);
        }

        foreach($days as $day) {
            $this->setRecurringDayOfWeek($day, true);
        }

        return $this;
    }

    public function recurringDaily(): bool
    {
        return $this->recurring &&
            ($this->recurringFrequency === 'day' || $this->recurringFrequency === 'daily')
            ;
    }

    /**
     * @param int $dayOfWeek 0 = Sunday, 6 = Saturday
     */
    public function isRecurringOnDayOfWeek(int $dayOfWeek): bool
    {
        switch ($dayOfWeek)
        {
            case 0:
            {
                return $this->getRecurringSunday();
            }
            case 1:
            {
                return $this->getRecurringMonday();
            }
            case 2:
            {
                return $this->getRecurringTuesday();
            }
            case 3:
            {
                return $this->getRecurringWednesday();
            }
            case 4:
            {
                return $this->getRecurringThursday();
            }
            case 5:
            {
                return $this->getRecurringFriday();
            }
            case 6:
            {
                return $this->getRecurringSaturday();
            }
            default:
            {
                throw new LogicException("Unknown day of week '$dayOfWeek' values from 0-6 allowed. 0 being Sunday, 6 being Saturday");
            }
        }
    }

    public function getIsHealthTrack(): bool
    {
        return $this->isHealthTrack;
    }

    public function setIsHealthTrack(bool $val): self
    {
        $this->isHealthTrack = $val;
        return $this;
    }

    /**
     * Creates a copy of this event.
     * The timestampLocal is updated to now (when the method is called)
     *
     * @return static
     */
    public function copy()
    {
        $when = new DateTime();

        $copy = clone $this;
        $copy->eventId = null;
        $copy->setTimestampLocal(new DateTime());
        $copy->setTimestampUtcOffset(DateUtil::formatAppTimezone($when));

        return $copy;
    }

    /**
     * @return static
     */
    public function edit()
    {
        $copy = $this->copy();
        $copy->action = self::ACTION_EDIT;

        return $copy;
    }

    /**
     * @param DateTime $when
     * @param bool $allFuture
     * @return static
     */
    public function delete($when, $allFuture)
    {
        $copy = $this->copy();
        $copy->action = self::ACTION_DELETE;
        $copy->setEventDate($when);
        $copy->setRecurring($allFuture);

        if ($copy->recurring) {
            $copy->setRecurringEndDate($when);
        }

        return $copy;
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
        if ($this->action !== self::ACTION_COMPLETE && $this->isRecurring()) {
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

            if ($this->recurringFrequency === self::RECURRING_WEEKLY) {
                $dayOfWeek = intval($date->format('w'));

                return $this->getRecurringDayOfWeek($dayOfWeek);
            }

            if ($this->recurringFrequency === self::RECURRING_MONTHLY) {
                return $date->format('j') === $eventDate->format('j');
            }

            if ($this->recurringFrequency === self::RECURRING_YEARLY) {
                return $date->format('m-j') === $eventDate->format('m-j');
            }
        }

        return true;
    }

    public function isScheduled(): bool
    {
        return $this->eventType === self::EVENT_TYPE_SCHEDULED;
    }

    public function isTodo(): bool
    {
        return $this->eventType === self::EVENT_TYPE_TODO;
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

    public function getMedicationSlot(): string
    {
        // In the older medication system, the token was the slot.
        $default = $this->getToken();

        $valueData = $this->getHealthTrackData();
        if (null === $valueData) {
            return $default;
        }

        $jsonData = json_decode($valueData, true);

        if (!is_array($jsonData)) {
            return $default;
        }

        if (!array_key_exists('slot', $jsonData)) {
            return $default;
        }

        return $jsonData['slot'];
    }

    public function isMedicationTaken(): bool
    {
        if ($this->healthTrackType !== self::TRACK_TYPE_MEDICATION) {
            throw new LogicException("Invalid to call isMedicationTaken on a non-medication event");
        }

        $valueData = $this->getHealthTrackData();
        if (null === $valueData) {
            return false;
        }

        $jsonData = json_decode($valueData, true);

        // Older medications had the value be "1" for taken
        if (!is_array($jsonData)) {
            return intval($jsonData);
        }

        if (!array_key_exists('value', $jsonData)) {
            return false;
        }

        return boolval($jsonData['value']);
    }
}
