<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Entry;
use App\Entity\Event;
use App\Entity\TrainingEntry;
use App\Repository\TrainingEntryRepository;
use App\Utility\EntityFilter;
use App\Utility\SkillsNoteService;
use App\Utility\Uuid;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/skills")
 */
class SkillsNotesController extends BaseController
{
    /**
     * @Route("/notes", name="sq_notes", methods={"GET"})
     */
    public function notes(
        Request $request,
        SkillsNoteService $noteService): Response
    {
        $category = $request->query->get('category', Entry::CATEGORY_NOTES);
        $activeNavigation = 'notes';
        if ($category !== Entry::CATEGORY_NOTES) {
            $activeNavigation = 'none';
        }

        $this->flush();

        $folders = $noteService->findFolders($this->getUser(), $category, $this->getUser()->getProgram());
        $folders = EntityFilter::leaveNewestByToken($folders);
        SkillsNoteService::sort($folders, 'relevant');

        $selectedFolder = null;

        $notes = [];
        if (count($folders) > 0) {
            $selectedFolder = $folders[0];
            $notes = $noteService->findNotesForFolder($this->getUser(), $selectedFolder);
        }

        $notes = EntityFilter::leaveNewestByToken($notes);
        SkillsNoteService::sort($notes, 'relevant');

        return $this->render('skills/notes/index.html.twig', [
            'folders' => $folders,
            'notes' => $notes,
            'selectedFolder' => $selectedFolder,
            'activeNavigation' => $activeNavigation,
            'category' => $category
        ]);
    }

    /**
     * @Route("/notes/partial_folders", name="sq_notes_partial_folders")
     */
    public function partialFolders(Request $request, SkillsNoteService $noteService, TrainingEntryRepository $entryRepository): Response
    {
        $sort = $request->query->get('sort', 'relevant');
        $category = $request->query->get('category', Entry::CATEGORY_NOTES);
        $query = $request->query->get('q');

        $entries = $noteService->findFolders($this->getUser(), $category, $this->getUser()->getProgram(), $query);
        $entries = EntityFilter::leaveNewestByToken($entries);
        SkillsNoteService::sort($entries, $sort);

        return $this->render('skills/notes/_folders.html.twig', [
            'entries' => $entries
        ]);
    }

    /**
     * @Route("/notes/{folderToken}/partial_notes", name="sq_notes_partial_notes")
     */
    public function partialNotes(
        Request $request,
        TrainingEntryRepository $entryRepository,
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
        $entries = EntityFilter::leaveNewestByToken($entries);

        return $this->render('skills/notes/_notes.html.twig', [
            'entries' => $entries
        ]);
    }

    /**
     * @Route("/notes/folder", name="sq_notes_create_folder", methods={"POST"})
     */
    public function createFolder(Request $request): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (null === $data) {
            return $this->json(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $title = $data['title'];
        $category = $data['category'];

        $entry = new TrainingEntry();
        $entry->setUser($this->getUser());
        $entry->setTitle($title);
        $entry->setEntryType(Entry::TYPE_FOLDER);
        $entry->setEntryToken(Uuid::guidv4());
        $entry->setFolderSetId($this->getFolderSetId($category, $this->getUser()->getProgram()));

        $this->persist($entry, true);

        $data = [
            'title' => $title,
            'token' => $entry->getToken()
        ];
        return $this->json($data, Response::HTTP_CREATED);
    }

    /**
     * @Route("/notes/note", name="sq_notes_create_note", methods={"POST"})
     */
    public function createNote(
        Request $request,
        TrainingEntryRepository $trainingEntryRepository): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (null === $data) {
            return $this->json(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $title = $data['title'];
        $content = $data['content'];
        $folderToken = $data['folderToken'];

        $note = new TrainingEntry();
        $note->setUser($this->getUser());
        $note->setTitle($title);
        $note->setContent($content);

        $note->setEntryToken(Uuid::guidv4());

        $note->setFolderToken($folderToken);

        $this->persist($note, true);

        $data = [
            'title' => $note->getTitle(),
            'content' => $note->getContent(),
            'token' => $note->getToken()
        ];

        return $this->json($data, Response::HTTP_CREATED);
    }

    /**
     * @Route("/notes/note", name="sq_notes_update_note", methods={"PUT"})
     */
    public function updateNote(
        Request $request,
        TrainingEntryRepository $trainingEntryRepository): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (null === $data) {
            return $this->json(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $noteToken = $data['token'];

        $note = $trainingEntryRepository->findOneBy(['entryToken' => $noteToken]);
        $copy = $note->edit();

        $title = $data['title'];
        $content = $data['content'];

        $copy->setTitle($title);
        $copy->setContent($content);

        $this->persist($copy, true);

        $data = [
          'title' => $copy->getTitle(),
          'content' => $copy->getContent(),
          'token' => $copy->getToken()
        ];

        return $this->json($data, Response::HTTP_OK);
    }

    /**
     * @Route("/notes/{token}", name="sq_notes_delete", methods={"DELETE"})
     */
    public function deleteNote(
        Request $request,
        string $token,
        TrainingEntryRepository $trainingEntryRepository): JsonResponse {

        $note = $trainingEntryRepository->findOneBy(['entryToken' => $token]);
        $copy = $note->delete();

        $this->persist($copy, true);

        return $this->json([], Response::HTTP_OK);
    }

    /**
     * @Route("/notes/{token}/move", name="sq_notes_move", methods={"PUT"})
     */
    public function moveNote(
        Request $request,
        string $token,
        TrainingEntryRepository $trainingEntryRepository): JsonResponse {
        $note = $trainingEntryRepository->findOneBy(['entryToken' => $token]);

        $data = json_decode($request->getContent(), true);
        if (null === $data) {
            return $this->json(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $folderToken = $data['targetFolderToken'];
        $folder = $trainingEntryRepository->findOneBy(['entryToken' => $folderToken]);

        // Move is deleting the old and copying with new folder token
        $deleteNote = $note->delete();
        $createNote = $note->copy();
        $createNote->setEntryToken(Uuid::guidv4());
        $createNote->setAction(Event::ACTION_CREATE);
        $createNote->setFolderToken($folder->getToken());

        $this->persist($deleteNote);
        $this->persist($createNote, true);

        return $this->json([], Response::HTTP_OK);
    }


    /**
     * @Route("/notes/folder", name="sq_notes_update_folder", methods={"PUT"})
     */
    public function updateFolder(
        Request $request,
        TrainingEntryRepository $trainingEntryRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (null === $data) {
            return $this->json(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $folderToken = $data['token'];
        $folder = $trainingEntryRepository->findOneBy(['entryToken' => $folderToken]);
        $copy = $folder->edit();

        $title = $data['title'];

        $copy->setTitle($title);

        $this->persist($copy, true);

        $data = [
            'title' => $copy->getTitle(),
            'token' => $copy->getToken()
        ];

        return $this->json($data, Response::HTTP_OK);
    }

    private function getFolderSetId(string $category, string $program) {
        if ($program === 'emma' && $category === Entry::CATEGORY_NOTES) {
            return 1;
        } else if ($program === 'emma' && $category === Entry::CATEGORY_MEDICAL ) {
            return 2;
        } else if ($program === 'davis' && $category === Entry::CATEGORY_MEDICAL) {
            return 3;
        } else if ($program === 'davis' && $category === Entry::CATEGORY_NOTES) {
            return 4;
        } else {
            throw new \LogicException("Unknown (category, program) = ('$category', '$program')");
        }
    }
}