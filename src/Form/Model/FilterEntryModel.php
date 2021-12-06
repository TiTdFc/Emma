<?php

declare(strict_types=1);

namespace App\Form\Model;

class FilterEntryModel
{
    /**
     * Notes, Folders, both.
     * @var string|null
     */
    private $entryType;

    /** @var string|null */
    private $content;

    public function __construct()
    {
        $this->entryType = null;
        $this->content = null;
    }

    /**
     * @return string|null
     */
    public function getEntryType(): ?string
    {
        return $this->entryType;
    }

    /**
     * @param string|null $entryType
     * @return FilterEntryModel
     */
    public function setEntryType(?string $entryType): self
    {
        $this->entryType = $entryType;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): self
    {
        $this->content = $content;
        return $this;
    }
}
