<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * SmarthomeEvent
 *
 * @ORM\Table(name="smarthome_events")
 * @ORM\Entity
 */
class SmarthomeEvent
{
    /**
     * @var int
     *
     * @ORM\Column(name="eventId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $eventId;

    /**
     * @var string
     *
     * @ORM\Column(name="eventToken", type="string", length=255, nullable=false)
     */
    private $eventToken;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
     */
    private $timestampLocal;

    /**
     * @var string
     *
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    private $timestampUtcOffset;

    /**
     * @var string
     *
     * @ORM\Column(name="action", type="text", nullable=false)
     */
    private $action;

    /**
     * @ORM\Column(name="activityId", type="integer", nullable=false)
     */
    private $activityId;

    /**
     * @var string
     *
     * @ORM\Column(name="activityName", type="text", nullable=false)
     */
    private $activityName;

    /**
     * @var string
     *
     * @ORM\Column(name="activityType", type="text", nullable=false)
     */
    private $activityType;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="activityTime_local", type="datetime", nullable=false)
     */
    private $activityTimeLocal;

    /**
     * @var string
     *
     * @ORM\Column(name="activityTime_utcoffset", type="string", length=5, nullable=false)
     */
    private $activityTimeUtcOffset;

    /**
     * @var bool
     *
     * @ORM\Column(name="completed", type="boolean", nullable=false, options={"unsigned"=true})
     */
    private $completed;

    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="smarthomeEvents")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    public function __construct()
    {
        $this->completed = false;
    }

    public function getEventId(): int
    {
        return $this->eventId;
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

    public function getTimestampLocal(): DateTime
    {
        return $this->timestampLocal;
    }

    public function setTimestampLocal(DateTime $timestampLocal): self
    {
        $this->timestampLocal = $timestampLocal;

        return $this;
    }

    public function getTimestampUtcOffset(): string
    {
        return $this->timestampUtcOffset;
    }

    public function setTimestampUtcOffset(string $timestampUtcOffset): self
    {
        $this->timestampUtcOffset = $timestampUtcOffset;
        return $this;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function setAction(string $action): void
    {
        $this->action = $action;
    }

    public function getActivityId(): int
    {
        return $this->activityId;
    }

    public function setActivityId(int $activityId): self
    {
        $this->activityId = $activityId;
        return $this;
    }

    public function getActivityName(): string
    {
        return $this->activityName;
    }

    public function setActivityName(string $activityName): self
    {
        $this->activityName = $activityName;
        return $this;
    }

    public function getActivityType(): string
    {
        return $this->activityType;
    }

    public function setActivityType(string $activityType): self
    {
        $this->activityType = $activityType;
        return $this;
    }

    public function getActivityTimeLocal(): DateTime
    {
        return $this->activityTimeLocal;
    }

    public function setActivityTimeLocal(DateTime $activityTimeLocal): self
    {
        $this->activityTimeLocal = $activityTimeLocal;
        return $this;
    }

    public function getActivityTimeUtcOffset(): string
    {
        return $this->activityTimeUtcOffset;
    }

    public function setActivityTimeUtcOffset(string $activityTimeUtcOffset): self
    {
        $this->activityTimeUtcOffset = $activityTimeUtcOffset;
        return $this;
    }

    public function getCompleted(): bool
    {
        return $this->completed;
    }

    public function setCompleted(bool $completed): self
    {
        $this->completed = $completed;
        return $this;
    }
}