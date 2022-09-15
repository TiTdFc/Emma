<?php

namespace App\Controller;

use App\Entity\ClientDate;
use App\Entity\TimedEvent;
use App\Entity\TrainingEvent;
use App\Entity\TrainingEventDate;
use App\Repository\TrainingEventRepository;
use App\Utility\ButtonItem;
use App\Entity\Buttons;
use App\Utility\EventCollection;
use App\Utility\EventInternal;
use App\Utility\EventsFilter;
use App\Utility\TrainingEventsFilter;
use App\Utility\GridCol;
use App\Utility\GridRow;
use App\Utility\GroupItem;
use App\Utility\RadioGrid;
use App\Utility\RadioGroup;
use App\Utility\TimeSpec;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class SkillsQuizController
 * @package App\Controller
 * @Route("/skills")
 */
class SkillsQuizController extends BaseController
{
    public const dirb = 'dateIntervalRadioButtons';

    /**
     * @Route("/", name="sq_home")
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
            'skills/day-view.html.twig',
            array(
				'clientDate' => $clientDate,
				'navs' => $buttons->navs,
				'others' => $buttons->others,
				'items' => $buttons->items));
	}
	
	/**
	 * @Route("/create", name="sq_create_event")
	 * @return Response
	 */
	// format: y=yyyy m=mm d=dd h=hh i=ii
	public function create()
	{
		$doctrine = $this->getDoctrine();
		
		$entityManager = $doctrine->getManager();
		
		$year =  $_GET['y'] ?? '2021';
		$month = $_GET['m'] ?? '6';
		$day = $_GET['d'] ?? '10';
		$hour = $_GET['h'] ?? '8';
		$minute = $_GET['i'] ?? '00';
		
		$kickoff =
			$year . '-' .
			$month . '-' .
			$day . ' ' .
			$hour . ':' .
			$minute . ':00';
		
		$initDate = $year . '-' . $month . '-' . $day;
		$nowTime = new TimeSpec($kickoff);
		$startTime = $nowTime->getNearestQuarter();
		$endTime = $startTime->getNextHour();
		
		$repeatTypeItems = array(
			new GroupItem('repeatTypeNone', 'None', 'none', true),
			new GroupItem('repeatTypeDay', 'Daily', 'day', false),
			new GroupItem('repeatTypeWeek', 'Weekly', 'week', false),
			new GroupItem('repeatTypeMonth', 'Monthly', 'month', false),
			new GroupItem('repeatTypeYear', 'Yearly', 'year', false));
		$repeatTypeGroup = new RadioGroup('repeatType', $repeatTypeItems);
		
		$repeatTypePopupItems = array(
			new GroupItem('repeatTypePopupDay', 'Daily', 'day', false),
			new GroupItem('repeatTypePopupWeek', 'Weekly', 'week', false),
			new GroupItem('repeatTypePopupMonth', 'Monthly', 'month', false),
			new GroupItem('repeatTypePopupYear', 'Yearly', 'year', false));
		$repeatTypePopupGroup = new RadioGroup('repeatTypePopup', $repeatTypePopupItems);
		
		$repeatPopUpCalendarHideItems = array(
			new GroupItem('calendarHideNo', 'NO', 'NO', true),
			new GroupItem('calendarHideYes', 'YES', 'YES', false));
		$repeatPopUpCalendarHideGroup = new RadioGroup('calendarHide', $repeatPopUpCalendarHideItems);
		
		$hiPriItems = array(
			new GroupItem('hiPriNo', 'NO', 'NO', true),
			new GroupItem('hiPriYes', 'YES', 'YES', false));
		$hiPriGroup = new RadioGroup('hiPri', $hiPriItems);
		
		$healthTrackItems = array(
			new GroupItem('healthTrackNo', 'NO', 'NO', true),
			new GroupItem('healthTrackYes', 'YES', 'YES', false));
		$healthTrackGroup = new RadioGroup('healthTrack', $healthTrackItems);
		
		$rsBeforeItems = array(
			new GroupItem('remindAtStart', 'At Event Start', 'atStart', false),
			new GroupItem('remindBefore', 'Before Event', 'beforeEvent', false));
		$rsBeforeGroup = new RadioGroup('eventOptions', $rsBeforeItems);
		
		// https://www.php.net/manual/en/dateinterval.construct.php
		
		// TODO: group all date-intervals under one UID so only one can be chosen:
		$dirbMinItems = array(
			new GroupItem('dirbMinTen', '10', 'PT10M', true),
			new GroupItem('dirbMinFifteen', '15', 'PT15M', false),
			new GroupItem('dirbMinThirty', '30', 'PT30M', false),
			new GroupItem('dirbMinFortyFive', '45', 'PT45M', false));
		$dirbMinGroup = new RadioGroup(self::dirb, $dirbMinItems);
		
		$dirbHourItems = array(
			new GroupItem('dirbHourOne', '1', 'PT1H', false),
			new GroupItem('dirbHourTwo', '2', 'PT2H', false),
			new GroupItem('dirbHourSix', '6', 'PT6H', false),
			new GroupItem('dirbHourTwelve', '12', 'PT12H', false));
		$dirbHourGroup = new RadioGroup(self::dirb, $dirbHourItems);
		
		$dirbDayItems = array(
			new GroupItem('dirbDayOne', '1', 'P1D', false),
			new GroupItem('dirbDayTwo', '2', 'P2D', false),
			new GroupItem('dirbDayThree', '3', 'P3D', false),
			new GroupItem('dirbDayFour', '4', 'P4D', false));
		$dirbDayGroup = new RadioGroup(self::dirb, $dirbDayItems);
		
		$dirbWeekItems = array(
			new GroupItem('dirbWeekOne', '1', 'P1W', false),
			new GroupItem('dirbWeekTwo', '2', 'P2W', false),
			new GroupItem('dirbWeekThree', '3', 'P3W', false),
			new GroupItem('dirbWeekFour', '4', 'P4W', false));
		$dirbWeekGroup = new RadioGroup(self::dirb, $dirbWeekItems);
		
		$repeatDays = array(
			new GroupItem('repeatDaysSu', 'Sun', '1', false),
			new GroupItem('repeatDaysMo', 'Mon', '1', false),
			new GroupItem('repeatDaysTu', 'Tue', '1', false),
			new GroupItem('repeatDaysWe', 'Wed', '1', false),
			new GroupItem('repeatDaysTh', 'Thu', '1', false),
			new GroupItem('repeatDaysFr', 'Fri', '1', false),
			new GroupItem('repeatDaysSa', 'Sat', '1', false));
		$repeatDaysGroup = new RadioGroup('repeatDays', $repeatDays);
		
		$reminderSpanItems = array(
			new GroupItem('reminderSpanNone', 'None', '1', false),
			new GroupItem('reminderSpanStart', 'Start Time', '1', true),
			new GroupItem('reminderSpanTen', '10 min', '1', false),
			new GroupItem('reminderSpanFifteen', '15 min', '1', false),
			new GroupItem('reminderSpanThirty', '30 min', '1', false),
			new GroupItem('reminderSpanSixty', '60 min', '1', false));
		$reminderSpansGroup = new RadioGroup('reminderSpans', $reminderSpanItems);
		
		$hourColumnsTop = array(
			new GridCol('hourCol1', '1', 1),
			new GridCol('hourCol2', '2', 2),
			new GridCol('hourCol3', '3', 3),
			new GridCol('hourCol4', '4', 4));
		$hourColumnsMid = array(
			new GridCol('hourCol5', '5', 5),
			new GridCol('hourCol6', '6', 6),
			new GridCol('hourCol7', '7', 7),
			new GridCol('hourCol8', '8', 8));
		$hourColumnsBot = array(
			new GridCol('hourCol9', '9', 9),
			new GridCol('hourCol10', '10', 10),
			new GridCol('hourCol11', '11', 11),
			new GridCol('hourCol12', '12', 12));
		$hourRows = array(
			new GridRow($hourColumnsTop),
			new GridRow($hourColumnsMid),
			new GridRow($hourColumnsBot));
		$hoursGroup = new RadioGrid('hoursGroup', $hourRows);
		
		$minuteColumnsTop = array(
			new GridCol('minuteCol1', '00', 0),
			new GridCol('minuteCol2', '05', 5),
			new GridCol('minuteCol3', '10', 10),
			new GridCol('minuteCol4', '15', 15));
		$minuteColumnsMid = array(
			new GridCol('minuteCol5', '20', 20),
			new GridCol('minuteCol6', '25', 25),
			new GridCol('minuteCol7', '30', 30),
			new GridCol('minuteCol8', '35', 35));
		$minuteColumnsBot = array(
			new GridCol('minuteCol9', '40', 40),
			new GridCol('minuteCol10', '45', 45),
			new GridCol('minuteCol11', '50', 50),
			new GridCol('minuteCol12', '55', 55));
		$minuteRows = array(
			new GridRow($minuteColumnsTop),
			new GridRow($minuteColumnsMid),
			new GridRow($minuteColumnsBot));
		$minutesGroup = new RadioGrid('minutesGroup', $minuteRows);
		
		$apItems = array(
			new GroupItem('apAM', 'AM', 'A', true),
			new GroupItem('apPM', 'PM', 'P', false));
		$apGroup = new RadioGroup('am_or_pm', $apItems);
		
		$eoItems = array(
			new GroupItem('eoNST', 'No Specified Time', '1', false),
			new GroupItem('eoHIP', 'High Priority', '1', false));
		$eoGroup = new RadioGroup('eventOptions', $eoItems);
		
		if ($_SERVER['REQUEST_METHOD'] == 'POST')
		{
			$nosTime = array_key_exists('nos-time', $_POST);
			$remNone = array_key_exists('reminderSpanNone', $_POST);
			
			// event-date
			$hasDate = array_key_exists('event-date', $_POST);

			// start-time
			$hasStartTime = array_key_exists('start-time', $_POST);
			
			// end-time
			$hasEndTime = array_key_exists('end-time', $_POST);
			
			$timeless = $nosTime || $remNone;
			
			$user = $this->getUser();
			
			$participantId = $user->getId();
			
			$event = new TrainingEvent();
			$event->setParticipantId($participantId);
			$event->setEventType('');
			$event->setNoSpecifiedTime($nosTime ? 1 : 0);
			$event->setRecurringFrequency('');

			foreach ($_POST as $key => $val)
			{
				switch ($key)
				{
					case 'event-date':
						{
							if (strlen($val) > 0)
							{
								$tsd = new TimeSpec($val, TimeSpec::dateFormat);
								
								$event->setEventDate($tsd->dateTime);
							}
							
							break;
						}
					case 'end-repeat-date':
						{
							if (strlen($val) > 0)
							{
								$tsd = new TimeSpec($val, TimeSpec::dateFormat);
								
								$event->setRecurringEndDate($tsd->dateTime);
							}
							
							break;
						}
					case 'event-title':
						{
							$event->setTaskTitle($val);
							
							break;
						}
					case 'repeat-frequency':
						{
							$repNone = ($val == '');
							
							$event->setRecurringFrequency($val);
							
							$event->setRecurring($repNone ? 0 : 1);
							
							break;
						}
					case 'repeat-hide':
						{
							$hideIt = ($val == '1');
							
							$event->setRecurringHide($hideIt ? 1 : 0);
							
							break;
						}
					case 'day-sun':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSunday($thisDay ? 1 : 0);
							
							break;
						}
					case 'day-mon':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringMonday($thisDay ? 1 : 0);
							
							break;
						}
					case 'day-tue':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringTuesday($thisDay ? 1 : 0);
							
							break;
						}
					case 'day-wed':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringWednesday($thisDay ? 1 : 0);
							
							break;
						}
					case 'day-thu':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringThursday($thisDay ? 1 : 0);
							
