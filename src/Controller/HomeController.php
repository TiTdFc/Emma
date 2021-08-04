<?php

namespace App\Controller;

use App\Entity\ClientDate;
use App\Entity\Event;
use App\Utility\TimeSpec;
use App\Utility\EventsFilter;

use App\Entity\Page;
use App\Entity\EventDate;
use App\Entity\Buttons;
use App\Entity\TimedEvent;
use App\Entity\ToDoEvent;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
class HomeController extends AbstractController
{
	/**
	 * @Route("/", name="home")
	 *
	 * @return Response
	 */
	public function home()
	{
		$hasYear = array_key_exists('y', $_GET);
		$hasMonth = array_key_exists('m', $_GET);
		$hasDay = array_key_exists('d', $_GET);
		$hasClientDate = ($hasYear && $hasMonth && $hasDay);
		
		$clientDate = new ClientDate();
		
		if ($hasClientDate)
		{
			$y = $_GET['y'];
			$m = $_GET['m'];
			$d = $_GET['d'];

			$clientDate->set = true;
			$clientDate->y = $y;
			$clientDate->m = $m;
			$clientDate->d = $d;
		}
		else
		{
			$clientDate->set = false;
		}
		
		$buttons = new Buttons();
		$buttons->items = array();
		$buttons->navs = array();
		$buttons->others = array();
		
		// navigation buttons:
		
		array_push($buttons->navs, new ButtonItem(
			'home',
			'TODAY',
			'/',
			false));
		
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
				'clientDate' => $clientDate,
				'navs' => $buttons->navs,
				'others' => $buttons->others,
				'items' => $buttons->items));
	}
	
	/**
	 * @Route("/frame/wrapper", name="frame_wrapper")
	 *
	 * @return Response
	 */
	public function frameWrapper()
	{
		return $this->render(
			'views/wrapper-view.html.twig',
			array());
	}
	
	/**
	 * @Route("/frame/content", name="frame_content")
	 *
	 * @return Response
	 */
	public function frameContent()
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
			'views/frame-view.html.twig',
			array(
				'navs' => $buttons->navs,
				'others' => $buttons->others,
				'items' => $buttons->items));
	}
	
	/**
	 * @Route("/calendar", name="calendar")
	 *
	 * @return Response
	 */
	public function calendar()
	{
		$buttons = new Buttons();
		$buttons->items = array();
		$buttons->navs = array();
		$buttons->others = array();
		
		$suffix = '';
		$y = '';
		$m = '';
		$d = '';
		
		$hasYear = array_key_exists('y', $_GET);
		$hasMonth = array_key_exists('m', $_GET);
		$hasDay = array_key_exists('d', $_GET);
		$hasClientDate = ($hasYear && $hasMonth && $hasDay);
		
		$specifiedDate = new EventDate();
		
		if ($hasClientDate)
		{
			$y = $_GET['y'];
			$m = $_GET['m'];
			$d = $_GET['d'];
			$suffix = '?y=' . $y . '&m=' . $m .'&d=' . $d;
			
			$specifiedDate->y = $y;
			$specifiedDate->m = $m;
			$specifiedDate->d = $d;
		}
		
		
		// navigation buttons:
		
		array_push($buttons->navs, new ButtonItem(
			'home',
			'TODAY',
			'/',
			true));
		
		array_push($buttons->navs, new ButtonItem(
			'calendar',
			'CALENDAR',
			'/calendar' . $suffix,
			false));
		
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

		$eventDates = array();
		
		if (true)
		{
			$doctrine = $this->getDoctrine();
			
			$em = $doctrine->getManager();
			
			$eventsRepo = $doctrine->getRepository(Event::class);
			
			$user = $this->getUser();
			
			$participantId = $user->getId();
			
			$eventsCriteria =
				array(
					'participantId' => $participantId);
			
			$events =
				$eventsRepo->findBy(
					$eventsCriteria);
			
			foreach ($events as $event)
			{
				$eventDateField = $event->getEventDate();
				
				$eventDate = new EventDate();
				
				$eventDate->y = $eventDateField->format('Y');
				$eventDate->m = $eventDateField->format('n');
				$eventDate->d = $eventDateField->format('j');
				
				array_push($eventDates, $eventDate);
			}
		}

		return $this->render(
			'views/calendar-view.html.twig',
			array(
				'isDateSpecified' => $hasClientDate,
				'specifiedDate' => $specifiedDate,
				'eventDates' => $eventDates,
				'navs' => $buttons->navs,
				'others' => $buttons->others,
				'items' => $buttons->items));
	}
	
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
		
		$eventsRepo = $doctrine->getRepository(Event::class);
		
		$user = $this->getUser();
		
		$participantId = $user->getId();
		
		$eventsCriteria =
			array(
				'participantId' => $participantId);
		
		$allEvents =
			$eventsRepo->findBy(
				$eventsCriteria);
		
		$events = EventsFilter::filtered($allEvents, $datestring);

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

		$eventsRepo = $doctrine->getRepository(Event::class);

		$user = $this->getUser();
		
		$participantId = $user->getId();
		
		$eventsCriteria =
			array(
				'participantId' => $participantId);
		
		$allEvents =
			$eventsRepo->findBy(
				$eventsCriteria);
		
		$events = EventsFilter::filtered($allEvents, $datestring);
		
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
