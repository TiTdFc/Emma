<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventFormType;
use App\Form\Model\EventModel;
use App\Repository\EventRepository;
use App\Utility\DateUtil;
use App\Utility\GridCol;
use App\Utility\GridRow;
use App\Utility\GroupItem;
use App\Utility\RadioGrid;
use App\Utility\RadioGroup;
use App\Utility\TimeSpec;
use DateInterval;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use http\Exception\InvalidArgumentException;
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
	public const dirb = 'dateIntervalRadioButtons';

    /**
     * @Route("/create2", name="create_event2")
     */
    public function create2(Request $request): Response
    {
        $whenString = $request->query->get('when', 'now');
        $when = new DateTime($whenString);
        $when = DateUtil::dateTimeWithTimezoneOffset($when, $this->getUser()->getRegisteredUtcOffset());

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

        return $this->renderForm('events/create-event-2.html.twig', [
            'form' => $form,
            'model' => $model,
            'action' => 'create'
        ]);
    }

    /**
     * @Route("/edit2/{id}", name="edit_event2")
     */
    public function edit2(Request $request, EventRepository $eventRepository, int $id): Response
    {
        $event = $eventRepository->findOrException($id);

        $model = EventModel::fromEvent($event);
        $form = $this->createForm(EventFormType::class, $model);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $event = $event->copy();

            $model->updateEvent($event);

            $this->persistAndFlush($event);

            $dateFormatted = $model->getDate()->format('Y-n-j');
            return $this->redirectToRoute('home', ['when' => $dateFormatted]);
        }

        return $this->renderForm('events/create-event-2.html.twig', [
            'form' => $form,
            'model' => $model,
            'action' => 'edit'
        ]);
    }

	// format: y=yyyy m=mm d=dd h=hh i=ii
    /**
     * @Route("/create", name="create_event")
     */
	public function create(Request $request, EntityManagerInterface $entityManager): Response
	{
        $whenString = $request->query->get('when', 'now');
        $when = new DateTime($whenString);

		$year = $when->format('Y');
		$month = $when->format('n');
		$day = $when->format('j');
		$hour = $when->format('H');
		$minute = $when->format('i');
		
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
			new GroupItem('repeatTypeNone', 'None', Event::RECURRING_NONE, true),
			new GroupItem('repeatTypeDay', 'Daily', Event::RECURRING_DAILY, false),
			new GroupItem('repeatTypeWeek', 'Weekly', Event::RECURRING_WEEKLY, false),
			new GroupItem('repeatTypeMonth', 'Monthly', Event::RECURRING_MONTHLY, false),
			new GroupItem('repeatTypeYear', 'Yearly', Event::RECURRING_YEARLY, false));
		$repeatTypeGroup = new RadioGroup('repeatType', $repeatTypeItems);
		
		$repeatTypePopupItems = array(
			new GroupItem('repeatTypePopupDay', 'Daily', Event::RECURRING_DAILY, false),
			new GroupItem('repeatTypePopupWeek', 'Weekly', Event::RECURRING_WEEKLY, false),
			new GroupItem('repeatTypePopupMonth', 'Monthly', Event::RECURRING_MONTHLY, false),
			new GroupItem('repeatTypePopupYear', 'Yearly', Event::RECURRING_YEARLY, false));
		$repeatTypePopupGroup = new RadioGroup('repeatTypePopup', $repeatTypePopupItems);
		
		$repeatPopUpCalendarHideItems = array(
			new GroupItem('calendarHideNo', 'NO', 'false', false),
			new GroupItem('calendarHideYes', 'YES', 'true', true));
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

			$event = new Event($user);
			$event->setNoSpecifiedTime($nosTime);
			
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
                            $recurring = true;
                            if ($val === '') {
                                $recurring = false;
                                $val = Event::RECURRING_NONE;
                            }

							$event->setRecurringFrequency($val);
							$event->setRecurring($recurring);
							
							break;
						}
					case 'repeat-hide':
						{
							$hideIt = strtolower($val) === "true";
							
							$event->setRecurringHide($hideIt);
							
							break;
						}
					case 'day-sun':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSunday($thisDay);
							
							break;
						}
					case 'day-mon':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringMonday($thisDay);
							
							break;
						}
					case 'day-tue':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringTuesday($thisDay);
							
							break;
						}
					case 'day-wed':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringWednesday($thisDay);
							
							break;
						}
					case 'day-thu':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringThursday($thisDay);
							
							break;
						}
					case 'day-fri':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringFriday($thisDay);
							
							break;
						}
					case 'day-sat':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSaturday($thisDay);
							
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
							$event->setPriority($val == 'YES');
							
							break;
						}
					case 'healthTrack':
						{
							$event->setIsHealthTrack($val == 'YES');
							
							break;
						}
					case 'reminderSpanStart':
						{
                            // TODO check this one
							$event->setReminderAtEvent($timeless ? 0 : $val);
							
							break;
						}
					case 'reminderSpanTen':
						{
                            // TODO check this one
							$event->setReminderPriorSixth($timeless ? 0 : $val);
							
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
                    case 'healthTrackType':
                        $event->setHealthTrackType($val);
                        break;
				}
			}

            $error = false;
            if ($event->getTaskTitle() === '') {
                $this->addFlash('danger', "Please enter a Title");
                $error = true;
            }
            if ($event->getTaskDescription() === '') {
                $this->addFlash('danger', "Please enter a Description");
                $error = true;
            }

            if (!$error) {
                $entityManager->persist($event);
                $entityManager->flush();
			    return $this->redirectToRoute('home');
            }
		}
		
		return $this->render(
			'events/create-event.html.twig',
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
	 * @Route("/edit/{eventId}", name="edit_event")
	 */
	public function edit(
        Request $request,
        int $eventId,
        EventRepository $eventRepository,
        EntityManagerInterface $entityManager): Response
	{
		$eventSource = $eventRepository->findOrException($eventId);
        $event = $eventSource->edit();
		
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
			new GroupItem('repeatTypeNone', 'None', Event::RECURRING_NONE, $repeatType == Event::RECURRING_NONE),
			new GroupItem('repeatTypeDay', 'Daily', Event::RECURRING_DAILY, $repeatType == Event::RECURRING_DAILY),
			new GroupItem('repeatTypeWeek', 'Weekly', Event::RECURRING_WEEKLY, $repeatType == Event::RECURRING_WEEKLY),
			new GroupItem('repeatTypeMonth', 'Monthly', Event::RECURRING_MONTHLY, $repeatType == Event::RECURRING_MONTHLY),
			new GroupItem('repeatTypeYear', 'Yearly', Event::RECURRING_YEARLY, $repeatType == Event::RECURRING_YEARLY)
        );
		$repeatTypeGroup = new RadioGroup('repeatType', $repeatTypeItems);
		
		$repeatTypePopupItems = array(
			new GroupItem('repeatTypePopupDay', 'Daily', Event::RECURRING_DAILY, $repeatType == Event::RECURRING_DAILY),
			new GroupItem('repeatTypePopupWeek', 'Weekly', Event::RECURRING_WEEKLY, $repeatType == Event::RECURRING_WEEKLY),
			new GroupItem('repeatTypePopupMonth', 'Monthly', Event::RECURRING_MONTHLY, $repeatType == Event::RECURRING_MONTHLY),
			new GroupItem('repeatTypePopupYear', 'Yearly', Event::RECURRING_YEARLY, $repeatType == Event::RECURRING_YEARLY)
        );
		$repeatTypePopupGroup = new RadioGroup('repeatTypePopup', $repeatTypePopupItems);
		
		$calendarHide = $event->getRecurringHide();
		$repeatPopUpCalendarHideItems = array(
			new GroupItem('calendarHideNo', 'NO', 'false', !$calendarHide),
			new GroupItem('calendarHideYes', 'YES', 'true', $calendarHide));
		$repeatPopUpCalendarHideGroup = new RadioGroup('calendarHide', $repeatPopUpCalendarHideItems);
		
		$hiPri = $event->getPriority();
		$hiPriItems = array(
			new GroupItem('hiPriNo', 'NO', 'NO', !$hiPri),
			new GroupItem('hiPriYes', 'YES', 'YES', $hiPri));
		$hiPriGroup = new RadioGroup('hiPri', $hiPriItems);
		
		$healthTrack = $event->getIsHealthTrack();
		$healthTrackItems = array(
			new GroupItem('healthTrackNo', 'NO', 'NO', !$healthTrack),
			new GroupItem('healthTrackYes', 'YES', 'YES', $healthTrack));
		$healthTrackGroup = new RadioGroup('healthTrack', $healthTrackItems);
		
		$repeatDays = array(
			new GroupItem('repeatDaysSu', 'Sun', '1', $event->getRecurringSunday()),
			new GroupItem('repeatDaysMo', 'Mon', '1', $event->getRecurringMonday()),
			new GroupItem('repeatDaysTu', 'Tue', '1', $event->getRecurringTuesday()),
			new GroupItem('repeatDaysWe', 'Wed', '1', $event->getRecurringWednesday()),
			new GroupItem('repeatDaysTh', 'Thu', '1', $event->getRecurringThursday()),
			new GroupItem('repeatDaysFr', 'Fri', '1', $event->getRecurringFriday()),
			new GroupItem('repeatDaysSa', 'Sat', '1', $event->getRecurringSaturday()));
		$repeatDaysGroup = new RadioGroup('repeatDays', $repeatDays);
		
		$remStart =  $event->hasReminderAtEvent();
		$remTen =  $event->getReminderPriorSixth();
		$remFifteen = $event->getReminderPriorQuarter();
		$remThirty =  $event->getReminderPriorHalf();
		$remSixty =  $event->getReminderPriorWhole();
		$someRem = $remStart || $remTen || $remFifteen || $remThirty || $remSixty;
		$reminderSpanItems = array(
			new GroupItem('reminderSpanNone', 'None', '1', !$someRem),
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
            
			$event->setNoSpecifiedTime($nosTime);

            $dateChanged = false;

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
                                $dateChanged = true;

                                // UI currently has month 0-based, so we add a month to convert it to the proper one
                                $newDate = $tsd->dateTime;
                                $newDate->add(new DateInterval("P1M"));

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
                            $recurring = true;
                            if ($val === '') {
                                $recurring = false;
                                $val = Event::RECURRING_NONE;
                            }

                            $event->setRecurringFrequency($val);
							$event->setRecurring($recurring);
							
							break;
						}
					case 'repeat-hide':
						{
							$hideIt = ($val == '1');
							
							$event->setRecurringHide($hideIt);
							
							break;
						}
					case 'day-sun':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSunday($thisDay);
							
							break;
						}
					case 'day-mon':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringMonday($thisDay);
							
							break;
						}
					case 'day-tue':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringTuesday($thisDay);
							
							break;
						}
					case 'day-wed':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringWednesday($thisDay);
							
							break;
						}
					case 'day-thu':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringThursday($thisDay);
							
							break;
						}
					case 'day-fri':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringFriday($thisDay);
							
							break;
						}
					case 'day-sat':
						{
							$thisDay = ($val == 'true');
							
							$event->setRecurringSaturday($thisDay);
							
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
							$event->setPriority($val == 'YES');
							
							break;
						}
					case 'healthTrack':
						{
							$event->setIsHealthTrack($val == 'YES');
							
							break;
						}
					case 'reminderSpanStart':
						{
                            // TODO check
							$event->setReminderAtEvent($timeless ? 0 : $val);
							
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

            if ($dateChanged) {
                $deleteEvent = $eventSource->copy();
                $deleteEvent->setAction(Event::ACTION_DELETE);
                $entityManager->persist($deleteEvent);
            }
			
			$entityManager->persist($event);
			$entityManager->flush();
			
			return $this->redirectToRoute('home');
		}
		
		$repeatEndDate = $event->getRecurringEndDate();
		
		$endDate = NULL;
		
		if ($repeatEndDate)
		{
			$dts =  $repeatEndDate->format(TimeSpec::dateFormat);
			$endDate = new TimeSpec($dts,TimeSpec::dateFormat);
		}
		
		return $this->render(
			'events/create-event.html.twig',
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
				'nostime' => $event->getNoSpecifiedTime(),
				'endDate' => $endDate,
				'action' => 'edit'
			));
	}

	/**
	 * @Route("/delete", name="delete_event")
	 */
	public function delete(
        EntityManagerInterface $entityManager,
        EventRepository $eventRepository): Response
	{
		if ($_SERVER['REQUEST_METHOD'] == 'POST')
		{
            $eventId = $_POST["deleteEventId"];
			$eventToDelete = $eventRepository->findOrException($eventId);
			$entityManager->remove($eventToDelete);
			$entityManager->flush();
		}
		
		return $this->redirectToRoute('home');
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
        $event = $eventRepository->findOrException(['eventId' => $eventId]);
        if ($event->getIsHealthTrack() && $event->isCompleted()) {
            return new JsonResponse(null, Response::HTTP_BAD_REQUEST);
        }

        $healthTrackData = $request->request->get('healthTrackData');
        $copy = $event->complete($healthTrackData);

        $entityManager->persist($copy);
        $entityManager->flush();

        return new JsonResponse();
    }
}
