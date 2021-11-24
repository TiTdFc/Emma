<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Entry;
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

    /**
     * @Route("/notes/partial_folders", name="notes_partial_folders")
     */
    public function partialFolders(Request $request, EntryRepository $entryRepository): Response
    {
        $sort = $request->query->get('sort', 'relevant');
        $query = $request->query->get('q');

        $queryBuilder = $entryRepository->createQueryBuilder('entry')
                ->andWhere('entry.entryType = :entryType')
                ->andWhere('entry.user = :user')
                ->setParameters([
                    'entryType' => Entry::TYPE_FOLDER,
                    'user' => $this->getUser()
                ])
        ;

        if ($query) {
            $queryBuilder->andWhere('entry.title LIKE :query')
                         ->setParameter('query', '%' . $query . '%');
        }

        if ($sort === 'relevant') {
            $queryBuilder = $queryBuilder->orderBy('entry.entryId', 'ASC');
        } else {
            $queryBuilder = $queryBuilder->orderBy('entry.title', 'ASC');
        }

        $entries = $queryBuilder->getQuery()->getResult();

        $entries = EntityFilter::leaveNewest($entries);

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

        $queryBuilder = $entryRepository->createQueryBuilder('entry')
            ->andWhere('entry.entryType = :entryType')
            ->andWhere('entry.user = :user')
            ->andWhere('entry.folderToken = :folderToken')
            ->setParameters([
                                'entryType' => Entry::TYPE_NOTE,
                                'user' => $this->getUser(),
                                'folderToken' => $folderToken
                            ])
        ;

        if ($query) {
            $queryBuilder->andWhere('entry.title LIKE :query')
                ->setParameter('query', '%' . $query . '%');
        }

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