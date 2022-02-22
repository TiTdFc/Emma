<?php

namespace App\Controller;

use App\Database\DatabaseExporter;
use App\Entity\Element;
use App\Entity\Entry;
use App\Entity\Event;
use App\Entity\Interaction;
use App\Form\Model\TableDownloadModel;
use App\Form\Model\TapsDownloadModel;
use App\Form\TableDownloadFormType;
use App\Form\TapsDownloadFormType;
use App\Repository\EntryRepository;
use App\Repository\EventRepository;
use App\Repository\InteractionRepository;
use DateInterval;
use DateTimeInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * Class DownloadsController
 * @package App\Controller
 * @Route("/downloads")
 */
class DownloadsController extends AbstractController
{
    /**
     * @var InteractionRepository
     */
    private $interactionRepository;

    /**
     * @var EntryRepository
     */
    private $entryRepository;

    /**
     * @var EventRepository
     */
    private $eventRepository;

    /**
     * @var DatabaseExporter
     */
    private $databaseExporter;

    public function __construct(
        InteractionRepository $interactionRepository,
        EntryRepository $entryRepository,
        EventRepository $eventRepository,
        DatabaseExporter $databaseExporter)
    {
        $this->interactionRepository = $interactionRepository;
        $this->entryRepository = $entryRepository;
        $this->eventRepository = $eventRepository;
        $this->databaseExporter = $databaseExporter;
    }

    /**
     * @Route("/entries-table-download", name="downloads_entries_table_download")
     */
    public function downloadEntriesTable(): Response
    {
        $result = $this->databaseExporter->getFullTable('entries');

        $time = new \DateTime('now');

        $fileName = $time->format('Y-m-d H:i:s') . " entries.csv";

        $response = new StreamedResponse();
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$fileName\"");
        $response->setCallback(function() use ($result) {
            $output = fopen("php://output", "w");

            foreach($this->databaseExporter->formatData($result) as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        });

        return $response;
    }

    /**
     * @Route("/events-table-download", name="downloads_events_table_download")
     */
    public function downloadEventsTable(): Response
    {
        $result = $this->databaseExporter->getFullTable('events');

        $time = new \DateTime('now');

        $fileName = $time->format('Y-m-d H:i:s') . " events.csv";

        $response = new StreamedResponse();
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$fileName\"");
        $response->setCallback(function() use ($result) {
            $output = fopen("php://output", "w");

            foreach($this->databaseExporter->formatData($result) as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        });

        return $response;
    }

    /**
     * @Route("/interactions-table-download", name="downloads_interactions_table_download")
     */
    public function downloadInteractionsTable(): Response
    {
        $result = $this->databaseExporter->getFullTable('interactions');

        $time = new \DateTime('now');

        $fileName = $time->format('Y-m-d H:i:s') . " interactions.csv";

        $response = new StreamedResponse();
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$fileName\"");
        $response->setCallback(function() use ($result) {
            $output = fopen("php://output", "w");

            foreach($this->databaseExporter->formatData($result) as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        });

        return $response;
    }

    /**
     * @Route("/table-download", name="downloads_table_download", methods={"GET", "POST"})
     */
    public function downloadTable(
        Request $request,
        FormFactoryInterface $formFactory): Response
    {
        $model = new TableDownloadModel();
        $form = $formFactory->createNamed(
            '',
            TableDownloadFormType::class,
            $model, [
                'csrf_protection' => false,
                'method' => 'GET',
                'allow_extra_fields' => true,
            ]
        );

        $form->handleRequest($request);
        if (!$form->isSubmitted()) {
            throw new BadRequestException('Not enough information to download table');
        }
//        if (!$form->isValid()) {
//            throw new BadRequestException($form->getErrors(true));
//        }

        // if there is a participant id, we'll get the data for just that user, if not we'll get all data
        if ($request->get('participantId')) {
            $result = $this->databaseExporter->getDataForParticipant(
                $model->getTableName(),
                $model->getParticipantId(),
                $model->getBeginDate(),
                $model->getEndDate()
            );

            $fileName = $this->databaseExporter->generateFileName(
                $model->getTableName(),
                $model->getParticipantId(),
                $model->getBeginDate(),
                $model->getEndDate()
            );

        } else {
            $result = $this->databaseExporter->getDataAllParticipants(
                $model->getTableName(),
                $model->getBeginDate(),
                $model->getEndDate()
            );

            $fileName = $this->databaseExporter->generateFileName(
                $model->getTableName(),
                0,
                $model->getBeginDate(),
                $model->getEndDate()
            );
        }

        // Export CSV file
        $fileName .= ".csv";

        $response = new StreamedResponse();
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$fileName\"");
        $response->setCallback(function() use ($result) {
            $output = fopen("php://output", "w");

            foreach($this->databaseExporter->formatData($result) as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        });

        return $response;
    }

