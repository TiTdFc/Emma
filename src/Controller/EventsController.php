<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventFormType;
use App\Form\Model\EventModel;
use App\Repository\EventRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class ViewsController
 * @package App\Controller
 * @Route("/events")
 */
class EventsController extends BaseController
{
    /**
     * @Route("/create", name="create_event")
     */
    public function create(Request $request): Response
    {
        $whenString = $request->query->get('when', 'now');
        $when = new DateTime($whenString);

        $model = new EventModel($when);
        $form = $this->createForm(EventFormType::class, $model);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $event = new Event($this->getUser());
            $model->updateEvent($event);

            $this->persistAndFlush($event);

            $dateFormatted = $model->getDate()->format('Y-n-j');
            return $this->redirectToRoute('home', ['when' => $dateFormatted]);
        }

        return $this->renderForm('events/create-event.html.twig', [
            'form' => $form,
            'model' => $model,
            'action' => 'create'
        ]);
    }

    /**
     * @Route("/edit/{eventId}", name="edit_event")
     */
    public function edit(Request $request, EventRepository $eventRepository, int $eventId): Response
    {
        $whenString = $request->query->get('when', 'now');
        $when = new DateTime($whenString);

        $event = $eventRepository->findOrException($eventId);

        $model = EventModel::fromEvent($event);
        $form = $this->createForm(EventFormType::class, $model);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $event = $event->copy();
            $event->setAction(Event::ACTION_EDIT);

            // If the event date was changed, use that to return back to home page
            if ($model->getDate()->format('Y-n-j') !== $event->getEventDate()->format('Y-n-j')) {
                $when = $model->getDate();
            }

            $model->updateEvent($event);

            $this->persistAndFlush($event);

            $dateFormatted = $when->format('Y-n-j');
            return $this->redirectToRoute('home', ['when' => $dateFormatted]);
        }

        return $this->renderForm('events/create-event.html.twig', [
            'form' => $form,
            'model' => $model,
            'action' => 'edit'
        ]);
    }

	/**
	 * @Route("/delete", name="delete_event", methods={"POST"})
	 */
	public function delete(EntityManagerInterface $entityManager, EventRepository $eventRepository): Response
	{
        $eventId = $_POST["deleteEventId"];
        $eventDate = $_POST["deleteEventDate"];

        $event = $eventRepository->findOrException($eventId);

        $deleteEvent = $event->delete();

        $entityManager->persist($deleteEvent);
        $entityManager->flush();

		return $this->redirectToRoute('home', ['when' => $eventDate]);
	}

    /**
     * @Route("/json/{eventId}/complete", name="json_complete_event", methods={"POST"})
     */
    public function jsonComplete(
        Request $request,
        int $eventId,
        EntityManagerInterface $entityManager,
        EventRepository $eventRepository): Response
    {
        $event = $eventRepository->findOrException($eventId);
        if ($event->getIsHealthTrack() && $event->isCompleted()) {
            return new JsonResponse(null, Response::HTTP_BAD_REQUEST);
        }

        $healthTrackData = $request->request->get('data');
        $when = $request->request->get('when', 'now');
        $when = new DateTime($when);
        $copy = $event->complete($healthTrackData, $when);

        $entityManager->persist($copy);
        $entityManager->flush();

        return new JsonResponse();
    }
}
