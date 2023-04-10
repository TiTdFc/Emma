<?php

namespace App\Repository;

use App\Entity\GoalSettingData;
use App\Traits\FindOrExceptionTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method GoalSettingData|null find($id, $lockMode = null, $lockVersion = null)
 * @method GoalSettingData|null findOneBy(array $criteria, array $orderBy = null)
 * @method GoalSettingData[]    findAll()
 * @method GoalSettingData[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method GoalSettingData      findOneByOrException(array $criteria, array $orderBy = null)
 */
class GoalSettingDataRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GoalSettingData::class);
    }
}
