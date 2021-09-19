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
}
