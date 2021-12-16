<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\EntryFormType;
use App\Form\FilterEntryFormType;
use App\Form\Model\FilterEntryModel;
use App\Repository\EntryRepository;
use App\Repository\UserRepository;
use App\Utility\EventsFilter;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;


/**
 * @IsGranted("ROLE_SUPER_ADMIN")
 */
class AdminEntryController extends BaseController
{
    /**
     * @Route("/admin/entry", name="app_admin_entry_index")
     */
    public function index(
        Request $request,
        EntryRepository $entryRepository,
        FormFactoryInterface $formFactory,
        PaginatorInterface $paginator): Response
    {
        $queryBuilder = $entryRepository->createDefaultQueryBuilder();
        $queryBuilder = $entryRepository->withUser($queryBuilder);

        $filter = new FilterEntryModel();
        $form =  $formFactory->createNamed(
            '',
            FilterEntryFormType::class,
            $filter,
            [
                'csrf_protection' => false,
                'method' => 'GET',
                'allow_extra_fields' => true,
            ]
        );

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entryRepository->applyFilter($queryBuilder, $filter);
        }

        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            15
        );

        return $this->renderForm('admin/entry/index.html.twig', [
            'filter' => $form,
            'pagination' => $pagination
        ]);
    }

    /**
     * @Route("/admin/user/{userId}/entry", name="app_admin_user_entry_index")
     */
    public function userIndex(
        Request $request,
        UserRepository $userRepository,
        EntryRepository $entryRepository,
        FormFactoryInterface $formFactory,
        PaginatorInterface $paginator,
        string $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $queryBuilder = $entryRepository->createDefaultQueryBuilder();
        $queryBuilder = $entryRepository->withUser($queryBuilder);
        $queryBuilder = $entryRepository->forUser($queryBuilder, $user, false);

        $filter = new FilterEntryModel();
        $form =  $formFactory->createNamed(
            '',
            FilterEntryFormType::class,
            $filter,
            [
                'csrf_protection' => false,
                'method' => 'GET',
                'allow_extra_fields' => true,
            ]
        );

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entryRepository->applyFilter($queryBuilder, $filter);
        }

        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            15
        );

        return $this->renderForm('admin/entry/user_index.html.twig', [
            'filter' => $form,
            'user' => $user,
            'pagination' => $pagination
        ]);
    }

    /**
     * @Route("/admin/user/{userId}/entry/list", name="app_admin_user_entry_index_list")
     */
    public function userIndexList(
        Request $request,
        UserRepository $userRepository,
        EntryRepository $entryRepository,
        FormFactoryInterface $formFactory,
        PaginatorInterface $paginator,
        string $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $queryBuilder = $entryRepository->createDefaultQueryBuilder();
        $queryBuilder = $entryRepository->withUser($queryBuilder);
        $queryBuilder = $entryRepository->forUser($queryBuilder, $user, false);

        $filter = new FilterEntryModel();
        $form =  $formFactory->createNamed(
            '',
            FilterEntryFormType::class,
            $filter,
            [
                'csrf_protection' => false,
                'method' => 'GET',
                'allow_extra_fields' => true,
            ]
        );

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entryRepository->applyFilter($queryBuilder, $filter);
        }

        $records = $queryBuilder->getQuery()->getResult();
        $records = EventsFilter::leaveNewestByTokenUsingId($records);

        $folders = [];
        $notes = [];
        $orphanNotes = [];

        foreach($records as $record) {
            if ($record->isFolder()) {
                $folders[] = $record->getTitle();
            } else {
                $notes[] = $record->getTitle();

                if (null === $record->getFolderToken() || $record->getFolderToken() === '') {
                    $orphanNotes[] = $record->getTitle();
                }
            }
        }

        sort($folders);
        sort($notes);
        sort($orphanNotes);

        return $this->renderForm('admin/entry/user_index_list.html.twig', [
            'filter' => $form,
            'user' => $user,
            'folders' => $folders,
            'notes' => $notes,
            'orphanNotes' => $orphanNotes
        ]);
    }

    /**
     * @Route("/admin/entry/{entryId}", name="app_admin_entry_edit")
     */
    public function edit(Request $request, EntryRepository $entryRepository, string $entryId): Response
    {
        $entry = $entryRepository->findOrException($entryId);

        $latest = null;
        $sameEntries = $entryRepository->findBy(['entryToken' => $entry->getToken()], ['entryId' => 'DESC']);
        if ($sameEntries[0]->getId() !== $entry->getId()) {
            $latest = $sameEntries[0];
        }

        $form = $this->createForm(EntryFormType::class, $entry, ['user' => $entry->getUser()]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('success', 'Entry successfully updated');

            $this->getDoctrine()->getManager()->flush();
        }

        return $this->renderForm('admin/entry/view.html.twig', [
            'entry' => $entry,
            'latest' => $latest,
            'form' => $form
        ]);
    }

    /**
     * @Route("/admin/entry/{entryId}/history", name="app_admin_entry_history")
     */
    public function notesHistory(
        Request $request,
        EntryRepository $entryRepository,
        PaginatorInterface $paginator,
        string $entryId): Response
    {
        $entry = $entryRepository->findOrException($entryId);
        $queryBuilder = $entryRepository->createSameTokenQueryBuilder($entry->getToken());

        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            15
        );

        return $this->renderForm('admin/entry/entry_history.html.twig', [
            'entry' => $entry,
            'pagination' => $pagination
        ]);
    }

    /**
     * @Route("/admin/user/{userId}/entry/{entryId}", name="app_admin_user_entry_edit")
     */
    public function userEdit(Request $request, EntryRepository $entryRepository, int $userId, string $entryId): Response
    {
        $entry = $entryRepository->findOrException($entryId);
        $entryUser = $entry->getUser();

        if ($entryUser->getId() !== $userId) {
            throw $this->createNotFoundException("There is no such note for that user.");
        }

        $latest = null;
        $sameEntries = $entryRepository->findBy(['entryToken' => $entry->getToken()], ['entryId' => 'DESC']);
        if ($sameEntries[0]->getId() !== $entry->getId()) {
            $latest = $sameEntries[0];
        }

        // The TimestampLocal is rendered as a DateTimeType, which is a datetime-local input type
        // There's a bug in Safari where, if the field has seconds in the value, it is considered invalid.
        // We can strip out the seconds, and it will work.
        // If a more generic/UI friendly approach is desired, consider Bootstraps DatePicker. Instructions are here
        // https://symfony.com/doc/current/reference/forms/types/date.html#rendering-a-single-html5-text-box
        // https://github.com/uxsolutions/bootstrap-datepicker
        $entry->removeSecondsFromTimestampLocal();

        $form = $this->createForm(EntryFormType::class, $entry, ['user' => $entry->getUser()]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('success', 'Entry successfully updated');
            $this->getDoctrine()->getManager()->flush();
        }

        return $this->renderForm('admin/entry/user_view.html.twig', [
            'user' => $entryUser,
            'entry' => $entry,
            'latest' => $latest,
            'form' => $form
        ]);
    }

    /**
     * @Route("/admin/entry/{entryId}/notes", name="app_admin_entry_notes")
     */
    public function entryNotes(
        Request $request,
        EntryRepository $entryRepository,
        PaginatorInterface $paginator,
        string $entryId): Response
    {
        $entry = $entryRepository->findOrException($entryId);
        $queryBuilder = $entryRepository->createNotesForFolderQueryBuilder($entry);

        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            15
        );

        return $this->renderForm('admin/entry/entry_notes.html.twig', [
            'entry' => $entry,
            'pagination' => $pagination
        ]);
    }

    /**
     * @Route("/admin/user/{userId}/entry/{entryId}/notes", name="app_admin_user_entry_edit_notes")
     */
    public function userEditNotes(
        Request $request,
        EntryRepository $entryRepository,
        PaginatorInterface $paginator,
        int $userId,
        string $entryId): Response
    {
        $entry = $entryRepository->findOrException($entryId);
        $entryUser = $entry->getUser();
        if ($entryUser->getId() !== $userId) {
            throw $this->createNotFoundException("There is no such note for that user.");
        }

        $queryBuilder = $entryRepository->createNotesForFolderQueryBuilder($entry);

        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            15
        );

        return $this->renderForm('admin/entry/user_view_notes.html.twig', [
            'user' => $entryUser,
            'entry' => $entry,
            'pagination' => $pagination
        ]);
    }

    /**
     * @Route("/admin/user/{userId}/entry/{entryId}/history", name="app_admin_user_entry_edit_notes_history")
     */
    public function userNotesHistory(
        Request $request,
        EntryRepository $entryRepository,
        PaginatorInterface $paginator,
        int $userId,
        string $entryId): Response
    {
        $entry = $entryRepository->findOrException($entryId);
        $entryUser = $entry->getUser();
        if ($entryUser->getId() !== $userId) {
            throw $this->createNotFoundException("There is no such note for that user.");
        }

        $queryBuilder = $entryRepository->createSameTokenQueryBuilder($entry->getToken());

        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            15
        );

        return $this->renderForm('admin/entry/user_entry_history.html.twig', [
            'user' => $entryUser,
            'entry' => $entry,
            'pagination' => $pagination
        ]);
    }
}
