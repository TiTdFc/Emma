<?php

namespace App\Repository;

use App\Entity\GoalSettingPreview;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method GoalSettingPreview|null find($id, $lockMode = null, $lockVersion = null)
 * @method GoalSettingPreview|null findOneBy(array $criteria, array $orderBy = null)
 * @method GoalSettingPreview[]    findAll()
 * @method GoalSettingPreview[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GoalSettingPreviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GoalSettingPreview::class);
    }

    // /**
    //  * @return GoalSettingPreview[] Returns an array of GoalSettingPreview objects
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
    public function findOneBySomeField($value): ?GoalSettingPreview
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
