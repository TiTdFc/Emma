<?php

declare(strict_types=1);

namespace App\Api;

use App\Entity\Event;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Serializer\Annotation\SerializedName;

/**
 * ApiEvent replicates the current mobile API expectations.
 * The API expects some mysql specific values like "0" for false, and "1" for true.
 * To avoid specialized serialization logic, we just format it in this class, and only change the
 * serialized names where needed.
 */
class ApiEvent
{
    /** @var string */
    public $eventId;

    /** @var string */
    public $participantId;

    /** @var string */
    public $eventToken;

    /** @var string */
    public $action;

    /**
     * @var string
     * @SerializedName("timestamp_local")
     */
    public $timestampLocal;

    /**
     * @var string
     * @SerializedName("timestamp_utcoffset")
     */
    public $timestampUtcOffset;

    /**
     * @var string
     */
    public $eventType;

    /** @var string */
    public $eventDate;

    /** @var string */
    public $noSpecifiedTime;

    /** @var string */
    public $startTime;

    /** @var string */
    public $endTime;

    /** @var string */
    public $taskTitle;

    /** @var string */
    public $taskDescription;

    /** @var string */
    public $priority;

    /** @var string */
    public $reminderPrior;

    /** @var string */
    public $reminderPriorSixth;

    /** @var string */
    public $reminderPriorQuarter;

    /** @var string */
    public $reminderPriorHalf;

    /** @var string */
    public $reminderPriorWhole;

    /** @var string */
    public $reminderAtEvent;

    /** @var string */
    public $completed;

    /** @var string */
    public $recurring;

    /** @var string */
    public $recurringStartDate;

    /** @var string */
    public $recurringEndDate;

    /** @var string */
    public $recurringFrequency;

    /** @var string */
    public $recurringSunday;

    /** @var string */
    public $recurringMonday;

    /** @var string */
    public $recurringTuesday;

    /** @var string */
    public $recurringWednesday;

    /** @var string */
    public $recurringThursday;

    /** @var string */
    public $recurringFriday;

    /** @var string */
    public $recurringSaturday;

    /** @var string */
    public $recurringHide;

    /** @var string */
    public $isHealthTrack;

    /** @var string */
    public $healthTrackGoal;

    /** @var string */
    public $healthTrackData;

    /** @var string */
    public $healthTrackType;

    /** @var string */
    public $healthTrackTypeDisplay;

    /** @var string */
    public $startMinutesFromMidnight;

    /** @var string */
    public $endMinutesFromMidnight;

    /** @var string|null */
    public $editUrl;

    public static function fromEntity(Event $event, RouterInterface $router): self
    {
        $apiEvent = new ApiEvent();

        $apiEvent->eventId = strval($event->getId());
        $apiEvent->participantId = strval($event->getUser()->getId());
        $apiEvent->eventToken = $event->getEventToken();
        $apiEvent->action = $event->getAction();
        $apiEvent->timestampLocal = ApiUtil::formatDateTime($event->getTimestampLocal());
        $apiEvent->timestampUtcOffset = $event->getTimestampUtcOffset();
        $apiEvent->eventType = $event->getEventType();
        $apiEvent->eventDate = ApiUtil::formatDate($event->getEventDate());
        $apiEvent->noSpecifiedTime = ApiUtil::boolToString($event->getNoSpecifiedTime());
        $apiEvent->startTime = ApiUtil::formatTime($event->getStartTime());
        $apiEvent->endTime = ApiUtil::formatTime($event->getEndTime());
        $apiEvent->taskTitle = $event->getTaskTitle();
        $apiEvent->taskDescription = $event->getTaskDescription();
        $apiEvent->priority = ApiUtil::boolToString($event->getPriority());
        $apiEvent->reminderPrior = strval($event->getReminderPrior());
        $apiEvent->reminderPriorSixth = ApiUtil::boolToString($event->getReminderPriorSixth());
        $apiEvent->reminderPriorQuarter = ApiUtil::boolToString($event->getReminderPriorQuarter());
        $apiEvent->reminderPriorHalf = ApiUtil::boolToString($event->getReminderPriorHalf());
        $apiEvent->reminderPriorWhole = ApiUtil::boolToString($event->getReminderPriorWhole());
        $apiEvent->reminderAtEvent = ApiUtil::boolToString($event->hasReminderAtEvent());
        $apiEvent->completed = ApiUtil::boolToString($event->isCompleted());
        $apiEvent->recurring = ApiUtil::boolToString($event->isRecurring());
        $apiEvent->recurringStartDate = ApiUtil::formatDate($event->getRecurringStartDate());
        $apiEvent->recurringEndDate = ApiUtil::formatDate($event->getRecurringEndDate());
        $apiEvent->recurringFrequency = $event->getRecurringFrequency();
        $apiEvent->recurringSunday = ApiUtil::boolToString($event->getRecurringSunday());
        $apiEvent->recurringMonday = ApiUtil::boolToString($event->getRecurringMonday());
        $apiEvent->recurringMonday = ApiUtil::boolToString($event->getRecurringMonday());
        $apiEvent->recurringTuesday = ApiUtil::boolToString($event->getRecurringTuesday());
        $apiEvent->recurringWednesday = ApiUtil::boolToString($event->getRecurringWednesday());
        $apiEvent->recurringThursday = ApiUtil::boolToString($event->getRecurringThursday());
        $apiEvent->recurringFriday = ApiUtil::boolToString($event->getRecurringFriday());
        $apiEvent->recurringSaturday = ApiUtil::boolToString($event->getRecurringSaturday());
        $apiEvent->recurringHide = ApiUtil::boolToString($event->getRecurringHide());
        $apiEvent->isHealthTrack = ApiUtil::boolToString($event->getIsHealthTrack());
        $apiEvent->healthTrackGoal = ApiUtil::nullableStringToString($event->getHealthTrackGoal());
        $apiEvent->healthTrackData = ApiUtil::nullableStringToString($event->getHealthTrackData());
        $apiEvent->healthTrackType = ApiUtil::nullableStringToString($event->getHealthTrackType());
        $apiEvent->healthTrackTypeDisplay = ApiUtil::nullableStringToString($event->getHealthTrackTypeDisplay());

        if ($event->hasStartTime()) {
            $apiEvent->startMinutesFromMidnight = strval($event->getStartMinutesFromMidnight());
        }

        if ($event->hasEndTime()) {
            $apiEvent->endMinutesFromMidnight = strval($event->getEndMinutesFromMidnight());
        }

        if ($event->getId()) {
            $apiEvent->editUrl = $router->generate('edit_event', ['eventId' => $event->getId()]);
        }

        return $apiEvent;
    }

    /**
     * @param Event[] $entities
     * @return ApiEvent[]
     */
    public static function fromEntities($entities, RouterInterface $router)
    {
        $models = [];

        foreach($entities as $entity) {
            $models[] = self::fromEntity($entity, $router);
        }

        return $models;
    }
}
