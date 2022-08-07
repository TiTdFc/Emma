<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\TrainingEvent;
use App\Entity\User;
use App\Traits\FindOrExceptionTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method TrainingEvent|null find($id, $lockMode = null, $lockVersion = null)
 * @method TrainingEvent|null findOneBy(array $criteria, array $orderBy = null)
 * @method TrainingEvent[]    findAll()
 * @method TrainingEvent[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method TrainingEvent      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method TrainingEvent      findOneByOrException(array $criteria, array $orderBy = null)
 */
class TrainingEventRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TrainingEvent::class);
    }

    public function createDefaultQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('trainingEvent');
    }

    /**
     * @param User $user
     * @return TrainingEvent[]
     */
    public function getMedicationEvents(User $user)
    {
        return $this->createDefaultQueryBuilder()
            ->andWhere('trainingEvent.healthTrackType = :healthTrackType')
            ->andWhere('trainingEvent.participantId = :participantId')
            ->setParameters([
                'healthTrackType' => 'meds',
                'participantId' => $user->getId()
            ])
            ->getQuery()
            ->getResult();
    }
}