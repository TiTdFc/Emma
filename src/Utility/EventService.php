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
     * @return EventInternal[]
     */
    public function findForUserDate(User $user, DateTime $when)
    {
        $events = $this->eventRepository->findForUserForEventDateOrRecurring($user, $when);

        $eventCollection = new EventCollection($events);

        return $eventCollection->getForDate($when);
    }
}