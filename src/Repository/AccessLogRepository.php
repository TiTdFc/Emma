<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\AccessLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method AccessLog|null find($id, $lockMode = null, $lockVersion = null)
 * @method AccessLog|null findOneBy(array $criteria, array $orderBy = null)
 * @method AccessLog[]    findAll()
 * @method AccessLog[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method AccessLog      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method AccessLog      findOneByOrException(array $criteria, array $orderBy = null)
 */
class AccessLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AccessLog::class);
    }

    /**
     * Counts all of the access logs per user
     *
     * @param integer[] $userIds
     * @return array where each entry is an array with keys "userId" and "count"
     */
    public function countByUser($userIds) {
        return $this->createQueryBuilder("a")
            ->select("a.userId as userId, COUNT(a) as count ")
            ->where("a.userId in (:userIds)")
            ->groupBy("a.userId")
            ->setParameters([
                'userIds' => $userIds
            ])->getQuery()
            ->getResult()
        ;
    }
}