<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Entity\User;
use App\Repository\EventRepository;
use App\Utility\BloodPressure;
use App\Utility\DateRange;
use App\Utility\EmotionRating;
use App\Utility\EntityFilter;
use App\Utility\EventsFilter;
use App\Utility\HealthRating;
use DateTime;

class ReportService
{
    /**
     * @var EventRepository
     */
    private $eventRepository;

    public function __construct(EventRepository $eventRepository) {
        $this->eventRepository = $eventRepository;
    }

    /**
     * Goes through the events and removes any that have the same token (leaving latest modified)
     * and removing any that have a 'DELETE' action.
     *
     * @param Event[] $events
     * @return Event[]
     */
    private function preProcessEvents($events)
    {
        $events = EntityFilter::leaveNewestByToken($events);
        $events = EventsFilter::leaveNewestByTypeAndDate($events);

        usort($events, function($a, $b) {
            return $a->getEventDate()->getTimestamp() - $b->getEventDate()->getTimestamp();
        });

        return $events;
    }

    public function physicalExerciseReport(User $user, DateTime $start, DateTime $end): DayReport {
        $report = new DayReport($start, $end, $user->getPhysicalExerciseGoal());

        $events = $this->eventRepository->getPhysicalExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function physicalExerciseWeeklyReport(User $user, DateTime $start, DateTime $end): WeekReport {
        $report = new WeekReport($start, $end, $user->getPhysicalExerciseGoal());

        $events = $this->eventRepository->getPhysicalExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();
        $report->setGraphMin(0);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 30));
        $report->setRoundTo(40);
        $report->setYAxisIncrement(40);

        return $report;
    }

    public function mentalExerciseReport(User $user, DateTime $start, DateTime $end): DayReport {
        $report = new DayReport($start, $end, $user->getMentalExerciseGoal());

        $events = $this->eventRepository->getMentalExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function mentalExerciseWeeklyReport(User $user, DateTime $start, DateTime $end): WeekReport {
        $report = new WeekReport($start, $end, $user->getMentalExerciseGoal());

        $events = $this->eventRepository->getMentalExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();
        $report->setGraphMin(0);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 3));
        $report->setRoundTo(8);
        $report->setYAxisIncrement(8);

        return $report;
    }

    public function wellbeingExerciseReport(User $user, DateTime $start, DateTime $end): DayReport {
        $report = new DayReport($start, $end, $user->getWellbeingExerciseGoal());

        $events = $this->eventRepository->getWellbeingExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function wellbeingExerciseWeeklyReport(User $user, DateTime $start, DateTime $end): WeekReport {
        $report = new WeekReport($start, $end, $user->getWellbeingExerciseGoal());

        $events = $this->eventRepository->getWellbeingExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();
        $report->setGraphMin(0);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 3));
        $report->setRoundTo(4);
        $report->setYAxisIncrement(4);

        return $report;
    }

    public function weightSingleWeekReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_WEIGHT)
                                        ->orderBy('event.eventDate', 'ASC')
                                        ->getQuery()
                                        ->getResult()
        ;

        $events = $this->preProcessEvents($events);

        $weightSeries = new ApexSeries('weight', GraphDataFormatter::processDateToValue($events));
        $goalSeries = ApexSeries::goal('goal', GraphDataFormatter::goal($start, $end, $user->getWeightGoal()));

        // We add a fake day at the beginning and end so the graph is easier to display
        // with the days of the week underneath. Otherwise, the first day starts at the very left of the graph
        // and it's not visually pretty to have the box label under that and the y-axis labels
        $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeExpandData($start, $end, null, 'P1D'));
        $fakeSeries->makeInvisible();

        $dates = DateRange::generateDateRangeKeys($start, $end, new \DateInterval('P1D'), 'n/j/Y');
        $miscData = new GraphMiscData();
        $miscData->addRow(['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat']);
        $row = [];
        foreach($dates as $date)
        {
            $row[] = $weightSeries->getYValueForX($date);
        }
        $miscData->addRow($row);

        $graph = new ApexGraph($weightSeries, $goalSeries, $fakeSeries);
        $graph->setMiscData($miscData);
        $graph->setGoal($user->getWeightGoal());
        $graph->addMax(10);
        $graph->setTicks(8);
        $graph->roundYMaxTo(100);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(false);

        return $graph;
    }

    public function weightWeeklyReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_WEIGHT)
                                        ->orderBy('event.eventDate', 'ASC')
                                        ->getQuery()
                                        ->getResult()
        ;
        $events = $this->preProcessEvents($events);

        $weightSeries = new ApexSeries('weight', GraphDataFormatter::processAverageStartOfWeek($events));
        $goalSeries = ApexSeries::goal('goal', GraphDataFormatter::goal($start, $end, $user->getWeightGoal()));

        $graph = new ApexGraph($weightSeries, $goalSeries);
        $graph->setGoal($user->getWeightGoal());
        $graph->addMax(10);
        $graph->setTicks(8);
        $graph->roundYMaxTo(100);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(true);

        return $graph;
    }

    public function bloodPressureSingleWeekReport(User $user, DateTime $start, DateTime $end): ApexGraph
    {
        $events = $this->eventRepository->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_BLOOD_PRESSURE)
                                        ->orderBy('event.eventDate', 'ASC')
                                        ->getQuery()
                                        ->getResult()
        ;
        $events = $this->preProcessEvents($events);

        $systolic = new ApexSeries('systolic', GraphDataFormatter::processBloodPressureSystolicWeek($events));
        $systolic->setColor(ApexSeries::COLOR_BLUE);

        $diastolic = new ApexSeries('diastolic', GraphDataFormatter::processBloodPressureDiastolicWeek($events));
        $diastolic->setColor(ApexSeries::COLOR_ORANGE);

        $goalSystolic = ApexSeries::goal('goal-systolic', GraphDataFormatter::goal($start, $end, $user->getBloodPressureGoal()->getSystolic()));
        $goalSystolic->setColor(ApexSeries::COLOR_BLUE);

        $goalDiastolic = ApexSeries::goal('goal-diastolic', GraphDataFormatter::goal($start, $end, $user->getBloodPressureGoal()->getDiastolic()));
        $goalDiastolic->setColor(ApexSeries::COLOR_ORANGE);

        $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeExpandData($start, $end, null, 'P1D'));
        $fakeSeries->makeInvisible();

        $dates = DateRange::generateDateRangeKeys($start, $end, new \DateInterval('P1D'), 'n/j/Y');
        $miscData = new GraphMiscData();
        $miscData->addRow(['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat']);
        $rowSystolic = [];
        $rowDiastolic = [];
        foreach($dates as $date)
        {
            $rowSystolic[] = $systolic->getYValueForX($date);
            $rowDiastolic[] = $diastolic->getYValueForX($date);
        }
        $miscData->addRow($rowSystolic);
        $miscData->addRow($rowDiastolic);

        $graph = new ApexGraph($systolic, $diastolic, $goalSystolic, $goalDiastolic, $fakeSeries);
        $graph->setMiscData($miscData);
        $graph->setGoal($user->getBloodPressureGoal());
        $graph->addMax(10);
        $graph->setTicks(8);
        $graph->roundYMaxTo(100);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(false);

        return $graph;

