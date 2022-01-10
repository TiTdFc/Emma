<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\Entry;
use App\Entity\User;
use DateTime;

class CreateEntryModel
{
    /** @var int */
    private $participantId;

    /** @var string */
    private $token;

    /** @var string */
    private $timestampLocal;

    /** @var string */
    private $timestampUtcOffset;

    /** @var string */
    private $title;

    /** @var string */
    private $content;

    /** @var string */
    private $entryToken;

    /** @var string */
    private $entryType;

    /** @var string */
    private $action;

    /** @var int */
    private $imageSaved;

    /** @var int */
    private $entryId;

    /** @var string */
    private $folderToken;

    /** @var int */
    private $frequency;

    /** @var int */
    private $templateId;

    /** @var int */
    private $folderSetId;

    /** @var int */
    private $isStatic;

    public function __construct()
    {
        $this->participantId = 0;
        $this->token = '';
        $this->timestampLocal = '';
        $this->timestampUtcOffset = '';
        $this->title = '';
        $this->content = '';
        $this->entryToken = '';
        $this->entryType = '';
        $this->action = '';
        $this->imageSaved = 0;
        $this->entryId = 0;
        $this->folderToken = '';
        $this->frequency = 0;
        $this->templateId = 0;
        $this->folderSetId = 0;
        $this->isStatic = 0;
    }

    public function getParticipantId(): int
    {
        return $this->participantId;
    }

    public function setParticipantId(int $participantId): self
    {
        $this->participantId = $participantId;
        return $this;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function setToken(string $token): self
    {
        $this->token = $token;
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

    public function getImageSaved(): int
    {
        return $this->imageSaved;
    }

    public function setImageSaved(int $imageSaved): self
    {
        $this->imageSaved = $imageSaved;
        return $this;
    }

    public function getEntryId(): int
    {
        return $this->entryId;
    }

    public function setEntryId(int $entryId): self
    {
        $this->entryId = $entryId;
        return $this;
    }

    public function getFolderToken(): string
    {
        return $this->folderToken;
    }

    public function setFolderToken(string $folderToken): self
    {
        $this->folderToken = $folderToken;
        return $this;
    }

    public function getFrequency(): int
    {
        return $this->frequency;
    }

    public function setFrequency(int $frequency): CreateEntryModel
    {
        $this->frequency = $frequency;
        return $this;
    }

    public function getTemplateId(): int
    {
        return $this->templateId;
    }

    public function setTemplateId(int $templateId): CreateEntryModel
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

    public function getIsStatic(): int
    {
        return $this->isStatic;
    }

    public function setIsStatic(int $isStatic): self
    {
        $this->isStatic = $isStatic;
        return $this;
    }

    public function toEntity(User $user): Entry
    {
        $model = new Entry($user);
        $model->setTimestampLocal($this->getTimestampLocalAsDate());
        $model->setTimestampUtcOffset($this->getTimestampUtcOffset());
        $model->setTitle($this->getTitle());
        $model->setContent($this->getContent());
        $model->setEntryToken($this->getEntryToken());
        $model->setEntryType($this->getEntryType());
        $model->setAction($this->getAction());
        $model->setImageSaved($this->getImageSaved() > 0);
        $model->setFolderToken($this->getFolderToken());
        $model->setFrequency($this->getFrequency());
        $model->setTemplateId($this->getTemplateId());
        $model->setFolderSetId($this->getFolderSetId());
        $model->setIsStatic($this->getIsStatic() > 0);

        return $model;
    }
}
