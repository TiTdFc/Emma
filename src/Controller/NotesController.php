<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Entry;
use App\Entity\User;
use App\Repository\EntryRepository;
use App\Repository\StaticEntryRepository;
use App\Utility\EntityFilter;
use App\Utility\NoteService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NotesController extends BaseController
{
    /**
     * @Route("/notes", name="notes")
     */
    public function notes(
        Request $request,
        NoteService $noteService): Response
    {
        $category = $request->query->get('category', Entry::CATEGORY_NOTES);
        $activeNavigation = 'notes';
        if ($category !== Entry::CATEGORY_NOTES) {
            $activeNavigation = 'none';
        }

        $folders = $noteService->findFolders($this->getUser(), $category, $this->getUser()->getProgram());
        $folders = EntityFilter::leaveNewest($folders);
        NoteService::sort($folders, 'relevant');

        $selectedFolder = null;

        $notes = [];
        if (count($folders) > 0) {
            $selectedFolder = $folders[0];
            $notes = $noteService->findNotesForFolder($this->getUser(), $selectedFolder);
        }

        $notes = EntityFilter::leaveNewest($notes);
        NoteService::sort($notes, 'relevant');

        return $this->render('notes/index.html.twig', [
            'folders' => $folders,
            'notes' => $notes,
            'selectedFolder' => $selectedFolder,
            'activeNavigation' => $activeNavigation,
            'category' => $category
        ]);
    }

    /**
     * @Route("/notes/partial_folders", name="notes_partial_folders")
     */
    public function partialFolders(Request $request, NoteService $noteService, EntryRepository $entryRepository): Response
    {
        $sort = $request->query->get('sort', 'relevant');
        $category = $request->query->get('category', Entry::CATEGORY_NOTES);
        $query = $request->query->get('q');

        $entries = $noteService->findFolders($this->getUser(), $category, $this->getUser()->getProgram(), $query);
        $entries = EntityFilter::leaveNewest($entries);
        NoteService::sort($entries, $sort);

        return $this->render('notes/_folders.html.twig', [
            'entries' => $entries
        ]);
    }

    /**
     * @Route("/notes/{folderToken}/partial_notes", name="notes_partial_notes")
     */
    public function partialNotes(
        Request $request,
        EntryRepository $entryRepository,
        string $folderToken): Response
    {
        $folder = $entryRepository->findOneByOrException(['entryToken' => $folderToken]);
        if ($folder && !$folder->isAssignedTo($this->getUser(), true)) {
            $this->createAccessDeniedException();
        }

        $sort = $request->query->get('sort', 'relevant');
        $query = $request->query->get('q');

        $queryBuilder = $entryRepository->createDefaultQueryBuilder();
        $queryBuilder = $entryRepository->forUser($queryBuilder, $this->getUser());
        $queryBuilder = $entryRepository->forFolder($queryBuilder, $folder->getEntryToken());

        if ($query) {
            $likeQuery = '%' . $query . '%';
            $queryBuilder = $entryRepository->forLikeQuery($queryBuilder, $likeQuery);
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