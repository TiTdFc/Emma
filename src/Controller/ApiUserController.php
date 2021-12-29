<?php

declare(strict_types=1);

namespace App\Controller;

use App\Api\ApiException;
use App\Form\ApiUpdateUserFormType;
use App\Form\Model\ApiUpdateUserModel;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ApiUserController extends BaseApiController
{
    /**
     * @Route("/api/update-participant", name="api_update_participant", methods={"POST"})
     */
    public function updateParticipant(Request $request, UserRepository $userRepository): Response
    {
        $data = $this->getJsonBody($request);
        $user = $this->getUserFromBodyOld($userRepository, $data);

        $form = $this->createForm(
            ApiUpdateUserFormType::class,
            null,
            [
                'csrf_protection' => false,
                'allow_extra_fields' => true
            ]
        );

        /** @var ApiUpdateUserModel $userUpdate */
        $userUpdate = $this->getFormData($form, $data);

        if ($user->getUsername() !== $userUpdate->username) {
            $existingUser = $userRepository->findOneBy(['username' => $userUpdate->username]);
            if (null !== $existingUser) {
                throw new ApiException(
                    Response::HTTP_BAD_REQUEST,
                    "Username '{$userUpdate->username}' is already taken"
                );
            }
        }

        $userUpdate->updateUser($user);

        $this->getDoctrine()->getManager()->flush();

        return $this->json([
            'message' => 'success',
            'data' => [
                'participantId' => $user->getId()
            ]
       ]);
    }
}
