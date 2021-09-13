<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Participant;
use App\Traits\FindOrExceptionTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Participant|null find($id, $lockMode = null, $lockVersion = null)
 * @method Participant|null findOneBy(array $criteria, array $orderBy = null)
 * @method Participant[]    findAll()
 * @method Participant[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method Participant      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method Participant      findOneByOrException(array $criteria, array $orderBy = null)
 */
class ParticipantRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Participant::class);
    }
}
