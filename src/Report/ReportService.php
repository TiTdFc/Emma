<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Entity\User;
use App\Repository\EventRepository;
use App\Utility\BloodPressure;
use App\Utility\DateRange;
use App\Utility\EmotionRating;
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

    public function weightSingleWeekReport(User $user, DateTime $start, DateTime $end): SingleWeekFloatReport {
        $report = new SingleWeekFloatReport($start, $end, $user->getWeightGoal());

        $events = $this->eventRepository->getWeightExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();
        $report->setGraphMin(0);
        $report->setRoundTo(20);
        $report->setYAxisIncrement(20);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 10));

        return $report;
    }

    public function weightWeeklyReport(User $user, DateTime $start, DateTime $end): WeekReport {
        $report = new WeekReport($start, $end, $user->getWeightGoal());

        $events = $this->eventRepository->getWeightExercise($user, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->process();
        $report->setGraphMin(0);
        $report->setRoundTo(20);
        $report->setYAxisIncrement(20);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 10));

        return $report;
    }

    public function bloodPressureSingleWeekReport(User $user, DateTime $start, DateTime $end): SingleWeekBloodPressureReport {
        $report = new SingleWeekBloodPressureReport($start, $end, $user->getBloodPressureGoal());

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