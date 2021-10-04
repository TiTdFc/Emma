<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Interaction
 *
 * @ORM\Table(name="interactions")
 * @ORM\Entity
 */
class Interaction
{
    const INTERACTION_TAPPED = 'tapped';
    const INTERACTION_TAP = 'tap';
    const INTERACTION_PRESENT = 'present';

    /**
     * @ORM\Column(name="interactionId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $interactionId;

    /**
     * @ORM\Column(name="participantId", type="integer", nullable=false)
     */
    private $participantId;

    /**
     * @ORM\Column(name="elementId", type="integer", nullable=false)
     */
    private $elementId;

    /**
     * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
     */
    private $timestampLocal;

    /**
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    private $timestampUtcoffset;

    /**
     * @ORM\Column(name="interaction", type="text", nullable=true)
     */
    private $interaction;

    /**
     * @ORM\Column(name="token", type="text", nullable=true)
     */
    private $token;

    /**
     * @ORM\Column(name="type", type="text", nullable=true)
     */
    private $type;


    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="interactions")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    /**
     * @var Element|null
     * @ORM\ManyToOne(targetEntity=Element::class, inversedBy="interactions")
     * @ORM\JoinColumn(name="elementId", nullable=true, referencedColumnName="elementId")
     */
    private $element;

    /**
     * @ORM\OneToMany (targetEntity=StaticEntries::class, mappedBy="interactions")
     * @ORM\JoinColumn(name="token", nullable=true, referencedColumnName="entryToken")
     */
    private $staticEntry;

    public function getInteractionId(): int
    {
        return $this->interactionId;
    }

    /**
     * @param mixed $interactionId
     */
    public function setInteractionId($interactionId): void
    {
        $this->interactionId = $interactionId;
    }

    /**
     * @return mixed
     */
    public function getParticipantId()
    {
        return $this->participantId;
    }

    /**
     * @param mixed $participantId
     */
    public function setParticipantId($participantId): void
    {
        $this->participantId = $participantId;
    }

    public function getElementId(): int
    {
        return $this->elementId;
    }

    /**
     * @param mixed $elementId
     */
    public function setElementId($elementId): void
    {
        $this->elementId = $elementId;
    }

    public function getTimestampLocal(): DateTime
    {
        return $this->timestampLocal;
    }

    /**
     * @param mixed $timestampLocal
     */
    public function setTimestampLocal($timestampLocal): void
    {
        $this->timestampLocal = $timestampLocal;
    }

    /**
     * @return mixed
     */
    public function getTimestampUtcoffset()
    {
        return $this->timestampUtcoffset;
    }

    /**
     * @param mixed $timestampUtcoffset
     */
    public function setTimestampUtcoffset($timestampUtcoffset): void
    {
        $this->timestampUtcoffset = $timestampUtcoffset;
    }

    public function getInteraction(): string
    {
        return $this->interaction;
    }

    /**
     * @param mixed $interaction
     */
    public function setInteraction($interaction): void
    {
        $this->interaction = $interaction;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    /**
     * @return Element|null
     */
    public function getElement(): ?Element
    {
        return $this->element;
    }

    /**
     * @return mixed
     */
    public function getToken()
    {
        return $this->token;
    }

    /**
     * @param mixed $token
     */
    public function setToken($token): void
    {
        $this->token = $token;
    }

    /**
     * @return mixed
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param mixed $type
     */
    public function setType($type): void
    {
        $this->type = $type;
    }

    // ?StaticEntries
    public function getStaticEntry()
    {
        return $this->staticEntry;
    }

    public function setStaticEntry(?StaticEntries $staticEntry): self
    {
        $this->staticEntry = $staticEntry;

        return $this;
    }
}