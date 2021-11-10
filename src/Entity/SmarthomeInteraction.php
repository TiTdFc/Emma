<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * SmarthomeInteraction
 *
 * @ORM\Table(name="smarthome_interactions")
 * @ORM\Entity
 */
class SmarthomeInteraction
{
    /**
     * @var int
     *
     * @ORM\Column(name="interactionId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $interactionId;

    /**
     * This is most likely a relation to an Element Object, but as it doesn't seem to be used at all,
     * leave it as is for now.
     *
     * @var int
     *
     * @ORM\Column(name="elementId", type="integer", nullable=false)
     */
    private $elementId;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
     */
    private $timestampLocal;

    /**
     * @var string
     *
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    private $timestampUtcOffset;

    /**
     * @var string
     *
     * @ORM\Column(name="interaction", type="text", nullable=false)
     */
    private $interaction;

    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="events")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    public function __construct()
    {
    }

    public function getInteractionId(): int
    {
        return $this->interactionId;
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

    public function getTimestampLocal(): DateTime
    {
        return $this->timestampLocal;
    }

    public function setTimestampLocal(DateTime $timestampLocal): self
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

    public function getInteraction(): string
    {
        return $this->interaction;
    }

    public function setInteraction(string $interaction): self
    {
        $this->interaction = $interaction;
        return $this;
    }
}