//        $report = new SingleWeekBloodPressureReport($start, $end, $user->getBloodPressureGoal());
//
//        $events = $this->eventRepository->getBloodPressure($user, $start, $end);
//        foreach($events as $event) {
//            $report->addEvent($event);
//        }
//
//        $report->process();
//        $report->setGraphMin(0);
//        $report->setRoundTo(20);
//        $report->setYAxisIncrement(20);
//
//        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal()->getMax() + 20));
//
//        return $report;
    }

    public function bloodPressureWeeklyReport(User $user, DateTime $start, DateTime $end): DayBloodPressureReport {
        $report = new DayBloodPressureReport($start, $end, $user->getBloodPressureGoal());

        $events = $this->eventRepository->getBloodPressure($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();
        $report->setGraphMin(0);
        $report->setRoundTo(20);
        $report->setYAxisIncrement(20);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal()->getMax() + 20));

        return $report;
    }

    public function medicationSingleWeekReport(User $user, DateTime $start, DateTime $end): MedicationsReport {
        $report = new MedicationsReport($start, $end);

        $events = $this->eventRepository->getMedicationsQueryBuilder($user, $start, $end)
                        ->andWhere('event.action IN (:actions)')
                        ->setParameter('actions', [EVENT::ACTION_COMPLETE])
                        ->getQuery()
                        ->getResult()
        ;

        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function medicationWeeklyReport(User $user, DateTime $start, DateTime $end): MedicationsWeeklyReport {
        $report = new MedicationsWeeklyReport($start, $end);

        $events = $this->eventRepository->getMedicationsQueryBuilder($user, $start, $end)
            ->andWhere('event.action IN (:actions)')
            ->setParameter('actions', [Event::ACTION_DELETE, EVENT::ACTION_COMPLETE])
            ->getQuery()
            ->getResult()
        ;

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        return $report;
    }

    public function medicationMonthReport(User $user, DateTime $start): MedicationsMonthReport {
        $range = DateRange::monthFromDateTime($start);

        $report = new MedicationsMonthReport($range->getStart(), $range->getEnd());

        // Need to get events that have action 'delete'
        // To get # of medications needed per day, it is
        // 4 - (# of records that have action delete for that day - day is eventDate)
        $events = $this->eventRepository->getMedicationsQueryBuilder($user, $range->getStart(), $range->getEnd())
            ->andWhere('event.action IN (:actions)')
            ->setParameter('actions', [Event::ACTION_DELETE, Event::ACTION_COMPLETE])
            ->getQuery()
            ->getResult()
        ;

        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function cognitiveSingleWeekReport(User $user, DateTime $start, DateTime $end): CognitiveBarReport {
        $report = new CognitiveBarReport($start, $end);

        $events = $this->eventRepository->getCognitivieTest($user, $start, $end);

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        $report->setRoundTo(10);

        return $report;
    }

    public function cognitiveDayReport(User $user, DateTime $start, DateTime $end): CognitiveDayReport {
        $report = new CognitiveDayReport($start, $end, $user->getCognitiveGoal());

        $events = $this->eventRepository->getCognitivieTest($user, $start, $end);

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        $report->setRoundTo(10);

        return $report;
    }

    public function healthSingleWeekReport(User $user, DateTime $start, DateTime $end): WeekCategoryReport
    {
        $report = new WeekCategoryReport($start, $end, HealthRating::nameToValue);

        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_HEALTH)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        return $report;
    }

    public function healthWeeklyReport(User $user, DateTime $start, DateTime $end): HealthWeeklyReport
    {
        $report = new HealthWeeklyReport($start, $end);

        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_HEALTH)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        $report->setGraphMax(5);
        $report->setYAxisIncrement(1);

        return $report;
    }

    public function emotionSingleWeekReport(User $user, DateTime $start, DateTime $end): WeekCategoryReport
    {
        $report = new WeekCategoryReport($start, $end, EmotionRating::nameToValue);

        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_EMOTION)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        return $report;
    }

    public function emotionWeeklyReport(User $user, DateTime $start, DateTime $end): EmotionWeeklyReport
    {
        $report = new EmotionWeeklyReport($start, $end);

        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_EMOTION)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        $report->setGraphMax(5);
        $report->setYAxisIncrement(1);

        return $report;
    }
}