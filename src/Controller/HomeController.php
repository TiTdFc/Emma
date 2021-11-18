<?php

namespace App\Controller;

use App\Buttons\ButtonService;
use App\Entity\AccessLog;
use App\Entity\Event;
use App\Form\DateInputFormType;
use App\Repository\EventRepository;
use App\Utility\EventsFilter;

use App\Entity\EventDate;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Utility\ButtonItem;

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

        return $this->render(
            'views/day-view.html.twig',
            array(
                'clientDate' => $clientDate,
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
	 * @Route("/health", name="health")
	 *
	 * @return Response
	 */
	public function health(ButtonService $buttonService)
	{
        return $this->render('views/health-view.html.twig');
	}
	
	/**
	 * @Route("/notes", name="notes")
	 *
	 * @return Response
	 */
	public function notes(ButtonService $buttonService)
	{
        return $this->render('views/notes-view.html.twig');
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
	public function timeline(EventRepository $eventRepository, $year, $month, $day): Response
	{
		$datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;

        $when = new \DateTime($year . '-' . $month . '-' . $day);
		$user = $this->getUser();

        $allEvents = $eventRepository->findForUserForEventDate($user, $when);

        $events = EventsFilter::leaveNewest($allEvents);
		$events = EventsFilter::filtered($events, $datestring);

        /** @var Event[] $relevantEvents */
		$relevantEvents = [];

		foreach ($events as $event)
		{
			if ($event->hasStartTime() && $event->hasEndTime())
			{
                $relevantEvents[] = $event;
			}
		}
		
		return $this->render(
			'views/timeline-view.html.twig',
			array(
				'events' => $relevantEvents,
				'year' => $year,
				'month' => $month,
				'day' => $day
            )
        );
	}

	/**
	 * @Route("/todos/{year}/{month}/{day}", name="todos")
	 */
	public function todos(EventRepository $eventRepository, $year, $month, $day): Response
	{
		$datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;

        $when = new \DateTime($year . '-' . $month . '-' . $day);
        $user = $this->getUser();

        $allEvents = $eventRepository->findForUserForEventDate($user, $when);

        $events = EventsFilter::leaveNewest($allEvents);
		$events = EventsFilter::filtered($events, $datestring);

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
}
