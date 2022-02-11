<?php

declare(strict_types=1);

namespace App\Controller;

use App\Api\ApiException;
use App\Api\ApiUser;
use App\Entity\AccessLog;
use App\Form\ApiUpdateUserFormType;
use App\Form\Model\ApiUpdateUserModel;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class ApiUserController extends BaseApiController
{
    /**
     * This method is used as an "api login".
     *
     * @Route("/api/get-user", name="api_get_user", methods={"POST"})
     */
    public function getUserData(
        Request $request,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder)
    {
        $data = $this->getJsonBody($request);
        $this->requireJsonKeys($data, ['userName', 'password', 'appToken']);

        $userName = $data['userName'];
        $password = $data['password'];
        $incomingAppToken = $data['appToken'];

        // extraData is what we store in the access log as additional information
        $extraData = [
            'source' => 'app',
            'ip' => $request->getClientIp()
        ];
        if (array_key_exists('appVersion', $data)) {
            $extraData['appVersion'] = $data['appVersion'];
        }

        if (array_key_exists('osVersion', $data)) {
            $extraData['osVersion'] = $data['osVersion'];
        }

        if (array_key_exists('physicalMemory', $data)) {
            $extraData['physicalMemory'] = $data['physicalMemory'];
        }

        if (array_key_exists('processorCount', $data)) {
            $extraData['processorCount'] = $data['processorCount'];
        }

        $appToken = $this->getParameter('api.app.token');

        // Validate appToken
        if ($incomingAppToken !== $appToken) {
            throw new ApiException(
                Response::HTTP_BAD_REQUEST,
                "Invalid app token $incomingAppToken <> $appToken"
            );
        }

        $user = $userRepository->findOneBy(['username' => $userName]);
        if (!$user) {
            throw new ApiException(
                Response::HTTP_BAD_REQUEST,
                "Invalid User"
            );
        }

        $verified = $userPasswordEncoder->isPasswordValid($user, $password);
        if (!$verified) {
            throw new ApiException(
                Response::HTTP_UNAUTHORIZED,
                'Authentication Failed'
            );
        }

        $logEntry = AccessLog::fromUserAction(
            $user,
            'login',
            'Login from app ' . $user->getUserIdentifier(),
            $extraData
        );

        $this->persist($logEntry, true);

        return $this->json([
            'message' => 'success',
            'data' => ApiUser::fromEntity($user)
        ]);
    }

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
