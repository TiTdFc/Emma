<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/7/21
 * Time: 9:18 AM
 */

namespace App\Controller;

use App\Entity\Event;
use App\Entity\GoalSettingData;
use App\Entity\GoalSettingStrategies;
use App\Entity\Interaction;
use App\Entity\UserLog;
use App\Entity\WebFormOneData;
use App\Repository\UserRepository;
use App\Utility\TimeSpec;
use App\Utility\TrEx;
use App\Utility\UserOps;
use DateTime;
use Exception;
use PDO;
use stdClass;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * Class APIController
 * @package App\Controller
 */
class APIController extends AbstractController
{
    /**
     * @var UserRepository
     */
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
	 * @Route("/api/update-spec-event", name="api_update_spec_event", methods={"POST"})
	 */
	public function updateSpecEvent(Request $request)
	{
		$doctrine = $this->getDoctrine();
		
		$em = $doctrine->getManager();
		
		$content = $request->getContent();
		
		$user = NULL;
		$params = NULL;
		$error = '';
		
		$response = new ResponsePack();
		$response->verified = '0';
		$response->success = '0';
		$response->eventId = '';
		$response->error = 'User not verified';
		
		$verified =
			UserOps::authenticUserJson(
				$doctrine,
				$content,
				$user,
				$params,
				$error);

		if ($verified)
		{
			$response->verified = '1';
			$response->error = '';
			
			$eventToken = '';
			if (TrEx::getVal($params, 'eventToken', $eventToken))
			{
				$eventsRepo = $doctrine->getRepository(Event::class);
				
				$event = $eventsRepo->findOneBy(array('eventToken' => $eventToken));
				
				if ($event)
				{
					$startTime = '';
					if (TrEx::getVal($params, 'startTime', $startTime))
					{
						$timeSpec = new TimeSpec($startTime, TimeSpec::timeFormat);
						
						$event->setStartTime($timeSpec->dateTime);
					}
					
					$endTime = '';
					if (TrEx::getVal($params, 'endTime', $endTime))
					{
						$timeSpec = new TimeSpec($endTime, TimeSpec::timeFormat);
						
						$event->setEndTime($timeSpec->dateTime);
					}
					
					$title = '';
					if (TrEx::getVal($params, 'taskTitle', $title))
					{
						$event->setTaskTitle($title);
					}
					
					$desc = '';
					if (TrEx::getVal($params, 'taskDescription', $desc))
					{
						$event->setTaskDescription($desc);
					}
					
					$reminder = '';
					if (TrEx::getVal($params, 'reminder', $reminder))
					{
						if ($reminder == '1')
						{
							$event->setReminderAtEvent(1);
						}
						else
						{
							$event->setReminderAtEvent(0);
						}
					}
					
					$recurring = '';
					if (TrEx::getVal($params, 'recurring', $recurring))
					{
						if ($recurring == '1')
						{
							$event->setRecurring(1);
						}
						else
						{
							$event->setRecurring(0);
						}
					}
					
					$frequency = '';
					if (TrEx::getVal($params, 'frequency', $frequency))
					{
						$event->setRecurringFrequency($frequency);
					}
					
					$eventId = '';
					if (TrEx::getVal($params, 'eventId', $eventId))
					{
						// TODO: parrot the id sent by the app (make app send it):
						$response->eventId = $eventId;
					}
					
					$em->persist($event);
					$em->flush();

					$response->success = '1';
				}
				else
				{
					$response->error = "Event with eventToken of $eventToken not found";
				}
			}
			else
			{
				$response->error = 'eventToken parameter not present';
			}
		}
		
		return UserOps::jsonResponse(json_encode($response));
	}
	
	/**
	 * @Route("/api/update-database-408", name="api_update_database", methods={"POST"})
	 */
	public function updateDatabase()
	{
		try {
			// Get POST data: token, participantId
			$this->requirePOSTRequest();
			$inputData = $this->getAndCheckJSONData();
			$userToken = $this->checkForPropertyOnObject ( $inputData, "token" );
			$participantId = $this->checkForPropertyOnObject ( $inputData, "participantId" );

			// Make sure participant exists
			$dbh = $this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
			$statement = $dbh->prepare("SELECT * FROM user WHERE participantId = :participantId AND token = :token");
			$statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
			$statement->bindParam(":token", $userToken, PDO::PARAM_STR);
			$statement->execute();
			$result = $statement->fetch();
			if (!$result) {
				throw new Exception("Participant not found.", 400);
			}

			// Update events where action="edit" (should go before processing action="create" events
			$query = "SELECT * FROM events WHERE participantId = ? AND action = \"edit\"";
			$values = [$participantId];
			$statement = $dbh->prepare($query);
			$result = $statement->execute($values);
			if (!$result) {
				throw new Exception("Problem updating edit events (1).", 400);
			}
			$events = $statement->fetchAll(PDO::FETCH_ASSOC);
			foreach ($events as $event) {
				$eventToken = $event["eventToken"];
				$eventId = $event["eventId"];
				// Get priorEvent = most recent event with same token and lower id
				$query = "SELECT * FROM events WHERE participantId = ? AND eventToken = ? AND eventId < ? ORDER BY eventId DESC";
				$values = [$participantId, $eventToken, $eventId];
				$statement = $dbh->prepare($query);
				$result = $statement->execute($values);
				if (!$result) {
					throw new Exception("Problem updating edit events (2).", 400);
				}
				if ($statement->rowCount() > 0) {
					$priorEvent = $statement->fetch(PDO::FETCH_ASSOC);
					if ($this->isCompletionEvent($event,$priorEvent)) {
						$recurring = $priorEvent["recurring"];
						$query = "UPDATE events SET action = \"complete\", recurring = ? WHERE eventId = ?";
						$values = [$recurring, $eventId];
						$statement = $dbh->prepare($query);
						$result = $statement->execute($values);
						if (!$result) {
							throw new Exception("Problem updating edit events (3).", 400);
						}
						//print("Updated event $eventId, $eventToken \n");
					}
				}
			}
			// Update events where action="create"
			$query = "UPDATE events SET completed = 0 WHERE participantId = ? AND action = \"create\" AND completed = 1";
			$values = [$participantId];
			$statement = $dbh->prepare($query);
			$result = $statement->execute($values);
			if (!$result) {
				throw new Exception("Problem updating create events.", 400);
			}
			// Update events where action="delete"
			$query = "UPDATE events SET completed = 0 WHERE participantId = ? AND action = \"delete\" AND completed = 1";
			$values = [$participantId];
			$statement = $dbh->prepare($query);
			$result = $statement->execute($values);
			if (!$result) {
				throw new Exception("Problem updating delete events.", 400);
			}
			// Update smarthome_events where action="edit"
			$query = "UPDATE smarthome_events SET action=\"complete\" WHERE participantId = ? AND action = \"edit\"";
			$values = [$participantId];
			$statement = $dbh->prepare($query);
			$result = $statement->execute($values);
			if (!$result) {
				throw new Exception("Problem updating smarthome_events.", 400);
			}
			// Update successful
			$this->returnResponse("success", null);
		} catch ( Exception $e ) {
			$this->returnError ($e->getCode (), $e->getMessage () );
		}

		return new Response();
	}

