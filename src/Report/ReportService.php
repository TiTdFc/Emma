<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Entity\User;
use App\Repository\EventRepository;
use App\Utility\DateRange;
use App\Utility\EmotionRating;
use App\Utility\EntityFilter;
use App\Utility\EventsFilter;
use App\Utility\GoalProgressBar;
use App\Utility\HealthRating;
use DateInterval;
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
        $this->sortEventsById($events);
        $events = EventsFilter::removeEditsAndDeletes($events);
        $events = EventsFilter::leaveCompleted($events);
        $this->sortEventsByDate($events);

        return $events;
    }

    private function sortEventsByDate(&$events) {
        usort($events, function($a, $b) {
            return $a->getEventDate()->getTimestamp() - $b->getEventDate()->getTimestamp();
        });
    }

    private function sortEventsById(&$events) {
        usort($events, function($a, $b) {
            return $a->getId() - $b->getId();
        });
    }

    public function physicalExerciseReport(User $user, DateTime $start, DateTime $end): ApexGraph
    {
        $events = $this->eventRepository->getPhysicalExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $data = GraphDataFormatter::processSumPerDayOfWeek($events, null,true);

        $series = new ApexSeries('physical exercise', $data);
        $sum = $series->getYValueForX('Total');
        $series->setType(ApexGraphType::TYPE_BAR);

        $miscData = new GraphMiscData();
        $miscData->addRow($series->getXValues());
        $miscData->addRow($series->getYValues());

        $goal = $user->getPhysicalExerciseGoal();
        $graph = new ApexGraph($series);
        $graph->setTotal($sum);
        $graph->setXAxisType('category');
        $graph->setTitle("This Week's Physical Exercise (minutes)");
        $graph->setGoalMet($sum >= $goal && $goal != 0 );
        $graph->setProgress(new GoalProgressBar($sum, $goal));
        $graph->setMiscData($miscData);
        $graph->setGoal($goal);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(false);

        return $graph;
    }

    public function physicalExerciseWeeklyReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getPhysicalExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $events = GraphDataFormatter::aggregateEventsByDate($events);

        $goal = $user->getPhysicalExerciseGoal();
        $series = new ApexSeries('Physical Exercise', GraphDataFormatter::processSumStartOfWeek($events));
        if ($series->isEmpty()) {
            $series->setData(GraphDataFormatter::goal($start, $end, 0));
        }

        $goalSeries = ApexSeries::goal('goal', GraphDataFormatter::goal($start, $end, $goal));

        $graph = new ApexGraph($series, $goalSeries);
        $graph->setGoal($goal);
        $graph->addMax(10);
        $graph->setTicks(8);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(true);

        return $graph;
    }

    public function mentalExerciseReport(User $user, DateTime $start, DateTime $end): ApexGraph
    {
        $events = $this->eventRepository->getMentalExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $data = GraphDataFormatter::processSumPerDayOfWeek($events, null,true);

        $series = new ApexSeries('cognitive exercise', $data);
        $sum = $series->getYValueForX('Total');
        $series->setType(ApexGraphType::TYPE_BAR);

        $miscData = new GraphMiscData();
        $miscData->addRow($series->getXValues());
        $miscData->addRow($series->getYValues());

        $goal = $user->getCognitiveExerciseGoal();
        $graph = new ApexGraph($series);
        $graph->setTotal($sum);
        $graph->setXAxisType('category');
        $graph->setTitle("This Week's Cognitive Exercise (sessions)");
        $graph->setGoalMet($sum >= $goal && $goal != 0 );
        $graph->setProgress(new GoalProgressBar($sum, $goal));
        $graph->setMiscData($miscData);
        $graph->setGoal($goal);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(false);

        return $graph;
    }

    public function mentalExerciseWeeklyReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getMentalExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $events = GraphDataFormatter::aggregateEventsByDate($events);

        $goal = $user->getCognitiveExerciseGoal();
        $series = new ApexSeries('Cognitive Exercise', GraphDataFormatter::processSumStartOfWeek($events));
        if ($series->isEmpty()) {
            $series->setData(GraphDataFormatter::goal($start, $end, 0));
        }

        $goalSeries = ApexSeries::goal('goal', GraphDataFormatter::goal($start, $end, $goal));

        $graph = new ApexGraph($series, $goalSeries);
        $graph->setGoal($goal);
        $graph->addMax(10);
        $graph->setTicks(8);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(true);

        return $graph;
    }

    public function wellbeingExerciseReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getWellbeingExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $data = GraphDataFormatter::processSumPerDayOfWeek($events, null,true);

        $series = new ApexSeries('Wellbeing exercise', $data);
        $sum = $series->getYValueForX('Total');
        $series->setType(ApexGraphType::TYPE_BAR);

        $miscData = new GraphMiscData();
        $miscData->addRow($series->getXValues());
        $miscData->addRow($series->getYValues());

        $goal = $user->getWellbeingExerciseGoal();
        $graph = new ApexGraph($series);
        $graph->setTotal($sum);
        $graph->setXAxisType('category');
        $graph->setTitle("This Week's Well-being Exercise (sessions)");
        $graph->setGoalMet($sum >= $goal && $goal != 0 );
        $graph->setProgress(new GoalProgressBar($sum, $goal));
        $graph->setMiscData($miscData);
        $graph->setGoal($goal);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(false);

        return $graph;
    }

    public function wellbeingExerciseWeeklyReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getWellbeingExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $events = GraphDataFormatter::aggregateEventsByDate($events);

        $goal = $user->getWellbeingExerciseGoal();
        $series = new ApexSeries('Well-being Exercise', GraphDataFormatter::processSumStartOfWeek($events));
        if ($series->isEmpty()) {
            $series->setData(GraphDataFormatter::goal($start, $end, 0));
        }

        $goalSeries = ApexSeries::goal('goal', GraphDataFormatter::goal($start, $end, $goal));

        $graph = new ApexGraph($series, $goalSeries);
        $graph->setGoal($goal);
        $graph->addMax(10);
        $graph->setTicks(8);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(true);

        return $graph;
    }

    public function weightSingleWeekReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getWeightExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $weightSeries = new ApexSeries('weight', GraphDataFormatter::processDateToValue($events));
        $goalSeries = ApexSeries::goal('goal', GraphDataFormatter::goal($start, $end, $user->getWeightGoal()));

        // We add a fake day at the beginning and end so the graph is easier to display
        // with the days of the week underneath. Otherwise, the first day starts at the very left of the graph
        // and it's not visually pretty to have the box label under that and the y-axis labels
        $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeExpandData($start, $end, null, 'P1D'));
        $fakeSeries->makeInvisible();

        $dates = DateRange::generateDateRangeKeys($start, $end, new DateInterval('P1D'), 'n/j/Y');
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
        $graph->setYAxisTitle('Weight (lbs)');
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
        $events = $this->eventRepository->getWeightExercise($user, $start, $end);
        $events = $this->preProcessEvents($events);

        $weightSeries = new ApexSeries('weight', GraphDataFormatter::processAverageStartOfWeek($events));
        if ($weightSeries->isEmpty()) {
            $weightSeries->setData(GraphDataFormatter::goal($start, $end, 0));
        }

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
        if ($systolic->isEmpty()) {
            $systolic->setData(GraphDataFormatter::goal($start, $end, 0));
        }
        $systolic->setColor(ApexSeries::COLOR_BLUE);

        $diastolic = new ApexSeries('diastolic', GraphDataFormatter::processBloodPressureDiastolicWeek($events));
        if ($diastolic->isEmpty()) {
            $diastolic->setData(GraphDataFormatter::goal($start, $end, 0));
        }
        $diastolic->setColor(ApexSeries::COLOR_ORANGE);

        $goalSystolic = ApexSeries::goal('goal-systolic', GraphDataFormatter::goal($start, $end, $user->getBloodPressureGoal()->getSystolic()));
        $goalSystolic->setColor(ApexSeries::COLOR_BLUE);

        $goalDiastolic = ApexSeries::goal('goal-diastolic', GraphDataFormatter::goal($start, $end, $user->getBloodPressureGoal()->getDiastolic()));
        $goalDiastolic->setColor(ApexSeries::COLOR_ORANGE);

        $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeExpandData($start, $end, null, 'P1D'));
        $fakeSeries->makeInvisible();

        $dates = DateRange::generateDateRangeKeys($start, $end, new DateInterval('P1D'), 'n/j/Y');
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
    }

    public function bloodPressureWeeklyReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_BLOOD_PRESSURE)
            ->orderBy('event.eventDate', 'ASC')
            ->getQuery()
            ->getResult()
        ;
        $events = $this->preProcessEvents($events);

        $systolic = new ApexSeries('systolic', GraphDataFormatter::processBloodPressureSystolicWeek($events));
        if ($systolic->isEmpty()) {
            $systolic->setData(GraphDataFormatter::goal($start, $end, 0));
        }
        $systolic->setColor(ApexSeries::COLOR_BLUE);

        $diastolic = new ApexSeries('diastolic', GraphDataFormatter::processBloodPressureDiastolicWeek($events));
        if ($diastolic->isEmpty()) {
            $diastolic->setData(GraphDataFormatter::goal($start, $end, 0));
        }
        $diastolic->setColor(ApexSeries::COLOR_ORANGE);

        $goalSystolic = ApexSeries::goal('goal-systolic', GraphDataFormatter::goal($start, $end, $user->getBloodPressureGoal()->getSystolic()));
        $goalSystolic->setColor(ApexSeries::COLOR_BLUE);

        $goalDiastolic = ApexSeries::goal('goal-diastolic', GraphDataFormatter::goal($start, $end, $user->getBloodPressureGoal()->getDiastolic()));
        $goalDiastolic->setColor(ApexSeries::COLOR_ORANGE);

        $graph = new ApexGraph($systolic, $diastolic, $goalSystolic, $goalDiastolic);
        $graph->setGoal($user->getBloodPressureGoal());
        $graph->addMax(10);
        $graph->setTicks(8);
        $graph->roundYMaxTo(100);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(true);

        return $graph;
    }

    public function medicationSingleWeekReport(User $user, DateTime $start, DateTime $end): MedicationsReport {
        $report = new MedicationsReport($user->getMedicationCategories(), $start, $end);

        $events = $this->eventRepository->getMedicationsQueryBuilder($user, $start, $end)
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
        $medications = $this->eventRepository->createDefaultQueryBuilder()
            ->andWhere('event.user = :user')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.recurringHide = :recurringHide')
            ->andWhere('event.recurring = :recurring')
            ->setParameters([
                                'user' => $user,
                                'healthTrackType' => Event::TRACK_TYPE_MEDICATION,
                                'recurringHide' => true,
                                'recurring' => true
                            ])
            ->getQuery()
            ->getResult()
        ;

        $medications = EventsFilter::getDailyMedicationEvents($medications);


        $range = DateRange::monthFromDateTime($start);
        $report = new MedicationsMonthReport($range->getStart(), $range->getEnd(), count($medications), new DateTime());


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

    public function cognitiveSingleWeekReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getCognitivieTest($user, $start, $end);
        $events = EntityFilter::leaveNewestByToken($events);
        $events = EventsFilter::leaveNewestByTypeAndDate($events);
        $events = EventsFilter::leaveCompleted($events);
        $this->sortEventsByDate($events);

        $results = GraphDataFormatter::processCognitiveTestingWeek($events, null);
        $data = $results['data'];
        $max = $results['max'];

        $series = new ApexSeries('Cognitive Testing', $data);
        $series->setType(ApexGraphType::TYPE_BAR);

        $goal = $user->getCognitiveTestingGoal();
        $goalData = [];
        foreach($data as $value) {
            $goalData[] = [
                'x' => $value['x'],
                'y' => $goal
            ];
        }
        $goalSeries = ApexSeries::goal('goal', $goalData);

        $miscData = new GraphMiscData();
        $miscData->addRow($series->getXValues());

        $yValues = $series->getYValues();

        // The last value is an average, limit it to two decimal places, otherwise the formatting
        // is off
        $average = $yValues[count($yValues) - 1];
        if (null !== $average) {
            $yValues[count($yValues) - 1] = number_format($average, 2);
        }

        $miscData->addRow($yValues);

        $goal = $user->getCognitiveTestingGoal();
        $graph = new ApexGraph($series, $goalSeries);
        $graph->considerMax($max);
        $graph->setXAxisType('category');
        $graph->setTitle("This Week's Cognitive Testing");
        $graph->setYAxisTitle('Number Correct');
        $graph->setMiscData($miscData);
        $graph->setGoal($goal);
        $graph->addMax(10);
        $graph->roundY(10);
        $graph->setMin(0);
        $graph->setShowXAxisLabels(false);

        return $graph;
    }

    public function cognitiveDayReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        $events = $this->eventRepository->getCognitivieTest($user, $start, $end);
        $events = EntityFilter::leaveNewestByToken($events);
        $events = EventsFilter::leaveNewestByTypeAndDate($events);
        $events = EventsFilter::leaveCompleted($events);
        $this->sortEventsByDate($events);

        $results = GraphDataFormatter::processCognitiveTestingPerDay($events);
        $data = $results['data'];

        $series = new ApexSeries('Cognitive Testing', $data);
        if ($series->isEmpty()) {
            $series->setData(GraphDataFormatter::goal($start, $end, 0));
        }
        $max = $results['max'];

        $goal = $user->getCognitiveTestingGoal();
        $goalSeries = ApexSeries::goal('goal', GraphDataFormatter::goal($start, $end, $goal));

        $series->setType(ApexGraphType::TYPE_LINE);

        $graph = new ApexGraph($series, $goalSeries);
        $graph->considerMax($max);
        $graph->setTitle('');
        $graph->setYAxisTitle('Number Correct');
        $graph->setGoal($goal);
        $graph->roundY(10);
        $graph->setMin(0);

        return $graph;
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
        
        $events = EventsFilter::leaveNewest($events);
        $events = EventsFilter::leaveCompleted($events);
        $events = EventsFilter::leaveNewestForHealthEmotion($events);

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        return $report;
    }

    public function healthWeeklyReport(User $user, DateTime $start, DateTime $end): ApexGraph
    {
        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_HEALTH)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        $events = EventsFilter::leaveNewest($events);
        $events = EventsFilter::leaveCompleted($events);
        $events = EventsFilter::leaveNewestForHealthEmotion($events);

        $graph = new ApexGraph();

        $splitData = GraphDataFormatter::splitForHealthCategoryValue($events);
        foreach($splitData as $category => $data) {
            $color = HealthRating::colorFromString($category);
            $series = new ApexSeries($category, GraphDataFormatter::processAverageStartOfWeek($data));
            if ($series->isEmpty()) {
                $series->setData(GraphDataFormatter::goal($start, $end, 0));
            }

            $series->setColor($color);
            $graph->addData($series);
        }

        $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeData($start, $end, null));
        $fakeSeries->makeInvisible();
        $graph->addData($fakeSeries);

        $graph->setTicks(5);
        $graph->setMin(0);
        if ($graph->getMax() < 1) {
            $graph->setMax(1);
        }
        $graph->setYAxisTitle('Rating (average)');
        $graph->setShowXAxisLabels(true);

        return $graph;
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

        $events = EventsFilter::leaveNewest($events);
        $events = EventsFilter::leaveCompleted($events);
        $events = EventsFilter::leaveNewestForHealthEmotion($events);

        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();

        return $report;
    }

    public function emotionWeeklyReport(User $user, DateTime $start, DateTime $end): ApexGraph
    {
        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_EMOTION)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        $events = EventsFilter::leaveNewest($events);
        $events = EventsFilter::leaveCompleted($events);
        $events = EventsFilter::leaveNewestForHealthEmotion($events);

        $graph = new ApexGraph();

        $splitData = GraphDataFormatter::splitForEmotionCategoryValue($events);
        foreach($splitData as $category => $data) {
            $color = EmotionRating::colorFromString($category);
            $series = new ApexSeries($category, GraphDataFormatter::processAverageStartOfWeek($data));
            if ($series->isEmpty()) {
                $series->setData(GraphDataFormatter::goal($start, $end, 0));
            }
            $series->setColor($color);
            $graph->addData($series);
        }

        $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeData($start, $end, null));
        $fakeSeries->makeInvisible();
        $graph->addData($fakeSeries);
        $graph->setTicks(5);
        $graph->setMin(0);
        if ($graph->getMax() < 1) {
            $graph->setMax(1);
        }
        $graph->setYAxisTitle('Rating (average)');
        $graph->setShowXAxisLabels(true);

        return $graph;
    }
}