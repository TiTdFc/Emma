<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Event;
use App\Entity\User;
use App\Traits\FindOrExceptionTrait;
use App\Utility\DateRange;
use App\Utility\DateUtil;
use App\Utility\EventsFilter;
use DateInterval;
use DateTime;
use DateTimeInterface;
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
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate <= :end')
            ->setParameter('user', $user)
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

    /**
     * @param User $user
     * @param DateTime $start
     * @param DateTime $end
     * @return Event[]
     */
    public function getWeightExercise(User $user, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_WEIGHT)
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
    public function getBloodPressure(User $user, DateTime $start, DateTime $end): array
    {
        return $this->getActivityQueryBuilder($user, $start, $end, Event::TRACK_TYPE_BLOOD_PRESSURE)
            ->getQuery()
            ->getResult()
        ;
    }

    public function getMedicationsQueryBuilder(User $user, DateTime $start, DateTime $end): QueryBuilder
    {
        $queryBuilder = $this->createDefaultQueryBuilder()
            ->andWhere('event.user = :user')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate <= :end')
            ->andWhere('event.action = :action')
            ->setParameter('user', $user)
            ->setParameter('healthTrackType', Event::TRACK_TYPE_MEDICATION)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->setParameter('action', Event::ACTION_COMPLETE)
            ->orderBy('event.eventId', 'ASC')
        ;

        return $queryBuilder;
    }

    public function getGenericQueryBuilder(User $user, DateTime $start, DateTime $end): QueryBuilder
    {
        $queryBuilder = $this->createDefaultQueryBuilder()
            ->andWhere('event.user = :user')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate <= :end')
            ->setParameter('user', $user)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
        ;

        return $queryBuilder;
    }

    public function getMedicationsForDay(User $user, DateTime $day): array
    {
        $start = clone $day;
        $start->setTime(0, 0, 0, 0);
        $end = clone $start;
        $end->add(new DateInterval('P1D'));

        $queryBuilder = $this->createDefaultQueryBuilder()
            ->andWhere('event.user = :user')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate < :end')
            ->setParameter('user', $user)
            ->setParameter('healthTrackType', Event::TRACK_TYPE_MEDICATION)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy('event.timestampLocal', 'ASC')
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    public function getCognitivieTestQueryBuilder(User $user, DateTime $start, DateTime $end): QueryBuilder
    {
        $queryBuilder = $this->createDefaultQueryBuilder()
            ->andWhere('event.user = :user')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.action = :action')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate <= :end')
            ->setParameter('user', $user)
            ->setParameter('healthTrackType', Event::TRACK_TYPE_COGNITIVE)
            ->setParameter('action', Event::ACTION_COMPLETE)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
        ;

        return $queryBuilder;
    }

    public function getCognitivieTest(User $user, DateTime $start, DateTime $end): array
    {
        return $this->getCognitivieTestQueryBuilder($user, $start, $end)
                    ->getQuery()
                    ->getResult()
        ;
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Event[]
     */
    public function findForUserInTimeRange($participant, DateTimeInterface $start, DateTimeInterface $end)
    {
        $queryBuilder = $this->createQueryBuilder('event')
            ->andWhere('event.user = :user')
            ->andWhere('event.timestampLocal >= :start')
            ->andWhere('event.timestampLocal <= :end')
            ->andWhere('event.action IN (:actions)')
            ->setParameters([
                'user' => $participant,
                'start' => $start,
                'end' => $end,
                'actions' => [Event::ACTION_CREATE, Event::ACTION_EDIT]
            ])
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Event[]
     */
    public function findForUserForEventDate($participant, DateTime $when)
    {
        $range = DateRange::dayFromDateTime($when);

        $queryBuilder = $this->createQueryBuilder('event')
            ->andWhere('event.user = :user')
            ->andWhere('event.eventDate >= :start')
            ->andWhere('event.eventDate <= :end')
            ->setParameters([
                                'user' => $participant,
                                'start' => $range->getStart(),
                                'end' => $range->getEnd(),
            ])
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Event[]
     */
    public function findForUserForEventDateOrRecurring($participant, DateTime $when)
    {
        $range = DateRange::dayFromDateTime($when);

        return $this->findForUserOrRecurring($participant, $range->getStart(), $range->getEnd());
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Event[]
     */
    public function findForUserOrRecurring($participant, DateTime $start, DateTime $end)
    {
        $queryBuilder = $this->createDefaultQueryBuilder();
        $queryBuilder = $queryBuilder
            ->andWhere('event.user = :user')
            ->andWhere(
                $queryBuilder->expr()->orX(
                    $queryBuilder->expr()->andX(
                        $queryBuilder->expr()->gte('event.eventDate', ':start'),
                        $queryBuilder->expr()->lte('event.eventDate', ':end')
                    ),
                    $queryBuilder->expr()->andX(
                        $queryBuilder->expr()->eq('event.recurring', ':recurring'),
                        $queryBuilder->expr()->lte('event.recurringStartDate', ':start')
                    )
                )
            )
            ->setParameters([
                                'user' => $participant,
                                'start' => $start,
                                'end' => $end,
                                'recurring' => true,
                            ])
            ->orderBy('event.eventId', 'ASC')
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Event[]
     */
    public function findForUserWithMaxEventToken($participant, DateTimeInterface $start, DateTimeInterface $end) {
        $maxQueryBuilder = $this->createQueryBuilder('event')
                                ->select('MAX(event.timestampLocal)')
                                ->groupBy('event.eventToken')
        ;

        $timestamps = $maxQueryBuilder->getQuery()->getResult();

        $queryBuilder = $this->createQueryBuilder('event')
            ->andWhere('event.user = :user')
            ->andWhere('event.timestampLocal >= :start')
            ->andWhere('event.timestampLocal <= :end')
            ->andWhere('event.timestampLocal IN (:timestamps)')
            ->setParameters([
                'user' => $participant,
                'start' => $start,
                'end' => $end,
                'timestamps' => $timestamps
            ])
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    public function getFirstActivity($user, string $healthTrackType): ?DateTime
    {
        $queryBuilder = $this->createDefaultQueryBuilder()
            ->select('MIN(event.eventDate)')
            ->andWhere('event.healthTrackType = :healthTrackType')
            ->andWhere('event.user = :user')
            ->setParameters([
                'user' => $user,
                'healthTrackType' => $healthTrackType
            ]);

        $result = $queryBuilder->getQuery()->getSingleScalarResult();
        if (null === $result) {
            return null;
        }

        $when = new DateTime($result);

        $when->setTime(0, 0, 0, 0);

        return $when;
    }

    public function getForUserQueryBuilder(User $user): QueryBuilder
    {
        $queryBuilder = $this->createDefaultQueryBuilder()
                             ->andWhere('event.user = :user')
                             ->setParameter('user', $user)
                             ->orderBy('event.timestampLocal', 'ASC')
        ;

        return $queryBuilder;
    }

    public function getLatestEventForToken(string $token): ?Event
    {
        $events = $this->findBy(['eventToken' => $token]);

        return EventsFilter::leaveNewestOne($token, $events);
    }
}
