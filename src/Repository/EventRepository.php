<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Event;
use App\Entity\Participant;
use App\Traits\FindOrExceptionTrait;
use DateTime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Event|null find($id, $lockMode = null, $lockVersion = null)
 * @method Event|null findOneBy(array $criteria, array $orderBy = null)
 * @method Event[]    findAll()
 * @method Event[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method Event      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method Event      findOneByOrException(array $criteria, array $orderBy = null)
 */
class EventRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function createDefaultQueryBuilder(): QueryBuilder {
        return $this->createQueryBuilder('event');
    }

    public function getActivityQueryBuilder(Participant $participant, DateTime $start, DateTime $end, string $healthTrackType): QueryBuilder {

        $queryBuilder = $this->createDefaultQueryBuilder()
            ->andWhere('event.participant = :participant')
            ->andWhere('event.action = :action')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate <= :end')
            ->setParameter('participant', $participant)
            ->setParameter('action', 'complete')
            ->setParameter('healthTrackType', $healthTrackType)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
        ;

        return $queryBuilder;
    }

    /**
     * @param Participant $participant
     * @param DateTime $start
     * @param DateTime $end
     * @return Event[]
     */
    public function getPhysicalExercise(Participant $participant, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($participant, $start, $end, Event::TRACK_TYPE_PHYSICAL)
                    ->getQuery()
                    ->getResult()
        ;
    }

    /**
     * @param Participant $participant
     * @param DateTime $start
     * @param DateTime $end
     * @return Event[]
     */
    public function getMentalExercise(Participant $participant, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($participant, $start, $end, Event::TRACK_TYPE_MENTAL)
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * @param Participant $participant
     * @param DateTime $start
     * @param DateTime $end
     * @return Event[]
     */
    public function getWellbeingExercise(Participant $participant, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($participant, $start, $end, Event::TRACK_TYPE_WELLBEING)
            ->getQuery()
            ->getResult()
        ;
    }
}
