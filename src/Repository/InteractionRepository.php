<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Interaction;
use App\Entity\User;
use App\Traits\FindOrExceptionTrait;
use DateTimeInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Interaction|null find($id, $lockMode = null, $lockVersion = null)
 * @method Interaction|null findOneBy(array $criteria, array $orderBy = null)
 * @method Interaction[]    findAll()
 * @method Interaction[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method Interaction      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method Interaction      findOneByOrException(array $criteria, array $orderBy = null)
 */
class InteractionRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Interaction::class);
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @param DateTimeInterface $start
     * @param DateTimeInterface $end
     * @param array $interactionTypes
     * @return QueryBuilder
     */
    public function findForUserInTimeRangeQueryBuilder($participant, DateTimeInterface $start, DateTimeInterface $end, array $interactionTypes): QueryBuilder
    {
        $queryBuilder = $this->createQueryBuilder('interaction')
            ->andWhere('interaction.user = :user')
            ->andWhere('interaction.timestampLocal >= :start')
            ->andWhere('interaction.timestampLocal <= :end')
            ->setParameters([
                'user' => $participant,
                'start' => $start,
                'end' => $end,
            ])
        ;

        if (count($interactionTypes) !== 0) {
            $queryBuilder->andWhere('interaction.interaction IN (:interactions)')
                ->setParameter('interactions', $interactionTypes);
        }

        return $queryBuilder;
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Interaction[]
     */
    public function findForUserInTimeRange($participant, DateTimeInterface $start, DateTimeInterface $end, array $interactionTypes = [])
    {
        return $this->findForUserInTimeRangeQueryBuilder($participant, $start, $end, $interactionTypes)
                    ->getQuery()
                    ->getResult()
        ;
    }

    public function findContextForElement($participant, DateTimeInterface $start, DateTimeInterface $end)
    {
        $queryBuilder = $this->createQueryBuilder('interaction')
            ->select('element.context1', 'element.context2')
            ->join('interaction.element', 'element')
            ->andWhere('interaction.user = :user')
            ->andWhere('interaction.timestampLocal >= :start')
            ->andWhere('interaction.timestampLocal <= :end')
            ->setParameters([
                'user' => $participant,
                'start' => $start,
                'end' => $end,
            ])
        ;

        return $queryBuilder->getQuery()->getArrayResult();
    }

    public function findForElementContext($participant, DateTimeInterface $start, DateTimeInterface $end, string $context)
    {
        $queryBuilder = $this->createQueryBuilder('interaction')
                             ->select('element.context1', 'element.context2', 'COUNT(interaction.interactionId) as count')
                             ->join('interaction.element', 'element')
                             ->andWhere('interaction.user = :user')
                             ->andWhere('interaction.timestampLocal >= :start')
                             ->andWhere('interaction.timestampLocal <= :end')
                             ->andWhere('element.context1 = :context')
                             ->groupBy('interaction.elementId')
                             ->setParameters([
                                 'user' => $participant,
                                 'start' => $start,
                                 'end' => $end,
                                 'context' => $context
                             ])
        ;

        return $queryBuilder->getQuery()->getArrayResult();
    }
}