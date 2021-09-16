<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Event;
use App\Entity\User;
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

    public function getActivityQueryBuilder(User $user, DateTime $start, DateTime $end, string $healthTrackType): QueryBuilder {

        $queryBuilder = $this->createDefaultQueryBuilder()
            ->andWhere('event.user = :user')
            ->andWhere('event.action = :action')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate <= :end')
            ->setParameter('user', $user)
            ->setParameter('action', 'complete')
            ->setParameter('healthTrackType', $healthTrackType)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
        ;

        return $queryBuilder;
    }

    /**
     * @param User $user
     * @param DateTime $start
     * @param DateTime $end
     * @return Event[]
     */
    public function getPhysicalExercise(User $user, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_PHYSICAL)
                    ->getQuery()
                    ->getResult()
        ;
    }

    /**
     * @param User $user
     * @param DateTime $start
     * @param DateTime $end
     * @return Event[]
     */
    public function getMentalExercise(User $user, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_MENTAL)
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * @param User $user
     * @param DateTime $start
     * @param DateTime $end
     * @return Event[]
     */
    public function getWellbeingExercise(User $user, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_WELLBEING)
            ->getQuery()
            ->getResult()
        ;
    }
}