    /**
     * @Route("/taps-download", name="downloads_taps_download", methods={"GET", "POST"})
     */
    public function downloadTaps(
        Request $request,
        FormFactoryInterface $formFactory): Response
    {
        $model = new TapsDownloadModel();
        $form = $formFactory->createNamed(
            '',
            TapsDownloadFormType::class,
            $model, [
                'csrf_protection' => false,
                'method' => 'GET',
                'allow_extra_fields' => true,
            ]
        );

        $form->handleRequest($request);
        if (!$form->isSubmitted()) {
            throw new BadRequestException('Not enough information to download table');
        }
        if (!$form->isValid()) {
            throw new BadRequestException($form->getErrors(true));
        }

        $participantId = $model->getParticipantId();

        // Needs to be one more day after to include data during the latest date
        $diffDays = $model->getDifferenceInDays() + 1;

        $left = clone $model->getStartDate();
        $right = clone $model->getStartDate();

        $oneDay = new DateInterval('P1D');
        $right->add($oneDay);

        $result = [];
        for($i = 0; $i < $diffDays; $i++) {
            $idArray = array("Participant ID" => $participantId);
            $dateArray = array("Date" => $left->format('Y-m-d'));

            $interactions = $this->interactionRepository->findForUserInTimeRange(
                $participantId,
                $left,
                $right,
                [Interaction::INTERACTION_TAP, Interaction::INTERACTION_TAPPED]
            );

            $totalTaps = ['Total Taps' => count($interactions)];

            $map = $this->getArray1($participantId, $left, $right); //active taps detail
            $map2 = $this->findDistinctUses($interactions);
            $map3 = $this->getArray3($participantId, $left, $right);

            $events = $this->eventRepository->findForUserWithMaxEventToken($participantId, $left, $right);
            $map4 = $this->eventTimes($events);

            $map7 = $this->getArray7($participantId, $left, $right);
            $map8 = $this->getArray8($participantId, $left, $right);

            $numActiveTapsArray = ["Total Active Taps " => array_sum($map)];

            $result2 = $idArray + $dateArray + $totalTaps + $numActiveTapsArray + $map + $map2 + $map3 + $map4+ $map7 + $map8;

            array_push($result, $result2);

            $left->add($oneDay);
            $right->add($oneDay);
        }

        //Converting to CSV
        $fileName =  "Summary_Data_{$participantId}.csv";

        $response = new StreamedResponse();
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$fileName\"");
        $response->setCallback(function() use ($result) {
            $output = fopen("php://output", "w");

            foreach($this->databaseExporter->formatData($result) as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        });

        return $response;
    }

