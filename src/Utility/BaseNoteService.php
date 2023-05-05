<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Entry;
use App\Entity\User;

abstract class BaseNoteService
{
    public static function sort(&$entries, $sortType)
    {
        if ($sortType === 'relevant') {
            // Sort by entryId ASC
            usort($entries, function($a, $b) {
                if ($a->isStatic() && !$b->isStatic()) {
                    return -1;
                }

                if (!$a->isStatic() && $b->isStatic()) {
                    return 1;
                }


                $aFrequency = $a->getFrequency();
                $bFrequency = $b->getFrequency();

                if ($aFrequency && $bFrequency) {
                    return $bFrequency - $aFrequency;
                }

                return 0;
            });
        } elseif ($sortType === 'recent') {
            usort($entries, function($a, $b) {
                $aId = $a->getEntryId();
                $bId = $b->getEntryId();

                if ($aId && $bId) {
                    return $bId - $aId;
                }

                return 0;
            });
        } else {
            // Sort by title ASC
            usort($entries, function($a, $b) {
                return strcmp($a->getTitle(), $b->getTitle());
            });
        }
    }

    protected abstract function getRepository(): NoteRepositoryInterface;

    public function getFoldersWithNotesLikeQuery(User $user, $likeQuery, ?string $category = null, ?string $program = null)
    {
        $repository = $this->getRepository();
        // Get all notes that have a name or content like query
        /** @var Entry[] $notes */
        $notesQueryBuilder = $repository->createNotesForUserQueryBuilder($user, true, $likeQuery);

        if (null !== $category && null !== $program) {
            $notesQueryBuilder = $repository->forCategoryProgram($notesQueryBuilder, $category, $program);
        }

        $notes = $notesQueryBuilder->getQuery()->getResult();

        $folderTokens = [];
        foreach($notes as $note) {
            $folderTokens[] = $note->getFolderToken();
        }

        if (count($folderTokens) === 0) {
            return [];
        }

        return $repository->findByTokens($folderTokens);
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
        $repository = $this->getRepository();

        $queryBuilder = $repository->createDefaultQueryBuilder();
        $queryBuilder = $repository->forFolders($queryBuilder);
        $queryBuilder = $repository->forUser($queryBuilder, $user);
        $queryBuilder = $repository->forCategoryProgram($queryBuilder, $category, $program);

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

    public function findNotesForFolder(User $user, $folder, ?string $query = null)
    {
        $repository = $this->getRepository();

        $queryBuilder = $repository->createDefaultQueryBuilder();
        $queryBuilder = $repository->forUser($queryBuilder, $user);
        $queryBuilder = $repository->forFolder($queryBuilder, $folder->getEntryToken());

        if (null !== $query) {
            $queryBuilder = $repository->forLikeQuery($queryBuilder, $query);
        }

        return $queryBuilder->getQuery()->getResult();
    }
}
