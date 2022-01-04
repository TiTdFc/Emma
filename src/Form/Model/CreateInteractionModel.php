<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\Element;
use App\Entity\Interaction;
use App\Entity\User;
use DateTime;

class CreateInteractionModel
{
    /** @var int */
    private $interactionId;

    /** @var string */
    private $timestampLocal;

    /** @var string */
    private $timestampUtcOffset;

    /** @var int */
    private $elementId;

    /** @var string */
    private $interaction;

    /** @var string */
    private $itemType;

    /** @var string */
    private $itemToken;

    /** @var int|null */
    private $participantId;

    /** @var string|null */
    private $token;

    public function __construct()
    {
        $this->interactionId = 0;
        $this->timestampLocal = '';
        $this->timestampUtcOffset = '';
        $this->elementId = 0;
        $this->interaction = '';
        $this->itemType = '';
        $this->itemToken = '';
        $this->participantId = null;
        $this->token = null;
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

    public function getTimestampLocal(): string
    {
        return $this->timestampLocal;
    }

    public function getTimestampLocalAsDate(): DateTime
    {
        return new DateTime($this->timestampLocal);
    }

    public function setTimestampLocal(string $timestampLocal): self
    {
        $this->timestampLocal = $timestampLocal;
        return $this;
    }

    public function getTimestampUtcOffset(): string
    {
        return $this->timestampUtcOffset;
    }

    public function setTimestampUtcOffset(string $timestampUtcOffset): self
    {
        $this->timestampUtcOffset = $timestampUtcOffset;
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

    public function getParticipantId(): ?int
    {
        return $this->participantId;
    }

    public function setParticipantId(?int $participantId): self
    {
        $this->participantId = $participantId;
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;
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
