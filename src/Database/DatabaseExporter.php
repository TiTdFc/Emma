<?php

namespace App\Database;

use App\Entity\User;
use DateTimeInterface;
use Doctrine\ORM\EntityManagerInterface;

class DatabaseExporter
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function generateFileName(string $tableName, int $participantId, ?DateTimeInterface $start, ?DateTimeInterface $end): string
    {
        $fileName = "{$tableName}_{$participantId}";

        if (null !== $start) {
            $fileName .= "_" . $start->format('Y-m-d');
        }

        if (null !== $end) {
            $fileName .= "_" . $end->format('Y-m-d');
        }

        return $fileName;
    }

    public function getFullTable(string $tableName)
    {
        $connection = $this->entityManager->getConnection();

        $sql = "SELECT * FROM $tableName ";

        $statement = $connection->prepare($sql);
        $result = $statement->executeQuery();

        return $result->fetchAllAssociative();
    }

    public function getDataForParticipant(string $tableName, int $participantId, ?DateTimeInterface $start, ?DateTimeInterface $end)
    {
        $connection = $this->entityManager->getConnection();

        $parameters = ['participantId' => $participantId];

        $sql = "SELECT * FROM $tableName WHERE participantId = :participantId ";

        if (null !== $start) {
            $sql .= " AND timestamp_local >= :start ";
            $parameters['start'] = $connection->convertToDatabaseValue($start, 'date');
        }

        if (null !== $end) {
            $sql .= " AND timestamp_local <= :end ";
            $parameters['end'] = $connection->convertToDatabaseValue($end, 'date');
        }

        $statement = $connection->prepare($sql);
        $result = $statement->executeQuery($parameters);

        return $result->fetchAllAssociative();
    }

    public function getDataAllParticipants(string $tableName, ?DateTimeInterface $start, ?DateTimeInterface $end)
    {
        $connection = $this->entityManager->getConnection();

        $parameters = [];

        // This is pretty hacky but it's to prevent problems adding the AND statements below
        $sql = "SELECT * FROM $tableName WHERE participantId = participantId";

        if (null !== $start) {
            $sql .= " AND timestamp_local >= :start ";
            $parameters['start'] = $connection->convertToDatabaseValue($start, 'date');
        }

        if (null !== $end) {
            $sql .= " AND timestamp_local <= :end ";
            $parameters['end'] = $connection->convertToDatabaseValue($end, 'date');
        }

        $statement = $connection->prepare($sql);

        if ($parameters) {
            $result = $statement->executeQuery($parameters);
        } else {
            $result = $statement->executeQuery();
        }

        return $result->fetchAllAssociative();
    }

    /**
     * Formats a raw database query, input as an associative array, into
     * the keys of the data, followed by the values.
     * The values are output so that the order matches the keys of the data.
     *
     * For example
     * [
     *  ['name' => 'cat', 'age' => 5],
     *  ['name' => 'dog', 'age' => 6]
     * ]
     *
     * would result in
     *  ['name', 'age']
     *  ['cat',    5  ]
     *  ['dog',    6  ]
     *
     * The result is an empty array if there is no data.
     * Otherwise, it is a \Generator.
     *
     * The best way to use this is with a foreach loop.
     *   foreach($data as $row) {
     *      // do something with row
     *   }
     *
     * @param array $data
     * @return array|\Generator
     */
    public function formatData(array $data)
    {
        if (count($data) === 0) {
            return [];
        }

        $headers = array_keys($data[0]);
        yield $headers;

        foreach ($data as $row) {
            $rowData = [];

            // Make sure we get the values in the same order as headers
            foreach($headers as $key) {
                if (array_key_exists($key, $row)) {
                    $rowData[] = $row[$key];
                } else {
                    $rowData[] = '';
                }
            }

            yield $rowData;
        }
    }
}
