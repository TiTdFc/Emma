<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\EventRepository;
use App\Repository\UserRepository;
use App\Utility\MedicationDay;
use DateTime;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminEventController extends BaseController
{
    /**
     * @Route("/admin/user/{userId}/events/day/medication", name="app_admin_event_medication_day")
     */
    public function medicationForDay(
        Request $request,
        int $userId,
        UserRepository $userRepository,
        EventRepository $eventRepository): Response
    {
        $user = $userRepository->findOrException($userId);
        $when = new DateTime();

        $whenQuery = $request->get('date');
        if (null !== $whenQuery) {
            $when = new DateTime($whenQuery);
        }

        $medicationForDay = new MedicationDay($when);
        $events = $eventRepository->getMedicationsForDay($user, $when);
        foreach($events as $event) {
            $medicationForDay->addEvent($event);
        }

        return $this->render('admin/medication-day.html.twig', [
            'user' => $user,
            'when' => $when,
            'events' => $events,
            'medication' => $medicationForDay
        ]);
    }
}