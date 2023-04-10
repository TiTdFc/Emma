<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventFormType;
use App\Form\Model\EventModel;
use App\Repository\EventRepository;
use App\Utility\ElementReference;
use App\Utility\InteractionService;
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
    public function create(Request $request, InteractionService $interactionService): Response
    {
        $whenString = $request->query->get('when', 'now');
        $when = new DateTime($whenString);

        $model = new EventModel($when);
        $form = $this->createForm(EventFormType::class, $model);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $event = new Event($this->getUser());
            $model->updateEvent($event);

            $this->persist($event, true);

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
    public function edit(
        Request $request,
        InteractionService $interactionService,
        EventRepository $eventRepository,
        int $eventId): Response
    {
        $event = $eventRepository->findOrException($eventId);

        $this->isAllowedOrException($event->getUser());

        $tap = $interactionService->tapWeb($this->getUser(), ElementReference::buttonEditEntryEventSave);
        $this->persist($tap, true);

        $whenString = $request->query->get('when', 'now');
        $when = new DateTime($whenString);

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

            $this->persist($event, true);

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
	public function delete(Request $request, EntityManagerInterface $entityManager, EventRepository $eventRepository): Response
	{
        $eventId = $_POST["deleteEventId"];
        $eventDate = $_POST["deleteEventDate"];
        $allFutureEvents = $request->request->get("deleteAllFutureEvents") === "true";
        $when = new DateTime($eventDate);

        $event = $eventRepository->findOrException($eventId);

        $this->isAllowedOrException($event->getUser());

        $deleteEvent = $event->delete($when, $allFutureEvents);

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
        InteractionService $interactionService,
        EventRepository $eventRepository): Response
    {
        $event = $eventRepository->findOrException($eventId);

        $this->isAllowedOrException($event->getUser());

        if ($event->getIsHealthTrack()) {
            $tap = $interactionService->tapWeb($this->getUser(), ElementReference::checkboxCheckHealthTrackingEvent);
            $this->persist($tap);

            if ($event->isCompleted()) {
                $this->flush();
                return new JsonResponse(null, Response::HTTP_BAD_REQUEST);
            }
        } else {
            $tap = $interactionService->tapWeb($this->getUser(), ElementReference::checkboxCheckGenericEvent);
            $this->persist($tap);
        }

        $healthTrackData = $request->request->get('data');
        $when = $request->request->get('when', 'now');
        $when = new DateTime($when);
        $copy = $event->complete($healthTrackData, $when);

        $this->persist($copy, true);

        return new JsonResponse();
    }
}
