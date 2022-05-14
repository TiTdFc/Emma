<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Entity\User;
use App\Repository\EventRepository;
use App\Utility\DateRange;
use App\Utility\DateUtil;
use App\Utility\EmotionRating;
use App\Utility\EntityFilter;
use App\Utility\EventCollection;
use App\Utility\EventsFilter;
use App\Utility\GoalProgressBar;
use App\Utility\HealthRating;
use App\Utility\OpenDateRange;
use DateInterval;
use DateTime;
use DateTimeZone;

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

        if ($graph->getMax() > 30) {
            $graph->setMax(30);
            $graph->setTicks(6);
        }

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

        if ($graph->getMax() > 30) {
            $graph->setMax(30);
            $graph->setTicks(6);
        }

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

        if ($graph->getMax() > 30) {
            $graph->setMax(30);
            $graph->setTicks(6);
        }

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

        if ($graph->getMax() > 30) {
            $graph->setMax(30);
            $graph->setTicks(6);
        }

        return $graph;
    }

    public function weightSingleWeekReport(User $user, DateTime $start, DateTime $end): ApexGraph {
        // Events only care about the day, not the hour/minute
        $start = $start->setTime(0, 0);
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
        // Note: We do not set a constraint on the recurringEndDate, because
        // it gets tricky. Something that starts 1/1/2020 might end on 2/1/2020 with a DELETE event
        // but you have to select both in the query and start will have NULL for the recurringEndDate value.
        // we perform some checking after the query to filter results
        $queryBuilder = $this->eventRepository->createDefaultQueryBuilder();
        $events = $queryBuilder
            ->andWhere('event.user = :user')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.recurringStartDate < :end')
            ->andWhere('event.action IN (:actions)')
            ->setParameters([
                'user' => $user,
                'healthTrackType' => Event::TRACK_TYPE_MEDICATION,
                'actions' => [Event::ACTION_CREATE, Event::ACTION_DELETE, Event::ACTION_EDIT],
                'end' => $end
            ])
            ->getQuery()
            ->getResult()
        ;

        EventCollection::sortByCreation($events);

        $targetMedications = [];

        $weekRange = new OpenDateRange($start, $end);

        // We set the most recent event. In the case of medications, this can give us a recurring end date
        // in addition to a recurring start date
        /** @var Event $event */
        foreach($events as $event) {
            $targetMedications[$event->getToken()] = $event;
        }

        $final = [];
        /** @var Event $event */
        foreach($targetMedications as $token => $event) {
            $eventRange = new OpenDateRange($event->getRecurringStartDate(), $event->getRecurringEndDate());
            if ($eventRange->getEndTimestamp() < $weekRange->getStartTimestamp()) {
                continue;
            }

            $final[] = $event;
        }

        $categories = [];
        $counter = 0;
        foreach($final as $finum) {
            $categories[$finum->getMedicationSlot()] = $counter;
            $counter++;
        }

        $report = new MedicationsReport($categories, $start, $end);

        $events = $this->eventRepository->getMedicationsQueryBuilder($user, $start, $end)
            ->andWhere('event.action = :action')
            ->setParameter('action', Event::ACTION_COMPLETE)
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
        $range->setTimezone(new DateTimeZone('UTC'));

        // Note: We do not set a constraint on the recurringEndDate, because
        // it gets tricky. Something that starts 1/1/2020 might end on 2/1/2020 with a DELETE event
        // but you have to select both in the query and start will have NULL for the recurringEndDate value.
        // we perform some checking after the query to filter results
        $queryBuilder = $this->eventRepository->createDefaultQueryBuilder();
        $events = $queryBuilder
            ->andWhere('event.user = :user')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.recurringStartDate < :end')
            ->andWhere('event.action IN (:actions)')
            ->setParameters([
                                'user' => $user,
                                'healthTrackType' => Event::TRACK_TYPE_MEDICATION,
                                'actions' => [Event::ACTION_CREATE, Event::ACTION_DELETE, Event::ACTION_EDIT],
                                'end' => $range->getEnd()
                            ])
            ->getQuery()
            ->getResult()
        ;

        EventCollection::sortByCreation($events);

        $targetMedications = [];

        $monthRange = new OpenDateRange($range->getStart(), $range->getEnd());

        // We set the most recent event. In the case of medications, this can give us a recurring end date
        // in addition to a recurring start date
        /** @var Event $event */
        foreach($events as $event) {
            $targetMedications[$event->getToken()] = $event;
        }

        $final = [];
        /** @var Event $event */
        foreach($targetMedications as $token => $event) {
            $eventRange = new OpenDateRange($event->getRecurringStartDate(), $event->getRecurringEndDate());
            if ($eventRange->getEndTimestamp() < $monthRange->getStartTimestamp()) {
                continue;
            }

            $final[] = $event;
        }

        $report = new MedicationsMonthReport($range->getStart(), $range->getEnd(), $final);

        $events = $this->eventRepository->getMedicationsQueryBuilder($user, $range->getStart(), $range->getEnd())
            ->andWhere('event.action = :action')
            ->setParameter('action', Event::ACTION_COMPLETE)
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

        $events = EventsFilter::leaveNewestByTypeAndDate($events);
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
            $yValues[count($yValues) - 1] = number_format($average, 0);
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
        $events = EventsFilter::leaveNewestByTypeAndDate($events);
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
        $start = $start->setTime(0, 0);
        $report = new WeekCategoryReport($start, $end, HealthRating::nameToValue);

        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.action = :action')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_HEALTH)
            ->setParameter('action', Event::ACTION_COMPLETE)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;
        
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
            ->andWhere('event.action = :action')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_HEALTH)
            ->setParameter('action', Event::ACTION_COMPLETE)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        $events = EventsFilter::leaveNewestForHealthEmotion($events);

        $graph = new ApexGraph();

        $hasData = false;
        $splitData = GraphDataFormatter::splitForHealthCategoryValue($events);
        foreach($splitData as $category => $data) {
            $color = HealthRating::colorFromString($category);

            $categoryValue = HealthRating::valueFromString($category);
            $categoryName = HealthRating::valueToName[$categoryValue];

            $series = new ApexSeries($categoryName, GraphDataFormatter::processAverageStartOfWeek($data));
            if (!$series->isEmpty()) {
                $series->setColor($color);
                $graph->addData($series);
                $hasData = true;
            }
        }

        if ($hasData) {
            $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeData($start, $end, null));
            $fakeSeries->makeInvisible();
            $graph->addData($fakeSeries);
        }

        $graph->setMin(0);
        $graph->setMax(5);
        $graph->setTicks(5);
        $graph->setYAxisTitle('Rating (average)');
        $graph->setShowXAxisLabels(true);

        return $graph;
    }

    public function emotionSingleWeekReport(User $user, DateTime $start, DateTime $end): WeekCategoryReport
    {
        $start = $start->setTime(0, 0);
        $report = new WeekCategoryReport($start, $end, EmotionRating::nameToValue);

        $events = $this->eventRepository->getGenericQueryBuilder($user, $start, $end)
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.action = :action')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_EMOTION)
            ->setParameter('action', Event::ACTION_COMPLETE)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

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
            ->andWhere('event.action = :action')
            ->setParameter('healthTrackType', Event::TRACK_TYPE_EMOTION)
            ->setParameter('action', Event::ACTION_COMPLETE)
            ->orderBy('event.timestampLocal', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        $events = EventsFilter::leaveNewestForHealthEmotion($events);

        $graph = new ApexGraph();

        $hasData = false;
        $splitData = GraphDataFormatter::splitForEmotionCategoryValue($events);
        foreach($splitData as $category => $data) {
            $color = EmotionRating::colorFromString($category);

            $categoryValue = EmotionRating::valueFromString($category);
            $categoryName = EmotionRating::valueToName[$categoryValue];

            $series = new ApexSeries($categoryName, GraphDataFormatter::processAverageStartOfWeek($data));
            if (!$series->isEmpty()) {
                $series->setColor($color);
                $graph->addData($series);
                $hasData = true;
            }
        }

        if ($hasData) {
            $fakeSeries = new ApexSeries('', GraphDataFormatter::fakeData($start, $end, null));
            $fakeSeries->makeInvisible();
            $graph->addData($fakeSeries);
        }

        $graph->setMin(0.0);
        $graph->setMax(5);
        $graph->setTicks(5);
        $graph->setYAxisTitle('Rating (average)');
        $graph->setShowXAxisLabels(true);

        return $graph;
    }
}