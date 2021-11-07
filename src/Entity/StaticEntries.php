<?php

namespace App\Entity;

use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * StaticEntries
 *
 * @ORM\Table(name="static_entries")
 * @ORM\Entity
 */
class StaticEntries
{
    const ENTRY_TYPE_DOCTORS_INFO = 1;
    const ENTRY_TYPE_MEDICAL_HISTORY = 2;
    const ENTRY_TYPE_MEDICAL_CONDITIONS = 3;
    const ENTRY_TYPE_MEDICATION_LIST = 4;
    const ENTRY_TYPE_APPOINTMENT_DETAILS = 5;
    const ENTRY_TYPE_GRATITUDE = 6;
    const ENTRY_TYPE_ACTS_OF_KINDNESS = 7;
    const ENTRY_TYPE_POSITIVE_DAILY_EVENTS = 8;
    const ENTRY_TYPE_MINDFULNESS = 9;
    const ENTRY_TYPE_FUNCTIONAL_ZONES = 10;
    const ENTRY_TYPE_LONG_TERM_GOALS = 11;

    /**
     * @var int
     *
     * @ORM\Column(name="entryId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $entryId;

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
     * @ORM\Column(name="entryToken", type="string", length=255, nullable=false)
     */
    private $entryToken;

    /**
     * @var string
     *
     * @ORM\Column(name="entryType", type="text", nullable=false)
     */
    private $entryType;

    /**
     * @var string
     *
     * @ORM\Column(name="action", type="text", nullable=true)
     */
    private $action;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="text", nullable=true)
     */
    private $title;

    /**
     * @var string
     *
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    private $content;

    /**
     * @var boolean
     *
     * @ORM\Column(name="imageSaved", type="boolean", nullable=false, options={"unsigned"=true})
     */
    private $imageSaved;

    /**
     * @var int
     *
     * @ORM\Column(name="folderEntryId", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $folderEntryId;

    /**
     * @var int|null
     *
     * @ORM\Column(name="frequency", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $frequency;

    /**
     * @var int|null
     *
     * @ORM\Column(name="templateId", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $templateId;

    /**
     * @var int
     *
     * @ORM\Column(name="folderSetId", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $folderSetId;

    /**
     * @var bool
     *
     * @ORM\Column(name="isStatic", type="boolean", nullable=false, options={"unsigned"=true})
     */
    private $isStatic;

    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="staticEntries")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    public function __construct()
    {
    }

    public function getEntryId(): int
    {
        return $this->entryId;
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

    public function getEntryToken(): string
    {
        return $this->entryToken;
    }

    public function setEntryToken(string $entryToken): self
    {
        $this->entryToken = $entryToken;
        return $this;
    }

    public function getEntryType(): string
    {
        return $this->entryType;
    }

    public function setEntryType(string $entryType): self
    {
        $this->entryType = $entryType;
        return $this;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function setAction(string $action): self
    {
        $this->action = $action;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function getImageSaved(): bool
    {
        return $this->imageSaved;
    }

    public function setImageSaved(bool $imageSaved): self
    {
        $this->imageSaved = $imageSaved;
        return $this;
    }

    public function getFolderEntryId(): int
    {
        return $this->folderEntryId;
    }

    public function setFolderEntryId(int $folderEntryId): self
    {
        $this->folderEntryId = $folderEntryId;
        return $this;
    }

    public function getFrequency(): int
    {
        return $this->frequency;
    }

    public function setFrequency(int $frequency): self
    {
        $this->frequency = $frequency;
        return $this;
    }

    public function getTemplateId(): int
    {
        return $this->templateId;
    }

    public function setTemplateId(int $templateId): self
    {
        $this->templateId = $templateId;
        return $this;
    }

    public function getFolderSetId(): int
    {
        return $this->folderSetId;
    }

    public function setFolderSetId(int $folderSetId): self
    {
        $this->folderSetId = $folderSetId;
        return $this;
    }

    public function getIsStatic(): bool
    {
        return $this->isStatic;
    }

    public function setIsStatic(bool $isStatic): self
    {
        $this->isStatic = $isStatic;
        return $this;
    }
}