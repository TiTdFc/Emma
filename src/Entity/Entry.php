<?php

namespace App\Entity;

use App\Traits\LocalTimestampableTrait;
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
    use LocalTimestampableTrait;

    const ACTION_CREATE = 'create';
    const ACTION_EDIT = 'edit';
    const ACTION_DELETE = 'delete';

    const TYPE_NOTE = 'note';
    const TYPE_JOURNAL = 'journal';
    const TYPE_FOLDER = 'folder';

	/**
	* @var int|null
	*
	* @ORM\Column(name="entryId", type="integer", nullable=false)
	* @ORM\Id
	* @ORM\GeneratedValue(strategy="IDENTITY")
	*/
	private $entryId;

    /**
     * @var string
     *
     * @ORM\Column(name="entryToken", type="string", length=255, nullable=false)
     */
    private $entryToken;

    /**
     * @var string
     *
     * @ORM\Column(name="action", type="text", nullable=true)
     */
    private $action;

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
     * @ORM\Column(name="entryType", type="text", nullable=false)
     */
    private $entryType;

    /**
     * @var string|null
     *
     * @ORM\Column(name="title", type="text", nullable=true)
     */
    private $title;

    /**
     * @var string|null
     *
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    private $content;

    /**
     * @var bool
     *
     * @ORM\Column(name="imageSaved", type="boolean", nullable=false, options={"unsigned"=true})
     */
    private $imageSaved;

    /**
     * @var int|null
     *
     * @ORM\Column(name="frequency", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $frequency;
	
	/**
	 * @var int|null
	 *
	 * @ORM\Column(name="folderEntryId", type="integer", nullable=true, options={"unsigned"=true})
	 */
	private $folderEntryId;

	/**
	 * @var string|null
	 *
	 * @ORM\Column(name="folderToken", type="text", nullable=true)
	 */
	private $folderToken;
	
	/**
     * @var int|null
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
     * @var int|null
     *
     * @ORM\Column(name="templateId", type="integer",  nullable=true, options={"unsigned"=true})
     */
    private $templateId;

    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="entries")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function getEntryId(): ?int
	{
		return $this->entryId;
	}

    public function getToken(): string
    {
        return $this->entryToken;
    }

	public function getEntryToken(): string
	{
		return $this->entryToken;
	}
	
	public function setEntryToken(string $val): self
	{
		$this->entryToken = $val;
		
		return $this;
	}
	
	public function getAction(): string
	{
		return $this->action;
	}
	
	public function setAction(string $val): self
	{
		$this->action = $val;
		return $this;
	}

	public function getTimestampLocal(): DateTime
	{
		return $this->timestampLocal;
	}
	
	public function setTimestampLocal(DateTime $val): void
	{
		$this->timestampLocal = $val;
	}
	
	public function getTimestampUtcOffset(): string
	{
		return $this->timestampUtcOffset;
	}
	
	public function setTimestampUtcOffset(string $val): self
	{
		$this->timestampUtcOffset = $val;
		return $this;
	}
	
	public function getEntryType(): string
	{
		return $this->entryType;
	}
	
	public function setEntryType(string $val): self
	{
		$this->entryType = $val;
		
		return $this;
	}
	
	public function getTitle(): string
	{
		return $this->title;
	}
	
	public function setTitle(string $val): self
	{
		$this->title = $val;
		return $this;
	}
	
	public function getContent(): string
	{
		return $this->content;
	}
	
	public function setContent(string $val): self
	{
		$this->content = $val;
		
		return $this;
	}
	
	public function getImageSaved(): int
	{
		return $this->imageSaved;
	}
	
	public function setImageSaved(int $val): self
	{
		$this->imageSaved = $val;
		
		return $this;
	}
	
	public function getFolderEntryId(): ?int
	{
		return $this->folderEntryId;
	}
	
	public function setFolderEntryId(?int $val): self
	{
		$this->folderEntryId = $val;
		
		return $this;
	}
	
	public function getFolderToken(): ?string
	{
		return $this->folderToken;
	}
	
	public function setFolderToken(string $val): self
	{
		$this->folderToken = $val;
		
		return $this;
	}
	
	public function getFrequency(): ?int
	{
		return $this->frequency;
	}
	
	public function setFrequency(?int $val): self
	{
		$this->frequency = $val;
		return $this;
	}

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }
}
