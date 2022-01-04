<?php

namespace App\Controller;

use App\Api\ApiEvent;
use App\Buttons\ButtonService;
use App\Entity\AccessLog;
use App\Form\DateInputFormType;
use App\Repository\EventRepository;
use App\Utility\Collections;
use App\Utility\DateUtil;
use App\Utility\EventService;
use App\Utility\EventsFilter;
use App\Entity\EventDate;
use DateTime;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Utility\ButtonItem;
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
        FormFactoryInterface $formFactory): Response
	{
        if ($this->getUser()->getUserIdentifier()) {
            $em = $this->getDoctrine()->getManager();

            $accessLog = new AccessLog();
            $accessLog->setUserId($this->getUser()->getId());
            $accessLog->setDescription("Login: " . $this->getUser()->getUserIdentifier());

            $em->persist($accessLog);
            $em->flush();
        }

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
            ]
        );

        $form->handleRequest($request);
        if ($form->isSubmitted() && !$form->isValid()) {
            throw new BadRequestException('Bad data', 400);
        }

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
        FormFactoryInterface $formFactory): Response
	{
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
	 * @Route("/day/{year}/{month}/{day}", name="day_view")
	 * @return Response
	 */
	public function dateView(ButtonService $buttonService, int $year, int $month, int $day)
	{
        $clientDate = new EventDate($year, $month, $day);
        $clientDate->set = true;

		return $this->render(
			'views/day-view.html.twig',
			array(
                'clientDate' => $clientDate,
				'navs' => $buttonService->createNavigationButtons(),
				'others' => [$buttonService->createHelpButton()],
				'items' => []
            )
        );
	}

    /**
     * @Route("/timeline/{year}/{month}/{day}", name="timeline")
     * @throws \Exception
     */
	public function timeline(EventService $eventService, $year, $month, $day): Response
	{
        $when = new DateTime($year . '-' . $month . '-' . $day);
        $events = $eventService->findForUserDate($this->getUser(), $when);
        $events = EventsFilter::leaveNewest($events);
		$events = EventsFilter::leaveHasStartAndEnd($events);

		return $this->render(
			'views/timeline-view.html.twig',
			array(
				'events' => $events,
				'year' => $year,
				'month' => $month,
				'day' => $day
            )
        );
	}

	/**
	 * @Route("/todos/{year}/{month}/{day}", name="todos")
	 */
	public function todos(EventService $eventService, $year, $month, $day): Response
	{
        $when = new DateTime($year . '-' . $month . '-' . $day);
        $events = $eventService->findForUserDate($this->getUser(), $when);

        return $this->render(
			'views/todo-list.html.twig',
			array(
				'events' => $events,
				'year' => $year,
				'month' => $month,
				'day' => $day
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
}
