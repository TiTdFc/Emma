<?php

namespace App\Utility;

use App\Entity\Event;

class EventsFilter
{
    /**
     * @param iterable|Event[] $events
     * @param string $thisDateString
     * @return Event[]
     */
    public static function filtered(iterable $events, string $thisDateString): array
    {
        $filtered = array();

        $thisDateSpec =
            new TimeSpec(
                $thisDateString,
                TimeSpec::dateAtMidnightFormat);

        foreach ($events as $event)
        {
            $eventDate = $event->getEventDate();
            $isRecurring = $event->isRecurring();
            $recurringFrequency = $event->getRecurringFrequency();

            $thisYear = $thisDateSpec->dateTime->format('Y');
            $thisMonth = $thisDateSpec->dateTime->format('n');
            $thisDOM = $thisDateSpec->dateTime->format('j');
            $thisDOW = $thisDateSpec->dateTime->format('w');
            $thisEpoch = $thisDateSpec->dateTime->format('U');

            $eventYear = $eventDate->format('Y');
            $eventMonth = $eventDate->format('n');
            $eventDOM = $eventDate->format('j');
            $eventDOW = $eventDate->format('w');
            $eventEpoch = $eventDate->format('U');

            $isAfterStart = ($thisEpoch > $eventEpoch);
            $sameMonth = ($eventMonth == $thisMonth);
            $sameDay = ($eventDOM == $thisDOM);

            // test for: event is today:
            $sameYear = ($eventYear == $thisYear);
            $isToday = ($sameYear && $sameMonth && $sameDay);
            if ($isToday) {
                array_push($filtered, $event);
                continue;
            }

            // test for: event is recurring daily:
            $isRecurringDaily = $event->recurringDaily() && $isRecurring && $isAfterStart;
            if ($isRecurringDaily) {
                array_push($filtered, $event);
                continue;
            }

            $eventRecurringToday = $event->isRecurringOnDayOfWeek(intval($thisDOW));

            // test for: event is recurring weekly:
            $isWeekly = ($recurringFrequency == 'week');
            $isRecurringWeekly = ($isWeekly && $isRecurring && $isAfterStart && $eventRecurringToday);
            if ($isRecurringWeekly) {
                array_push($filtered, $event);
                continue;
            }

            // test for: event is recurring monthly:
            $isMonthly = ($recurringFrequency == 'month');
            $isTodayDOM = ($eventDOM == $thisDOM);
            $isRecurringMonthly = ($isMonthly && $isRecurring && $isAfterStart && $isTodayDOM);
            if ($isRecurringMonthly) {
                array_push($filtered, $event);
                continue;
            }

            // test for: event is recurring yearly:
            $isYearly = ($recurringFrequency == 'year');
            $isTodayYearly = ($sameMonth && $sameDay);
            $isRecurringYearly = ($isYearly && $isRecurring && $isAfterStart && $isTodayYearly);
            if ($isRecurringYearly)
            {
                array_push($filtered, $event);
            }
        }

        return $filtered;
    }

