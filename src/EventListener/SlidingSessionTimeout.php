<?php

declare(strict_types=1);

namespace App\EventListener;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class SlidingSessionTimeout
{
    /**
     * @var RequestStack
     */
    private $requestStack;

    /**
     * @var int
     */
    private $timeToLiveSeconds;

    public function __construct(
        RequestStack $requestStack,
        $timeToLiveSeconds)
    {
        $this->requestStack = $requestStack;
        $this->timeToLiveSeconds = $timeToLiveSeconds;
    }

    public function onKernelRequest(RequestEvent $event)
    {
        // If this is a subrequest in symfony, don't enforce it.
        if(!$event->isMainRequest()) {
            return;
        }

        // If we are in the dev firewall, don't enforce it.
        $firewallContext = $event->getRequest()->attributes->get('_firewall_context');
        if($firewallContext === 'security.firewall.map.context.dev')
        {
            return;
        }

        // Update the session to expire in timeToLiveSeconds from now.
        $this->requestStack->getSession()->migrate(true, $this->timeToLiveSeconds);
    }
}