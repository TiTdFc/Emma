<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventFormType;
use App\Form\Model\EventModel;
use App\Repository\EventRepository;
use App\Utility\DateUtil;
use App\Utility\ElementReference;
use App\Utility\InteractionService;
use DateInterval;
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

            if ($event->getRecurringStartDate() === null) {
                $event->setRecurringStartDate($event->getEventDate());
            }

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
    public function edit(Request $request, EventRepository $eventRepository, int $eventId): Response
    {
        $event = $eventRepository->findOrException($eventId);

        $this->isAllowedOrException($event->getUser());

        $whenString = $request->query->get('when', 'now');
        $when = new DateTime($whenString);

        $model = EventModel::fromEvent($event);

        // When you view an event on the App, it always sets the date to the current date
        $model->setDate($when);

        $form = $this->createForm(EventFormType::class, $model);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $eventDateChanged = !DateUtil::isSameYearMonthDay($model->getDate(), $event->getEventDate());

            // If non-recurring event, and event date has changed, then delete previous event
            if (!$model->isRecurring() && $eventDateChanged) {
                $deleteCopy = $event->delete($event->getEventDate(), false);
                $this->persist($deleteCopy);
            } else if($model->isRecurring() && !$model->getModifyAllFutureEvents()) {
                // If recurring event, but edit not applied to future events, and event date has changed,
                // then add non-recurring "delete" event for original date (currentViewDate)

                $eventDateStartOfDay = $model->getDate()->format('n/j/Y');
                $currentViewDateStartOfDay = $when->format('n/j/Y');

                if ($eventDateStartOfDay != $currentViewDateStartOfDay) {
                    // If we are only deleting a single day's event, we need to set recurring to false
                    // If we are deleting all of a recurring event, we need to set recurring to true
                    $deleteCopy = $event->delete($when, false);
                    $this->persist($deleteCopy);
                }
            } else if($model->isRecurring() && $model->getModifyAllFutureEvents() && $model->getRepeat()->getEndRepeat() !== null) {
                // Handle changes to recurring event start and end dates
                // If recurring event and recurringEndDate has changed to be earlier, then delete difference

                $repeat = $model->getRepeat();
                $oldRecurringStartDate = $event->getRecurringStartDate();
                $oldRecurringEndDate = $event->getRecurringEndDate();
                $newRecurringEndDate = $repeat->getEndRepeat();

                if ($oldRecurringEndDate !== null) {
                    if ($newRecurringEndDate < $oldRecurringEndDate) {
                        // need to delete difference
                        if ($oldRecurringStartDate !== null) {
                            if($newRecurringEndDate < $oldRecurringStartDate) {
                                $newEvent = $this->saveDeletePreviousRecurringEvent($event, $oldRecurringStartDate, $oldRecurringEndDate);
                            } else {
                                $newEvent = $this->saveDeletePreviousRecurringEvent($event, $newRecurringEndDate, $oldRecurringEndDate);
                            }
                            if ($newEvent !== null) {
                                $this->persist($newEvent);
                            }
                        }
                    }
                } else {
                    // new stop repeat not forever, but old stop repeat is; delete difference
                    $newEvent = $this->saveDeletePreviousRecurringEvent($event, $newRecurringEndDate,null);
                    if ($newEvent !== null) {
                        $this->persist($newEvent);
                    }
                }
            }

            $copy = $event->copy();
            $copy->setAction(Event::ACTION_EDIT);
            $model->updateEvent($copy);
            
            if (!$model->isRecurring()) {
                $copy->setRecurring(false);
            } else {
                $copy->setRecurring($model->getModifyAllFutureEvents());
            }

            $this->persist($copy, true);

            $dateFormatted = $when->format('Y-n-j');
            // If the event date was changed, use that to return back to home page
            if ($eventDateChanged) {
                $dateFormatted = $model->getDate()->format('Y-n-j');
            }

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

    public function saveDeletePreviousRecurringEvent(Event $event, DateTime $afterDate, ?DateTime $endDate) {
        // Add "delete" recurring event from (afterDate + 1day) to endDate, if afterDate before endDate.
        // Save to db/server.
        if ($endDate !== null && ($endDate <= $afterDate)) {
            return null;
        }

        $startDate = $afterDate->add(new DateInterval('P1D'));
        $copy = $event->delete(new DateTime(), true);
        $copy->setEventDate($startDate);
        $copy->setRecurringStartDate($startDate);
        $copy->setRecurringEndDate($endDate);
        $copy->setCompleted(false);

        return $copy;
    }
}