    /**
     * @Route("/api/get-records", name="api_get_records", methods={"POST"})
     */
    public function getRecords()
    {
        try {
            $this->requirePOSTRequest();
            $inputData = $this->getAndCheckJSONData();
            $userToken = $this->checkForPropertyOnObject ( $inputData, "token" );
            $participantId = $this->checkForPropertyOnObject ( $inputData, "participantId" );
            // Make sure participant exists
            $dbh = $this->getDatabaseHandle($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $dbh->setAttribute(PDO::NULL_TO_STRING, false);
            $statement = $dbh->prepare("SELECT * FROM user WHERE participantId = :participantId AND token = :token");
            $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
            $statement->bindParam(":token", $userToken, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetch();
            if ($result) {
                $tableName = $this->checkForPropertyOnObject ( $inputData, "tableName" );
                $timestampLocal = $this->checkForPropertyOnObject ( $inputData, "timestamp_local" );
                $timestampUTCOffset = $this->checkForPropertyOnObject ( $inputData, "timestamp_utcoffset" );
                $query = "SELECT * FROM " . $tableName . " WHERE participantId = :participantId";
                $statement = $dbh->prepare($query);
                $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
                $statement->execute();
                $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                $recentResults = array();
                if ($result) {
                    // Filter result by timestamp
                    $timestampUTC = $this->convertToUTC($timestampLocal, $timestampUTCOffset);
                    $filterResult = $this->filterByTimestamp($result, $timestampUTC);
                    // Convert nulls to empty strings
                    foreach ($filterResult as $record) {
                        foreach ($record as $key => $value) {
                            if (is_null($value)) {
                                $record[$key] = "";
                            }
                        }
                        array_push($recentResults, $record);
                    }
                }
                $this->returnResponse($tableName, $recentResults);
            } else {
                throw new Exception("Participant not found.", 400);
            }
        } catch ( Exception $e ) {
            $this->returnError ($e->getCode (), $e->getMessage () );
        }

	    return new Response();
    }

    /**
     * @Route("/api/get-static-entries", name="api_get_static_entries", methods={"GET", "POST"})
     */
    public function getStaticEntries()
    {
        try
        {
            $this->requireGETRequest();

            $query = "SELECT * FROM static_entries";

            $dbh = $this->getDatabaseHandle($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));

            $statement = $dbh->prepare($query);

            $statement->execute();

            $result = $statement->fetchAll(PDO::FETCH_ASSOC);

            $recentResults = array();

            if ($result)
            {
                // Convert nulls to empty strings
                foreach ($result as $record)
                {
                    foreach ($record as $key => $value)
                    {
                        if (is_null($value))
                        {
                            $record[$key] = "";
                        }

                        // echo '<p>' . $key . ' = ' . $value . '</p>';
                    }

                    array_push($recentResults, $record);
                }
            }

            print json_encode($recentResults);
        }
        catch ( Exception $e )
        {
            $this->returnError ($e->getCode (), $e->getMessage () );
        }

	    return new Response();
    }

    /**
     * @Route("/api/get-structure", name="api_get_structure", methods={"GET", "POST"})
     */
    public function getStructure()
    {
        $table_name = '';

        if (isset($_GET['t']))
        {
            $table_name = $_GET['t'];
        }
        else
        {
            $this->returnError( 400, 'specify t' );
        }

        switch ($table_name)
        {
            case 'dat_typs':
            case 'tpl_defs':
            case 'fld_defs':
            case 'fld_rel_tpl_defs':
            {
                break;
            }
            default:
            {
                $this->returnError( 422, 'unknown t' );
                return new Response(json_encode(""));
            }
        }

        try
        {
            $this->requireGETRequest();

            $query = "SELECT * FROM $table_name";

            $dbh = $this->getDatabaseHandle($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));

            $statement = $dbh->prepare($query);

            $statement->execute();

            $result = $statement->fetchAll(PDO::FETCH_ASSOC);

            $recentResults = array();

            if ($result)
            {
                // Convert nulls to empty strings
                foreach ($result as $record)
                {
                    foreach ($record as $key => $value)
                    {
                        if (is_null($value))
                        {
                            $record[$key] = "";
                        }

                        // echo '<p>' . $key . ' = ' . $value . '</p>';
                    }

                    array_push($recentResults, $record);
                }
            }

            print json_encode($recentResults);
        }
        catch ( Exception $e )
        {
            $this->returnError($e->getCode (), $e->getMessage () );
        }

	    return new Response();
    }

