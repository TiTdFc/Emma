<?php

namespace App\Repository;

use App\Entity\TemplateDefinition;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method TemplateDefinition|null find($id, $lockMode = null, $lockVersion = null)
 * @method TemplateDefinition|null findOneBy(array $criteria, array $orderBy = null)
 * @method TemplateDefinition[]    findAll()
 * @method TemplateDefinition[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TemplateDefinitionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TemplateDefinition::class);
    }

    // /**
    //  * @return TemplateDefinition[] Returns an array of TemplateDefinition objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('t.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?TemplateDefinition
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
