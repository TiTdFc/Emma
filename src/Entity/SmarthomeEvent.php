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
     * @ORM\Column(name="eventId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $eventId;

    /**
     * @ORM\Column(name="eventToken", type="string", length=255, nullable=false)
     */
    private $eventToken;

    /**
     * @ORM\Column(name="participantId", type="integer", nullable=false)
     */
    private $participantId;

    /**
     * @ORM\Column(name="timestamp_local", type="time", nullable=false)
     */
    private $timestampLocal;

    /**
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    private $timestampUtcoffset;

    /**
     * @ORM\Column(name="action", type="text", nullable=false)
     */
    private $action;

    /**
     * @ORM\Column(name="activityId", type="integer", nullable=false)
     */
    private $activityId;

    /**
     * @ORM\Column(name="activityName", type="text", nullable=false)
     */
    private $activityName;

    /**
     * @ORM\Column(name="activityType", type="text", nullable=false)
     */
    private $activityType;

    /**
     * @ORM\Column(name="activityTime_local", type="time", nullable=false)
     */
    private $activityTimeLocal;

    /**
     * @ORM\Column(name="activityTime_utcoffset", type="string", length=5, nullable=false)
     */
    private $activityTimeUtcoffset;

    /**
     * @ORM\Column(name="completed", type="integer", nullable=false)
     */
    private $completed;


    /**
     * @return mixed
     */
    public function getEventId()
    {
        return $this->eventId;
    }

    /**
     * @param mixed $eventId
     */
    public function setEventId($eventId): void
    {
        $this->eventId = $eventId;
    }

    /**
     * @return mixed
     */
    public function getEventToken()
    {
        return $this->eventToken;
    }

    /**
     * @param mixed $eventToken
     */
    public function setEventToken($eventToken): void
    {
        $this->eventToken = $eventToken;
    }

    /**
     * @return mixed
     */
    public function getParticipantId()
    {
        return $this->participantId;
    }

    /**
     * @param mixed $participantId
     */
    public function setParticipantId($participantId): void
    {
        $this->participantId = $participantId;
    }

    /**
     * @return mixed
     */
    public function getTimestampLocal()
    {
        return $this->timestampLocal;
    }

    /**
     * @param mixed $timestampLocal
     */
    public function setTimestampLocal($timestampLocal): void
    {
        $this->timestampLocal = $timestampLocal;
    }

    /**
     * @return mixed
     */
    public function getTimestampUtcoffset()
    {
        return $this->timestampUtcoffset;
    }

    /**
     * @param mixed $timestampUtcoffset
     */
    public function setTimestampUtcoffset($timestampUtcoffset): void
    {
        $this->timestampUtcoffset = $timestampUtcoffset;
    }

    /**
     * @return mixed
     */
    public function getAction()
    {
        return $this->action;
    }

    /**
     * @param mixed $action
     */
    public function setAction($action): void
    {
        $this->action = $action;
    }

    /**
     * @return mixed
     */
    public function getActivityId()
    {
        return $this->activityId;
    }

    /**
     * @param mixed $activityId
     */
    public function setActivityId($activityId): void
    {
        $this->activityId = $activityId;
    }

    /**
     * @return mixed
     */
    public function getActivityName()
    {
        return $this->activityName;
    }

    /**
     * @param mixed $activityName
     */
    public function setActivityName($activityName): void
    {
        $this->activityName = $activityName;
    }

    /**
     * @return mixed
     */
    public function getActivityType()
    {
        return $this->activityType;
    }

    /**
     * @param mixed $activityType
     */
    public function setActivityType($activityType): void
    {
        $this->activityType = $activityType;
    }

    /**
     * @return mixed
     */
    public function getActivityTimeLocal()
    {
        return $this->activityTimeLocal;
    }

    /**
     * @param mixed $activityTimeLocal
     */
    public function setActivityTimeLocal($activityTimeLocal): void
    {
        $this->activityTimeLocal = $activityTimeLocal;
    }

    /**
     * @return mixed
     */
    public function getActivityTimeUtcoffset()
    {
        return $this->activityTimeUtcoffset;
    }

    /**
     * @param mixed $activityTimeUtcoffset
     */
    public function setActivityTimeUtcoffset($activityTimeUtcoffset): void
    {
        $this->activityTimeUtcoffset = $activityTimeUtcoffset;
    }

    /**
     * @return mixed
     */
    public function getCompleted()
    {
        return $this->completed;
    }

    /**
     * @param mixed $completed
     */
    public function setCompleted($completed): void
    {
        $this->completed = $completed;
    }


}