    /**
     * @Route("/api/store-entry", name="api_store_entry", methods={"GET", "POST"})
     */
    public function storeEntry()
    {

        try {
            // Get POST data: interactionId, token
            $this->requirePOSTRequest();
            $inputData = $this->getAndCheckJSONData();
            $userToken = $this->checkForPropertyOnObject( $inputData, "token" );
            $participantId = $this->checkForPropertyOnObject( $inputData, "participantId" );
            $entryId = $this->checkForPropertyOnObject( $inputData, "entryId" );

            // Make sure participant exists
            $dbh = $this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $statement = $dbh->prepare("SELECT * FROM user WHERE participantId = :participantId AND token = :token");
            $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
            $statement->bindParam(":token", $userToken, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetch();
            if ($result) {
                $timestampLocal = $this->checkForPropertyOnObject ( $inputData, "timestamp_local" );
                $timestampUTCOffset = $this->checkForPropertyOnObject ( $inputData, "timestamp_utcoffset" );
                $title = $this->checkForPropertyOnObject ( $inputData, "title" );
                $content = $this->checkForPropertyOnObject ( $inputData, "content" );
                $entryToken = $this->checkForPropertyOnObject ( $inputData, "entryToken" );
                $entryType = $this->checkForPropertyOnObject ( $inputData, "entryType" );
                $action = $this->checkForPropertyOnObject ( $inputData, "action" );
                $imageSaved = $this->checkForPropertyOnObject ( $inputData, "imageSaved" ); // Boolean as int: 0 or 1
				$folderEntryId = $this->getOptionalPropertyOnObject ( $inputData, "folderEntryId", 424242 );
				$folderToken = $this->getOptionalPropertyOnObject ( $inputData, "folderToken", "" );
                $frequency = $this->checkForPropertyOnObject ( $inputData, "frequency" );
                $templateId = $this->checkForPropertyOnObject ( $inputData, "templateId" );
                $folderSetId = $this->checkForPropertyOnObject ( $inputData, "folderSetId" );
                $isStatic = $this->checkForPropertyOnObject ( $inputData, "isStatic" );

                // The Medication List notes had a date_prescribed added to replace 'when'
                // Due to a variety of versions being out there, we add the date_prescribed in case the user is on an older version
                if ($folderToken === 'A94471A9-A6E2-4C62-98A5-46A16AADB812') {
                    $jsonContent = json_decode($content, true);
                    if (array_key_exists('when', $jsonContent) && !array_key_exists('date_prescribed', $jsonContent)) {
                        $jsonContent['date_prescribed'] = $jsonContent['when'];
                    }

                    $content = json_encode($jsonContent);
                }

                $statement = $dbh->prepare("INSERT INTO entries (participantId, timestamp_local, timestamp_utcoffset, title, content, entryToken, entryType, action, imageSaved, folderEntryId, folderToken, frequency, templateId, folderSetId, isStatic)
                                    VALUES (:participantId, :timestampLocal, :timestampUTCOffset, :title, :content, :entryToken, :entryType, :action, :imageSaved, :folderEntryId, :folderToken, :frequency, :templateId, :folderSetId, :isStatic)");
                $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
                $statement->bindParam(":timestampLocal", $timestampLocal, PDO::PARAM_STR);
                $statement->bindParam(":timestampUTCOffset", $timestampUTCOffset, PDO::PARAM_STR);
                $statement->bindParam(":title", $title, PDO::PARAM_STR);
                $statement->bindParam(":content", $content, PDO::PARAM_STR);
                $statement->bindParam(":entryToken", $entryToken, PDO::PARAM_STR);
                $statement->bindParam(":entryType", $entryType, PDO::PARAM_STR);
                $statement->bindParam(":action", $action, PDO::PARAM_STR);
                $statement->bindParam(":imageSaved", $imageSaved, PDO::PARAM_INT);
				$statement->bindParam(":folderEntryId", $folderEntryId, PDO::PARAM_INT);
				$statement->bindParam(":folderToken", $folderToken, PDO::PARAM_STR);
                $statement->bindParam(":frequency", $frequency, PDO::PARAM_INT);
                $statement->bindParam(":templateId", $templateId, PDO::PARAM_INT);
                $statement->bindParam(":folderSetId", $folderSetId, PDO::PARAM_INT);
                $statement->bindParam(":isStatic", $isStatic, PDO::PARAM_INT);
                $result = $statement->execute();
                if ($result) {
                    // Entry successfully stored; return success along with given entryId
                    $responseData = new StdClass();
                    $responseData->entryId = $entryId;
                    $this->returnResponse("success", $responseData);
                } else {
                    throw new Exception("Problem storing entry.", 401);
                }
            } else {
                throw new Exception("Participant not found.", 400);
            }
        } catch ( Exception $e ) {
            $this->returnError ($e->getCode (), $e->getMessage () );
        }

	    return new Response();
    }
	
	/**
	 * @Route("/api/store-event", name="api_store_event", methods={"GET", "POST"})
	 */
	public function getStoreEvent()
	{
		
		try {
			$fieldNames =
				array(
					//'eventId'           ,
					'participantId'       ,
					'eventToken'          ,
					'action'              ,
					'timestamp_local'     ,
					'timestamp_utcoffset' ,
					'eventType'           ,
					'eventDate'           ,
					'noSpecifiedTime'     ,
					'startTime'           ,
					'endTime'             ,
					'taskTitle'           ,
					'taskDescription'     ,
					'priority'            ,
					'reminderPrior'       ,
					'reminderPriorSixth'  ,
					'reminderPriorQuarter',
					'reminderPriorHalf'   ,
					'reminderPriorWhole'  ,
					'reminderAtEvent'     ,
					'completed'           ,
					'recurring'           ,
					'recurringStartDate'  ,
					'recurringEndDate'    ,
					'recurringFrequency'  ,
					'recurringSunday'     ,
					'recurringMonday'     ,
					'recurringTuesday'    ,
					'recurringWednesday'  ,
					'recurringThursday'   ,
					'recurringFriday'     ,
					'recurringSaturday'   ,
					'recurringHide'       ,
					'isHealthTrack'       ,
					'healthTrackGoal'     ,
					'healthTrackData'     ,
					'healthTrackType'
				);
			
			
			//
			// Get POST data: participantId, token, eventId
			//
			
			$this->requirePOSTRequest();
			
			$inputData =
				$this->getAndCheckJSONData();
			
			$userToken =
				$this->checkForPropertyOnObject (
					$inputData, "token" );
			
			$participantId =
				$this->checkForPropertyOnObject (
					$inputData, "participantId" );
			
			$eventId =
				$this->checkForPropertyOnObject (
					$inputData, "eventId" );
			
			//
			// Make sure participant exists
			//
			
			$dbh =
				$this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
			
			$statement =
				$dbh->prepare(
					"SELECT * FROM user WHERE participantId = :participantId AND token = :token");
			
			$statement->bindParam(
				":participantId",
				$participantId,
				PDO::PARAM_INT);
			
			$statement->bindParam(
				":token",
				$userToken,
				PDO::PARAM_STR);
			
			$statement->execute();
			
			$result = $statement->fetch();
			
			if ($result)
			{
				$values = array();
				$markers = array();
				
				foreach ($fieldNames as $fieldName)
				{
					$value =
						$this->checkForPropertyOnObject(
							$inputData, $fieldName );
					
					// push a value to values array:
					array_push($values, $value);
					
					// push a '?' to markers array:
					array_push($markers, '?');
				}
				
				// generate query from arrays:
				// format: 'INSERT INTO table ( fieldName, ... ) VALUES ( ?, ... )'
				$query =
					'INSERT INTO events (' .
					join(',', $fieldNames) .
					') VALUES (' .
					join(',', $markers) .
					')';
				
				$statement =
					$dbh->prepare($query);
				
				$result =
					$statement->execute($values);
				
				if ($result)
				{
					// Event successfully stored; return success along with given eventId
					$responseData = new StdClass();
					
					$responseData->eventId = $eventId;
					
					$this->returnResponse("success", $responseData);
				}
				else
				{
					throw new Exception(
						"Problem storing event.", 401);
				}
			}
			else
			{
				throw new Exception(
					"Participant not found.", 400);
			}
		}
		catch ( Exception $e )
		{
			$this->returnError ($e->getCode (), $e->getMessage () );
		}
		
		return new Response();
	}
	
	/**
     * @Route("/api/store-interaction", name="api_store_interaction", methods={"GET", "POST"})
     */
    public function storeInteraction()
    {
        try {
            // Get POST data: interactionId, token
            $this->requirePOSTRequest();
            $inputData = $this->getAndCheckJSONData();
            $userToken = $this->checkForPropertyOnObject ( $inputData, "token" );
            $participantId = $this->checkForPropertyOnObject ( $inputData, "participantId" );
            $interactionId = $this->checkForPropertyOnObject ( $inputData, "interactionId" );

            // Make sure participant exists
            $dbh = $this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $statement = $dbh->prepare("SELECT * FROM user WHERE participantId = :participantId AND token = :token");
            $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
            $statement->bindParam(":token", $userToken, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetch();
            if ($result) {
                $timestampLocal = $this->checkForPropertyOnObject ( $inputData, "timestamp_local" );
                $timestampUTCOffset = $this->checkForPropertyOnObject ( $inputData, "timestamp_utcoffset" );
                $elementId = $this->checkForPropertyOnObject ( $inputData, "elementId" );
                $interaction = $this->checkForPropertyOnObject ( $inputData, "interaction" );
                $itemType = $this->checkForPropertyOnObject ( $inputData, "itemType" );
                $itemToken = $this->checkForPropertyOnObject ( $inputData, "itemToken" );
                $source = Interaction::SOURCE_APP;
                $statement = $dbh->prepare("INSERT INTO interactions (participantId, timestamp_local, timestamp_utcoffset, elementId, interaction, type, token, source)
                                    VALUES (:participantId, :timestampLocal, :timestampUTCOffset, :elementId, :interaction, :type, :token, :source)");
                $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
                $statement->bindParam(":timestampLocal", $timestampLocal, PDO::PARAM_STR);
                $statement->bindParam(":timestampUTCOffset", $timestampUTCOffset, PDO::PARAM_STR);
                $statement->bindParam(":elementId", $elementId, PDO::PARAM_INT);
                $statement->bindParam(":interaction", $interaction, PDO::PARAM_STR);
                $statement->bindParam(":type", $itemType, PDO::PARAM_STR);
                $statement->bindParam(":token", $itemToken, PDO::PARAM_STR);
                $statement->bindParam(":source", $source, PDO::PARAM_STR);
                $result = $statement->execute();
                if ($result) {
                    // Interaction successfully stored; return success along with given interactionId
                    $responseData = new StdClass();
                    $responseData->interactionId = $interactionId;
                    $this->returnResponse("success", $responseData);
                } else {
                    throw new Exception("Problem storing interaction.", 400);
                }
            } else {
                throw new Exception("Participant not found.", 400);
            }
        } catch ( Exception $e ) {
            $this->returnError ( $e->getCode (), $e->getMessage () );
        }

	    return new Response();
    }

    /**
     * @Route("/api/store-smarthome-event", name="api_store_smarthome_event", methods={"GET", "POST"})
     */
    public function storeSmartHomeEvent()
    {

        try {
            // Get POST data: participantId, token, eventId
            $this->requirePOSTRequest();
            $inputData = $this->getAndCheckJSONData();
            $userToken = $this->checkForPropertyOnObject ( $inputData, "token" );
            $participantId = $this->checkForPropertyOnObject ( $inputData, "participantId" );
            $eventId = $this->checkForPropertyOnObject ( $inputData, "eventId" );

            // Make sure participant exists
            $dbh = $this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $statement = $dbh->prepare("SELECT * FROM user WHERE participantId = :participantId AND token = :token");
            $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
            $statement->bindParam(":token", $userToken, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetch();
            if ($result) {
                $eventToken = $this->checkForPropertyOnObject ( $inputData, "eventToken" );
                $action = $this->checkForPropertyOnObject ( $inputData, "action" );
                $timestamp_local = $this->checkForPropertyOnObject ( $inputData, "timestamp_local" );
                $timestamp_utcoffset = $this->checkForPropertyOnObject ( $inputData, "timestamp_utcoffset" );
                $activityId = $this->checkForPropertyOnObject ( $inputData, "activityId" );
                $activityName = $this->checkForPropertyOnObject ( $inputData, "activityName" );
                $activityType = $this->checkForPropertyOnObject ( $inputData, "activityType" );
                $activityTime_local = $this->checkForPropertyOnObject ( $inputData, "activityTime_local" );
                $activityTime_utcoffset = $this->checkForPropertyOnObject ( $inputData, "activityTime_utcoffset" );
                $completed = $this->checkForPropertyOnObject ( $inputData, "completed" );
                $query = "INSERT INTO smarthome_events (participantId, eventToken, action, timestamp_local, timestamp_utcoffset,
                  activityId, activityName, activityType, activityTime_local, activityTime_utcoffset, completed)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $values = [$participantId, $eventToken, $action, $timestamp_local, $timestamp_utcoffset,
                    $activityId, $activityName, $activityType, $activityTime_local, $activityTime_utcoffset, $completed];
                $statement = $dbh->prepare($query);
                $result = $statement->execute($values);
                if ($result) {
                    // Event successfully stored; return success along with given eventId
                    $responseData = new StdClass();
                    $responseData->eventId = $eventId;
                    $this->returnResponse("success", $responseData);
                } else {
                    throw new Exception("Problem storing event.", 401);
                }
            } else {
                throw new Exception("Participant not found.", 400);
            }
        } catch ( Exception $e ) {
            $this->returnError ( $e->getCode (), $e->getMessage () );
        }

	    return new Response();
    }

    /**
     * @Route("/api/store-smarthome-interaction", name="api_store_smarthome_interaction", methods={"GET", "POST"})
     */
    public function storeSmartHomeInteraction()
    {
        try {
            // Get POST data: interactionId, token
            $this->requirePOSTRequest();
            $inputData = $this->getAndCheckJSONData();
            $userToken = $this->checkForPropertyOnObject ( $inputData, "token" );
            $participantId = $this->checkForPropertyOnObject ( $inputData, "participantId" );
            $interactionId = $this->checkForPropertyOnObject ( $inputData, "interactionId" );

            // Make sure participant exists
            $dbh = $this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $statement = $dbh->prepare("SELECT * FROM user WHERE participantId = :participantId AND token = :token");
            $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
            $statement->bindParam(":token", $userToken, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetch();
            if ($result) {
                $timestampLocal = $this->checkForPropertyOnObject ( $inputData, "timestamp_local" );
                $timestampUTCOffset = $this->checkForPropertyOnObject ( $inputData, "timestamp_utcoffset" );
                $elementId = $this->checkForPropertyOnObject ( $inputData, "elementId" );
                $interaction = $this->checkForPropertyOnObject ( $inputData, "interaction" );
                $statement = $dbh->prepare("INSERT INTO smarthome_interactions (participantId, timestamp_local, timestamp_utcoffset, elementId, interaction)
                                    VALUES (:participantId, :timestampLocal, :timestampUTCOffset, :elementId, :interaction)");
                $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
                $statement->bindParam(":timestampLocal", $timestampLocal, PDO::PARAM_STR);
                $statement->bindParam(":timestampUTCOffset", $timestampUTCOffset, PDO::PARAM_STR);
                $statement->bindParam(":elementId", $elementId, PDO::PARAM_INT);
                $statement->bindParam(":interaction", $interaction, PDO::PARAM_STR);
                $result = $statement->execute();
                if ($result) {
                    // Interaction successfully stored; return success along with given interactionId
                    $responseData = new StdClass();
                    $responseData->interactionId = $interactionId;
                    $this->returnResponse("success", $responseData);
                } else {
                    throw new Exception("Problem storing interaction.", 400);
                }
            } else {
                throw new Exception("Participant not found.", 400);
            }
        } catch ( Exception $e ) {
            $this->returnError ($e->getCode (), $e->getMessage () );
        }

	    return new Response();
    }


    /**
     * @param $records
     * @param $timestampUTC
     * @return array
     */
    public function filterByTimestamp($records, $timestampUTC) {
        // Return records in $result whose timestamp > timestampUTC
        $filteredRecords = array();
        foreach ($records as $record) {
            $recordUTC = $this->convertToUTC($record["timestamp_local"], $record["timestamp_utcoffset"]);
            if ($recordUTC > $timestampUTC) {
                array_push($filteredRecords, $record);
            }
        }
        return $filteredRecords;
    }

    /**
     * @throws Exception
     */
    public function requirePOSTRequest() {
        if ($_SERVER ['REQUEST_METHOD'] != 'POST') {
            throw new Exception ( "Only POST requests allowed for this script.", 400 );
        }
    }

    /**
     * @throws Exception
     */
    public function requireGETRequest() {
        if ($_SERVER['REQUEST_METHOD'] != 'GET') {
            throw new Exception("Only GET requests allowed for this script.", 400);
        }
    }

    /**
     * @return mixed
     * @throws Exception
     */
    function getAndCheckJSONData() {
        $headers = apache_request_headers();
        if (! array_key_exists ( "Content-Type", $headers ) || $headers ["Content-Type"] != "application/json") {
            throw new Exception ( "The proper JSON content type header is needed.", 400 );
        }
        $inputDataJSON = file_get_contents ( "php://input" );
        $inputData = json_decode ( $inputDataJSON, false );
        if ($inputData == null) {
            throw new Exception ( "The sent data must be in JSON format.", 400 );
        }
        return $inputData;
    }

	/**
	 * @param $object
	 * @param $property
	 * @param null $failureMessage
	 * @return mixed
	 * @throws Exception
	 */
	function checkForPropertyOnObject($object, $property, $failureMessage = null) {
		if (property_exists($object, $property)) {
			return $object->$property;
		} else {
			throw new Exception($failureMessage != null ? $failureMessage : "The JSON object property $property is required, but was not provided.", 400);
		}
	}

	/**
	 * @param $object
	 * @param $property
	 * @param $default
	 * @return mixed
	 */
	function getOptionalPropertyOnObject($object, $property, $default)
	{
		if (property_exists($object, $property))
		{
			return $object->$property;
		}
		else
		{
			return $default;
		}
	}
	
	/**
     * @param $dbhost
     * @param $dbname
     * @param $dbuser
     * @param $dbpass
     * @return PDO
     */
    function getDatabaseHandle($dbhost, $dbname, $dbuser, $dbpass) {
        $dbh = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass);
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $dbh->setAttribute(PDO::ATTR_PERSISTENT, false);
        return $dbh;
    }

    /**
     * @param $responseMessage
     * @param $responseData
     */
    function returnResponse($responseMessage, $responseData) {
        //header("Content-Type: application/json");
        $response = new stdClass();
        $response->message = $responseMessage;
        $response->data = $responseData;
        print json_encode($response);
//        return new Response(json_encode($response));
    }

    /**
     * @param $httpErrorCode
     * @param $errorMessage
     * @param null $errorData
     */
    function returnError($httpErrorCode, $errorMessage, $errorData = null) {
        //header("Content-Type: application/json");
        http_response_code($httpErrorCode);
        $error = new stdClass();
        $error->message = $errorMessage;
        $error->data = $errorData;
        print json_encode($error);
//        return new Response(json_encode($error));
    }

    /**
     * TODO deprecated - use DateUtil's utcFromStrings (same exact logic)
     * @param $timestampLocal
     * @param $timestampUTC
     * @return mixed
     */
    function convertToUTC($timestampLocal, $timestampUTC) {
        $timeString = $timestampLocal . ' ' . $timestampUTC;
        $datetime = DateTime::createFromFormat("Y-m-d H:i:s O", $timeString);
        return $datetime;
    }

	/**
	 * @param $event
	 * @param $priorEvent
	 *
	 * @return bool
	 */
	function isCompletionEvent($event,$priorEvent) {
		// Check that all fields are the same, except the "completed" field.
		// Ignore fields: action, eventDate, eventId, eventToken, participantId, recurring, savedToServer, timestamp.
		if ($event["action"] != "edit") return FALSE;
		if ($priorEvent["completed"] == $event["completed"]) return FALSE;
		if ($priorEvent["startTime"] != $event["startTime"]) return FALSE;
		if ($priorEvent["endTime"] != $event["endTime"]) return FALSE;
		if ($priorEvent["eventType"] != $event["eventType"]) return FALSE;
		if ($priorEvent["noSpecifiedTime"] != $event["noSpecifiedTime"]) return FALSE;
		if ($priorEvent["priority"] != $event["priority"]) return FALSE;
		if ($priorEvent["reminderAtEvent"] != $event["reminderAtEvent"]) return FALSE;
		if ($priorEvent["reminderPrior"] != $event["reminderPrior"]) return FALSE;
		if ($priorEvent["taskDescription"] != $event["taskDescription"]) return FALSE;
		if ($priorEvent["recurringStartDate"] != $event["recurringStartDate"]) return FALSE;
		if ($priorEvent["recurringEndDate"] != $event["recurringEndDate"]) return FALSE;
		if ($priorEvent["recurringFrequency"] != $event["recurringFrequency"]) return FALSE;
		if ($priorEvent["recurringSunday"] != $event["recurringSunday"]) return FALSE;
		if ($priorEvent["recurringMonday"] != $event["recurringMonday"]) return FALSE;
		if ($priorEvent["recurringTuesday"] != $event["recurringTuesday"]) return FALSE;
		if ($priorEvent["recurringWednesday"] != $event["recurringWednesday"]) return FALSE;
		if ($priorEvent["recurringThursday"] != $event["recurringThursday"]) return FALSE;
		if ($priorEvent["recurringFriday"] != $event["recurringFriday"]) return FALSE;
		if ($priorEvent["recurringSaturday"] != $event["recurringSaturday"]) return FALSE;
		if ($priorEvent["recurringHide"] != $event["recurringHide"]) return FALSE;
		return TRUE;
	}

    /**
     * @Route("/api/user-log/add", name="api_user_log_add", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function userLogAdd(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $message = "Success";
        try {
            $entityManager = $this->getDoctrine()->getManager();
            $userLog = new UserLog();

            $userLog->setAction($request->query->get("action"));
            $userLog->setObjectClicked($request->query->get("object"));
            $userLog->setPageId($request->query->get("page"));
            $userLog->setUserId($user->getId());

            $entityManager->persist($userLog);
            $entityManager->flush();

        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/wf1-data/add", name="api_wf1_data", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function webFormOneDataAdd(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $message = "Success";
        try {
            $entityManager = $this->getDoctrine()->getManager();
            $wf1Data = new WebFormOneData();

            $gsLesson = $request->query->get("lesson");
            $wf1Data->setOptionOne($request->query->get("option1"));
            $wf1Data->setOptionTwo($request->query->get("option2"));
            $wf1Data->setOptionThree($request->query->get("option3"));
            $wf1Data->setOptionFour($request->query->get("option4"));
            $wf1Data->setLessonId($gsLesson);
            $wf1Data->setUserId($user->getId());

            $entityManager->persist($wf1Data);
            $entityManager->flush();
        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/when", name="api_gs_data_when", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddWhen(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $message = "Success";
        try {
            $entityManager = $this->getDoctrine()->getManager();
            $doctrine = $this->getDoctrine();

            $gsRepo = $doctrine->getRepository(GoalSettingData::class);
            $gsLesson = $request->query->get("lesson");
            $gsData = $gsRepo->findBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson), array('id' => 'DESC'), 1);

            if ($gsData) {
                $gsData = $gsData[0];
            }

            if (!$gsData) {
                $gsData = new GoalSettingData();
                $gsData->setUserId($user->getId());
                $gsData->setLessonId($gsLesson);

                if ($gsLesson == 2) {
                    $gsData->setGoal("Use EMMA app 6-8 times daily");
                }
                if ($gsLesson == 3) {
                    $gsData->setGoal("Plan to use my EMMA app to create a daily To Do List.");
                }
	            if ($gsLesson == 4) {
		            $gsData->setGoal("What is a long-term goal you would like to work toward?");
	            }
	            if ($gsLesson == 5) {
		            $gsData->setGoal("Use your EMMA app in a new way!");
	            }
	            if ($gsLesson == 6) {
		            $gsData->setGoal("Use your EMMA app to improve brain health!");
	            }
	            if ($gsLesson == 1) {
		            $gsData->setGoal("To keep EMMA with me at all times.");
	            }
            }

            $gsData->setWhen($request->query->get("when"));

            $entityManager->persist($gsData);
            $entityManager->flush();

        } catch (Exception $e) {

            $message = "Fail";
        }

        return new Response(json_encode($message));
    }


    /**
     * @Route("/api/gs-data/add/where", name="api_gs_data_where", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddWhere(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }


        $message = "Success";
        try {
            $entityManager = $this->getDoctrine()->getManager();
            $doctrine = $this->getDoctrine();

            $gsLesson = $request->query->get("lesson");
            $gsRepo = $doctrine->getRepository(GoalSettingData::class);
            $gsData = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson));

            if (!$gsData) {
                $gsData = new GoalSettingData();
                $gsData->setUserId($user->getId());
                $gsData->setLessonId($gsLesson);

                if ($gsLesson == 2) {
                    $gsData->setGoal("Use EMMA app 6-8 times daily");
                }
                if ($gsLesson == 3) {
                    $gsData->setGoal("Plan to use my EMMA app to create a daily To Do List.");
                }
	            if ($gsLesson == 4) {
		            $gsData->setGoal("What is a long-term goal you would like to work toward?");
	            }
	            if ($gsLesson == 5) {
		            $gsData->setGoal("Use your EMMA app in a new way!");
	            }
	            if ($gsLesson == 6) {
		            $gsData->setGoal("Use your EMMA app to improve brain health!");
	            }
				if ($gsLesson == 1) {
	                $gsData->setGoal("To keep EMMA with me at all times.");
	            }

            }

            $gsData->setWhere($request->query->get("where"));

            $entityManager->persist($gsData);
            $entityManager->flush();

        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/whom", name="api_gs_data_whom", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddWithWhom(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $entityManager = $this->getDoctrine()->getManager();
        $doctrine = $this->getDoctrine();

        $gsLesson = $request->query->get("lesson");
        $gsRepo = $doctrine->getRepository(GoalSettingData::class);
        $gsData = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson));
        if (!$gsData) {
            throw $this->createNotFoundException("No data found");
        }

        $message = "Success";
        try {
            $gsData->setWithWhom($request->query->get("whom"));

            $entityManager->persist($gsData);
            $entityManager->flush();
        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/barriers-alternatives", name="api_gs_data_barriers_alternatives", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddBarriersAlternatives(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $entityManager = $this->getDoctrine()->getManager();
        $doctrine = $this->getDoctrine();

        $gsLesson = $request->query->get("lesson");
        $gsRepo = $doctrine->getRepository(GoalSettingData::class);
        $gsData = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson));
        if (!$gsData) {
            throw $this->createNotFoundException("No data found");
        }

        $message = "Success";
        try {
            $gsData->setBarriers($request->query->get("barriers"));
            $gsData->setAlternatives($request->query->get("alternatives"));

            $entityManager->persist($gsData);
            $entityManager->flush();

        } catch (Exception $e) {

            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/how", name="api_gs_data_how", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddHow(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $entityManager = $this->getDoctrine()->getManager();
        $doctrine = $this->getDoctrine();

        $gsLesson = $request->query->get("lesson");
        $gsRepo = $doctrine->getRepository(GoalSettingData::class);
        $gsData = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson));
        if (!$gsData) {
            throw $this->createNotFoundException("No data found");
        }

        $message = "Success";
        try {
            $gsData->setHowOne($request->query->get("how1"));
            $gsData->setHowTwo($request->query->get("how2"));
            $gsData->setHowThree($request->query->get("how3"));
            $gsData->setHowFour($request->query->get("how4"));
            $gsData->setHowFive($request->query->get("how5"));
            $gsData->setHowSix($request->query->get("how6"));

            $entityManager->persist($gsData);
            $entityManager->flush();

        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/motivation", name="api_gs_data_motivation", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddMotivation(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $entityManager = $this->getDoctrine()->getManager();
        $doctrine = $this->getDoctrine();

        $gsLesson = $request->query->get("lesson");
        $gsRepo = $doctrine->getRepository(GoalSettingData::class);
        $gsData = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson));
        if (!$gsData) {
            throw $this->createNotFoundException("No data found");
        }

        $message = "Success";
        try {
            $gsData->setMotivation($request->query->get("motivation"));

            $entityManager->persist($gsData);
            $entityManager->flush();
        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/confidence", name="api_gs_data_confidence", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddConfidence(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $entityManager = $this->getDoctrine()->getManager();
        $doctrine = $this->getDoctrine();

        $gsLesson = $request->query->get("lesson");
        $gsRepo = $doctrine->getRepository(GoalSettingData::class);
        $gsData = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson));
        if (!$gsData) {
            throw $this->createNotFoundException("No data found");
        }

        $message = "Success";
        try {
            $gsData->setConfidence($request->query->get("confidence"));

            $entityManager->persist($gsData);
            $entityManager->flush();
        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/strategies", name="api_gs_data_strategies", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddStrategies(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $entityManager = $this->getDoctrine()->getManager();

        $message = "Success";
        try {
            $gsData = new GoalSettingStrategies();

            $gsData->setUserId($user->getId());
            $gsData->setStrategyOne($request->query->get("option1"));
            $gsData->setStrategyTwo($request->query->get("option2"));
            $gsData->setStrategyThree($request->query->get("option3"));
            $gsData->setLessonId($request->query->get("lesson"));

            $entityManager->persist($gsData);
            $entityManager->flush();
        } catch (Exception $e) {
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }

    /**
     * @Route("/api/gs-data/add/main-strategy", name="api_gs_data_main_strategy", methods={"GET", "POST"})
     * @param Request|null $request
     * @return Response
     */
    public function goalSettingDataAddMainStrategy(Request $request)
    {
        $user = $this->getUser();
        if (!$user) {
            // Redirect user to login
            throw $this->createAccessDeniedException();
        }

        $entityManager = $this->getDoctrine()->getManager();
        $doctrine = $this->getDoctrine();

        $message = "Success";
        try {
            // Set main strategy
            $gsLesson = $request->query->get("lesson");
            $gsRepo = $doctrine->getRepository(GoalSettingStrategies::class);
            $gsStrat = $gsRepo->findBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson), array('id' => 'DESC'), 1);

            if ($gsStrat && $gsStrat[0]) {
                $gsStrat = $gsStrat[0];
            } else {
                $gsStrat = new GoalSettingStrategies();
                $gsStrat->setUserId($user->getId());
                $gsStrat->setLessonId($request->query->get("lesson"));
            }

            $gsStrat->setStrategyMain($request->query->get("strategy"));

            $entityManager->persist($gsStrat);
            $entityManager->flush();

            // Add strategy to goal setting data
            $gsRepo = $doctrine->getRepository(GoalSettingData::class);
            $gsData = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $gsLesson));

            if (!$gsData) {
                $gsData = new GoalSettingData();
                $gsData->setUserId($user->getId());
                $gsData->setLessonId($gsLesson);

                if ($gsLesson == 2) {
                    $gsData->setGoal("Use EMMA app 6-8 times daily");
                    $gsData->setStrategy($request->query->get("strategy"));
                }
                if ($gsLesson == 3) {
                    $gsData->setGoal("Plan to use my EMMA app to create a daily To Do List.");
                    $gsData->setStrategy($request->query->get("strategy"));
                }
            } else {
                $gsData->setStrategy($request->query->get("strategy"));
            }

            $entityManager->persist($gsData);
            $entityManager->flush();
        } catch (Exception $e) {
//            $message = $e->getMessage();
            $message = "Fail";
        }

        return new Response(json_encode($message));
    }
}

class ResponsePack
{
	public $verified;
	public $success;
	public $eventId;
	public $error;
}
