<?php

namespace App\Controller;

use App\Entity\Entry;
use App\Entity\Event;
use App\Entity\Interaction;
use App\Entity\User;
use App\Repository\EntryRepository;
use App\Repository\EventRepository;
use App\Repository\InteractionRepository;
use App\Repository\StaticEntryRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class ReportsController
 * @package App\Controller
 * @Route("/reports")
 */
class ReportsController extends AbstractController
{
    /**
     * @Route("/interactions", name="interactions_user_list")
     * @param UserRepository $userRepository
     * @return Response
     */
    public function interactionUserList(UserRepository $userRepository)
    {
        $users = $userRepository->findAll();

        return $this->render('reports/interaction_user_list.html.twig',
            array(
                'users' => $users
            ));
    }

    /**
     * @Route("/interactions/{userId}", name="interactions_by_user")
     * @param UserRepository $userRepository
     * @param InteractionRepository $interactionRepository
     * @param int $userId
     * @return Response
     */
    public function interactionsByUser(UserRepository $userRepository, InteractionRepository $interactionRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $interactions = $interactionRepository->findBy(array('participantId' => $userId));

        $doctrine = $this->getDoctrine();

        return $this->render('reports/interactions_by_user.html.twig',
            array(
                'user'          => $user,
                'interactions'  => $interactions,
                'doctrine'      => $doctrine
            ));
    }

    /**
     * @Route("/events/{userId}", name="events_by_user")
     * @param UserRepository $userRepository
     * @param EventRepository $eventRepository
     * @param int $userId
     * @return Response
     */
    public function eventsByUser(UserRepository $userRepository, EventRepository $eventRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);
        $events = $eventRepository->findBy(array('participantId' => $userId));

