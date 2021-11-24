<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Entry;
use App\Entity\User;
use App\Traits\FindOrExceptionTrait;
use DateTimeInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Entry|null find($id, $lockMode = null, $lockVersion = null)
 * @method Entry|null findOneBy(array $criteria, array $orderBy = null)
 * @method Entry[]    findAll()
 * @method Entry[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method Entry      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method Entry      findOneByOrException(array $criteria, array $orderBy = null)
 */
class EntryRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Entry::class);
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Entry[]
     */
    public function findForUserInTimeRange($participant, DateTimeInterface $start, DateTimeInterface $end, array $actions = [])
    {
        $queryBuilder = $this->createQueryBuilder('entry')
            ->andWhere('entry.user = :user')
            ->andWhere('entry.timestampLocal >= :start')
            ->andWhere('entry.timestampLocal <= :end')
            ->setParameters([
                'user' => $participant,
                'start' => $start,
                'end' => $end,
            ])
        ;

        if (count($actions) !== 0) {
            $queryBuilder->andWhere('entry.action IN (:actions)')
                         ->setParameter('actions', $actions)
            ;
        }

        return $queryBuilder->getQuery()->getResult();
    }

    public function findByMaxTimestampForEntryToken(DateTimeInterface $start, DateTimeInterface $end, array $actions = [])
    {
        $queryBuilder = $this->createQueryBuilder('entry')
             ->select('MAX(entry.timestampLocal)')
             ->andWhere('entry.timestampLocal >= :start')
             ->andWhere('entry.timestampLocal <= :end')
             ->andWhere('entry.action IN (:actions)')
             ->setParameters([
                'start' => $start,
                'end' => $end,
                'actions' => $actions
             ])
             ->groupBy('entry.entryToken')
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    public function findUniqueForUserWithinRange($participant, DateTimeInterface $start, DateTimeInterface $end, array $actions = [])
    {
        $timestamps = $this->findByMaxTimestampForEntryToken($start, $end, $actions);

        $queryBuilder = $this->createQueryBuilder('entry')
             ->andWhere('entry.user = :user')
             ->andWhere('entry.timestampLocal IN (:timestamps)')
             ->setParameters([
                 'user' => $participant,
                 'timestamps' => $timestamps
             ])
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    public function createNotesForUserQueryBuilder(User $user, ?string $query = null) {
        $queryBuilder = $this->createQueryBuilder('entry')
            ->andWhere('entry.entryType = :entryType')
            ->andWhere('entry.user = :user')
            ->setParameters([
                'entryType' => Entry::TYPE_NOTE,
                'user' => $user,
            ])
        ;

        if ($query) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->orX(
                    $queryBuilder->expr()->like('entry.title', ':query'),
                    $queryBuilder->expr()->like('entry.content', ':query')
                )
            )->setParameter('query', $query);
        }

        return $queryBuilder;
    }

    /**
     * @param string[] $tokens
     * @return Entry[]
     */
    public function findByTokens($tokens)
    {
        return $this->createQueryBuilder('entry')
                             ->andWhere('entry.entryToken IN (:tokens)')
                             ->setParameter('tokens', $tokens)
                             ->getQuery()
                             ->getResult()
        ;
    }
}