    /**
     * Goes through the events, and only leaves those that have the latest timestampLocal.
     *
     * @param iterable|Event[] $events
     * @return array
     */
    public static function leaveNewest(iterable $events): array
    {
        /** @var Event[] $result */
        $result = [];

        foreach($events as $event)
        {
            $key = $event->getEventToken();
            if (!array_key_exists($key, $result)) {
                $result[$key] = $event;
            } else {
                if ($event->getAction() === Event::ACTION_DELETE) {
                    unset($result[$key]);
                } else {
                    // Event is already in the list, leave only the most recent one.
                    $currentEvent = $result[$key];
                    if ($currentEvent->isBefore($event)) {
                        $result[$key] = $event;
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Goes through the events, and only leaves those that have the latest id.
     * Delete any that have the latest event of 'deleted'
     * Entities are only compared if they have the same 'token'.
     *
     * @param Event[] $entities
     * @return Event[]
     */
    public static function leaveNewestByTokenAndDateUsingId(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            $key = $entity->getToken() . '_' . $entity->getEventDate()->format('n-j-Y');;
            if (!array_key_exists($key, $result)) {
                $result[$key] = $entity;
            } else {
                // Event is already in the list, leave only the most recent one.
                $currentEntity = $result[$key];
                if ($currentEntity->getId() < $entity->getId()) {
                    $result[$key] = $entity;
                }
            }

            if ($entity->getAction() === Event::ACTION_DELETE) {
                unset($result[$key]);
            }
        }

        return $result;
    }

    /**
     * @param iterable|Event[] $entities
     * @return array
     */
    public static function removeEditsAndDeletes(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            if ($entity->getAction() !== Event::ACTION_DELETE && $entity->getAction() !== Event::ACTION_COMPLETE) {
                continue;
            }

            $key = $entity->getToken() . '_' . $entity->getEventDate()->format('n-j-Y');;
            if (!array_key_exists($key, $result)) {
                $result[$key] = [];
            }

            if ($entity->getAction() === Event::ACTION_COMPLETE) {
                $result[$key][] = $entity;
            }

            if ($entity->getAction() === Event::ACTION_DELETE) {
                unset($result[$key]);
            }
        }

        $flat = [];

        foreach($result as $key => $data) {
            foreach($data as $datum) {
                $flat[] = $datum;
            }
        }

        return $flat;
    }

    /**
     * Get the latest Event for a given token from a list of events.
     * List of events can have events of other tokens.
     *
     * @param string $token
     * @param iterable $events
     * @return Event|null
     */
    public static function leaveNewestOne(string $token, iterable $events): ?Event
    {
        $filtered = EventsFilter::leaveNewest($events);

        if (!array_key_exists($token, $filtered)) {
            return null;
        }

        return $filtered[$token];
    }

    /**
     * @param iterable|Event[] $events
     */
    public static function leaveHasStartAndEnd(iterable $events) {
        $result = [];

        foreach($events as $event) {
            if ($event->hasStartTime() && $event->hasEndTime()) {
                $result[] = $event;
            }
        }

        return $result;
    }

    /**
     * @param iterable|Event[] $entities
     * @return array
     */
    public static function leaveNewestByTypeAndDate(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            $key = $entity->getHealthTrackType() . '_' . $entity->getEventDate()->format('n-j-Y');
            if (!array_key_exists($key, $result)) {
                $result[$key] = $entity;
            } else {
                // Event is already in the list, leave only the most recent one.
                $currentEntity = $result[$key];
                if ($currentEntity->isBefore($entity)) {
                    $result[$key] = $entity;
                }
            }
        }

        return array_values($result);
    }

    /**
     * @param iterable|Event[] $entities
     * @return array
     */
    public static function leaveNewestForMeds(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            $key = $entity->getToken() . '_' .
                $entity->getTaskTitle() . '_' .
                $entity->getEventDate()->format('n-j-Y')
            ;

            if (!array_key_exists($key, $result)) {
                $result[$key] = $entity;
            } else {
                // Event is already in the list, leave only the most recent one.
                $currentEntity = $result[$key];
                if ($currentEntity->isBefore($entity)) {
                    $result[$key] = $entity;
                }
            }
        }

        $final = [];
        foreach($result as $key => $entity) {
            if ($entity->getAction() !== Event::ACTION_DELETE) {
                $final[] = $entity;
            }
        }

        return $final;
    }

    /**
     * @param iterable|Event[] $entities
     * @return array
     */
    public static function leaveNewestForHealthEmotion(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            $categoryValue = $entity->getHealthTrackCategoryValue();
            if (null === $categoryValue) {
                continue;
            }

            $target = $categoryValue->getTarget();

            $key = $target . '_' . $entity->getEventDate()->format('n-j-Y');

            if (!array_key_exists($key, $result)) {
                $result[$key] = $entity;
            } else {
                // Event is already in the list, leave only the most recent one.
                $currentEntity = $result[$key];
                if ($currentEntity->isBefore($entity)) {
                    $result[$key] = $entity;
                }
            }
        }

        return array_values($result);
    }

    /**
     * @param iterable|Event[] $entities
     * @return array
     */
    public static function leaveCompleted(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            if ($entity->getAction() === Event::ACTION_COMPLETE) {
                $result[] = $entity;
            }
        }

        return $result;
    }

    /**
     * @param Event[] $events
     * @return Event[]
     */
    public static function getDailyMedicationEvents($events)
    {
        $result = [];

        usort($events, function(Event $a, Event $b) {
            return $a->getId() - $b->getId();
        });

        foreach($events as $event) {
            $key = $event->getToken();
            if ($event->getAction() !== Event::ACTION_DELETE && !array_key_exists($key, $result)) {
                $result[$key] = $event;
            } elseif ($event->getAction() === Event::ACTION_DELETE) {
                unset($result[$key]);
            }
        }

        return $result;
    }

    /**
     * @param iterable $entities
     * @return array
     */
    public static function leaveNewestByTokenUsingId(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            $key = $entity->getToken();
            if (!array_key_exists($key, $result)) {
                $result[$key] = $entity;
            } else {
                if ($entity->getAction() === Event::ACTION_DELETE) {
                    unset($result[$key]);
                } else {
                    // Event is already in the list, leave only the most recent one.
                    $currentEntity = $result[$key];
                    if ($currentEntity->getId() < $entity->getId()) {
                        $result[$key] = $entity;
                    }
                }
            }
        }

        return $result;
    }
}