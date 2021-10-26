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

    public function setTimestampUtcoffset(string $timestampUtcoffset): void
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

    public function getElement(): ?Element
    {
        return $this->element;
    }

    public function setElement(Element $element): self
    {
        $this->element = $element;
        return $this;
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

    /**
     * @param $doctrine
     * @return mixed
     */
    public function getStaticEntryByToken($doctrine)
    {
        $staticEntriesRepo = $doctrine->getRepository(StaticEntries::class);
        return $staticEntriesRepo->findOneBy(array('entryToken' => $this->token));
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }
}