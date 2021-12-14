<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;
use App\Entity\User;
use App\Repository\EventRepository;
use DateTime;

class EventService
{
    /**
     * @var EventRepository
     */
    private $eventRepository;

    public function __construct(EventRepository $eventRepository)
    {
        $this->eventRepository = $eventRepository;
    }

    /**
     * @param User $user
     * @param DateTime $when
     * @return Event[]
     */
    public function findForUserDate(User $user, DateTime $when)
    {
        $datestring = $when->format('Y-n-j') . ' 00:00:00';

        $events = $this->eventRepository->findForUserForEventDateOrRecurring($user, $when);

        // Update medication events that are recurring. They won't have the current event date which causes
        // issues in the filtering logic below. We set it to "when" because if they're here, that means they are recurring
        foreach($events as $event) {
            if ($event->getHealthTrackType() === Event::TRACK_TYPE_MEDICATION && !$event->isCompleteAction()) {
                $event->setEventDate($when);
            }
        }

        $events = EventsFilter::leaveNewestByTokenAndDateUsingId($events);

        // Here we filter out any medications that aren't supposed to be here.
        // They are "recurring" so they get into the list. We do want the recurring medications
        // but not any that have been completed on other days.
        $result = [];
        foreach($events as $event) {
            if ( $event->isCompleteAction() &&
                 !DateUtil::isSameYearMonthDay($event->getEventDate(), $when) ) {

                continue;
            }

            $result[] = $event;
        }

        $events = $result;
        $events = EventsFilter::filtered($events, $datestring);

        return $events;
    }
}