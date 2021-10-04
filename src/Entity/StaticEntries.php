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
    /**
     * @ORM\Column(name="entryId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $entryId;

    /**
     * @ORM\Column(name="participantId", type="integer", nullable=false)
     */
    private $participantId;

    /**
     * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
     */
    private $timestampLocal;

    /**
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    private $timestampUtcoffset;

    /**
     * @ORM\Column(name="entryToken", type="string", length=255, nullable=false)
     */
    private $entryToken;

    /**
     * @ORM\Column(name="entryType", type="text", nullable=false)
     */
    private $entryType;

    /**
     * @ORM\Column(name="action", type="text", nullable=true)
     */
    private $action;

    /**
     * @ORM\Column(name="title", type="text", nullable=true)
     */
    private $title;

    /**
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    private $content;

    /**
     * @ORM\Column(name="imageSaved", type="integer", nullable=false)
     */
    private $imageSaved;

    /**
     * @ORM\Column(name="folderEntryId", type="integer", nullable=true)
     */
    private $folderEntryId;

    /**
     * @ORM\Column(name="frequency", type="integer", nullable=true)
     */
    private $frequency;

    /**
     * @ORM\Column(name="templateId", type="integer", nullable=true)
     */
    private $templateId;

    /**
     * @ORM\Column(name="folderSetId", type="integer", nullable=true)
     */
    private $folderSetId;

    /**
     * @ORM\Column(name="isStatic", type="integer", nullable=false)
     */
    private $isStatic;

//    /**
//     * @ORM\OneToMany(targetEntity=Interaction::class, mappedBy="staticEntry")
//     */
//    private $interactions;

    public function __construct()
    {
//        $this->interactions = new ArrayCollection();
    }


    /**
     * @return mixed
     */
    public function getEntryId()
    {
        return $this->entryId;
    }

    /**
     * @param mixed $entryId
     */
    public function setEntryId($entryId): void
    {
        $this->entryId = $entryId;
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
    public function getEntryToken()
    {
        return $this->entryToken;
    }

    /**
     * @param mixed $entryToken
     */
    public function setEntryToken($entryToken): void
    {
        $this->entryToken = $entryToken;
    }

    /**
     * @return mixed
     */
    public function getEntryType()
    {
        return $this->entryType;
    }

    /**
     * @param mixed $entryType
     */
    public function setEntryType($entryType): void
    {
        $this->entryType = $entryType;
    }

    /**
     * @return mixed
     */
    public function getAction()
    {
        return $this->action;
    }

    /**
     * @param mixed $action
     */
    public function setAction($action): void
    {
        $this->action = $action;
    }

    /**
     * @return mixed
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param mixed $title
     */
    public function setTitle($title): void
    {
        $this->title = $title;
    }

    /**
     * @return mixed
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * @param mixed $content
     */
    public function setContent($content): void
    {
        $this->content = $content;
    }

    /**
     * @return mixed
     */
    public function getImageSaved()
    {
        return $this->imageSaved;
    }

    /**
     * @param mixed $imageSaved
     */
    public function setImageSaved($imageSaved): void
    {
        $this->imageSaved = $imageSaved;
    }

    /**
     * @return mixed
     */
    public function getFolderEntryId()
    {
        return $this->folderEntryId;
    }

    /**
     * @param mixed $folderEntryId
     */
    public function setFolderEntryId($folderEntryId): void
    {
        $this->folderEntryId = $folderEntryId;
    }

    /**
     * @return mixed
     */
    public function getFrequency()
    {
        return $this->frequency;
    }

    /**
     * @param mixed $frequency
     */
    public function setFrequency($frequency): void
    {
        $this->frequency = $frequency;
    }

    /**
     * @return mixed
     */
    public function getTemplateId()
    {
        return $this->templateId;
    }

    /**
     * @param mixed $templateId
     */
    public function setTemplateId($templateId): void
    {
        $this->templateId = $templateId;
    }

    /**
     * @return mixed
     */
    public function getFolderSetId()
    {
        return $this->folderSetId;
    }

    /**
     * @param mixed $folderSetId
     */
    public function setFolderSetId($folderSetId): void
    {
        $this->folderSetId = $folderSetId;
    }

    /**
     * @return mixed
     */
    public function getIsStatic()
    {
        return $this->isStatic;
    }

    /**
     * @param mixed $isStatic
     */
    public function setIsStatic($isStatic): void
    {
        $this->isStatic = $isStatic;
    }

//    /**
//     * @return Collection|Interaction[]
//     */
//    public function getInteractions(): Collection
//    {
//        return $this->interactions;
//    }
//
//    public function addInteraction(Interaction $interaction): self
//    {
//        if (!$this->interactions->contains($interaction)) {
//            $this->interactions[] = $interaction;
//            $interaction->setStaticEntry($this);
//        }
//
//        return $this;
//    }
//
//    public function removeInteraction(Interaction $interaction): self
//    {
//        if ($this->interactions->removeElement($interaction)) {
//            // set the owning side to null (unless already changed)
//            if ($interaction->getStaticEntry() === $this) {
//                $interaction->setStaticEntry(null);
//            }
//        }
//
//        return $this;
//    }

}