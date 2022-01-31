<?php

namespace App\Utility;

use App\Entity\Element;
use App\Entity\Interaction;
use App\Entity\User;
use App\Repository\ElementRepository;

class InteractionService
{
    /**
     * @var ElementRepository
     */
    private $elementRepository;

    public function __construct(ElementRepository $elementRepository)
    {
        $this->elementRepository = $elementRepository;
    }

    public function tapWeb(User $user, int $elementId, string $token = '', string $type = ''): Interaction
    {
        $element = $this->elementRepository->findOrException($elementId);

        $tap = new Interaction();
        $tap->setUser($user);
        $tap->setInteraction(Interaction::INTERACTION_TAP);
        $tap->setElement($element);
        $tap->setToken($token);
        $tap->setType($type);
        $tap->setSource(Interaction::SOURCE_WEB);

        return $tap;
    }
}