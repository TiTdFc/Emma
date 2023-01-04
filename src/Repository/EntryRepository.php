<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Entry;
use App\Entity\User;
use App\Form\Model\FilterEntryModel;
use App\Traits\FindOrExceptionTrait;
use App\Utility\EntityFilter;
use App\Utility\NoteRepositoryInterface;
use DateTimeInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Entry|null find($id, $lockMode = null, $lockVersion = null)
 * @method Entry|null findOneBy(array $criteria, array $orderBy = null)
 * @method Entry[]    findAll()
 * @method Entry[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @method Entry      findOrException($id, $lockMode = null, $lockVersion = null)
 * @method Entry      findOneByOrException(array $criteria, array $orderBy = null)
 */
class EntryRepository extends ServiceEntityRepository implements NoteRepositoryInterface
{
    use FindOrExceptionTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Entry::class);
    }

    public function createDefaultQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('entry');
    }

    public function applyFilter(QueryBuilder $queryBuilder, FilterEntryModel $filter): QueryBuilder
    {
        if ($filter->getEntryType() === 'note') {
            $queryBuilder = $this->forNotes($queryBuilder);
        } else if ($filter->getEntryType() === 'folder') {
            $queryBuilder = $this->forFolders($queryBuilder);
        }

        if (null !== $filter->getContent()) {
            $content = $filter->getContent();
            $queryBuilder = $queryBuilder->andWhere(
                $queryBuilder->expr()->orX(
                    $queryBuilder->expr()->like('entry.title', ':query'),
                    $queryBuilder->expr()->like('entry.content', ':query')
            ))->setParameter('query', "%$content%");
        }

        return $queryBuilder;
    }

    public function createSameTokenQueryBuilder(string $token): QueryBuilder
    {
        return $this->createDefaultQueryBuilder()
            ->andWhere('entry.entryToken = :token')
            ->setParameter('token', $token)
            ->orderBy('entry.entryId', 'ASC')
        ;
    }

    public function createNotesForFolderQueryBuilder(Entry $folder): QueryBuilder
    {
        return $this->createDefaultQueryBuilder()
            ->andWhere('entry.folderToken = :folderToken')
            ->setParameter('folderToken', $folder->getEntryToken())
            ->orderBy('entry.entryId', 'ASC')
        ;
    }

    public function findNotesForFolder(Entry $folder)
    {
        return $this->createDefaultQueryBuilder()
                    ->andWhere('entry.folderToken = :folder')
                    ->setParameter('folder', $folder)
                    ->orderBy('entry.entryId', 'ASC')
                    ->getQuery()
                    ->getResult()
        ;
    }

    public function withUser(QueryBuilder $queryBuilder): QueryBuilder
    {
        $queryBuilder = $queryBuilder->addSelect('user')
                                     ->join('entry.user', 'user')
        ;

        return $queryBuilder;
    }

    public function forFolder(QueryBuilder $queryBuilder, string $folderToken): QueryBuilder
    {
        return $queryBuilder->andWhere('entry.folderToken = :folderToken')
                            ->setParameter('folderToken', $folderToken)
        ;
    }

    /**
     * @param int|User $participant either the user id as an integer, or the User entity
     * @return Entry[]
     */
    public function findForUserInTimeRange($participant, DateTimeInterface $start, DateTimeInterface $end, array $actions = [])
    {
        $queryBuilder = $this->createQueryBuilder('entry')
            ->andWhere('entry.user = :user')
            ->andWhere('entry.timestampLocal >= :start')
            ->andWhere('entry.timestampLocal <= :end')
            ->setParameters([
                'user' => $participant,
                'start' => $start,
                'end' => $end,
            ])
        ;

        if (count($actions) !== 0) {
            $queryBuilder->andWhere('entry.action IN (:actions)')
                         ->setParameter('actions', $actions)
            ;
        }

        return $queryBuilder->getQuery()->getResult();
    }

    public function findByMaxTimestampForEntryToken(DateTimeInterface $start, DateTimeInterface $end, array $actions = [])
    {
        $queryBuilder = $this->createQueryBuilder('entry')
             ->select('MAX(entry.timestampLocal)')
             ->andWhere('entry.timestampLocal >= :start')
             ->andWhere('entry.timestampLocal <= :end')
             ->andWhere('entry.action IN (:actions)')
             ->setParameters([
                'start' => $start,
                'end' => $end,
                'actions' => $actions
             ])
             ->groupBy('entry.entryToken')
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    public function findUniqueForUserWithinRange($participant, DateTimeInterface $start, DateTimeInterface $end, array $actions = [])
    {
        $timestamps = $this->findByMaxTimestampForEntryToken($start, $end, $actions);

        $queryBuilder = $this->createQueryBuilder('entry')
             ->andWhere('entry.user = :user')
             ->andWhere('entry.timestampLocal IN (:timestamps)')
             ->setParameters([
                 'user' => $participant,
                 'timestamps' => $timestamps
             ])
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    public function createNotesForUserQueryBuilder(
        User $user,
        bool $allowNoUser = true,
        ?string $query = null): QueryBuilder {
        $queryBuilder = $this->createDefaultQueryBuilder();
        $queryBuilder = $this->forUser($queryBuilder, $user, $allowNoUser);
        $queryBuilder = $this->forNotes($queryBuilder);

        if ($query) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->orX(
                    $queryBuilder->expr()->like('entry.title', ':query'),
                    $queryBuilder->expr()->like('entry.content', ':query')
                )
            )->setParameter('query', $query);
        }

        return $queryBuilder;
    }

    /**
     * @param string[] $tokens
     * @return Entry[]
     */
    public function findByTokens($tokens): array
    {
        return $this->createQueryBuilder('entry')
                             ->andWhere('entry.entryToken IN (:tokens)')
                             ->setParameter('tokens', $tokens)
                             ->getQuery()
                             ->getResult()
        ;
    }

    public function forUser(?QueryBuilder $queryBuilder, User $user, bool $allowNoUser = true): QueryBuilder
    {
        if (null === $queryBuilder) {
            $queryBuilder = $this->createDefaultQueryBuilder();
        }

        if (!$allowNoUser) {
            return $queryBuilder->andWhere('entry.user = :user')
                                ->setParameter('user', $user);
        }

        $queryBuilder = $queryBuilder->andWhere(
            $queryBuilder->expr()->orX(
                $queryBuilder->expr()->eq('entry.user', ':user'),
                $queryBuilder->expr()->isNull('entry.user')
            )
        )->setParameter('user', $user);

        return $queryBuilder;
    }

    public function forEntryType(QueryBuilder $queryBuilder, string $entryType): QueryBuilder
    {
        return $queryBuilder->andWhere('entry.entryType = :entryType')
                            ->setParameter('entryType', $entryType)
        ;
    }

    public function forNotes(QueryBuilder $queryBuilder): QueryBuilder
    {
        return $this->forEntryType($queryBuilder, Entry::TYPE_NOTE);
    }

    public function forFolders(QueryBuilder $queryBuilder): QueryBuilder
    {
        return $this->forEntryType($queryBuilder, Entry::TYPE_FOLDER);
    }

    public function forCategoryProgram(QueryBuilder $queryBuilder, string $category, string $program): QueryBuilder
    {
        $folderSetId = 0;
        if ($program === 'emma' && $category === Entry::CATEGORY_NOTES) {
            $folderSetId = 1;
        } else if ($program === 'emma' && $category === Entry::CATEGORY_MEDICAL ) {
            $folderSetId = 2;
        } else if ($program === 'davis' && $category === Entry::CATEGORY_MEDICAL) {
            $folderSetId = 3;
        } else if ($program === 'davis' && $category === Entry::CATEGORY_NOTES) {
            $folderSetId = 4;
        } else {
            throw new \LogicException("Unknown (category, program) = ('$category', '$program')");
        }

        return $queryBuilder->andWhere('entry.folderSetId = :folderSetId')
                            ->setParameter('folderSetId', $folderSetId)
        ;
    }

    public function forLikeQuery(QueryBuilder $queryBuilder, string $query): QueryBuilder
    {
        return $queryBuilder->andWhere(
            $queryBuilder->expr()->orX(
                $queryBuilder->expr()->like('entry.title', ':query'),
                $queryBuilder->expr()->like('entry.content', ':query')
            )
        )->setParameter('query', $query);
    }

    public function findLatestEntryForToken(string $token): ?Entry
    {
        $entries = $this->createDefaultQueryBuilder()
                        ->andWhere('entry.entryToken = :token')
                        ->setParameter('token', $token)
                        ->orderBy('entry.entryId', 'ASC')
                        ->getQuery()
                        ->getResult()
        ;

        return EntityFilter::leaveNewestOneById($token, $entries);
    }
}