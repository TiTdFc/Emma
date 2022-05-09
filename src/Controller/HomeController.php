<?php

namespace App\Controller;

use App\Api\ApiEvent;
use App\Entity\Buttons;
use App\Entity\TimedEvent;
use App\Entity\ToDoEvent;
use App\Entity\TrainingEvent;
use App\Form\DateInputFormType;
use App\Utility\AccessLogTracker;
use App\Utility\ButtonItem;
use App\Utility\Collections;
use App\Utility\DateUtil;
use App\Utility\ElementReference;
use App\Utility\EventService;
use App\Utility\EventsFilter;
use App\Utility\TrainingEventsFilter;
use App\Entity\EventDate;
use App\Utility\InteractionService;
use App\Utility\TimeSpec;
use DateTime;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\RouterInterface;

/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 9/22/20
 * Time: 2:47 PM
 */

/**
 * Class HomeController
 * @package App\Controller
 * @Route("/")
 */
class HomeController extends BaseController
{
	/**
	 * @Route("/", name="home")
	 */
	public function home(
        Request $request,
        InteractionService $interactionService,
        FormFactoryInterface $formFactory): Response
	{
        // Note: we don't do this in the AppCustomAuthenticator because we always want to redirect admin
        // users to admin_home if they somehow go to the home route. An admin should not be able to go to the regular home route.
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute("admin_home");
        }

        $whenString = $request->query->get('when');
        if (null !== $whenString) {
            $now = new DateTime($whenString);
        } else {
            $now = DateUtil::dateTimeWithTimezoneOffset(new DateTime(), $this->getUser()->getRegisteredUtcOffset());
        }

        $clientDate = EventDate::fromDateTime($now);
        $form = $formFactory->createNamed(
            '',
            DateInputFormType::class,
            $clientDate, [
                'method' => 'GET',
                'csrf_protection' => false,
                'allow_extra_fields' => true
            ]
        );

        $form->handleRequest($request);
        if ($form->isSubmitted() && !$form->isValid()) {
            throw new BadRequestException('Bad data', Response::HTTP_BAD_REQUEST);
        }

        $interaction = $interactionService->presentWeb($this->getUser(), ElementReference::viewMainToday);
        $this->persist($interaction, true);