    /**
     * @param Interaction[] $interactions
     * @param Entry[] $entries
     * @param Event[] $events
     * @return string[]
     */
    function findActiveTaps($interactions, $entries, $events){

        /*
        Add new to-do list item: Count number of “create” entries in Events table
        Edit preexisting to-do list item: Count number of “edit” entries in Events table
        Add new journal entry: Count number of “create” entries with entryType=”journal” in Entries table
        Edit preexisting journal entry: Count number of “edit” entries with entryType=”journal” in Entries table
        Add new notes entry: Count number of “create” entries with entryType=”note” in Entries table
        Edit preexisting notes entry: Count number of “edit” entries with entryType=”note” in Entries table
        View calendar tab: Count number of “present” entries with elementId=4 in interactions table
        Use Help button: Count number of “tap” entries with elementId=12 or 42 in interactions table
        View, add, and/or edit Profile page:
          Count number of “present” entries with elementId=5 in interactions table, plus
          Count number of “tap” entries with elementId=22 in interactions table
        */
        $numActiveTaps = 0;
        $newToDo = 0;
        $editToDo = 0;
        $addJournal = 0;
        $editJournal = 0;
        $addNote = 0;
        $editNote = 0;
        $viewCal = 0;
        $useHelp = 0;
        $profile = 0;

        foreach($interactions as $interaction){
            $interactionType = $interaction->getInteraction();
            $id = $interaction->getElement()->getElementId();

            if($interactionType === Interaction::INTERACTION_PRESENT){
                if($id == 4){
                    $viewCal++; //View Calendar Tab: if "present" and elementId == 4
                }
                if($id == 5){
                    $profile++; //View/Add and/or edit profile page: if "present" and elementId == 5
                }
            }else{
                if($id == 12 || $id == 14){
                    $useHelp++; //Use help button: if "tap" and elementId == 12, 14
                }
                if($id == 22){
                    $profile++; //View/Add and/or edit profile page: if "tap" and elementId == 22
                }
            }

        }

        foreach($entries as $entry){
            $type = $entry->getEntryType();
            $action = $entry->getAction();

            if($type === Entry::TYPE_NOTE){
                if($action == Entry::ACTION_CREATE){
                    $addNote++;
                }else{
                    $editNote++;
                }
            }else{
                if($action == Entry::ACTION_CREATE){
                    $addJournal++;
                }else{
                    $editJournal++;
                }
            }
        }

        foreach($events as $event){
            //"todo" or "scheduled"
            if($event->getAction() == Event::ACTION_CREATE){
                $newToDo++;
            } else{
                $editToDo++;
            }
        }

        $arrayResults = array(
            "newToDo" => "$newToDo",
            "editToDo" => "$editToDo",
            "addJournal" => "$addJournal",
            "editJournal" => "$editJournal",
            "addNote" => "$addNote",
            "editNote" => "$editNote",
            "viewCalender" => "$viewCal",
            "useHelp" => "$useHelp",
            "profile" => "$profile"
        );

        return $arrayResults;
    }

    ////// Function for Graphing Part //////
    function MapAssocArray ($array) {
        // Converts data returned from SQL query to a form acceptable to FusionCharts
        $result = array();
        foreach($array as $key => $value){
            //print $key . ": " . $value . "</br>";

            $temp = array();
            $temp["label"] = $key;
            $temp["value"] = $value;
            array_push($result, $temp);

        }
        return $result;
    }
    //////////////////////////////////////

    /**
     * @param Interaction[] $interactions
     * @return array
     */
    function findDistinctUses($interactions): array {
        $total = 0;
        $perDay = 0;
        $prev = 0;

        //For graph
        $prevDate = NULL;
        $totalPerDay = 0;
        $i = 0;
        $arrayResults = array();
        foreach ($interactions as $interaction) {
            $timestampLocal = $interaction->getTimestampLocal()->getTimestamp();
            $i++;

            $diff = abs($timestampLocal - $prev);
            $diffMin = ($diff / 60); //difference in minutes
            //print "</br> " . $diffMin;

            if($diffMin > 5.0){
                //if inactivity is greater than 5 min == new use
                // print "Greater than 5min";
                $total++;

                //For Line Graph
                $dateFormatted = date("M/d", $timestampLocal);

                if($prevDate == $dateFormatted || $prevDate == NULL){
                    $totalPerDay++;
                } else{
                    // $totalPerDay++;
                    $temp = array();
                    $temp["label"] = $prevDate;
                    $temp["value"] = $totalPerDay;
                    array_push($arrayResults, $temp);
                    $totalPerDay = 1;
                }
            } else{
                $dateFormatted = date("M/d", $timestampLocal);

                //recheck
                if($prevDate != $dateFormatted && $prevDate != NULL){
                    $temp = array();
                    // $dateChart = array("label" => "$prevDate", "value" => "$totalPerDay");
                    // print $dateChart["label"] . ": " . $dateChart["value"];
                    $temp["label"] = $prevDate;
                    $temp["value"] = $totalPerDay;
                    array_push($arrayResults, $temp);
                }
            }

            if($i == count($interactions) - 1){
                $dateFormatted = date("M/d", $timestampLocal);

                $temp = array();
                $temp["label"] = $dateFormatted;
                $temp["value"] = $totalPerDay;
                array_push($arrayResults, $temp);
                // $totalPerDay = 1;
            }

            $prev = $timestampLocal;
            $prevDate = date("M/d", $timestampLocal);
        }

        return array("Distinct Uses" => $totalPerDay);
    }

