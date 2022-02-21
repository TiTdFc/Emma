<?php

declare(strict_types=1);

namespace App\Controller;

use App\Api\ApiException;
use App\Entity\User;
use App\Repository\UserRepository;
use App\Utility\Collections;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;

class BaseApiController extends BaseController
{
    /**
     * Attempts to get the request's body content as an associative array via json_decode.
     * If the result is null, an ApiException is thrown.
     *
     * @param Request $request
     * @return array
     */
    public function getJsonBody(Request $request): array
    {
        $data = json_decode($request->getContent(), true);
        if (null === $data) {
            throw ApiException::invalidJson();
        }

        return $data;
    }

    /**
     * Attempts to get the User from the input body using the following keys
     *  * participantId and
     *  * token
     * If these are not present, an ApiException is thrown.
     *
     * @param UserRepository $userRepository
     * @param array $data
     * @return User
     */
    public function getUserFromBodyOld(UserRepository $userRepository, array &$data, bool $removeUserFields = true): User
    {
        $this->requireJsonKeys($data, ['participantId', 'token']);

        $userId = $data['participantId'];
        $userToken = $data['token'];

        if ($removeUserFields) {
            unset($data['participantId']);
            unset($data['token']);
        }

        return $userRepository->findOneByOrException(['id' => $userId, 'token' => $userToken]);
    }

    /**
     * Attempts to get the User from the input body using the following keys, in 'user'
     *  * participantId and
     *  * token
     * If these are not present, an ApiException is thrown.
     *
     * @param UserRepository $userRepository
     * @param array $data
     * @return User
     */
    public function getUserFromBody(UserRepository $userRepository, array &$data, bool $removeUserFields = true): User
    {
        $this->requireJsonKeys($data, ['user']);
        $this->requireJsonKeys($data['user'], ['participantId', 'token']);

        $userId = $data['user']['participantId'];
        $userToken = $data['user']['token'];

        if ($removeUserFields) {
            unset($data['user']);
        }

        return $userRepository->findOneByOrException(['id' => $userId, 'token' => $userToken]);
    }

    public function requireJsonKeys($array, $keys, $headers = [])
    {
        $missingKeys = Collections::findMissingArrayKeys($array, $keys);
        if (count($missingKeys) !== 0) {
            $message = "Missing Keys: [" . join(',', $missingKeys) ."]";
            throw new ApiException(Response::HTTP_BAD_REQUEST, $message, null, $headers);
        }
    }

    /**
     * Changes the serializer so that nulls are not output in the response, they are removed.
     *
     * @param $data
     * @param int $status
     * @param array $headers
     * @param array $context
     * @return JsonResponse
     */
    public function jsonNoNulls($data, int $status = 200, array $headers = [], array $context = []): JsonResponse
    {
        return $this->json($data, $status, $headers, array_merge([AbstractObjectNormalizer::SKIP_NULL_VALUES => true, $context]));
    }

    public function getFormData(FormInterface $form, array $data)
    {
        $form->submit($data);

        if (!$form->isSubmitted()) {
            throw new ApiException(Response::HTTP_BAD_REQUEST, "No data");
        }

        if (!$form->isValid()) {
            throw ApiException::fromFormErrors($form);
        }

        return $form->getData();
    }
}