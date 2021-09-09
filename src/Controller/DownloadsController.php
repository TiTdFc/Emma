<?php

namespace App\Controller;

use Exception;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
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
     * @Route("/table-download", name="downloads_table_download", methods={"GET", "POST"})
     * @param Request $request
     * @return Response
     */
    public function downloadTable(Request $request)
    {
        try {
            $participantId = $request->query->get("participantId");
            $tableName = $request->query->get("tableName");
            $beginDate = $request->query->get("beginDate");
            $endDate = $request->query->get("endDate");

            //$incomingAppToken = $_POST["apptoken"];

            // Validate appToken
            //if ($incomingAppToken != $appToken) {
            //    throw new Exception("Invalid request.", 400);
            //}

            print("1 <br/>");

            // Construct query (and file name for later)
            $query = "SELECT * FROM " . $tableName . " WHERE participantId = " . $participantId;
            $fileName = $tableName . "_" . $participantId;
            if (!empty($beginDate)) {
                $beginDateTime = $beginDate . " 00:00:00";
                $query .= " AND timestamp_local >= $beginDateTime";
                $fileName .= "_" . $beginDate;
            }
            if (!empty($endDate)) {
                $endDateTime = $endDate . " 23:59:59";
                $query .= " AND timestamp_local <= $endDateTime";
                $fileName .= "_" . $endDate;
            }
            // Get data
            $dbh = $this->getDatabaseHandle ($this->getParameter('api.db.host'), $this->getParameter('api.db.name'), $this->getParameter('api.db.user'), $this->getParameter('api.db.pass'));
            $statement = $dbh->prepare("SELECT * FROM " . $tableName . " WHERE participantId = :participantId AND timestamp_local >= :beginDateTime AND timestamp_local <= :endDateTime");
            $statement->bindParam(":participantId", $participantId, PDO::PARAM_STR);
            $statement->bindParam(":beginDateTime", $beginDateTime, PDO::PARAM_STR);
            $statement->bindParam(":endDateTime", $endDateTime, PDO::PARAM_STR);
            $statement->execute();
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                // Export CSV file
                $fileName .= ".csv";
                header("Content-Type: text/csv; charset=utf-8");
                header("Content-Disposition: attachment; filename=\"$fileName\"");
                $output = fopen("php://output", "w");
                // Get headers
                $headers = array();
                foreach ($result[0] as $key => $value) {
                    array_push($headers,$key);
                }
                fputcsv($output, $headers);
                foreach ($result as $row) {
                    $rowData = array();
                    foreach ($headers as $key) { // Make sure we get the values in the same order as headers
                        array_push($rowData,$row[$key]);
                    }
                    fputcsv($output, $rowData);
                }
                fclose($output);
            } else {
                throw new Exception("No data exists for these parameters.", 400);
            }
        } catch ( Exception $e ) {
            print("<p>Error " . $e->getCode() . ": " . $e->getMessage() . "</p>");
        }

        return new Response();
    }

    /**
     * @param $dbhost
     * @param $dbname
     * @param $dbuser
     * @param $dbpass
     * @return PDO
     */
    private function getDatabaseHandle($dbhost, $dbname, $dbuser, $dbpass) {
        $dbh = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass);
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $dbh->setAttribute(PDO::ATTR_PERSISTENT, false);
        return $dbh;
    }



}