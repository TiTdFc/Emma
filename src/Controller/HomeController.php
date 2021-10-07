<?php

namespace App\Controller;

use App\Buttons\ButtonService;
use App\Entity\Event;
use App\Form\DateInputFormType;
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
        FormFactoryInterface $formFactory,
        ButtonService $buttonService): Response
	{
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
				'navs' => $buttonService->createNavigationButtons(ButtonService::BUTTON_HOME),
				'others' => [$buttonService->createHelpButton()],
				'items' => []
            )
        );
	}

    /**
     * @Route("/home2", name="home2")
     */
    public function home2(
        Request $request,
        FormFactoryInterface $formFactory): Response
    {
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
            'views/day-view-2.html.twig',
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
        FormFactoryInterface $formFactory,
        ButtonService $buttonService): Response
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

		// navigation buttons:
        $navigationButtons = $buttonService->createNavigationButtons(ButtonService::BUTTON_CALENDAR);
        if ($clientDate->allDateFieldsSet()) {
            $calendarButton = $buttonService->findButtonByName(ButtonService::BUTTON_CALENDAR, $navigationButtons);
            if (null === $calendarButton) {
                throw new BadRequestException('Unable to generate buttons', 500);
            }

            // Add the y/m/d query parameter to the route. This was done earlier, so keeping it the same.
            $calendarButton->address = $this->generateUrl('calendar', [
                'y' => $clientDate->y,
                'm' => $clientDate->m,
                'd' => $clientDate->d
            ]);
        }
		
		// other buttons: - comment left from previous code.
		/*
		array_push($buttons->others, new ButtonItem(
			'profile',
			''));
		*/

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
				'navs' => $navigationButtons,
				'others' => [$buttonService->createHelpButton()],
				'items' => []
            )
        );
	}

    /**
     * @Route("/calendar2", name="calendar2")
     */
    public function calendar2(
        Request $request,
        FormFactoryInterface $formFactory,
        ButtonService $buttonService): Response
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
            'views/calendar-view-2.html.twig',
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
		// other buttons: comment left from earlier code
		/*
		array_push($buttons->others, new ButtonItem(
			'profile',
			''));
		*/
		
		return $this->render(
			'views/health-view.html.twig',
			array(
				'navs' => $buttonService->createNavigationButtons(ButtonService::BUTTON_HEALTH),
				'others' => [$buttonService->createHelpButton()],
				'items' => []
            )
        );
	}

    /**
     * @Route("/health2", name="health2")
     *
     * @return Response
     */
    public function health2()
    {
        return $this->render('views/health-view-2.html.twig');
    }
	
	/**
	 * @Route("/notes", name="notes")
	 *
	 * @return Response
	 */
	public function notes(ButtonService $buttonService)
	{
		// other buttons: comment left from earlier code
		/*
		array_push($buttons->others, new ButtonItem(
			'profile',
			''));
		*/
		
		return $this->render(
			'views/notes-view.html.twig',
			array(
				'navs' => $buttonService->createNavigationButtons(ButtonService::BUTTON_NOTES),
				'others' => [$buttonService->createHelpButton()],
				'items' => []
            )
        );
	}

    /**
     * @Route("/notes2", name="notes2")
     *
     * @return Response
     */
    public function notes2()
    {
        return $this->render(
            'views/notes-view-2.html.twig'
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
	 * @return Response
	 */
	public function timeline($year, $month, $day): Response
	{
		$datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;

		$user = $this->getUser();
		$allEvents = $user->getEvents();
		$events = EventsFilter::filtered($allEvents, $datestring);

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
	public function todos($year, $month, $day): Response
	{
		$datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;
		
		$user = $this->getUser();
		$allEvents = $user->getEvents();
		$events = EventsFilter::filtered($allEvents, $datestring);
		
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
