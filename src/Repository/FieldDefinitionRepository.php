<?php

namespace App\Repository;

use App\Entity\FieldDefinition;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method FieldDefinition|null find($id, $lockMode = null, $lockVersion = null)
 * @method FieldDefinition|null findOneBy(array $criteria, array $orderBy = null)
 * @method FieldDefinition[]    findAll()
 * @method FieldDefinition[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FieldDefinitionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FieldDefinition::class);
    }

    // /**
    //  * @return FieldDefinition[] Returns an array of FieldDefinition objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('f')
            ->andWhere('f.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('f.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?FieldDefinition
    {
        return $this->createQueryBuilder('f')
            ->andWhere('f.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
