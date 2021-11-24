<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Entry;
use App\Entity\User;
use App\Repository\EntryRepository;
use App\Utility\EntityFilter;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NotesController extends BaseController
{
    /**
     * @Route("/notes", name="notes")
     */
    public function notes(EntryRepository $entryRepository): Response
    {
        // TODO extra folders by specific type
        $folders = $entryRepository->findBy([
            'entryType' => 'folder',
            'user' => $this->getUser(),
        ]);

        $folders = EntityFilter::leaveNewest($folders);

        $selectedFolder = null;

        $notes = [];
        if (count($folders) > 0) {
            $selectedFolder = $folders[0];
            $notes = $entryRepository->findBy([
                'entryType' => 'note',
                'user' => $this->getUser(),
                'folderToken' => $selectedFolder->getEntryToken()
            ]);
        }

        $notes = EntityFilter::leaveNewest($notes);

        return $this->render('notes/index.html.twig', [
            'folders' => $folders,
            'notes' => $notes,
            'selectedFolder' => $selectedFolder,
        ]);
    }

    private function partialFoldersWithQuery(
        EntryRepository $entryRepository,
        User $user,
        string $query,
        string $sort)
    {
        $likeQuery = '%' . $query . '%';

        // Get all folders that have a LIKE title name
        $queryBuilder = $entryRepository->createQueryBuilder('entry')
            ->andWhere('entry.entryType = :entryType')
            ->andWhere('entry.user = :user')
            ->andWhere('entry.title LIKE :query')
            ->setParameters([
                'entryType' => Entry::TYPE_FOLDER,
                'user' => $user,
                'query' => $likeQuery
            ])
        ;

        $folders = $queryBuilder->getQuery()->getResult();

        // Get all notes that have a name or content like query
        /** @var Entry[] $notes */
        $notes = $entryRepository->createNotesForUserQueryBuilder($user, $likeQuery)
                                 ->getQuery()
                                 ->getResult()
        ;

        $folderTokens = [];
        foreach($notes as $note) {
            $folderTokens[] = $note->getFolderToken();
        }

        if (count($folderTokens) !== 0) {
            $folders = array_merge($folders, $entryRepository->findByTokens($folderTokens));
        }

        $folders = EntityFilter::leaveNewest($folders);

        if ($sort === 'relevant') {
            // Sort by entryId ASC
            usort($folders, function(Entry $a, Entry $b) {
                return $a->getEntryId() - $b->getEntryId();
            });
        } else {
            // Sort by title ASC
            usort($folders, function(Entry $a, Entry $b) {
                return strcmp($a->getTitle(), $b->getTitle());
            });
        }

        return $folders;
    }

    private function partialFoldersWithoutQuery(EntryRepository $entryRepository, User $user, string $sort)
    {
        $queryBuilder = $entryRepository->createQueryBuilder('entry')
            ->andWhere('entry.entryType = :entryType')
            ->andWhere('entry.user = :user')
            ->setParameters([
                'entryType' => Entry::TYPE_FOLDER,
                'user' => $user,
        ]);

        if ($sort === 'relevant') {
            $queryBuilder = $queryBuilder->orderBy('entry.entryId', 'ASC');
        } else {
            $queryBuilder = $queryBuilder->orderBy('entry.title', 'ASC');
        }

        $entries = $queryBuilder->getQuery()->getResult();

        return EntityFilter::leaveNewest($entries);
    }

    /**
     * @Route("/notes/partial_folders", name="notes_partial_folders")
     */
    public function partialFolders(Request $request, EntryRepository $entryRepository): Response
    {
        $sort = $request->query->get('sort', 'relevant');
        $query = $request->query->get('q');

        if ($query) {
            $entries = $this->partialFoldersWithQuery($entryRepository, $this->getUser(), $query, $sort);
        } else {
            $entries = $this->partialFoldersWithoutQuery($entryRepository, $this->getUser(), $sort);
        }

        return $this->render('notes/_folders.html.twig', [
            'entries' => $entries
        ]);
    }

    /**
     * @Route("/notes/{folderToken}/partial_notes", name="notes_partial_notes")
     */
    public function partialNotes(Request $request, EntryRepository $entryRepository, string $folderToken): Response
    {
        $folder = $entryRepository->findOneByOrException(['entryToken' => $folderToken]);
        if ($folder && $folder->getUser()->getId() !== $this->getUser()->getId()) {
            $this->createAccessDeniedException();
        }

        $sort = $request->query->get('sort', 'relevant');
        $query = $request->query->get('q');

        $likeQuery = null;
        if ($query) {
            $likeQuery = '%' . $query . '%';
        }

        $queryBuilder = $entryRepository->createNotesForUserQueryBuilder($this->getUser(), $likeQuery);

        $queryBuilder = $queryBuilder
            ->andWhere('entry.folderToken = :folderToken')
            ->setParameter('folderToken', $folderToken)
        ;

        if ($sort === 'relevant') {
            $queryBuilder = $queryBuilder->orderBy('entry.entryId', 'ASC');
        } else {
            $queryBuilder = $queryBuilder->orderBy('entry.title', 'ASC');
        }

        $entries = $queryBuilder->getQuery()->getResult();
        $entries = EntityFilter::leaveNewest($entries);

        return $this->render('notes/_notes.html.twig', [
            'entries' => $entries
        ]);
    }
}