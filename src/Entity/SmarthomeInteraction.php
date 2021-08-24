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
     * @ORM\Column(name="timestamp_local", type="time", nullable=false)
     */
    private $timestampLocal;

    /**
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    private $timestampUtcoffset;

    /**
     * @ORM\Column(name="interaction", type="text", nullable=false)
     */
    private $interaction;



    /**
     * @return mixed
     */
    public function getInteractionId()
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

    /**
     * @return mixed
     */
    public function getElementId()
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

    /**
     * @return mixed
     */
    public function getTimestampLocal()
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

    /**
     * @return mixed
     */
    public function getInteraction()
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

}