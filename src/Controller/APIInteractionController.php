<?php

declare(strict_types=1);

namespace App\Controller;

use App\Api\ApiException;
use App\Entity\Interaction;
use App\Form\ApiInteractionsFormType;
use App\Form\Model\CreateInteractionModel;
use App\Repository\ElementRepository;
use App\Repository\UserRepository;
use App\Utility\Collections;
use App\Utility\InteractionService;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class APIInteractionController extends BaseApiController
{
    /**
     * @Route("/json/interaction", name="json_interaction_create", methods={"POST"})
     */
    public function jsonCreate(
        Request $request,
        InteractionService $interactionService,
        LoggerInterface $logger): Response
    {
        $data = $this->getJsonBody($request);

        try {
            $this->requireJsonKeys($data, ['elementId', 'interaction'], $request->headers->all());
        } catch (ApiException $apiException) {
            $message = sprintf("%s User ID: %s Referer:%s", $apiException->getMessage(), $this->getUser()->getId(), $request->headers->get('referer'));
            $logger->error($message);
            return $this->json([]);
        }

        $elementId = intval($data['elementId']);
        if ($elementId < 0) {
            return $this->json([], 400);
        }

        $interaction = $data['interaction'];


        $token = '';
        if (array_key_exists('token', $data)) {
            $token = $data['token'];
        }

        $type = '';
        if (array_key_exists('type', $data)) {
            $type = $data['type'];
        }

        $interaction = $interactionService->web($this->getUser(), $elementId, $interaction, $token, $type);
        $this->persist($interaction, true);

        return $this->json([]);
    }

    /**
     * Store multiple interactions.
     * Expected JSON format:
     * {
     *  user: {
     *    "participantId": <int>,
     *    "token": <string>
     *  },
     *  items: [
     *    { // Interaction
     *       "interactionId": <int>
     *       "timestamp_local": <string: 2021-12-16 14:42:09>
     *       "timestamp_utcoffset": <string: "-0800">
     *       "elementId": <int>
     *       "interaction": <string>
     *       "itemType": <string>
     *       "itemToken": <string>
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
     * @Route("/api/interactions", name="api_interaction_create_many", methods={"POST"})
     */
    public function storeInteractions(
        Request $request,
        UserRepository $userRepository,
        ElementRepository $elementRepository)
    {
        $data = $this->getJsonBody($request);
        $user = $this->getUserFromBody($userRepository, $data);
        $this->requireJsonKeys($data, ['items']);

        $form = $this->createForm(
            ApiInteractionsFormType::class,
            null,
            [
                'csrf_protection' => false,
                'allow_extra_fields' => true
            ]
        );

        /** @var CreateInteractionModel[] $interactions */
        $interactions = $this->getFormData($form, $data)['items'];

        $manager = $this->getDoctrine()->getManager();

        // We preload all of the elements with id's present in the input data
        // This way it's a single query, so we don't have to do it mulitple times
        $elementIds = Collections::pluckNoDuplicates($interactions, 'elementId');
        $elements = $elementRepository->findByKeys('elementId', $elementIds);
        $elementIdToEntity = Collections::mapByKeyUnique($elements, 'elementId');

        // Each element will have the interaction id, and an optional message explaining what happened
        $result = [
            'success' => [],
            'errors' => []
        ];

        foreach($interactions as $interaction) {
            $interactionId = $interaction->getInteractionId();
            $elementId = $interaction->getElementId();

            if (!array_key_exists($elementId, $elementIdToEntity)) {
                $result['errors'][] = [
                    'id' => $interactionId,
                    'message' => "No element with id $elementId"
                ];

                continue;
            }

            $element = $elementIdToEntity[$elementId];

            $newInteraction = $interaction->toEntity($user, $element);
            $newInteraction->setSource(Interaction::SOURCE_APP);

            $manager->persist($newInteraction);

            $result['success'][] = [
                'id' => $interactionId
            ];
        }

        $manager->flush();

        return $this->json($result);
    }
}
