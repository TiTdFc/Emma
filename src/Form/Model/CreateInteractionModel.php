<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\Element;
use App\Entity\Interaction;
use App\Entity\User;
use App\Traits\ApiIdentifyParticipantTrait;
use App\Traits\ApiTimestampModelTrait;
use DateTime;

class CreateInteractionModel
{
    use ApiIdentifyParticipantTrait;
    use ApiTimestampModelTrait;

    /** @var int */
    private $interactionId;

    /** @var int */
    private $elementId;

    /** @var string */
    private $interaction;

    /** @var string */
    private $itemType;

    /** @var string */
    private $itemToken;

    public function __construct()
    {
        $this->initializeApiParticipantTrait();
        $this->initializeApiTimestampModelTrait();

        $this->interactionId = 0;
        $this->elementId = 0;
        $this->interaction = '';
        $this->itemType = '';
        $this->itemToken = '';
    }

    public function getInteractionId(): int
    {
        return $this->interactionId;
    }

    public function setInteractionId(int $interactionId): self
    {
        $this->interactionId = $interactionId;
        return $this;
    }

    public function getElementId(): int
    {
        return $this->elementId;
    }

    public function setElementId(int $elementId): self
    {
        $this->elementId = $elementId;
        return $this;
    }

    public function getInteraction(): string
    {
        return $this->interaction;
    }

    public function setInteraction(string $interaction): self
    {
        $this->interaction = $interaction;
        return $this;
    }

    public function getItemType(): string
    {
        return $this->itemType;
    }

    public function setItemType(?string $itemType): self
    {
        if (null === $itemType) {
            $itemType = '';
        }

        $this->itemType = $itemType;
        return $this;
    }

    public function getItemToken(): string
    {
        return $this->itemToken;
    }

    public function setItemToken(?string $itemToken): self
    {
        if (null === $itemToken) {
            $itemToken = '';
        }

        $this->itemToken = $itemToken;
        return $this;
    }

    public function toEntity(User $user, Element $element): Interaction
    {
        $newInteraction = new Interaction();
        $newInteraction->setUser($user);
        $newInteraction->setTimestampLocal($this->getTimestampLocalAsDate());
        $newInteraction->setTimestampUtcOffset($this->getTimestampUtcOffset());
        $newInteraction->setElement($element);
        $newInteraction->setInteraction($this->getInteraction());
        $newInteraction->setType($this->getItemType());
        $newInteraction->setToken($this->getItemToken());

        return $newInteraction;
    }
}
