<?php

namespace App\Repository;

use App\Entity\MachineLearningDecision;
use App\Entity\UserLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method UserLog|null find($id, $lockMode = null, $lockVersion = null)
 * @method UserLog|null findOneBy(array $criteria, array $orderBy = null)
 * @method UserLog[]    findAll()
 * @method UserLog[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserLog::class);
    }

	public function findByPageRangeAndId($userId, $firstId, $lastId)
	{
		return $this->createQueryBuilder('u')
            ->andWhere('u.userId = :uid')
            ->setParameter('uid', $userId)
			->andWhere('u.pageId >= :fid')
			->setParameter('fid', $firstId)
			->andWhere('u.pageId <= :lid')
			->setParameter('lid', $lastId)
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult()
			;
	}

    /**
     * @param $userId
     * @param MachineLearningDecision $decision
     * @return UserLog[]
     */
    public function findBoundedByMLDecisions($userId, $decision)
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.userId = :uid')
            ->setParameter('uid', $userId)
            ->andWhere('u.timeStamp > :start')
            ->setParameter('start', $decision->getTimeStamp())
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

}
