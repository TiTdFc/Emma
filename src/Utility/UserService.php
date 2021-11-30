<?php

namespace App\Utility;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class UserService
{
    /**
     * @var RequestStack
     */
    private $requestStack;

    /**
     * @var UserRepository
     */
    private $userRepository;

    /**
     * @var UserPasswordEncoderInterface
     */
    private $userPasswordEncoder;

    public function __construct(
        RequestStack $requestStack,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder)
    {
        $this->requestStack = $requestStack;
        $this->userRepository = $userRepository;
        $this->userPasswordEncoder = $userPasswordEncoder;
    }

    public function getUserFromPostData(): ?User {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request->isMethod('POST')) {
            return null;
        }

        // We don't check if the request is of JSON content type, because the mobile app
        // doesn't always set that header.

        $content = $request->getContent();
        if (null === $content) {
            return null;
        }

        $data = json_decode($content, true);
        if (null === $data) {
            return null;
        }

        if (!array_key_exists('username', $data)) {
            return null;
        }

        if (!array_key_exists('password', $data)) {
            return null;
        }

        $username = $data['username'];
        $password = $data['password'];

        $user = $this->userRepository->findOneBy(['username' => $username]);
        if (null === $user) {
            throw new NotFoundHttpException("username '$username' not found");
        }

        $valid = $this->userPasswordEncoder->isPasswordValid($user, $password);
        if (!$valid) {
            throw new BadRequestHttpException('Invalid user credentials');
        }

        return $user;
    }

    public function getUserByToken(string $token): ?User
    {
        return $this->userRepository->findOneBy(['token' => $token]);
    }
}