    /**
     * @param Event[] $events
     * @return string[]
     */
    function eventTimes(array $events){
        $numEvents = count($events);
        $prospective = 0;
        $retrospective = 0;
        $todoCurrent= 0;
        $scheduledCurrent = 0;
        $completed = 0;
        $recurring = 0;
        $reminderPrior = 0;
        $reminderAtEvent = 0;

        foreach($events as $event) {
            // TODO - cdate and sdate are compared below - this is dangerous as it is a string
            // I think the intent is to trim the value to a day and then compare - so hours, min, seconds don't matter.
            $cdate = $event->getTimestampLocal()->format('m/d/Y');
            $sdate = $event->getEventDate()->format('m/d/Y');

            if (null !== $event->getStartTime()) {
                $stm = $event->getStartTime()->format('H:i:s');
            } else {
                $stm = false;
            }

            if (null !== $event->getEndTime()) {
                $etm = $event->getEndTime()->format('H:i:s');
            } else {
                $etm = false;
            }

            $ctm = $event->getTimestampLocal()->format('H:i:s');

            if ($event->isRecurring()) {
                $recurring++;
            }
            if ($event->isCompleted()) {
                $completed++;
            }

            // TODO - this is the same logic as it was before, but, maybe this should be a +1 if it's not 0?
            $reminderPrior += $event->getReminderPrior();

            if ($event->hasReminderAtEvent()) {
                $reminderAtEvent++;
            }

            if ($event->getEventType() === Event::TYPE_SCHEDULED && $event->getAction() !== Event::ACTION_DELETE){
                if ($cdate < $sdate){
                    $prospective++;
                }
                if ($cdate > $sdate){
                    $retrospective++;
                }
                if($cdate == $sdate){
                    if($ctm > $etm){
                        $retrospective++;
                    }
                    if($ctm < $stm){
                        $prospective++;
                    }
                    if ($ctm <= $etm && $ctm >= $stm){
                        $scheduledCurrent++;
                    }
                }
            } elseif ($event->getEventType() === Event::TYPE_TODO && $event->getAction() !== Event::ACTION_DELETE){
                if ($cdate < $sdate){
                    $prospective++;
                }
                if ($cdate > $sdate){
                    $retrospective++;
                }
                if ($cdate == $sdate){
                    $todoCurrent++;
                }
            }
        }

        // print "<h1>retrospective($retrospective)</h1>";
        // print "<h1>prospective($prospective)</h1>";
        // print "<h1>current($todoCurrent)</h1>";
        // print "<h1> scheduledCurrent($scheduledCurrent)";
        // print "<h1> completedEvents ($completed)";
        return array(
            "Total Events" => "$numEvents",
            "Retrospective" => "$retrospective",
            "Prospective" => "$prospective",
            "CurrentTodo" => "$todoCurrent",
            "CurrentSchedule" => "$scheduledCurrent",
            "Completed Events" => "$completed",
            "Recurring Events" => "$recurring",
            "Reminder(s) Set Before Event" => "$reminderPrior",
            "Reminder(s) Set On Event" => "$reminderAtEvent"
        );
    }

