<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/7/21
 * Time: 9:18 AM
 */

namespace App\Controller;

use App\Api\ApiEvent;
use App\Api\ApiFormError;
use App\Entity\Event;
use App\Entity\Interaction;
use App\Entity\User;
use App\Form\ApiIndexEventFormType;
use App\Form\ApiTimestampFormType;
use App\Form\Model\ApiIndexEventModel;
use App\Form\Model\ApiTimestampModel;
use App\Repository\ElementRepository;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use App\Utility\Collections;
use App\Utility\EventService;
use App\Utility\EventsFilter;
use App\Utility\TimeSpec;
use App\Utility\TrEx;
use App\Utility\UserOps;
use DateTime;
use Exception;
use HttpException;
use \Symfony\Component\HttpKernel\Exception\HttpException as SymfonyHttpException;
use PDO;
use stdClass;
use Symfony\Component\Form\FormErrorIterator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Validator\ConstraintViolation;


/**
 * Class APIController
 * @package App\Controller
 * @Route("/api")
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
	 * @Route("/update-spec-event", name="api_update_spec_event", methods={"POST"})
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
	 * @Route("/update-database-408", name="api_update_database", methods={"POST"})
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
     * @Route("/get-user", name="api_get_user", methods={"POST"})
     */
    public function getUserData(
        Request $request,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder)
    {
        try {
            // Get POST data: userName, appToken
            $this->requirePOSTRequest();
            $inputData = $this->getAndCheckJSONData();
            $userName = $this->checkForPropertyOnObject ( $inputData, "userName" );
            $password = $this->checkForPropertyOnObject ( $inputData, "password" );
            $incomingAppToken = $this->checkForPropertyOnObject ( $inputData, "appToken" );
            $appToken = $this->getParameter('api.app.token');

            // Validate appToken
            if ($incomingAppToken != $appToken) {
                throw new Exception("Invalid app token $incomingAppToken <> $appToken", 400);
            }

            $user = $userRepository->findOneBy(array('username' => $userName));
            if (!$user) {
                throw new Exception("Invalid User");
            }

            $verified = $userPasswordEncoder->isPasswordValid($user, $password);
            if (!$verified) {
                throw new Exception("Authentication Failed");
            }

            // Check if userName already exists
            $dbh = $this->getDatabaseHandle($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $dbh->setAttribute(PDO::NULL_TO_STRING, false);
            $statement = $dbh->prepare("SELECT * FROM user WHERE userName = :userName");
            $statement->bindParam(":userName", $userName, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetch(PDO::FETCH_ASSOC);
            if ($result) {
                // Convert nulls to empty strings
                foreach ($result as $key => $value) {
                    if (is_null($value) || $key === "roles" || $key === "password") {
                        $result[$key] = "";
                    }
                }
                $this->returnResponse("success", $result);
            } else {
                $this->returnResponse("fail", null);
            }
        } catch ( Exception $e ) {
            $this->returnError($e->getCode (), $e->getMessage ());
        }

        return new Response();
    }

    /**
     * @Route("/get-records", name="api_get_records", methods={"POST"})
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
     * @Route("/get-static-entries", name="api_get_static_entries", methods={"GET", "POST"})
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
     * @Route("/get-structure", name="api_get_structure", methods={"GET", "POST"})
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
     * @Route("/store-entry", name="api_store_entry", methods={"GET", "POST"})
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
	 * @Route("/store-event", name="api_store_event", methods={"GET", "POST"})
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
     * @Route("/store-interaction", name="api_store_interaction", methods={"GET", "POST"})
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
                $statement = $dbh->prepare("INSERT INTO interactions (participantId, timestamp_local, timestamp_utcoffset, elementId, interaction, type, token)
                                    VALUES (:participantId, :timestampLocal, :timestampUTCOffset, :elementId, :interaction, :type, :token)");
                $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
                $statement->bindParam(":timestampLocal", $timestampLocal, PDO::PARAM_STR);
                $statement->bindParam(":timestampUTCOffset", $timestampUTCOffset, PDO::PARAM_STR);
                $statement->bindParam(":elementId", $elementId, PDO::PARAM_INT);
                $statement->bindParam(":interaction", $interaction, PDO::PARAM_STR);
                $statement->bindParam(":type", $itemType, PDO::PARAM_STR);
                $statement->bindParam(":token", $itemToken, PDO::PARAM_STR);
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
     * @Route("/update-participant", name="api_update_participant", methods={"GET", "POST"})
     */
    public function updateParticipant()
    {

        try {
            // Get POST data: participantId, userName, token
            $this->requirePOSTRequest();
            $inputData = $this->getAndCheckJSONData();
            $userName = $this->checkForPropertyOnObject ( $inputData, "userName" );
            $userToken = $this->checkForPropertyOnObject ( $inputData, "token" );
            $participantId = $this->checkForPropertyOnObject ( $inputData, "participantId" );

            // Make sure participant exists
            $dbh = $this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $statement = $dbh->prepare("SELECT * FROM user WHERE userName = :userName AND participantId = :participantId AND token = :token");
            $statement->bindParam(":userName", $userName, PDO::PARAM_STR);
            $statement->bindParam(":participantId", $participantId, PDO::PARAM_INT);
            $statement->bindParam(":token", $userToken, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetch();
            if ($result) {
                $lastLoginLocal = $this->checkForPropertyOnObject ( $inputData, "lastLogin_local" );
                $lastLoginUTCOffset = $this->checkForPropertyOnObject ( $inputData, "lastLogin_utcoffset" );
                $lastUpdatedLocal = $this->checkForPropertyOnObject ( $inputData, "lastUpdated_local" );
                $lastUpdatedUTCOffset = $this->checkForPropertyOnObject ( $inputData, "lastUpdated_utcoffset" );
                $name = $this->checkForPropertyOnObject ( $inputData, "name" );
                $email = $this->checkForPropertyOnObject ( $inputData, "email" );
                $birthday = $this->checkForPropertyOnObject ( $inputData, "birthday" );
                $medicalConditions = $this->checkForPropertyOnObject ( $inputData, "medicalConditions" );
                $medications = $this->checkForPropertyOnObject ( $inputData, "medications" );
                $allergies = $this->checkForPropertyOnObject ( $inputData, "allergies" );
                $address = $this->checkForPropertyOnObject ( $inputData, "address" );
                $homePhone = $this->checkForPropertyOnObject ( $inputData, "homePhone" );
                $cellPhone = $this->checkForPropertyOnObject ( $inputData, "cellPhone" );
                $doctorName = $this->checkForPropertyOnObject ( $inputData, "doctorName" );
                $doctorPhone = $this->checkForPropertyOnObject ( $inputData, "doctorPhone" );
                $alt1Name = $this->checkForPropertyOnObject ( $inputData, "alt1Name" );
                $alt1Relation = $this->checkForPropertyOnObject ( $inputData, "alt1Relation" );
                $alt1Phone = $this->checkForPropertyOnObject ( $inputData, "alt1Phone" );
                $alt1AltPhone = $this->checkForPropertyOnObject ( $inputData, "alt1AltPhone" );
                $alt2Name = $this->checkForPropertyOnObject ( $inputData, "alt2Name" );
                $alt2Relation = $this->checkForPropertyOnObject ( $inputData, "alt2Relation" );
                $alt2Phone = $this->checkForPropertyOnObject ( $inputData, "alt2Phone" );
                $alt2AltPhone = $this->checkForPropertyOnObject ( $inputData, "alt2AltPhone" );

                $golPEX = $this->checkForPropertyOnObject ( $inputData, "golPEX" );
                $golMEX = $this->checkForPropertyOnObject ( $inputData, "golMEX" );
                $golWEX = $this->checkForPropertyOnObject ( $inputData, "golWEX" );
	
				$golWEIGHT = $this->checkForPropertyOnObject ( $inputData, "golWEIGHT" );
				$golBP = $this->checkForPropertyOnObject ( $inputData, "golBP" );
				$golCOGT = $this->checkForPropertyOnObject ( $inputData, "golCOGT" );
				$golRATE = $this->checkForPropertyOnObject ( $inputData, "golRATE" );
				$golERATE = $this->checkForPropertyOnObject ( $inputData, "golERATE" );

                $query = "UPDATE user SET lastUpdated_local = ?, lastUpdated_utcoffset = ?, lastLogin_local = ?, lastLogin_utcoffset = ?,
            name = ?, email = ?, birthday = ?, medicalConditions = ?, medications = ?, allergies = ?,
            address = ?, homePhone = ?, cellPhone = ?, doctorName = ?, doctorPhone = ?,
            alt2Name = ?, alt2Relation = ?, alt2Phone = ?, alt2AltPhone = ?,
            golPEX = ?, golMEX = ?, golWEX = ?, golWEIGHT = ?, golBP = ?, golCOGT = ?, golRATE = ?, golERATE = ?
            WHERE participantId = ?";
                $values = [$lastUpdatedLocal, $lastUpdatedUTCOffset, $lastLoginLocal, $lastLoginUTCOffset,
                    $name, $email, $birthday, $medicalConditions, $medications, $allergies,
                    $address, $homePhone, $cellPhone, $doctorName, $doctorPhone,
                    $alt1Name, $alt1Relation, $alt1Phone, $alt1AltPhone,
					$golPEX, $golMEX, $golWEX, $golWEIGHT, $golBP, $golCOGT, $golRATE, $golERATE,
                    $participantId];
                $statement = $dbh->prepare($query);
                $result = $statement->execute($values);
                if ($result) {
                    $responseData = new StdClass();
                    $responseData->participantId = $participantId;
                    $this->returnResponse("success", $responseData);
                } else {
                    throw new Exception("Problem updating participant.", 400);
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
     * @Route("/store-smarthome-event", name="api_store_smarthome_event", methods={"GET", "POST"})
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
     * @Route("/store-smarthome-interaction", name="api_store_smarthome_interaction", methods={"GET", "POST"})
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
     * @Route("/event", name="api_index_event", methods={"POST"})
     */
    public function getEvents(Request $request, EventService $eventService, RouterInterface $router)
    {
        $user = $this->getUserFromRequestByIdAndToken($request);

        $form = $this->createForm(
            ApiTimestampFormType::class,
            new ApiTimestampModel(),
            [
                'csrf_protection' => false,
                'allow_extra_fields' => true,
            ]
        );

        $content = json_decode($request->getContent());

        $form->submit($content);
        if (!$form->isSubmitted()) {
            return $this->json(['message' => 'data not submitted'], Response::HTTP_BAD_REQUEST);
        }

        if(!$form->isValid())
        {
           $errors = ApiFormError::formatFormError($form->getErrors(true));
           return $this->json($errors, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        /** @var ApiTimestampModel $data */
        $data = $form->getData();
        $when = $data->toDateTime();

        $events = $eventService->findForUserDate($user, $when);

        return $this->jsonNoNulls([
            'count' => count($events),
            'data' => ApiEvent::fromEntities($events, $router)
        ]);
    }

    /**
     * Changes the serializer so that nulls are not output in the response, they are removed.
     *
     * @param $data
     * @param int $status
     * @param array $headers
     * @param array $context
     * @return JsonResponse
     */
    public function jsonNoNulls($data, int $status = 200, array $headers = [], array $context = []): JsonResponse
    {
        return $this->json($data, $status, $headers, array_merge([AbstractObjectNormalizer::SKIP_NULL_VALUES => true, $context]));
    }

    /**
     * Attempts to load participantId and token from the request body, which is assumed to be JSON.
     * If those fields are not there, an exception is thrown.
     * If those fields are found, a User is loaded from the database, with an exception if a User is not found.
     *
     * @param Request $request
     * @return User
     * @throws HttpException
     */
    private function getUserFromRequestByIdAndToken(Request $request): User
    {
        $data = json_decode($request->getContent(), true);

        if (!array_key_exists('participantId', $data)) {
            throw new HttpException("participantId missing from payload");
        }
        $participantId = $data['participantId'];

        if (!array_key_exists('token', $data)) {
            throw new HttpException("token missing from payload");
        }
        $token = $data['token'];

        return $this->userRepository->findOneByOrException([
            'id' => $participantId,
            'token' => $token
        ]);
    }
}

class ResponsePack
{
	public $verified;
	public $success;
	public $eventId;
	public $error;
}