        return $this->render('reports/events_by_user.html.twig',
            array(
                'user'      => $user,
                'events'    => $events
            ));
    }

    /**
     * @Route("/summary-report-by-user/{userId}", name="summary_report_by_user")
     * @param UserRepository $userRepository
     * @param InteractionRepository $interactionRepository
     * @param EventRepository $eventRepository
     * @param int $userId
     */
    public function summaryReport(
        UserRepository $userRepository,
        InteractionRepository $interactionRepository,
        EventRepository $eventRepository,
        EntryRepository $entryRepository,
        int $userId)
    {
        $user = $userRepository->findOrException($userId);
        $events = $eventRepository->findBy(array('participantId' => $userId));
        $interactions = $interactionRepository->findBy(array('participantId' => $userId));
        $entries = $entryRepository->findBy(array('participantId' => $userId));
        $today = new \DateTime('now');

        // from interaction table
        $distinctUses = 0;
        $totalTaps = 0;

        // from events table
        $scheduledEvents = 0;
        $nonScheduledEvents = 0;
        $highPriorityEvents = 0;
        $repeatedEvents = 0;
        $phyExEvents = 0;
        $mentExEvents = 0;
        $wbExEvents = 0;
        $completedScheduledEvents = 0;
        $completedNonScheduledEvents = 0;
        $completedHighPriorityEvents = 0;
        $completedRepeatEvents = 0;
        $completedPhyExEvents = 0;
        $completedMentExEvents = 0;
        $completedWbExEvents = 0;
        $numTotalFolders = 0;
        $numTotalNotes = 0;
        $numItemsInCalendar = 0;
        $hiddenEventsCount = 0;
        $amountPhyEx = 0;
        $amountMentEx = 0;
        $amountWbEx = 0;
        $scheduledEventsWordCount = 0;
        $nonScheduledEventsWordCount = 0;
        $scheduledEventsCharacterCount = 0;
        $nonScheduledEventsCharacterCount = 0;
        $sumEventsCharacterCount = 0;
        $functZonesWordCount = 0;
        $ltGoalsWordCount = 0;
        $userNotesWordCount = 0;
        $sumWordCountNotes = 0;
        $functZonesCharacterCount = 0;
        $ltGoalsCharacterCount = 0;
        $userNotesCharacterCount = 0;
        $sumCharacterCountNotes = 0;
        $wbJournalWordCount = 0;
        $wbJournalCharacterCount = 0;

        foreach ($interactions as $interaction) {
           // pull taps info here

        }

        foreach ($events as $event) {
            // only dealing with events on today's date
            if ($event->getEventDate()->format('Y-m-d') == $today->format('Y-m-d')) {

                // scheduled events & word/character count
                if ($event->getNoSpecifiedTime() == 0) {
                    $scheduledEvents++;
                    $scheduledEventsWordCount = $scheduledEventsWordCount + str_word_count($event->getTaskTitle())
                        + str_word_count($event->getTaskDescription());

                    $scheduledEventsCharacterCount = $scheduledEventsCharacterCount + strlen($event->getTaskTitle())
                        + strlen($event->getTaskDescription());
                }

                // non-scheduled events and word/character count
                if ($event->getNoSpecifiedTime() == 1) {
                    $nonScheduledEvents++;
                    $nonScheduledEventsWordCount = $nonScheduledEventsWordCount + str_word_count($event->getTaskTitle())
                        + str_word_count($event->getTaskDescription());

                    $nonScheduledEventsCharacterCount = $nonScheduledEventsCharacterCount + strlen($event->getTaskTitle())
                        + strlen($event->getTaskDescription());
                }

                // high priority
                if ($event->getPriority() == 1) {
                    $highPriorityEvents++;
                }

                // repeated events
                if ($event->isRecurring()) {
                    $repeatedEvents++;
                }

                // physical exercise events
                if ($event->getHealthTrackType() == Event::TRACK_TYPE_PHYSICAL) {
                    $phyExEvents++;
                }

                // mental exercise events
                if ($event->getHealthTrackType() == Event::TRACK_TYPE_MENTAL) {
                    $mentExEvents++;
                }

                // well-being exercise events
                if ($event->getHealthTrackType() == Event::TRACK_TYPE_WELLBEING) {
                    $wbExEvents++;
                }

                // completed scheduled events
                if (($event->isCompleted()) && ($event->getNoSpecifiedTime() == 0)) {
                    $completedScheduledEvents++;
                }

                // completed non-scheduled events
                if (($event->isCompleted()) && ($event->getNoSpecifiedTime() == 1)) {
                    $completedNonScheduledEvents++;
                }

                // completed high priority events
                if (($event->isCompleted()) && ($event->getPriority() == 1)) {
                    $completedHighPriorityEvents++;
                }

                // completed repeated events
                if (($event->isCompleted()) && ($event->isRecurring())) {
                    $completedRepeatEvents++;
                }

                // completed physical exercise events
                if (($event->isCompleted()) && ($event->getHealthTrackType() == Event::TRACK_TYPE_PHYSICAL)) {
                    $completedPhyExEvents++;
                }

                // completed mental exercise events
                if (($event->isCompleted()) && ($event->getHealthTrackType() == Event::TRACK_TYPE_MENTAL)) {
                    $completedMentExEvents++;
                }

                // completed well-being exercise events
                if (($event->isCompleted()) && ($event->getHealthTrackType() == Event::TRACK_TYPE_WELLBEING)) {
                    $completedWbExEvents++;
                }

                // number of items in calendar
                if (($event->getEventType() == Event::TYPE_SCHEDULED) && ($event->getRecurringHide() == 0)) {
                    $numItemsInCalendar++;
                }

                // hidden events count
                if (($event->getEventType() == Event::TYPE_SCHEDULED) && ($event->getRecurringHide() == 1)) {
                    $hiddenEventsCount++;
                }

                // physical exercise minutes
                if ($event->getHealthTrackType() == Event::TRACK_TYPE_PHYSICAL) {
                    $amountPhyEx = $amountPhyEx + $event->getHealthTrackDataInt();
                }

                // mental exercise instances
                if ($event->getHealthTrackType() == Event::TRACK_TYPE_MENTAL) {
                    $amountMentEx = $amountMentEx + $event->getHealthTrackDataInt();
                }

                // well-being exercise instances
                if ($event->getHealthTrackType() == Event::TRACK_TYPE_WELLBEING) {
                    $amountWbEx = $amountWbEx + $event->getHealthTrackDataInt();
                }


            }
        }

        foreach ($entries as $entry) {
            if ($entry->getTimestampLocal()->format('Y-m-d') == $today->format('Y-m-d')) {

                // total folders
                if ($entry->getEntryType() == Entry::TYPE_FOLDER) {
                    $numTotalFolders++;
                }

                // total notes
                if ($entry->getEntryType() == Entry::TYPE_NOTE) {
                    $numTotalNotes++;
                }

            }
        }

        // sums tracked here
        $sumNumEvents = $scheduledEvents + $nonScheduledEvents;
        $sumHealthTrackEvents = $phyExEvents + $mentExEvents + $wbExEvents;
        $sumCompletedEvents = $completedScheduledEvents + $completedNonScheduledEvents;
        $sumCompletedHealthTrackEvents = $completedPhyExEvents + $completedMentExEvents + $completedWbExEvents;
        $sumWordCount = $scheduledEventsWordCount + $nonScheduledEventsWordCount;
        $sumEventsCharacterCount = $scheduledEventsCharacterCount + $nonScheduledEventsCharacterCount;


        return $this->render('reports/summary_report_by_user.html.twig',
            array(
                'user'                              => $user,
                'sumNumEvents'                      => $sumNumEvents,
                'sumHealthTrackEvents'              => $sumHealthTrackEvents,
                'sumCompletedEvents'                => $sumCompletedEvents,
                'sumCompletedHealthTrackEvents'     => $sumCompletedHealthTrackEvents,
                'sumWordCount'                      => $sumWordCount,
                'sumEventsCharacterCount'           => $sumEventsCharacterCount,
                'scheduledEvents'                   => $scheduledEvents,
                'nonScheduledEvents'                => $nonScheduledEvents,
                'highPriorityEvents'                => $highPriorityEvents,
                'repeatedEvents'                    => $repeatedEvents,
                'phyExEvents'                       => $phyExEvents,
                'mentExEvents'                      => $mentExEvents,
                'wbExEvents'                        => $wbExEvents,
                'completedScheduledEvents'          => $completedScheduledEvents,
                'completedNonScheduledEvents'       => $completedNonScheduledEvents,
                'completedHighPriorityEvents'       => $completedHighPriorityEvents,
                'completedRepeatEvents'             => $completedRepeatEvents,
                'completedPhyExEvents'              => $completedPhyExEvents,
                'completedMentExEvents'             => $completedMentExEvents,
                'completedWbExEvents'               => $completedWbExEvents,
                'numTotalFolders'                   => $numTotalFolders,
                'numTotalNotes'                     => $numTotalNotes,
                'numItemsInCalendar'                => $numItemsInCalendar,
                'hiddenEventsCount'                 => $hiddenEventsCount,
                'amountPhyEx'                       => $amountPhyEx,
                'amountMentEx'                      => $amountMentEx,
                'amountWbEx'                        => $amountWbEx,
                'scheduledEventsWordCount'          => $scheduledEventsWordCount,
                'nonScheduledEventsWordCount'       => $nonScheduledEventsWordCount,
                'scheduledEventsCharacterCount'     => $scheduledEventsCharacterCount,
                'nonScheduledEventsCharacterCount'  => $nonScheduledEventsCharacterCount,



            ));
    }

}