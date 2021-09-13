<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Participant;
use App\Repository\EventRepository;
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

    public function physicalExerciseReport(Participant $participant, DateTime $start, DateTime $end): DayReport {
        $report = new DayReport($start, $end, $participant->getPhysicalExerciseGoal());

        $events = $this->eventRepository->getPhysicalExercise($participant, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function physicalExerciseWeeklyReport(Participant $participant, DateTime $start, DateTime $end): WeekReport {
        $report = new WeekReport($start, $end, $participant->getPhysicalExerciseGoal());

        $events = $this->eventRepository->getPhysicalExercise($participant, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->calculateStats();
        $report->setGraphMin(0);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 30));

        return $report;
    }

    public function mentalExerciseReport(Participant $participant, DateTime $start, DateTime $end): DayReport {
        $report = new DayReport($start, $end, $participant->getMentalExerciseGoal());

        $events = $this->eventRepository->getMentalExercise($participant, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function mentalExerciseWeeklyReport(Participant $participant, DateTime $start, DateTime $end): WeekReport {
        $report = new WeekReport($start, $end, $participant->getMentalExerciseGoal());

        $events = $this->eventRepository->getMentalExercise($participant, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->calculateStats();
        $report->setGraphMin(0);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 3));

        return $report;
    }

    public function wellbeingExerciseReport(Participant $participant, DateTime $start, DateTime $end): DayReport {
        $report = new DayReport($start, $end, $participant->getWellbeingExerciseGoal());

        $events = $this->eventRepository->getWellbeingExercise($participant, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        return $report;
    }

    public function wellbeingExerciseWeeklyReport(Participant $participant, DateTime $start, DateTime $end): WeekReport {
        $report = new WeekReport($start, $end, $participant->getWellbeingExerciseGoal());

        $events = $this->eventRepository->getWellbeingExercise($participant, $start, $end);
        foreach($events as $event) {
            $report->addEvent($event);
        }

        $report->calculateStats();
        $report->setGraphMin(0);
        $report->setGraphMax(max($report->getGraphMax(), $report->getGoal() + 3));

        return $report;
    }
}