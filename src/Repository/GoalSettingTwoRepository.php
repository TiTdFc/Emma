<?php

namespace App\Repository;

use App\Entity\GoalSettingTwo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method GoalSettingTwo|null find($id, $lockMode = null, $lockVersion = null)
 * @method GoalSettingTwo|null findOneBy(array $criteria, array $orderBy = null)
 * @method GoalSettingTwo[]    findAll()
 * @method GoalSettingTwo[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GoalSettingTwoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GoalSettingTwo::class);
    }

    // /**
    //  * @return GoalSettingTwo[] Returns an array of GoalSettingTwo objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('g.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?GoalSettingTwo
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
