<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\ApiEntriesFormType;
use App\Form\ApiInteractionsFormType;
use App\Form\Model\CreateEntryModel;
use App\Form\Model\CreateInteractionModel;
use App\Repository\ElementRepository;
use App\Repository\UserRepository;
use App\Utility\Collections;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ApiEntryController extends BaseApiController
{
    /**
     * Store multiple interactions.
     * Expected JSON format:
     * {
     *  user: {
     *    "participantId": <int>,
     *    "token": <string>
     *  },
     *  items: [
     *    { // Entry
     *      "timestampLocal":  <string: 2021-12-16 14:42:09>
     *      "timestampUtcOffset": <string: "-0800">
     *      "title": <string>
     *      "content": <string>
     *      "entryToken": <string>
     *      "entryType": <string>
     *      "action": <string>
     *      "imageSaved": <int>
     *      "entryId": <int>
     *      "folderToken": <string>
     *      "frequency": <int>
     *      "templateId": <int>
     *      "folderSetId": <int>
     *      "isStatic": <int>
     *    }
     *  ]
     * }
     *
     * Returns
     * {
     *   "success" => [ {"id": 1}, {"id" => 2} ],
     *   "errors" => [ {"id": 3, "message": "No element with id -1" } ]
     * }
     *
     * @Route("/api/entries", name="api_entries_create_many", methods={"POST"})
     */
    public function storeEntries(
        Request $request,
        UserRepository $userRepository): Response
    {
        $data = $this->getJsonBody($request);
        $user = $this->getUserFromBody($userRepository, $data);
        $this->requireJsonKeys($data, ['items']);

        $form = $this->createForm(
            ApiEntriesFormType::class,
            null,
            [
                'csrf_protection' => false,
                'allow_extra_fields' => true
            ]
        );

        /** @var CreateEntryModel[] $entries */
        $entries = $this->getFormData($form, $data)['items'];

        $manager = $this->getDoctrine()->getManager();

        // Each element will have the entry id, and an optional message explaining what happened
        $result = [
            'success' => [],
            'errors' => []
        ];

        foreach($entries as $entry) {
            $newEntry = $entry->toEntity($user);
            $manager->persist($newEntry);

            $result['success'][] = [
                'id' => $entry->getEntryId()
            ];
        }

        $manager->flush();

        return $this->json($result);
    }
}