    /**
     * @param Entry[] $entries
     * @param Entry[] $interactions
     * @return string[]
     */
    function noteEntries(array $entries, $interactions) {
        $createdNotes = 0 ;
        $createdJournals = 0;
        $edittedJournals = 0;
        $edittedNotes = 0;
        $deletedNotes = 0;
        $deletedJournal = 0;
        $deletedTodo = 0;
        $totalCharNotes = 0;
        $totalWordsNotes = 0;
        $totalCharJournal = 0;
        $totalWordsJournal = 0;
        $noteentryWords = 0;
        $titleWords = 0;
        $entryWords= 0;
        $textLength = 0;
        $titleLength = 0;
        $journalentryWords = 0;
        $notetextLength = 0;
        $journaltextLength = 0;

        // print count($interactions) . "</br>";
        foreach($interactions as $interaction){
            // print $interaction['entryId'] . " )  " . $interaction['entryToken'] . ", " . $interaction['timestamp_local'] ."</br>";
            $texLength = strlen($interaction->getContent());
            $tLength = strlen($interaction->getTitle());
            $eWords = str_word_count($interaction->getContent());
            $tWords = str_word_count($interaction->getTitle());

            if($interaction->getEntryType() == Entry::TYPE_NOTE){
                $titleWords = $titleWords + $tWords;
                $titleLength = $titleLength +$tLength;
                $noteentryWords = $entryWords + $eWords;
                $notetextLength = $textLength +$texLength;
            } else {
                $journalentryWords = $entryWords + $eWords;
                $journaltextLength = $textLength +$texLength;
            }
        }

        foreach ($entries as $entry) {
            $entryAction = $entry->getAction();

            switch ($entry->getEntryType()){
                case Entry::TYPE_JOURNAL:
                    if($entryAction == Entry::ACTION_CREATE){
                        $createdJournals++;
                    }
                    if($entryAction == Entry::ACTION_EDIT){
                        $edittedJournals++;
                    }
                    if($entryAction == Entry::ACTION_DELETE){
                        $deletedJournal++;
                    }
                    break;
                case Entry::TYPE_NOTE:
                    if($entryAction == Entry::ACTION_CREATE){
                        $createdNotes++;
                    }
                    if($entryAction == Entry::ACTION_EDIT){
                        $edittedNotes++;
                    }
                    if($entryAction == Entry::ACTION_DELETE){
                        $deletedNotes++;
                    }
                    break;
            }
        }

        $mixedtotalWord = $noteentryWords + $journalentryWords + $titleWords;
        $mixedtotalChar = $notetextLength + $journaltextLength + $titleLength;

        // print "<h2>Number of Created Notes = $createdNotes</h2>";
        // print "<h2> Number of Created Journals = $createdJournals</h2>";
        // print "<h2>Number of editted Notes = $edittedNotes</h2>";
        // print "<h2> Number of editted Journals = $edittedJournals</h2>";
        // print "<h2> Deleted Journals($deletedJournal)</h2>";
        // print "<h2> Deleted Notes($deletedNotes)</h2>";
        // print "Total Word Count (Journal & Note & Title): " . $mixedtotalWord . "</br>";
        // print "Total Character Count (Journal & Note & Title): " . $mixedtotalChar . "</br>";
        // print "Total Character Count (Notes): " . $notetextLength . "</br>";
        // print "Total Character Count (Journal): " . $journaltextLength . "</br>";
        // print "Total Word Count (Notes): " . $noteentryWords . "</br>";
        // print "Total Word Count (Journal): " . $journalentryWords . "</br>";
        // print "Total Title Word Count (Note): " . $titleWords . "</br>";
        // print "Total Title Character Count (Journal): " . $titleLength . "</br>";

        $arrayResults = array(
            "Num Created Notes" => "$createdNotes",
            "Num Created Journals" => "$createdJournals",
            "Num Edited Notes" => "$edittedNotes",
            "Num Edited Journals" => "$edittedJournals",
            "Num Deleted Notes" => "$deletedNotes",
            "Num Deleted Journals" => "$deletedJournal",
            "Total Word Count" => "$mixedtotalWord",
            "Total Character Count" => "$mixedtotalChar",
            "Total Character Count (Notes)" => "$notetextLength",
            "Total Character Count (Journals)" => "$journaltextLength",
            "Total Word Count (Notes)" => "$noteentryWords",
            "Total Word Count (Journals)" => "$journalentryWords",
            "Total Title Word Count" => "$titleWords",
            "Total Title Character Count" => "$titleLength",
        );

        return $arrayResults;
    }