        $when = DateUtil::dateTimeWithTimezoneOffset($clientDate->toDateTime(), $this->getUser()->getRegisteredUtcOffset());
        return $this->render(
            'views/day-view.html.twig',
            array(
                'clientDate' => $clientDate,
                'when' => $when,
            )
        );
	}

	/**
	 * @Route("/calendar", name="calendar")
	 */
	public function calendar(
        Request $request,
        InteractionService $interactionService,
        FormFactoryInterface $formFactory): Response
	{
        $tap = $interactionService->tapWeb($this->getUser(), ElementReference::buttonMainCalendar);
        $this->persist($tap, true);

        $clientDate = new EventDate();
        $form = $formFactory->createNamed(
            '',
            DateInputFormType::class,
            $clientDate, [
                'method' => 'GET',
                'csrf_protection' => false,
            ]
        );

        $form->handleRequest($request);
        if ($form->isSubmitted() && !$form->isValid()) {
            throw new BadRequestException('Bad data', 400);
        }

        $user = $this->getUser();
        $eventDates = array();
        foreach ($user->getEvents() as $event)
        {
            $eventDate = EventDate::fromDateTime($event->getEventDate());
            array_push($eventDates, $eventDate);
        }

        $interaction = $interactionService->presentWeb($this->getUser(), ElementReference::viewMainCalendar);
        $this->persist($interaction, true);

        return $this->render(
            'views/calendar-view.html.twig',
            array(
                'isDateSpecified' => $clientDate->allDateFieldsSet(),
                'specifiedDate' => $clientDate,
                'eventDates' => $eventDates,
            )
        );
	}

    /**
     * @Route("/json/timeline", name="json_timeline")
     */
    public function partialTimeline(Request $request, EventService $eventService, RouterInterface $router): Response
    {
        $whenString = $request->query->get('when');
        $when = new DateTime($whenString);

        $eventInternals = $eventService->findForUserDate($this->getUser(), $when);
        $events = Collections::pluck($eventInternals, 'event');
        $events = EventsFilter::leaveHasStartAndEnd($events);

        $apiEvents = ApiEvent::fromEntities($events, $router);

        return $this->json($apiEvents);
    }

    /**
     * @Route("/partial/todos", name="partial_todos")
     */
    public function partialTodos(Request $request, EventService $eventService): Response
    {
        $whenString = $request->query->get('when');
        $when = new DateTime($whenString);

        $eventInternals = $eventService->findForUserDate($this->getUser(), $when);

        return $this->render(
            'views/_todo_item_list.html.twig',
            [
                'eventInternals' => $eventInternals,
            ]
        );
    }


    /** Added from dmndod  */

    /**
     * @Route("/health", name="health")
     *
     * @return Response
     */
    public function health()
    {
        $buttons = new Buttons();
        $buttons->items = array();
        $buttons->navs = array();
        $buttons->others = array();

        // navigation buttons:

        array_push($buttons->navs, new ButtonItem(
            'home',
            'TODAY',
            '/',
            true));

        array_push($buttons->navs, new ButtonItem(
            'calendar',
            'CALENDAR',
            '/calendar',
            true));

        array_push($buttons->navs, new ButtonItem(
            'heart-icon',
            'HEALTH',
            '/health',
            false));

        array_push($buttons->navs, new ButtonItem(
            'note',
            'NOTES',
            '/notes',
            true));

        // other buttons:
        /*
        array_push($buttons->others, new ButtonItem(
            'profile',
            ''));
        */
        array_push($buttons->others, new ButtonItem(
            'circle-question',
            '',
            '/help',
            true));

        return $this->render(
            'views/health-view.html.twig',
            array(
                'navs' => $buttons->navs,
                'others' => $buttons->others,
                'items' => $buttons->items));
    }

    /**
     * @Route("/notes", name="notes")
     *
     * @return Response
     */
    public function notes()
    {
        $buttons = new Buttons();
        $buttons->items = array();
        $buttons->navs = array();
        $buttons->others = array();

        // navigation buttons:

        array_push($buttons->navs, new ButtonItem(
            'home',
            'TODAY',
            '/',
            true));

        array_push($buttons->navs, new ButtonItem(
            'calendar',
            'CALENDAR',
            '/calendar',
            true));

        array_push($buttons->navs, new ButtonItem(
            'heart-icon',
            'HEALTH',
            '/health',
            true));

        array_push($buttons->navs, new ButtonItem(
            'note',
            'NOTES',
            '/notes',
            false));

        // other buttons:
        /*
        array_push($buttons->others, new ButtonItem(
            'profile',
            ''));
        */
        array_push($buttons->others, new ButtonItem(
            'circle-question',
            '',
            '/help',
            true));

        return $this->render(
            'views/notes-view.html.twig',
            array(
                'navs' => $buttons->navs,
                'others' => $buttons->others,
                'items' => $buttons->items));
    }

    /**
     * @Route("/notes/list", name="notes_list")
     *
     * @return Response
     */
    public function listNotes()
    {
        $notes = array();

        // navigation buttons:

        array_push($notes, new ButtonItem(
            'home',
            'Note A',
            '/',
            true));

        array_push($notes, new ButtonItem(
            'calendar',
            'Note B',
            '/calendar',
            true));

        array_push($notes, new ButtonItem(
            'heart-icon',
            'Note C',
            '/health',
            true));

        return $this->render(
            'views/notes-list.html.twig',
            array('notes' => $notes));
    }

    /**
     * @Route("/folders/list", name="folders_list")
     *
     * @return Response
     */
    public function listFolders()
    {
        $notes = array();

        // navigation buttons:

        array_push($notes, new ButtonItem(
            'home',
            'Folder A',
            '/',
            true));

        array_push($notes, new ButtonItem(
            'calendar',
            'Folder B',
            '/calendar',
            true));

        array_push($notes, new ButtonItem(
            'heart-icon',
            'Folder C',
            '/health',
            true));

        return $this->render(
            'views/folders-list.html.twig',
            array('notes' => $notes));
    }

    /**
     * @Route("/help", name="help-view")
     *
     * @return Response
     */
    public function helpView()
    {
        return $this->render(
            'views/help-view.html.twig',
            array());
    }

    /**
     * @Route("/day/{year}/{month}/{day}", name="day_view")
     * @return Response
     */
    public function dateView($year, $month, $day)
    {
        $buttons = new Buttons();
        $buttons->items = array();
        $buttons->navs = array();
        $buttons->others = array();

        // navigation buttons:

        array_push($buttons->navs, new ButtonItem(
            'home',
            'TODAY',
            '/',
            true));

        array_push($buttons->navs, new ButtonItem(
            'calendar',
            'CALENDAR',
            '/calendar',
            true));

        array_push($buttons->navs, new ButtonItem(
            'heart-icon',
            'HEALTH',
            '/health',
            true));

        array_push($buttons->navs, new ButtonItem(
            'note',
            'NOTES',
            '/notes',
            true));

        array_push($buttons->others, new ButtonItem(
            'circle-question',
            '',
            '/help',
            true));

        return $this->render(
            'views/day-view.html.twig',
            array(
                'navs' => $buttons->navs,
                'others' => $buttons->others,
                'items' => $buttons->items));
    }

    /**
     * @Route("/timeline/{year}/{month}/{day}", name="timeline")
     * @return Response
     */
    public function timeline($year, $month, $day)
    {
        $datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;

        $relevantEvents = array();

        $doctrine = $this->getDoctrine();

        $eventsRepo = $doctrine->getRepository(TrainingEvent::class);

        $user = $this->getUser();

        $participantId = $user->getId();

        $eventsCriteria =
            array(
                'participantId' => $participantId);

        $allEvents =
            $eventsRepo->findBy(
                $eventsCriteria);

        $events = TrainingEventsFilter::filtered($allEvents, $datestring);

        foreach ($events as $event)
        {
            $eventDate = $event->getEventDate();
            $startTime = $event->getStartTime();
            $endTime = $event->getEndTime();
            $hasStart = ($startTime != NULL);
            $hasEnd = ($endTime != NULL);
            $hasTimes = ($hasStart && $hasEnd);

            if ($hasTimes)
            {
                $relevantEvent = new TimedEvent();
                $relevantEvent->start = ((int)$startTime->format('H') * 60) + (int)$startTime->format('i');
                $relevantEvent->end = ((int)$endTime->format('H') * 60) + (int)$endTime->format('i');
                $relevantEvent->title = $event->getTaskTitle();
                $relevantEvent->eventId = $event->getEventId();
                $relevantEvent->description = $event->getTaskDescription();
                $relevantEvent->eventDate = $eventDate->format(TimeSpec::longDateFormat);
                $relevantEvent->year = (int)$eventDate->format('Y');
                $relevantEvent->month = ((int)$eventDate->format('n') - 1);
                $relevantEvent->day = (int)$eventDate->format('j');

                array_push($relevantEvents, $relevantEvent);
            }
        }

        return $this->render(
            'views/timeline-view.html.twig',
            array(
                'events' => $relevantEvents,
                'year' => $year,
                'month' => $month,
                'day' => $day));
    }

    /**
     * @Route("/todos/{year}/{month}/{day}", name="todos")
     * @return Response
     */
    public function todos($year, $month, $day)
    {
        $datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;

        $relevantEvents = array();

        $doctrine = $this->getDoctrine();

        $eventsRepo = $doctrine->getRepository(TrainingEvent::class);

        $user = $this->getUser();

        $participantId = $user->getId();

        $eventsCriteria =
            array(
                'participantId' => $participantId);

        $allEvents =
            $eventsRepo->findBy(
                $eventsCriteria);

        $events = TrainingEventsFilter::filtered($allEvents, $datestring);

        foreach ($events as $event)
        {
            //echo $event->getEventId();

            $relevantEvent = new ToDoEvent();
            $relevantEvent->id = $event->getEventId();
            $relevantEvent->title = $event->getTaskTitle();
            $relevantEvent->description = $event->getTaskDescription();
            $relevantEvent->isHiPri = $event->getPriority();
            $relevantEvent->isHealthTrack = $event->getIsHealthTrack();
            $relevantEvent->isRepeating = $event->getRecurring();
            $startTime = $event->getStartTime();
            $endTime = $event->getEndTime();

            $eventDate = $event->getEventDate();
            $relevantEvent->eventDate = $eventDate->format(TimeSpec::longDateFormat);
            $relevantEvent->year = (int)$eventDate->format('Y');
            $relevantEvent->month = (int)$eventDate->format('n');
            $relevantEvent->day = (int)$eventDate->format('j');

            if ($startTime)
            {
                $relevantEvent->startTime = $startTime->format('g:ia');
            }

            if ($endTime)
            {
                $relevantEvent->endTime = $endTime->format('g:ia');
            }

            array_push($relevantEvents, $relevantEvent);
        }

        return $this->render(
            'views/todo-list.html.twig',
            array(
                'events' => $relevantEvents,
                'year' => $year,
                'month' => $month,
                'day' => $day));
    }

}
