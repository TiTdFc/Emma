<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;
use App\Entity\TrainingEvent;
use DateTime;

class EventCollection {
    /** @var EventArray */
    private $events;

    /** @var EventArray */
    private $recurringEvents;

    public static function sortByCreation(&$events) {
        usort($events, function ($eventA, $eventB) {
            // If first entry doesn't have a timestamp, it should be first
            if (null === $eventA->getTimestampLocal()) {
                return -1;
            }

            // Second one doesn't have a timestamp, so it should be first
            if (null === $eventB->getTimestampLocal()) {
                return 1;
            }

            $comparison = DateUtil::compareDateTimeTimeZone($eventA->getTimestampWithTimezone(), $eventB->getTimestampWithTimezone());
            if ($comparison !== 0) {
                return $comparison;
            }

            return $eventA->getEventId() - $eventB->getEventId();
        });
    }

    /**
     * @param Event[]|TrainingEvent[] $events
     */
    public function __construct(array $events = [])
    {
        $this->events = new EventArray();
        $this->recurringEvents = new EventArray();

        $this->addEvents($events);
    }

    /**
     * @param Event|TrainingEvent $event
     * @return void
     */
    private function addCreateEvent($event)
    {
        if ($event->isRecurring()) {
            $this->recurringEvents->append($event);
        } else {
            $this->events->append($event);
        }
    }

    /**
     * @param Event|TrainingEvent $event
     * @return void
     */
    private function addEditEvent($event)
    {
        if ($event->isRecurring()) {
            $this->recurringEvents->removeByToken($event->getToken());
            $this->recurringEvents->append($event);
        } else {
            $this->events->removeByTokenAndDate($event->getToken(), $event->getEventDate());
            $this->events->append($event);
        }
    }

    /**
     * @param Event|TrainingEvent $event
     * @return void
     */
    private function addCompleteEvent($event)
    {
        // A complete event should always be recurring, but just in case it isn't
        if (!$event->isRecurring()) {
            $this->events->removeByTokenAndDate($event->getToken(), $event->getEventDate());
        }

        $this->events->append($event);
    }

    /**
     * @param Event|TrainingEvent $event
     * @return void
     */
    private function addDeleteEvent($event)
    {
        if ($event->isRecurring()) {
            // Remove the previous recurring events that have been
            // created or edited. This means they have the same token
            $this->recurringEvents->removeByToken($event->getToken());
            $this->recurringEvents->append($event);
        } else {
            $this->events->removeByToken($event->getToken());
            $this->events->append($event);
        }
    }

    /**
     * addEvents will sort the events by timestamp so we get the "correct" order of events
     *
     * @param Event[]|TrainingEvent[] $events
     * @return void
     */
    public function addEvents(array $events)
    {
        self::sortByCreation($events);;

        foreach($events as $event) {
            $this->addEvent($event);
        }
    }

    /**
     * @param Event|TrainingEvent $event
     * @return void
     */
    public function addEvent($event)
    {
        switch($event->getAction()) {
            case Event::ACTION_CREATE:
                $this->addCreateEvent($event);
                break;
            case Event::ACTION_EDIT:
                $this->addEditEvent($event);
                break;
            case Event::ACTION_COMPLETE:
                $this->addCompleteEvent($event);
                break;
            case Event::ACTION_DELETE:
                $this->addDeleteEvent($event);
                break;
            case 'disable': // Not sure when this happens, but some users have it.
                break;
            default:
                throw new \LogicException("Unsupported event action '{$event->getAction()}'");
        }
    }

