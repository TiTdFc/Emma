<?php

namespace App\Repository;

use App\Entity\FieldRelationTemplateDefinition;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method FieldRelationTemplateDefinition|null find($id, $lockMode = null, $lockVersion = null)
 * @method FieldRelationTemplateDefinition|null findOneBy(array $criteria, array $orderBy = null)
 * @method FieldRelationTemplateDefinition[]    findAll()
 * @method FieldRelationTemplateDefinition[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FieldRelationTemplateDefinitionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FieldRelationTemplateDefinition::class);
    }

    // /**
    //  * @return FieldRelationTemplateDefinition[] Returns an array of FieldRelationTemplateDefinition objects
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
    public function findOneBySomeField($value): ?FieldRelationTemplateDefinition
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
