<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/7/21
 * Time: 9:18 AM
 */

namespace App\Controller;

use App\Entity\GoalSettingData;
use App\Entity\GoalSettingStrategies;
use App\Entity\UserLog;
use App\Entity\WebFormOneData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


/**
 * Class APIController
 * @package App\Controller
 * @Route("/api")
 */
class APIController extends AbstractController
{

	/**
	 * @Route("/user-log/add", name="api_user_log_add", methods={"GET", "POST"})
	 * @param Request|null $request
	 * @return Response
	 */
	public function userLogAdd(Request $request)
	{
		$message = "Success";
		try {

			$user = $this->getUser();
			$entityManager = $this->getDoctrine()->getManager();
			$userLog = new UserLog();

			$userLog->setAction($request->query->get("action"));
			$userLog->setObjectClicked($request->query->get("object"));
			$userLog->setPageId($request->query->get("page"));
			$userLog->setUserId($user->getId());

			$entityManager->persist($userLog);
			$entityManager->flush();

		} catch (\Exception $e) {

			$message = "Fail";
		}

		return new Response(json_encode($message));
	}




    function requirePOSTRequest() {
        if ($_SERVER ['REQUEST_METHOD'] != 'POST') {
            throw new Exception ( "Only POST requests allowed for this script.", 400 );
        }
    }

    function requireGETRequest() {
        if ($_SERVER['REQUEST_METHOD'] != 'GET') {
            throw new Exception("Only GET requests allowed for this script.", 400);
        }
    }

    /**
     * @return mixed
     */
    function getAndCheckJSONData() {
        $headers = apache_request_headers ();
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
     */
    function checkForPropertyOnObject($object, $property, $failureMessage = null) {
        if (property_exists($object, $property)) {
            return $object->$property;
        } else {
            throw new Exception($failureMessage != null ? $failureMessage : "The JSON object property $property is required, but was not provided.", 400);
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
    }

    /**
     * @param $timestampLocal
     * @param $timestampUTC
     * @return mixed
     */
    function convertToUTC($timestampLocal, $timestampUTC) {
        $timeString = $timestampLocal . ' ' . $timestampUTC;
        $datetime = DateTime::createFromFormat("Y-m-d H:i:s O", $timeString);
        return $datetime;
    }

}