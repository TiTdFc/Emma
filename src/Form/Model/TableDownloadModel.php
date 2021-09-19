<?php

namespace App\Form\Model;

use DateTime;
use Symfony\Component\Validator\Constraints as Assert;

class TableDownloadModel
{
    /**
     * @Assert\NotNull()
     *
     * @var int|null
     */
    private $participantId;

    /**
     * @var string|null
     */
    private $tableName;

    /**
     * @var DateTime|null
     */
    private $beginDate;

    /**
     * @var DateTime|null
     */
    private $endDate;

    public function __construct()
    {
        $this->participantId = null;
        $this->tableName = null;
        $this->beginDate = null;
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

    public function getTableName(): ?string
    {
        return $this->tableName;
    }

    public function setTableName(?string $tableName): self
    {
        $this->tableName = $tableName;
        return $this;
    }

    public function getBeginDate(): ?DateTime
    {
        return $this->beginDate;
    }

    public function hasBeginDate(): bool
    {
        return null !== $this->beginDate;
    }

    public function setBeginDate(?DateTime $beginDate): self
    {
        $this->beginDate = $beginDate;
        return $this;
    }

    public function getEndDate(): ?DateTime
    {
        return $this->endDate;
    }

    public function hasEndDate(): bool
    {
        return null !== $this->endDate;
    }

    public function setEndDate(?DateTime $endDate): self
    {
        if (null !== $endDate) {
            $endingDate = clone $endDate;
            // Set the end date to be right before midnight of the next day
            $this->endDate = $endingDate->setTime(23, 59, 59);
        } else {
            $this->endDate = null;
        }

        return $this;
    }
}