    function dataArray($interactions){
        $numbermilestones = 0;
        $dismissedMile = 0;
        $milestoneAccomp = 0;
        $trainingAlarm = 0;

        foreach($interactions as $interaction){
//            $elementType = array_key_exists("elementType", $interaction) ? $interaction["elementType"]: '';
//            $action = array_key_exists("context3", $interaction) ? $interaction["context3"] : '';
            $from = $interaction["context2"];
            $typeAlert = $interaction["context1"];
//            $participant = array_key_exists("participantId", $interaction) ? $interaction["participantId"] : '';

            switch ($typeAlert){
                case "milestoneAlert":
                    if ($from == 'dismiss'){
                        $dismissedMile++;
                    }
                    if ($from == 'recordAccomplishment'){
                        $milestoneAccomp++;
                    }
                    $numbermilestones++;
                    break;
                case 'trainingAlert':
                    $trainingAlarm++;
                    break;
            }
        }

        // print ("<h2> milestoneAlerts($numbermilestones)</h2>");
        // print ("<h3> recordedMilestoneAccomplishments($milestoneAccomp)</h3>");
        // print ("<h3> dismissedMilestoneAccomplishments($dismissedMile)</h3>");
        // print ("<h2> trainingAlarm($trainingAlarm)</h2>");

        $arrayResults = array(
            "Total Milestone Alerts" => "$numbermilestones",
            "Num Recorded Milestone Accomplishments" => "$milestoneAccomp",
            "Num Dismissed Milestone Accomplishments" => "$dismissedMile",
            "Total Training Alarms" => "$trainingAlarm",

        );

        return $arrayResults;
    }

    /**
     * @param int $participantId
     * @param DateTimeInterface $start
     * @param DateTimeInterface $end
     * @return string[]
     */
    function getArray1(int $participantId, DateTimeInterface $start, DateTimeInterface $end) {
        $interactions = $this->interactionRepository->findForUserInTimeRange($participantId, $start, $end);
        $entries = $this->entryRepository->findForUserInTimeRange($participantId, $start, $end, [Entry::ACTION_CREATE, Entry::ACTION_EDIT]);
        $events = $this->eventRepository->findForUserInTimeRange($participantId, $start, $end);

        return $this->findActiveTaps($interactions, $entries, $events); // returns array for graph
    }

    function getArray3($participantId, DateTimeInterface $start, DateTimeInterface $end){
        $results = $this->interactionRepository->findForElementContext($participantId, $start, $end, Element::CONTEXT_MILESTONE_ALERT);

        $arrayResults = array();
        $arrayResults2 = array();
        $flag = true;

        // echo($results[0]["context2"]);
        if (count($results) !== 0) {
            foreach ($results[0] as $key => $value) {
                // echo($key . "</br>" . $results["context2"]);
                if ($results[0]["context2"] == "dismiss") {
                    $arrayResults = array("Dismiss" => $value);
                } else {
                    $flag = false;
                    $arrayResults = array("Dismiss" => 0);
                    $arrayResults2 = array("Record Accomplishments" => $value);
                }
            }
        }

        if(sizeof($results) == 2){
            foreach($results[1] as $key => $value){
                $arrayResults2 = array("Record Accomplishments" => $value);
            }
        }else{
            if($flag == true){
                $arrayResults2 = array("Record Accomplishments" => 0);
            }
        }

        return $arrayResults + $arrayResults2;
    }

    //entries
    function getArray7($participantId, DateTimeInterface $start, DateTimeInterface $end){
        $entries = $this->entryRepository->findForUserInTimeRange($participantId, $start, $end);

        //Gets all unique entries within date range
        $wordInter = $this->entryRepository->findUniqueForUserWithinRange($participantId, $start, $end, [Entry::ACTION_CREATE, Entry::ACTION_EDIT]);

        return $this->noteEntries($entries, $wordInter);
    }

    function getArray8($participantId, DateTimeInterface $start, DateTimeInterface $end) {
        $interactions = $this->interactionRepository->findContextForElement($participantId, $start, $end);

        return $this->dataArray($interactions);
    }
}