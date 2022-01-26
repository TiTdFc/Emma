<?php

namespace App\Entity;

use App\Traits\LocalTimestampableTrait;
use App\Utility\DateUtil;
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
    const TYPE_FOLDER = 'folder';

    /**
     * @deprecated
     */
    const TYPE_JOURNAL = 'journal';

    const CATEGORY_NOTES = 'notes';
    const CATEGORY_MEDICAL = 'medical';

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
     * @var User|null
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="entries")
     * @ORM\JoinColumn(name="participantId", nullable=true, referencedColumnName="participantId")
     */
    private $user;

    public function __construct(?User $user = null)
    {
        $this->user = $user;
        $this->timestampLocal = new DateTime();
        $this->timestampUtcOffset = DateUtil::formatAppTimezone($this->timestampLocal);
        $this->entryType = self::TYPE_NOTE;
        $this->action = self::ACTION_CREATE;
        $this->entryToken = '';
        $this->title = '';
        $this->content = '';
        $this->imageSaved = false;
        $this->folderEntryId = null;
        $this->folderToken = null;
        $this->frequency = 0;
        $this->templateId = 0;
        $this->folderSetId = 0;
        $this->isStatic = false;
    }

    public function getId(): ?int
    {
        return $this->entryId;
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

    /**
     * Changes the timestampLocal date to strip out the seconds.
     *
     * @return $this
     */
    public function removeSecondsFromTimestampLocal(): self
    {
        $this->timestampLocal = DateUtil::removeSecondsFromDate($this->timestampLocal);

        return $this;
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

    public function isFolder(): bool
    {
        return $this->entryType === self::TYPE_FOLDER;
    }

    public function isNote(): bool
    {
        return $this->entryType === self::TYPE_NOTE;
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
	
	public function getContent(): ?string
	{
		return $this->content;
	}
	
	public function setContent(?string $val): self
	{
		$this->content = $val;
		
		return $this;
	}
	
	public function getImageSaved(): bool
	{
		return $this->imageSaved;
	}
	
	public function setImageSaved(bool $val): self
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
	
	public function setFolderToken(?string $val): self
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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getFolderSetId(): ?int
    {
        return $this->folderSetId;
    }

    public function setFolderSetId(?int $folderSetId): self
    {
        $this->folderSetId = $folderSetId;
        return $this;
    }

    public function isStatic(): bool
    {
        return $this->isStatic;
    }

    public function setIsStatic(bool $isStatic): self
    {
        $this->isStatic = $isStatic;
        return $this;
    }

    public function getTemplateId(): ?int
    {
        return $this->templateId;
    }

    public function setTemplateId(?int $templateId): self
    {
        $this->templateId = $templateId;
        return $this;
    }

    public function isAssignedTo(User $user, bool $allowNull = true): bool
    {
        if (null === $this->user) {
            return $allowNull;
        }

        return $this->getUser()->getId() === $user->getId();
    }

    public function getNoteViewType(): string
    {
        switch ($this->entryToken)
        {
            case 'BE3D7B47-50CE-42F2-B97F-E325FF011DB0':
                return 'doctor_information';
            case '1B584326-1541-4D75-8D08-4E424D401C73':
                return 'medical_history';
            case '0AF67EC0-8A51-4FAD-B1ED-5E791FFFDF1C':
                return 'medical_conditions';
            case 'A94471A9-A6E2-4C62-98A5-46A16AADB812':
                return 'medication_list';
            case '828720CE-A732-490F-B181-257B18B96E43':
                return 'appointment_details';
        }

        return 'title_content';
    }

    /**
     * Creates a copy of this entry.
     * The timestampLocal is updated to now (when the method is called)
     */
    public function copy(): Entry
    {
        $when = new DateTime();

        $copy = clone $this;
        $copy->entryId = null;
        $copy->setTimestampLocal(new DateTime());
        $copy->setTimestampUtcOffset(DateUtil::formatAppTimezone($when));

        return $copy;
    }

    public function delete(): Entry
    {
        $copy = $this->copy();
        $copy->setAction(self::ACTION_DELETE);

        return $copy;
    }
}
