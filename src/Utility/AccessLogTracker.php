<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\AccessLog;
use App\Entity\User;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * AccessLogTracker is a utility to work with AccessLog objects.
 * The methods provide some default tracking information/logic so the client doesn't have to provide it.
 * We always get the current user and their ip address for example.
 */
class AccessLogTracker
{
    /**
     * @var RequestStack
     */
    private $requestStack;

    /**
     * @var TokenStorageInterface
     */
    private $tokenStorage;

    public function __construct(RequestStack $requestStack, TokenStorageInterface $tokenStorage)
    {
        $this->requestStack = $requestStack;
        $this->tokenStorage = $tokenStorage;
    }

    /**
     * Track a generic event.
     */
    private function track(User $user, string $action, string $description, array $extraData): AccessLog
    {
        $data = [
            'ip' => $this->requestStack->getCurrentRequest()->getClientIp(),
            'symfony_route' => $this->requestStack->getCurrentRequest()->attributes->get('_route')
        ];

        $data = array_merge($data, $extraData);

        return AccessLog::fromUserAction($user, $action, $description, $data);
    }

    /**
     * Track an event that is coming from the web client.
     */
    public function trackWeb(string $action, string $description, array $extraData = []): AccessLog
    {
        /** @var User $user */
        $user = $this->tokenStorage->getToken()->getUser();

        $dataWithWeb = array_merge($extraData, ['source' => 'web']);

        return $this->track($user, $action, $description, $dataWithWeb);
    }

    /**
     * Track an event that is coming from the iPad app.
     */
    public function trackApp(User $user, string $action, string $description, array $extraData = []): AccessLog
    {
        $dataWithWeb = array_merge($extraData, ['source' => 'app']);

        return $this->track($user, $action, $description, $dataWithWeb);
    }
}