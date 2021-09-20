<?php

namespace App\Form\Model;

use DateTime;
use Symfony\Component\Validator\Constraints as Assert;

class TapsDownloadModel
{
    /**
     * @Assert\NotNull()
     *
     * @var int|null
     */
    private $participantId;

    /**
     * @Assert\NotNull()
     *
     * @var DateTime|null
     */
    private $startDate;

    /**
     * @Assert\NotNull()
     *
     * @var DateTime|null
     */
    private $endDate;

    public function __construct()
    {
        $this->participantId = null;
        $this->startDate = null;
        $this->endDate = null;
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

    public function getStartDate(): ?DateTime
    {
        return $this->startDate;
    }

    public function setStartDate(?DateTime $startDate): self
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getEndDate(): ?DateTime
    {
        return $this->endDate;
    }

    public function setEndDate(?DateTime $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getDifferenceInDays(): int
    {
        $difference = $this->endDate->diff($this->startDate);

        return $difference->days;
    }
}