    /**
     * @param DateTime $dateTime
     * @return EventInternal[]
     */
    public function getAll(): array {
        /** @var EventInternal[] $results */
        $results = [];
        $tokenToEvent = [];

        foreach($this->recurringEvents->toArray() as $event) {
            $eventInternal = new EventInternal($event);
            $tokenToEvent[$event->getEventToken()] = $eventInternal;
            $results[] = $eventInternal;
        }

        foreach($this->events->toArray() as $event) {
            if (!array_key_exists($event->getEventToken(), $tokenToEvent)) {
                if (!$event->isDeleteAction()) {
                    $eventInternal = new EventInternal($event);
                    $tokenToEvent[$event->getEventToken()] = $eventInternal;
                    $results[] = $eventInternal;
                }
                continue;
            }

            if ($event->isDeleteAction()) {
                Collections::removeWhere($results, function (EventInternal $existingEvent) use ($event) {
                    return $existingEvent->getEvent()->getEventToken() === $event->getEventToken();
                });
                unset($tokenToEvent[$event->getToken()]);
                continue;
            }

            $existing = $tokenToEvent[$event->getEventToken()];

            if ($existing->getEvent()->isRecurring()) {
                $existing->setSourceRecurring($existing->getEvent());
                $existing->setEvent($event);
            } else {
                $existing->setEvent($event);
            }
        }

        // Sort
        // * scheduled first, then todo
        // * scheduled - sort by time only, ignore date
        usort($results, function(EventInternal $internalA, EventInternal $internalB) {
            $a = $internalA->getEvent();
            $b = $internalB->getEvent();

            if ($a->isScheduled() && !$b->isScheduled()) {
                return -1;
            }

            if (!$a->isScheduled() && $b->isScheduled()) {
                return 1;
            }

            return $a->secondsSinceStart() - $b->secondsSinceStart();
        });

        return $results;
    }

    /**
     * @param DateTime $dateTime
     * @return EventInternal[]
     */
    public function getForDate(DateTime $dateTime): array
    {
        /** @var EventInternal[] $results */
        $results = [];
        $tokenToEvent = [];

        foreach($this->recurringEvents->toArray() as $event) {
            if (!$event->coversDate($dateTime)) {
                continue;
            }

            $eventInternal = new EventInternal($event);
            $tokenToEvent[$event->getEventToken()] = $eventInternal;
            $results[] = $eventInternal;
        }

        foreach($this->events->toArray() as $event) {
            if (!$event->coversDate($dateTime)) {
                continue;
            }

            if (!array_key_exists($event->getEventToken(), $tokenToEvent)) {
                if (!$event->isDeleteAction()) {
                    $eventInternal = new EventInternal($event);
                    $tokenToEvent[$event->getEventToken()] = $eventInternal;
                    $results[] = $eventInternal;
                }
                continue;
            }

            if ($event->isDeleteAction()) {
                Collections::removeWhere($results, function (EventInternal $existingEvent) use ($event) {
                    return $existingEvent->getEvent()->getEventToken() === $event->getEventToken();
                });
                unset($tokenToEvent[$event->getToken()]);
                continue;
            }

            $existing = $tokenToEvent[$event->getEventToken()];

            if ($existing->getEvent()->isRecurring()) {
                $existing->setSourceRecurring($existing->getEvent());
                $existing->setEvent($event);
            } else {
                $existing->setEvent($event);
            }
        }

        // Sort
        // * scheduled first, then todo
        // * scheduled - sort by time only, ignore date
        usort($results, function(EventInternal $internalA, EventInternal $internalB) {
            $a = $internalA->getEvent();
            $b = $internalB->getEvent();

            if ($a->isScheduled() && !$b->isScheduled()) {
                return -1;
            }

            if (!$a->isScheduled() && $b->isScheduled()) {
                return 1;
            }

            return $a->secondsSinceStart() - $b->secondsSinceStart();
        });

        return $results;
    }

    public function getForMonthKeyedByDay(DateTime $when): array
    {
        $result = [];

        $range = DateRange::monthFromDateTime($when);
        $generator = DateRange::stepThrough($range->getStart(), $range->getEnd(), new \DateInterval("P1D"));
        foreach ($generator as $date) {
            $key = $date->format("Y/n/j");
            $result[$key] = $this->getForDate($date);
        }

        return $result;
    }

    /**
     * Returns an array where each key is a date in yyyy/mm/dd format.
     * The value is an integer representing the number of events for that date.
     * This ignores any events that are "hidden" for that date.
     */
    public function getForMonthKeyedByDayCount(DateTime $when): array
    {
        $result = [];
        $dayEvents = $this->getForMonthKeyedByDay($when);

        foreach($dayEvents as $key => $events) {
            $count = 0;
            foreach($events as $dateEvent) {
                if (!$dateEvent->basedOnRecurringEvent()) {
                    $count++;
                } elseif (!$dateEvent->getEvent()->getRecurringHide()) {
                    $count++;
                }
            }

            $result[$key] = $count;
        }

        return $result;
    }
}