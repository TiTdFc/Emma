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
        $datestring = $when->format('Y-n-j') . ' 00:00:00' ;

        $allEvents = $this->eventRepository->findForUserForEventDateOrRecurring($user, $when);

        $events = EventsFilter::leaveNewest($allEvents);
        $events = EventsFilter::filtered($events, $datestring);

        return $events;
    }
}