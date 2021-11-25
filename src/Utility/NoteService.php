<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Entry;
use App\Entity\User;
use App\Repository\EntryRepository;

class NoteService
{
    /**
     * @var EntryRepository
     */
    private $entryRepository;

    public static function sort(&$entries, $sortType)
    {
        if ($sortType === 'relevant') {
            // Sort by entryId ASC
            usort($entries, function(Entry $a, Entry $b) {
                if ($a->isStatic() && !$b->isStatic()) {
                    return -1;
                }

                if (!$a->isStatic() && $b->isStatic()) {
                    return 1;
                }

                return $a->getEntryId() - $b->getEntryId();
            });
        } else {
            // Sort by title ASC
            usort($entries, function(Entry $a, Entry $b) {
                return strcmp($a->getTitle(), $b->getTitle());
            });
        }
    }

    public function __construct(EntryRepository $entryRepository)
    {
        $this->entryRepository = $entryRepository;
    }

    public function getFoldersWithNotesLikeQuery(User $user, $likeQuery, ?string $category = null, ?string $program = null)
    {
        // Get all notes that have a name or content like query
        /** @var Entry[] $notes */
        $notesQueryBuilder = $this->entryRepository->createNotesForUserQueryBuilder($user, true, $likeQuery);

        if (null !== $category && null !== $program) {
            $notesQueryBuilder = $this->entryRepository->forCategoryProgram($notesQueryBuilder, $category, $program);
        }

        $notes = $notesQueryBuilder->getQuery()->getResult();

        $folderTokens = [];
        foreach($notes as $note) {
            $folderTokens[] = $note->getFolderToken();
        }

        if (count($folderTokens) === 0) {
            return [];
        }

        return $this->entryRepository->findByTokens($folderTokens);
    }

    /**
     * @param User $user
     * @param string $category one of the categories from the Entry class.
     * @param string $program either emma or davis
     * @param string $query
     * @return array
     */
    public function findFolders(User $user, string $category, string $program, ?string $query = null)
    {
        $queryBuilder = $this->entryRepository->createDefaultQueryBuilder();
        $queryBuilder = $this->entryRepository->forFolders($queryBuilder);
        $queryBuilder = $this->entryRepository->forUser($queryBuilder, $user);
        $queryBuilder = $this->entryRepository->forCategoryProgram($queryBuilder, $category, $program);

        if (null !== $query) {
            $likeQuery = '%' . $query . '%';

            // Get all folders that have a LIKE title name
            $queryBuilder = $queryBuilder->andWhere('entry.title LIKE :query')
                ->setParameter('query', $likeQuery);

            $folders = $queryBuilder->getQuery()->getResult();

            $additionalFolders = $this->getFoldersWithNotesLikeQuery($user, $likeQuery, $category, $program);
            $folders = array_merge($folders, $additionalFolders);

            return $folders;
        }

        return $queryBuilder->getQuery()->getResult();
    }

    public function findNotesForFolder(User $user, Entry $folder, ?string $query = null)
    {
        $queryBuilder = $this->entryRepository->createDefaultQueryBuilder();
        $queryBuilder = $this->entryRepository->forUser($queryBuilder, $user);
        $queryBuilder = $this->entryRepository->forFolder($queryBuilder, $folder->getEntryToken());

        if (null !== $query) {
            $queryBuilder = $this->entryRepository->forLikeQuery($queryBuilder, $query);
        }

        return $queryBuilder->getQuery()->getResult();
    }
}
