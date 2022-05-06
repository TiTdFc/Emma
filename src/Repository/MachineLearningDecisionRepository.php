<?php

namespace App\Repository;

use App\Entity\MachineLearningDecision;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method MachineLearningDecision|null find($id, $lockMode = null, $lockVersion = null)
 * @method MachineLearningDecision|null findOneBy(array $criteria, array $orderBy = null)
 * @method MachineLearningDecision[]    findAll()
 * @method MachineLearningDecision[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MachineLearningDecisionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MachineLearningDecision::class);
    }

	public function findMostRecentMLDByUser($userId): ?MachineLearningDecision
	{
		return $this->createQueryBuilder('m')
	        ->andWhere('m.userId = :val')
	        ->setParameter('val', $userId)
			->orderBy('m.id', 'DESC')
			->setMaxResults(1)
	        ->getQuery()
	        ->getOneOrNullResult()
		;
	}
}
