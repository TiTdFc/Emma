<?php

namespace App\Repository;

use App\Entity\SkillsQuizPreview;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method SkillsQuizPreview|null find($id, $lockMode = null, $lockVersion = null)
 * @method SkillsQuizPreview|null findOneBy(array $criteria, array $orderBy = null)
 * @method SkillsQuizPreview[]    findAll()
 * @method SkillsQuizPreview[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SkillsQuizPreviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SkillsQuizPreview::class);
    }

    // /**
    //  * @return SkillsQuizPreview[] Returns an array of SkillsQuizPreview objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('s.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?SkillsQuizPreview
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
