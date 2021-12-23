<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Element;
use App\Traits\FindByKeysTrait;
use App\Traits\FindOrExceptionTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Element|null find($id, $lockMode = null, $lockVersion = null)
 * @method Element|null findOneBy(array $criteria, array $orderBy = null)
 * @method Element[]    findAll()
 * @method Element[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method Element      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method Element      findOneByOrException(array $criteria, array $orderBy = null)
 */
class ElementRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;
    use FindByKeysTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Element::class);
    }
}
