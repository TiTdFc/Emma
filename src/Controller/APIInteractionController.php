<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Interaction;
use App\Repository\ElementRepository;
use App\Repository\UserRepository;
use App\Utility\Collections;
use DateTime;
use Exception;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class APIInteractionController extends BaseController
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
     *   "success" => [ {"id": "1"}, {"id" => "2"} ],
     *   "errors" => [ {"id": "3", "message": "No element with id -1" } ]
     * }
     *
     * @Route("/api/interactions", name="api_interaction_create_many", methods={"POST"})
     */
    public function storeInteractions(
        Request $request,
        UserRepository $userRepository,
        ElementRepository $elementRepository)
    {
        try {
            $data = json_decode($request->getContent(), true);
        } catch (Exception $exception) {
            return $this->json(['message' => 'Invalid JSON', Response::HTTP_BAD_REQUEST]);
        }

        if (null === $data) {
            return $this->json(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $missingKeys = Collections::findMissingArrayKeys($data, ['participantId', 'token', 'items']);
        if (count($missingKeys) !== 0) {
            $message = "Missing Keys: [" . join(',', $missingKeys) ."]";
            return $this->json(['message' => $message], Response::HTTP_BAD_REQUEST);
        }

        $userId = $data['participantId'];
        $userToken = $data['token'];
        $user = $userRepository->findOneByOrException(['id' => $userId, 'token' => $userToken]);

        $manager = $this->getDoctrine()->getManager();

        $requiredKeys = [
            'interactionId',
            'timestamp_local',
            'timestamp_utcoffset',
            'elementId',
            'interaction',
            'itemType',
            'itemToken'
        ];

        $interactions = $data['items'];

        // Validate all interactions before doing anything
        foreach($interactions as $interaction) {
            $missingKeys = Collections::findMissingArrayKeys($interaction, $requiredKeys);
            if (count($missingKeys) !== 0) {
                $interactionId = $interaction['interactionId'];
                $message = "Interaction '$interactionId' has missing Keys: [" . join(',', $missingKeys) ."]";
                return $this->json(['message' => $message], Response::HTTP_BAD_REQUEST);
            }
        }

        $elementIds = Collections::pluckNoDuplicates($interactions, '[elementId]');
        $elements = $elementRepository->findByKeys('elementId', $elementIds);
        $elementIdToEntity = Collections::mapByKeyUnique($elements, 'elementId');

        // Each element will have the interaction id, and an optional message explaining what happened
        $result = [
            'success' => [],
            'errors' => []
        ];

        foreach($interactions as $interaction) {
            $interactionId = $interaction['interactionId'];
            $elementId = $interaction['elementId'];

            if (!array_key_exists($elementId, $elementIdToEntity)) {
                $result['errors'][] = [
                    'id' => strval($interactionId),
                    'message' => "No element with id $elementId"
                ];

                continue;
            }

            $element = $elementIdToEntity[$elementId];
            $timestampLocal = new DateTime($interaction['timestamp_local']);

            $newInteraction = new Interaction();
            $newInteraction->setUser($user);
            $newInteraction->setTimestampLocal($timestampLocal);
            $newInteraction->setTimestampUtcOffset($interaction['timestamp_utcoffset']);
            $newInteraction->setElement($element);
            $newInteraction->setInteraction($interaction['interaction']);
            $newInteraction->setType($interaction['itemType']);
            $newInteraction->setToken($interaction['itemToken']);

            $manager->persist($newInteraction);

            $result['success'][] = [
                'id' => strval($interactionId)
            ];
        }

        $manager->flush();

        return $this->json($result);
    }
}
