<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entry
 *
 * @ORM\Table(name="entries")
 * @ORM\Entity
 */
class Entry
{
    const ACTION_CREATE = 'create';
    const ACTION_EDIT = 'edit';
    const ACTION_DELETE = 'delete';

    const TYPE_NOTE = 'note';
    const TYPE_JOURNAL = 'journal';
    const TYPE_FOLDER = 'folder';

	/**
	* @var int
	*
	* @ORM\Column(name="entryId", type="integer", nullable=false)
	* @ORM\Id
	* @ORM\GeneratedValue(strategy="IDENTITY")
	*/
	private $entryId;
	
	public function getEntryId(): int
	{
		return $this->entryId;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="participantId", type="integer", nullable=false)
	 */
	private $participantId;
	
	public function getParticipantId(): int
	{
		return $this->participantId;
	}
	
	public function setParticipantId(int $val): self
	{
		$this->participantId = $val;
		
		return $this;
	}

    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="entries")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="entryToken", type="text", length=255, nullable=false)
	 */
	private $entryToken;
	
	public function getEntryToken(): string
	{
		return $this->entryToken;
	}
	
	public function setEntryToken(string $val): self
	{
		$this->entryToken = $val;
		
		return $this;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="action", type="text", length=255, nullable=false)
	 */
	private $action;
	
	public function getAction(): string
	{
		return $this->action;
	}
	
	public function setAction(string $val): self
	{
		$this->action = $val;
		
		return $this;
	}
	
	/**
	 * @var datetime
	 *
	 * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
	 */
	private $timestampLocal;

	public function getTimestampLocal(): DateTime
	{
		return $this->timestampLocal;
	}
	
	public function setTimestampLocal(DateTime $val): void
	{
		$this->timestampLocal = $val;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="timestamp_utcoffset", type="text", length=5, nullable=false)
	 */
	private $timestamp_utcoffset;
	
	public function get_timestamp_utcoffset(): string
	{
		return $this->timestamp_utcoffset;
	}
	
	public function set_timestamp_utcoffset(string $val): self
	{
		$this->timestamp_utcoffset = $val;
		
		return $this;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="entryType", type="text", length=255, nullable=false)
	 */
	private $entryType;
	
	public function getEntryType(): string
	{
		return $this->entryType;
	}
	
	public function setEntryType(string $val): self
	{
		$this->entryType = $val;
		
		return $this;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="title", type="text", length=65535, nullable=false)
	 */
	private $title;
	
	public function getTitle(): string
	{
		return $this->title;
	}
	
	public function setTitle(string $val): self
	{
		$this->title = $val;
		
		return $this;
	}
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="content", type="text", length=65535, nullable=false)
	 */
	private $content;
	
	public function getContent(): string
	{
		return $this->content;
	}
	
	public function setContent(string $val): self
	{
		$this->content = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="imageSaved", type="integer", nullable=false)
	 */
	private $imageSaved;
	
	public function getImageSaved(): int
	{
		return $this->imageSaved;
	}
	
	public function setImageSaved(int $val): self
	{
		$this->imageSaved = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="folderEntryId", type="integer", nullable=true)
	 */
	private $folderEntryId;
	
	public function getFolderEntryId(): ?int
	{
		return $this->folderEntryId;
	}
	
	public function setFolderEntryId(?int $val): self
	{
		$this->folderEntryId = $val;
		
		return $this;
	}
	
	/**
	 * @var int
	 *
	 * @ORM\Column(name="frequency", type="integer", nullable=true)
	 */
	private $frequency;
	
	public function getFrequency(): ?int
	{
		return $this->frequency;
	}
	
	public function setFrequency(?int $val): self
	{
		$this->frequency = $val;
		
		return $this;
	}

    public function getUser(): User
    {
        return $this->user;
    }
}
