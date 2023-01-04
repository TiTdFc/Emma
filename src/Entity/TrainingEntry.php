<?php

namespace App\Entity;

use App\Traits\LocalTimestampableTrait;
use App\Utility\DateUtil;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entry
 *
 * @ORM\Table(name="training_entries")
 * @ORM\Entity
 */
class TrainingEntry
{
    use LocalTimestampableTrait;

	/**
	* @var int
	*
	* @ORM\Column(name="entryId", type="integer", nullable=false)
	* @ORM\Id
	* @ORM\GeneratedValue(strategy="IDENTITY")
	*/
	private $entryId;

    /**
     * @var datetime
     *
     * @ORM\Column(name="timestamp_local", type="time", nullable=false)
     */
    private $timestamp_local;
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="entryToken", type="text", length=255, nullable=false)
	 */
	private $entryToken;
	
	/**
	 * @var string
	 *
	 * @ORM\Column(name="action", type="text", length=255, nullable=false)
	 */
	private $action;

    /**
     * @var string
     *
     * @ORM\Column(name="timestamp_utcoffset", type="text", length=5, nullable=false)
     */
    private $timestamp_utcoffset;

    /**
     * @var string
     *
     * @ORM\Column(name="entryType", type="text", length=255, nullable=false)
     */
    private $entryType;

    /**
     * @var int
     *
     * @ORM\Column(name="imageSaved", type="integer", nullable=false)
     */
    private $imageSaved;

    /**
     * @var string
     *
     * @ORM\Column(name="content", type="text", length=65535, nullable=false)
     */
    private $content;

    /**
     * @var int
     *
     * @ORM\Column(name="frequency", type="integer", nullable=true)
     */
    private $frequency;

    /**
     * @var int
     *
     * @ORM\Column(name="folderEntryId", type="integer", nullable=true)
     */
    private $folderEntryId;

    /**
     * @var string|null
     *
     * @ORM\Column(name="folderToken", type="text", nullable=true)
     */
    private $folderToken;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="text", length=65535, nullable=false)
     */
    private $title;

    /**
     * @var bool
     *
     * @ORM\Column(name="isStatic", type="boolean", nullable=false)
     */
    private $isStatic;

    /**
     * @var int|null
     *
     * @ORM\Column(name="templateId", type="integer",  nullable=true)
     */
    private $templateId;

    /**
     * @var int|null
     *
     * @ORM\Column(name="folderSetId", type="integer", nullable=true)
     */
    private $folderSetId;

    /**
     * @var User|null
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="entries")
     * @ORM\JoinColumn(name="participantId", nullable=true, referencedColumnName="participantId")
     */
    private $user;

    public function __construct()
    {
        $this->user = null;
        $this->timestamp_local = new DateTime();
        $this->timestamp_utcoffset = DateUtil::formatAppTimezone($this->timestamp_local);
        $this->entryType = Entry::TYPE_NOTE;
        $this->action = Entry::ACTION_CREATE;
        $this->entryToken = '';
        $this->title = '';
        $this->content = '';
        $this->imageSaved = false;
        $this->frequency = 0;
        $this->folderEntryId = 1;
        $this->isStatic = false;
        $this->templateId = null;
        $this->folderSetId = null;
    }

    public function getEntryId(): int
    {
        return $this->entryId;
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

    public function getEntryToken(): string
    {
        return $this->entryToken;
    }

    public function setEntryToken(string $val): self
    {
        $this->entryToken = $val;

        return $this;
    }
	
	public function get_timestamp_local(): DateTime
	{
		return $this->timestamp_local;
	}
	
	public function set_timestamp_local(DateTime $val): void
	{
		$this->timestamp_local = $val;
	}
	
	public function get_timestamp_utcoffset(): string
	{
		return $this->timestamp_utcoffset;
	}
	
	public function set_timestamp_utcoffset(string $val): self
	{
		$this->timestamp_utcoffset = $val;
		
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
	
	public function getFrequency(): ?int
	{
		return $this->frequency;
	}
	
	public function setFrequency(?int $val): self
	{
		$this->frequency = $val;
		
		return $this;
	}

    public function getFolderToken(): ?string
    {
        return $this->folderToken;
    }

    public function setFolderToken(?string $folderToken): void
    {
        $this->folderToken = $folderToken;
    }

    public function getToken(): string
    {
        return $this->entryToken;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user)
    {
        $this->user = $user;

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

    public function isStatic(): bool
    {
        return $this->isStatic;
    }

    public function setIsStatic(bool $value): self
    {
        $this->isStatic = $value;
        return $this;
    }

    public function getTimestampLocal(): DateTime
    {
        return $this->timestamp_local;
    }

    public function setTimestampLocal(DateTime $val): void
    {
        $this->timestamp_local = $val;
    }

    public function getTimestampUtcOffset(): string
    {
        return $this->timestamp_utcoffset;
    }

    public function setTimestampUtcOffset(string $val): self
    {
        $this->timestamp_utcoffset = $val;
        return $this;
    }

    public function copy(): self
    {
        $when = new DateTime();

        $copy = clone $this;
        $copy->entryId = null;
        $copy->set_timestamp_local($when);
        $copy->set_timestamp_utcoffset(DateUtil::formatAppTimezone($when));

        return $copy;
    }

    public function edit(): self
    {
        $copy = $this->copy();
        $copy->action = Event::ACTION_EDIT;

        return $copy;
    }

    public function delete(): self
    {
        $copy = $this->copy();
        $copy->action = Event::ACTION_DELETE;

        return $copy;
    }

    public function getTemplateId(): ?int
    {
        return $this->templateId;
    }

    public function setTemplateId(?int $templateId): void
    {
        $this->templateId = $templateId;
    }

    public function getFolderSetId(): ?int
    {
        return $this->folderSetId;
    }

    public function setFolderSetId(?int $folderSetId): void
    {
        $this->folderSetId = $folderSetId;
    }
}