							break;
						}
					case 'day-fri':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringFriday($thisDay ? 1 : 0);
							
							break;
						}
					case 'day-sat':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSaturday($thisDay ? 1 : 0);
							
							break;
						}
					case 'event-description':
						{
							$event->setTaskDescription($val);
							
							break;
						}
					case 'start-time':
						{
							if (strlen($val) > 0)
							{
								$time = TimeSpec::timeFromTwelveHourString($val);
								
								$event->setStartTime($nosTime ? NULL : $time);
							}
							else
							{
								$event->setStartTime(NULL);
							}

							break;
						}
					case 'end-time':
						{
							if (strlen($val) > 0)
							{
								$time = TimeSpec::timeFromTwelveHourString($val);
								
								$event->setEndTime($nosTime ? NULL : $time);
							}
							else
							{
								$event->setEndTime(NULL);
							}
							
							break;
						}
					case 'hiPri':
						{
							$event->setPriority(($val == 'YES') ? 1 : 0);
							break;
						}
					case 'healthTrack':
						{
							$event->setIsHealthTrack(($val == 'YES') ? 1 : 0);
							break;
						}
                    case 'healthTrackType':
                    {
                        $event->setHealthTrackType($val);
                        break;
                    }
					case 'reminderSpanStart':
						{
							$event->setReminderAtEvent($timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanTen':
						{
							$event->setReminderPriorSixth($timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanFifteen':
						{
							$event->setReminderPriorQuarter($timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanThirty':
						{
							$event->setReminderPriorHalf($timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanSixty':
						{
							$event->setReminderPriorWhole($timeless ? 0 : $val);
							
							break;
						}
				}
			}
			
			$entityManager->persist($event);
			$entityManager->flush();
			
			return $this->redirectToRoute('sq_home');
		}
		
		return $this->render(
			'skills/create-event.html.twig',
			array
			(
				'rmsg' => $reminderSpansGroup,
				'hpg' => $hiPriGroup,
				'htg' => $healthTrackGroup,
				'rsbg' => $rsBeforeGroup,
				'dirbm' => $dirbMinGroup,
				'dirbh' => $dirbHourGroup,
				'dirbd' => $dirbDayGroup,
				'dirbw' => $dirbWeekGroup,
				'rptg' => $repeatTypeGroup,
				'rptgPop' => $repeatTypePopupGroup,
				'repCalHidePop' => $repeatPopUpCalendarHideGroup,
				'rpdg' => $repeatDaysGroup,
				'sthg' => $hoursGroup,
				'stmg' => $minutesGroup,
				'apg' => $apGroup,
				'eog' => $eoGroup,
				'startTime' => $startTime,
				'endTime' => $endTime,
				'nowDate' => $nowTime->getLongDateString(),
				'initDate' => $initDate,
				'action' => 'create'
			));
	}
	
	/**
	 * @Route("/edit/{eventId}", name="sq_edit_event")
	 * @param int $eventId
	 * @return Response
	 */
	public function edit(TrainingEventRepository $trainingEventRepository, $eventId)
	{
		$doctrine = $this->getDoctrine();
		
		$entityManager = $doctrine->getManager();

		$event = $trainingEventRepository->findOneBy(['eventId' => $eventId]);
		
		$startTime = NULL;
		$endTime = NULL;
		
		$eventStartTime = $event->getStartTime();
		$eventEndTime = $event->getEndTime();
		$eventDateTime = $event->getEventDate();
		
		if ($eventStartTime)
		{
			$tfs =  $eventStartTime->format(TimeSpec::timeFormat);
			$startTime = new TimeSpec($tfs, TimeSpec::timeFormat);
		}
		
		if ($eventEndTime)
		{
			$tfs =  $eventEndTime->format(TimeSpec::timeFormat);
			$endTime = new TimeSpec($tfs, TimeSpec::timeFormat);
		}

		$nowTime = $eventDateTime;
		
		$initDate = $eventDateTime->format(TimeSpec::dateFormat);

		$repeatType = $event->getRecurringFrequency();
		$repeatTypeItems = array(
			new GroupItem('repeatTypeNone', 'None', 'none', ($repeatType == 'none')),
			new GroupItem('repeatTypeDay', 'Daily', 'day', ($repeatType == 'day')),
			new GroupItem('repeatTypeWeek', 'Weekly', 'week', ($repeatType == 'week')),
			new GroupItem('repeatTypeMonth', 'Monthly', 'month', ($repeatType == 'month')),
			new GroupItem('repeatTypeYear', 'Yearly', 'year', ($repeatType == 'year')));
		$repeatTypeGroup = new RadioGroup('repeatType', $repeatTypeItems);
		
		$repeatTypePopupItems = array(
			new GroupItem('repeatTypePopupDay', 'Daily', 'day', ($repeatType == 'day')),
			new GroupItem('repeatTypePopupWeek', 'Weekly', 'week', ($repeatType == 'week')),
			new GroupItem('repeatTypePopupMonth', 'Monthly', 'month', ($repeatType == 'month')),
			new GroupItem('repeatTypePopupYear', 'Yearly', 'year', ($repeatType == 'year')));
		$repeatTypePopupGroup = new RadioGroup('repeatTypePopup', $repeatTypePopupItems);
		
		$calendarHide = $event->getRecurringHide();
		$repeatPopUpCalendarHideItems = array(
			new GroupItem('calendarHideNo', 'NO', 'NO', ($calendarHide == 0)),
			new GroupItem('calendarHideYes', 'YES', 'YES', ($calendarHide == 1)));
		$repeatPopUpCalendarHideGroup = new RadioGroup('calendarHide', $repeatPopUpCalendarHideItems);
		
		$hiPri = $event->getPriority();
		$hiPriItems = array(
			new GroupItem('hiPriNo', 'NO', 'NO', ($hiPri == 0)),
			new GroupItem('hiPriYes', 'YES', 'YES', ($hiPri == 1)));
		$hiPriGroup = new RadioGroup('hiPri', $hiPriItems);
		
		$healthTrack = $event->getIsHealthTrack();
		$healthTrackItems = array(
			new GroupItem('healthTrackNo', 'NO', 'NO', ($healthTrack == 0)),
			new GroupItem('healthTrackYes', 'YES', 'YES', ($healthTrack == 1)));
		$healthTrackGroup = new RadioGroup('healthTrack', $healthTrackItems);
		
		$repeatDays = array(
			new GroupItem('repeatDaysSu', 'Sun', '1', ($event->getRecurringSunday() == 1)),
			new GroupItem('repeatDaysMo', 'Mon', '1', ($event->getRecurringMonday() == 1)),
			new GroupItem('repeatDaysTu', 'Tue', '1', ($event->getRecurringTuesday() == 1)),
			new GroupItem('repeatDaysWe', 'Wed', '1', ($event->getRecurringWednesday() == 1)),
			new GroupItem('repeatDaysTh', 'Thu', '1', ($event->getRecurringThursday() == 1)),
			new GroupItem('repeatDaysFr', 'Fri', '1', ($event->getRecurringFriday() == 1)),
			new GroupItem('repeatDaysSa', 'Sat', '1', ($event->getRecurringSaturday() == 1)));
		$repeatDaysGroup = new RadioGroup('repeatDays', $repeatDays);
		
		$remStart =  ($event->getReminderAtEvent() == 1);
		$remTen =  ($event->getReminderPriorSixth() == 1);
		$remFifteen =  ($event->getReminderPriorQuarter() == 1);
		$remThirty =  ($event->getReminderPriorHalf() == 1);
		$remSixty =  ($event->getReminderPriorWhole() == 1);
		$someRem = ($remStart || $remTen || $remFifteen || $remThirty || $remSixty);
		$reminderSpanItems = array(
			new GroupItem('reminderSpanNone', 'None', '1', ($someRem == false)),
			new GroupItem('reminderSpanStart', 'Start Time', '1', $remStart),
			new GroupItem('reminderSpanTen', '10 min', '1', $remTen),
			new GroupItem('reminderSpanFifteen', '15 min', '1', $remFifteen),
			new GroupItem('reminderSpanThirty', '30 min', '1', $remThirty),
			new GroupItem('reminderSpanSixty', '60 min', '1', $remSixty));
		$reminderSpansGroup = new RadioGroup('reminderSpans', $reminderSpanItems);
		
		$hourColumnsTop = array(
			new GridCol('hourCol1', '1', 1),
			new GridCol('hourCol2', '2', 2),
			new GridCol('hourCol3', '3', 3),
			new GridCol('hourCol4', '4', 4));
		$hourColumnsMid = array(
			new GridCol('hourCol5', '5', 5),
			new GridCol('hourCol6', '6', 6),
			new GridCol('hourCol7', '7', 7),
			new GridCol('hourCol8', '8', 8));
		$hourColumnsBot = array(
			new GridCol('hourCol9', '9', 9),
			new GridCol('hourCol10', '10', 10),
			new GridCol('hourCol11', '11', 11),
			new GridCol('hourCol12', '12', 12));
		$hourRows = array(
			new GridRow($hourColumnsTop),
			new GridRow($hourColumnsMid),
			new GridRow($hourColumnsBot));
		$hoursGroup = new RadioGrid('hoursGroup', $hourRows);
		
		$minuteColumnsTop = array(
			new GridCol('minuteCol1', '00', 0),
			new GridCol('minuteCol2', '05', 5),
			new GridCol('minuteCol3', '10', 10),
			new GridCol('minuteCol4', '15', 15));
		$minuteColumnsMid = array(
			new GridCol('minuteCol5', '20', 20),
			new GridCol('minuteCol6', '25', 25),
			new GridCol('minuteCol7', '30', 30),
			new GridCol('minuteCol8', '35', 35));
		$minuteColumnsBot = array(
			new GridCol('minuteCol9', '40', 40),
			new GridCol('minuteCol10', '45', 45),
			new GridCol('minuteCol11', '50', 50),
			new GridCol('minuteCol12', '55', 55));
		$minuteRows = array(
			new GridRow($minuteColumnsTop),
			new GridRow($minuteColumnsMid),
			new GridRow($minuteColumnsBot));
		$minutesGroup = new RadioGrid('minutesGroup', $minuteRows);
		
		$apItems = array(
			new GroupItem('apAM', 'AM', 'A', true),
			new GroupItem('apPM', 'PM', 'P', false));
		$apGroup = new RadioGroup('am_or_pm', $apItems);
		
		if ($_SERVER['REQUEST_METHOD'] == 'POST')
		{
			$nosTime =
				array_key_exists(
					'nos-time',
					$_POST);
			
			$remNone =
				array_key_exists(
					'reminderSpanNone',
					$_POST);
			
			// event-date
			$hasDate =
				array_key_exists(
					'event-date',
					$_POST);
			
			// start-time
			$hasStartTime =
				array_key_exists(
					'start-time',
					$_POST);
			
			// end-time
			$hasEndTime =
				array_key_exists(
					'end-time',
					$_POST);
			
			$timeless = ($nosTime || $remNone);
			
			$user = $this->getUser();
			
			$participantId = $user->getId();
			
			$event->setParticipantId($participantId);
			$event->setEventToken('');
			$event->setAction('create');
			$event->set_timestamp_local(new DateTime());
			$event->set_timestamp_utcoffset('UTCo');
			$event->setEventType('');
			$event->setEventDate(new DateTime());
			$event->setNoSpecifiedTime($nosTime ? 1 : 0);
			$event->setStartTime(NULL);
			$event->setEndTime(NULL);
			$event->setTaskTitle('');
			$event->setTaskDescription('');
			$event->setPriority(0);
			$event->setReminderPriorSixth(0);
			$event->setReminderPriorQuarter(0);
			$event->setReminderPriorHalf(0);
			$event->setReminderPriorWhole(0);
			$event->setReminderAtEvent(0);
			$event->setCompleted(0);
			$event->setRecurring(0);
			$event->setRecurringStartDate(NULL);
			$event->setRecurringEndDate(NULL);
			$event->setRecurringFrequency('');
			$event->setRecurringSunday(0);
			$event->setRecurringMonday(0);
			$event->setRecurringTuesday(0);
			$event->setRecurringWednesday(0);
			$event->setRecurringThursday(0);
			$event->setRecurringFriday(0);
			$event->setRecurringSaturday(0);
			$event->setRecurringHide(0);
			$event->setIsHealthTrack(0);
			
			foreach ($_POST as $key => $val)
			{
				// echo "<p>$key: $val</p>";
				
				switch ($key)
				{
					case 'event-date':
						{
							if (strlen($val) > 0)
							{
								$tsd = new TimeSpec($val, TimeSpec::dateFormat);
								
								$event->setEventDate($tsd->dateTime);
							}
							
							break;
						}
					case 'end-repeat-date':
						{
							if (strlen($val) > 0)
							{
								$tsd = new TimeSpec($val, TimeSpec::dateFormat);
								
								$event->setRecurringEndDate($tsd->dateTime);
							}
							
							break;
						}
					case 'event-title':
						{
							$event->setTaskTitle($val);
							
							break;
						}
					case 'repeat-frequency':
						{
							$repNone = ($val == '');
							
							$event->setRecurringFrequency($val);
							
							$event->setRecurring(
								$repNone ? 0 : 1);
							
							break;
						}
					case 'repeat-hide':
						{
							$hideIt = ($val == '1');
							
							$event->setRecurringHide(
								$hideIt ? 1 : 0);
							
							break;
						}
					case 'day-sun':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSunday(
								$thisDay ? 1 : 0);
							
							break;
						}
					case 'day-mon':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringMonday(
								$thisDay ? 1 : 0);
							
							break;
						}
					case 'day-tue':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringTuesday(
								$thisDay ? 1 : 0);
							
							break;
						}
					case 'day-wed':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringWednesday(
								$thisDay ? 1 : 0);
							
							break;
						}
					case 'day-thu':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringThursday(
								$thisDay ? 1 : 0);
							
							break;
						}
					case 'day-fri':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringFriday(
								$thisDay ? 1 : 0);
							
							break;
						}
					case 'day-sat':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSaturday(
								$thisDay ? 1 : 0);
							
							break;
						}
					case 'event-description':
						{
							$event->setTaskDescription($val);
							
							break;
						}
					case 'start-time':
						{
							if (strlen($val) > 0)
							{
								$time =
									TimeSpec::timeFromTwelveHourString(
										$val);
								
								$event->setStartTime(
									$nosTime ? NULL : $time);
							}
							else
							{
								$event->setStartTime(NULL);
							}
							
							break;
						}
					case 'end-time':
						{
							if (strlen($val) > 0)
							{
								$time =
									TimeSpec::timeFromTwelveHourString(
										$val);
								
								$event->setEndTime(
									$nosTime ? NULL : $time);
							}
							else
							{
								$event->setEndTime(NULL);
							}
							
							break;
						}
					case 'hiPri':
						{
							$event->setPriority(
								($val == 'YES') ? 1 : 0);
							
							break;
						}
					case 'healthTrack':
						{
							$event->setIsHealthTrack(
								($val == 'YES') ? 1 : 0);
							
							break;
						}
					case 'reminderSpanStart':
						{
							$event->setReminderAtEvent(
								$timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanTen':
						{
							$event->setReminderPriorSixth(
								$timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanFifteen':
						{
							$event->setReminderPriorQuarter(
								$timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanThirty':
						{
							$event->setReminderPriorHalf(
								$timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanSixty':
						{
							$event->setReminderPriorWhole(
								$timeless ? 0 : $val);
							
							break;
						}
				}
			}
			
			$entityManager->persist($event);
			$entityManager->flush();
			
			return $this->redirectToRoute('sq_home');
		}
		
		$repeatEndDate = $event->getRecurringEndDate();
		
		$endDate = NULL;
		
		if ($repeatEndDate)
		{
			$dts =  $repeatEndDate->format(TimeSpec::dateFormat);
			$endDate = new TimeSpec($dts,TimeSpec::dateFormat);
		}
		
		return $this->render(
			'skills/create-event.html.twig',
			array
			(
				'rmsg' => $reminderSpansGroup,
				'hpg' => $hiPriGroup,
				'htg' => $healthTrackGroup,
				'rptg' => $repeatTypeGroup,
				'rptgPop' => $repeatTypePopupGroup,
				'repCalHidePop' => $repeatPopUpCalendarHideGroup,
				'rpdg' => $repeatDaysGroup,
				'sthg' => $hoursGroup,
				'stmg' => $minutesGroup,
				'apg' => $apGroup,
				'startTime' => $startTime,
				'endTime' => $endTime,
				'nowDate' => $nowTime->format(TimeSpec::longDateFormat),
				'initDate' => $initDate,
				'title' => $event->getTaskTitle(),
				'description' => $event->getTaskDescription(),
				'nostime' => ($event->getNoSpecifiedTime() == 1),
				'endDate' => $endDate,
                'healthTrackType' => $event->getHealthTrackType(),
				'action' => 'edit'
			));
	}
	
	/**
	 * @Route("/delete", name="sq_delete_event")
	 * @return Response
	 */
	public function delete(TrainingEventRepository $trainingEventRepository, EntityManagerInterface $entityManager)
	{
		if ($_SERVER['REQUEST_METHOD'] == 'POST')
		{
			$eventsCriteria = array('eventId' => $_POST["deleteEventId"]);
			
			$eventToDelete = $trainingEventRepository->findOneBy($eventsCriteria);
			
			$entityManager->remove($eventToDelete);
			
			$entityManager->flush();
		}
		
		return $this->redirectToRoute('sq_home');
	}

    /**
     * @Route("/calendar", name="sq_calendar")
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
	
		$specifiedDate = new TrainingEventDate();
	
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
	
        $doctrine = $this->getDoctrine();
        $eventsRepo = $doctrine->getRepository(TrainingEvent::class);

        $user = $this->getUser();
        $participantId = $user->getId();
        $events = $eventsRepo->findBy(['participantId' => $participantId]);

        foreach ($events as $event)
        {
            $eventDateField = $event->getEventDate();

            $eventDate = new TrainingEventDate();

            $eventDate->y = $eventDateField->format('Y');
            $eventDate->m = $eventDateField->format('n');
            $eventDate->d = $eventDateField->format('j');

            array_push($eventDates, $eventDate);
        }

        return $this->render(
            'skills/calendar-view.html.twig',
            array(
				'isDateSpecified' => $hasClientDate,
				'specifiedDate' => $specifiedDate,
				'eventDates' => $eventDates,
                'navs' => $buttons->navs,
                'others' => $buttons->others,
                'items' => $buttons->items));
    }

    /**
     * @Route("/todos/{year}/{month}/{day}", name="sq_todos")
     * @return Response
     */
    public function todos(TrainingEventRepository $trainingEventRepository, $year, $month, $day)
    {
        $datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;

        $user = $this->getUser();

        $participantId = $user->getId();

        $allEvents = $trainingEventRepository->findBy(["participantId" => $participantId]);

        $events = new EventCollection($allEvents);

        return $this->render(
            'skills/todo-list.html.twig',
            [
                'events' => $events->getAll(),
            ]
        );
    }

    /**
     * @Route("/parent", name="sq_parent_frame")
     *
     * @return Response
     */
    public function parentFrame()
    {
        $user = $this->getUser();

        return $this->render('skills/wrapper.html.twig', array(
            'user' => $user,
        ));

    }

    /**
     * @Route("/health", name="sq_health")
     */
    public function health(TrainingEventRepository $trainingEventRepository)
    {
        $buttons = new Buttons();
        $suffix = '';
        $y = '';
        $m = '';
        $d = '';

        $hasYear = array_key_exists('y', $_GET);
        $hasMonth = array_key_exists('m', $_GET);
        $hasDay = array_key_exists('d', $_GET);
        $hasClientDate = ($hasYear && $hasMonth && $hasDay);

        $specifiedDate = new TrainingEventDate();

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

        $buttons->navs[] = new ButtonItem(
            'home',
            'TODAY',
            '/',
            true);

        $buttons->navs[] = new ButtonItem(
            'calendar',
            'CALENDAR',
            '/calendar' . $suffix,
            false);

        $buttons->navs[] = new ButtonItem(
            'heart-icon',
            'HEALTH',
            '/health',
            true);

        $buttons->navs[] = new ButtonItem(
            'note',
            'NOTES',
            '/notes',
            true);

        $buttons->others[] = new ButtonItem(
            'circle-question',
            '',
            '/help',
            true);

        $defaultDescription = '';

        $medicationsData = [
            'slot1' => [
                'time' => '8:00 AM',
                'value' => '08:00',
                'title' => 'Morning',
                'description' => $defaultDescription,
                'on' => false
            ],
            'slot2' => [
                'time' => '12:00 PM',
                'value' => '12:00',
                'title' => 'Noon',
                'description' => $defaultDescription,
                'on' => false
            ],
            'slot3' => [
                'time' => '5:00 PM',
                'value' => '17:00',
                'title' => 'Evening',
                'description' => $defaultDescription,
                'on' => false
            ],
            'slot4' => [
                'time' => '8:00 PM',
                'value' => '23:00',
                'title' => 'Night',
                'description' => $defaultDescription,
                'on' => false
            ]
        ];


        $medications = $trainingEventRepository->getMedicationEvents($this->getUser());
        foreach($medications as $medication) {
            $data = $this->medicationToArray($medication);
            if (!$data) {
                continue;
            }

            $slot = $data['slot'];
            $medicationsData[$slot] = $data;
        }

        return $this->render('skills/health/index.html.twig', [
            'isDateSpecified' => $hasClientDate,
            'specifiedDate' => $specifiedDate,
            'navs' => $buttons->navs,
            'others' => $buttons->others,
            'items' => $buttons->items,
            'medications' => $medicationsData
        ]);
    }

    /**
     * @Route("/help", name="sq_help")
     */
    public function help()
    {
        return new Response('');
    }

    /**
     * @Route("/medications", name="sq_medications_save", methods={"PUT"})
     */
    public function saveMedications(
        Request $request,
        EntityManagerInterface $entityManager,
        TrainingEventRepository $trainingEventRepository)
    {
        $data = json_decode($request->getContent(), true);
        $medicationsData = $data['medications'];

        $medications = $trainingEventRepository->getMedicationEvents($this->getUser());
        foreach($medications as $medication) {
            $entityManager->remove($medication);
        }

        foreach($medicationsData as $medicationsDatum) {
            $title = $medicationsDatum['title'];
            $description = $medicationsDatum['description'];
            $time = $medicationsDatum['time'];
            $value = $medicationsDatum['value'];
            $on = $medicationsDatum['on'];
            $slot = $medicationsDatum['slot'];

            $medicationEvent = new TrainingEvent();
            $medicationEvent->setParticipantId($this->getUser()->getId());
            $medicationEvent->setTaskTitle($title);
            $medicationEvent->setTaskDescription($description);
            $medicationEvent->setMedicationData($slot, $on);
            $medicationEvent->setIsHealthTrack(1);
            $medicationEvent->setMedication();

            $startTime = new DateTime();
            $parts = explode(':', $value);
            $startTime->setTime($parts[0], $parts[1], 0);
            $medicationEvent->setStartTime($startTime);

            // We don't actually save these, but in case we need to, just uncomment this
//            $entityManager->persist($medicationEvent);
        }

        $entityManager->flush();

        return $this->json($data);
    }

    /**
     * @Route("/events/json/{eventId}/complete", name="sq_json_complete_event", methods={"POST"})
     */
    public function jsonComplete(
        Request $request,
        int $eventId,
        TrainingEventRepository $eventRepository): Response
    {
        $event = $eventRepository->findOrException($eventId);

        if ($event->isCompleted()) {
            return new JsonResponse(null, Response::HTTP_BAD_REQUEST);
        }

        $healthTrackData = $request->request->get('data');
        $when = $request->request->get('when', 'now');
        $when = new DateTime($when);
        $copy = $event->complete($healthTrackData, $when);

        $this->persist($copy, true);

        return new JsonResponse();
    }

    private function medicationToArray(TrainingEvent $medication) {
        $data = $medication->getMedicationsData();
        if (!$data) {
            return null;
        }

        return [
            'time' => $medication->getStartTime()->format('g:i A'),
            'value' => $medication->getStartTime()->format('H:i'),
            'title' => $medication->getTaskTitle(),
            'description' => $medication->getTaskDescription(),
            'on' => $data['value'],
            'slot' => $data['slot']
        ];
    }

    /**
     * @Route("/timeline/{year}/{month}/{day}", name="sq_timeline")
     * @return Response
     */
    public function timeline(TrainingEventRepository $trainingEventRepository, $year, $month, $day)
    {
        $datestring = $year . '-' . $month . '-' . $day . ' 00:00:00' ;

        $user = $this->getUser();
        $participantId = $user->getId();
        $allEvents = $trainingEventRepository->findBy(['participantId' => $participantId]);
        $eventCollection = new EventCollection($allEvents);
        $events = $eventCollection->getAll();

        $relevantEvents = [];
        foreach ($events as $eventInternal)
        {
            $event = $eventInternal->getEvent();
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

                $relevantEvents[] = $relevantEvent;
            }
        }

        return $this->render(
            'views/timeline-view.html.twig',
            array(
                'events' => $relevantEvents,
                'year' => $year,
                'month' => $month,
                'day' => $day)
        );
    }
}