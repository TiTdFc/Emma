<?php

declare(strict_types=1);

namespace App\Controller;

use App\Api\ApiEvent;
use App\Form\ApiTimestampFormType;
use App\Form\Model\ApiTimestampModel;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\RouterInterface;

class ApiEventController extends BaseApiController
{
    /**
     * @Route("/api/event", name="api_index_event", methods={"POST"})
     */
    public function getEvents(
        Request $request,
        UserRepository $userRepository,
        EventRepository $eventRepository,
        RouterInterface $router): JsonResponse
    {
        $data = $this->getJsonBody($request);

        if (array_key_exists('user', $data)) {
            $user = $this->getUserFromBody($userRepository, $data);
        } else {
            $user = $this->getUserFromBodyOld($userRepository, $data);
        }

        $form = $this->createForm(
            ApiTimestampFormType::class,
            new ApiTimestampModel(),
            [
                'csrf_protection' => false,
                'allow_extra_fields' => true,
            ]
        );

        /** @var ApiTimestampModel $model */
        $model = $this->getFormData($form, $data);
        $when = $model->toDateTime();

        $events = $eventRepository->findForUserForEventDateOrRecurring($user, $when);

        return $this->jsonNoNulls([
                                      'count' => count($events),
                                      'data' => ApiEvent::fromEntities($events, $router)
                                  ]);
    }
}