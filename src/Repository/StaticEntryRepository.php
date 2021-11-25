<?php

namespace App\Repository;

use App\Entity\StaticEntries;
use App\Traits\FindOrExceptionTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method StaticEntries|null find($id, $lockMode = null, $lockVersion = null)
 * @method StaticEntries|null findOneBy(array $criteria, array $orderBy = null)
 * @method StaticEntries[]    findAll()
 * @method StaticEntries[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method StaticEntries      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method StaticEntries      findOneByOrException(array $criteria, array $orderBy = null)
 */
class StaticEntryRepository extends ServiceEntityRepository
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StaticEntries::class);
    }

    public function findNoteFolders(string $program)
    {
        $folderSetId = 1;

        if ($program === 'davis') {
            $folderSetId = 4;
        }

        return $this->findBy([
            'folderSetId' => $folderSetId
        ]);
    }

    public function findMedicalInformationFolders(string $program)
    {
        $folderSetId = 2;
        if ($program === 'davis') {
            $folderSetId = 3;
        }

        return $this->findBy([
             'folderSetId' => $folderSetId
        ]);
    }
}