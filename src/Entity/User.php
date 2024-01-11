<?php

namespace App\Entity;

use App\Repository\UserRepository;
use App\Utility\BloodPressure;
use App\Utility\Uuid;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use LogicException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @ORM\Entity(repositoryClass=UserRepository::class)
 */
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(name="participantId", type="integer")
     */
    private $id;

    /**
     * @ORM\Column(name="userName", type="string", length=180, unique=true)
     */
    private $username;

    /**
     * @var string|null
     *
     * @ORM\Column(name="studyId", type="string", length=255, nullable=true)
     */
    private $studyId;

    /**
     * @ORM\Column(type="json")
     */
    private $roles = [];

    /**
     * @var string The hashed password
     * @ORM\Column(type="string")
     */
    private $password;

    /**
     * @var int|null
     *
     * @ORM\Column(name="deactivated", type="integer", nullable=true)
     */
    private $deactivated;

    /**
     * @var string|null
     *
     * @ORM\Column(name="token", type="string", length=255, nullable=true)
     */
    private $token;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="registered_local", type="datetime", nullable=false)
     */
    private $registeredLocal;

    /**
     * @var string
     *
     * @ORM\Column(name="registered_utcoffset", type="string", length=5, nullable=false)
     */
    private $registeredUtcOffset;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="lastLogin_local", type="datetime", nullable=true)
     */
    private $lastLoginLocal;

    /**
     * @var string|null
     *
     * @ORM\Column(name="lastLogin_utcoffset", type="string", length=5, nullable=true)
     */
    private $lastLoginUtcOffset;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="lastUpdated_local", type="datetime", nullable=false)
     */
    private $lastUpdatedLocal;

    /**
     * @var string
     *
     * @ORM\Column(name="lastUpdated_utcoffset", type="string", length=5, nullable=false)
     */
    private $lastUpdatedUtcOffset;

    /**
     * @var string|null
     *
     * @ORM\Column(name="name", type="text", nullable=true)
     */
    private $name;

    /**
     * @var int|null
     *
     * @ORM\Column(name="participantType", type="integer", nullable=true)
     */
    private $participantType;

    /**
     * @var string|null
     *
     * @ORM\Column(name="email", type="text", nullable=true)
     */
    private $email;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alternateEmail", type="text", nullable=true)
     */
    private $alternateEmail;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="birthday", type="datetime", nullable=true)
     */
    private $birthday;

    /**
     * @var string|null
     *
     * @ORM\Column(name="medicalConditions", type="text", nullable=true)
     */
    private $medicalConditions;

    /**
     * @var string|null
     *
     * @ORM\Column(name="medications", type="text", nullable=true)
     */
    private $medications;

    /**
     * @var string|null
     *
     * @ORM\Column(name="allergies", type="text", nullable=true)
     */
    private $allergies;

    /**
     * @var string|null
     *
     * @ORM\Column(name="address", type="text", nullable=true)
     */
    private $address;

    /**
     * @var string|null
     *
     * @ORM\Column(name="homePhone", type="text", nullable=true)
     */
    private $homePhone;

    /**
     * @var string|null
     *
     * @ORM\Column(name="cellPhone", type="text", nullable=true)
     */
    private $cellPhone;

    /**
     * @var string|null
     *
     * @ORM\Column(name="doctorName", type="text", nullable=true)
     */
    private $doctorName;

    /**
     * @var string|null
     *
     * @ORM\Column(name="doctorPhone", type="text", nullable=true)
     */
    private $doctorPhone;

    /**
     * Alternate contact #1 name
     *
     * @var string|null
     *
     * @ORM\Column(name="alt1Name", type="text", nullable=true)
     */
    private $alt1Name;

    /**
     * Relationship to Alternate contact #1
     *
     * @var string|null
     *
     * @ORM\Column(name="alt1Relation", type="text", nullable=true)
     */
    private $alt1Relation;

    /**
     * Alternate contact #1 phone number
     *
     * @var string|null
     *
     * @ORM\Column(name="alt1Phone", type="text", nullable=true)
     */
    private $alt1Phone;

    /**
     * Alternate contact #1 alternate phone number
     *
     * @var string|null
     *
     * @ORM\Column(name="alt1AltPhone", type="text", nullable=true)
     */
    private $alt1AltPhone;

    /**
     * Alternate contact #1 email
     *
     * @var string|null
     *
     * @ORM\Column(name="alt1Email", type="text", nullable=true)
     */
    private $alt1Email;

    /**
     * Alternate contact #2 name
     *
     * @var string|null
     *
     * @ORM\Column(name="alt2Name", type="text", nullable=true)
     */
    private $alt2Name;

    /**
     * Relationship to alternate contact #2
     *
     * @var string|null
     *
     * @ORM\Column(name="alt2Relation", type="text", nullable=true)
     */
    private $alt2Relation;

    /**
     * Alternate contact #2 phone number
     *
     * @var string|null
     *
     * @ORM\Column(name="alt2Phone", type="text", nullable=true)
     */
    private $alt2Phone;

    /**
     * Alternate contact #2 alternate phone number
     *
     * @var string|null
     *
     * @ORM\Column(name="alt2AltPhone", type="text", nullable=true)
     */
    private $alt2AltPhone;

    /**
     * Alternate contact #2 email
     *
     * @var string|null
     *
     * @ORM\Column(name="alt2Email", type="text", nullable=true)
     */
    private $alt2Email;

    /**
     * @var string|null
     *
     * @ORM\Column(name="program", type="text", nullable=true)
     */
    private $program;

	/**
     * @var string|null
     *
	 * @ORM\Column(name="golPEX", type="text", nullable=true)
	 */
    private $golPEX;

	/**
     * @var string|null
     *
	 * @ORM\Column(name="golMEX", type="text", nullable=true)
	 */
	private $golMEX;
	
	/**
     * @var string|null
     *
	 * @ORM\Column(name="golWEX", type="text", nullable=true)
	 */
	private $golWEX;
	
	/**
     * @var string|null
     *
	* @ORM\Column(name="golCOGT", type="text", nullable=true)
	*/
	private $golCOGT;
	
	/**
	 * @var string|null
     *
	* @ORM\Column(name="golRATE", type="text", nullable=true)
	*/
	private $golRATE;
	
	/**
	 * @var string|null
	 *
	 * @ORM\Column(name="golERATE", type="text", nullable=true)
	 */
	private $golERATE;
	
	/**
     * @var string|null
     *
     * @ORM\Column(name="golWEIGHT", type="text", nullable=true)
     */
    private $golWeight;

    /**
     * @var string|null
     *
     * @ORM\Column(name="golBP", type="text", nullable=true)
     */
    private $golBloodPressure;

    /**
     * @var int|null
     *
     * @ORM\Column(name="davisId", type="integer", nullable=true)
     */
    private $davisId;

    /**
     * @var int|null
     *
     * @ORM\Column(name="pageNumber", type="integer", nullable=true)
     */
    private $pageNumber;

    private $page;

    /**
     * @var string|null
     *
     * @ORM\Column(name="mtet1", type="string", length="36", nullable=true)
     */
    private $mtet1;

    /**
     * @var string|null
     *
     * @ORM\Column(name="mtet2", type="string", length="36", nullable=true)
     */
    private $mtet2;

    /**
     * @var string|null
     *
     * @ORM\Column(name="mtet3", type="string", length="36", nullable=true)
     */
    private $mtet3;

    /**
     * @var string|null
     *
     * @ORM\Column(name="mtet4", type="string", length="36", nullable=true)
     */
    private $mtet4;

    /**
     * @var int|null
     */
    private $loginCount;

    /**
     * @var Event[]|Collection
     *
     * @ORM\OneToMany(targetEntity=Event::class, mappedBy="user")
     */
    private $events;

    /**
     * @var Event[]|Collection
     *
     * @ORM\OneToMany(targetEntity=Interaction::class, mappedBy="user")
     */
    private $interactions;

    /**
     * @var Entry[]|Collection
     *
     * @ORM\OneToMany(targetEntity=Entry::class, mappedBy="user")
     */
    private $entries;

    /**
     * @var SmarthomeEvent[]|Collection
     *
     * @ORM\OneToMany(targetEntity=SmarthomeEvent::class, mappedBy="user")
     */
    private $smarthomeEvents;

    /**
     * @var StaticEntries[]|Collection
     *
     * @ORM\OneToMany(targetEntity=StaticEntries::class, mappedBy="user")
     */
    private $staticEntries;

    /**
     * @var AppErrorRecord[]|Collection
     *
     * @ORM\OneToMany(targetEntity=AppErrorRecord::class, mappedBy="user")
     */
    private $appErrorRecords;

    public function __construct()
    {
        $this->events = new ArrayCollection();
        $this->interactions = new ArrayCollection();
        $this->entries = new ArrayCollection();
        $this->smarthomeEvents = new ArrayCollection();
        $this->staticEntries = new ArrayCollection();
        $this->appErrorRecords = new ArrayCollection();
        $this->mtet1 = Uuid::guidv4();
        $this->mtet2 = Uuid::guidv4();
        $this->mtet3 = Uuid::guidv4();
        $this->mtet4 = Uuid::guidv4();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @deprecated since Symfony 5.3, use getUserIdentifier instead
     */
    public function getUsername(): string
    {
        return (string) $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->getRoles());
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Returning a salt is only needed, if you are not using a modern
     * hashing algorithm (e.g. bcrypt or sodium) in your security.yaml.
     *
     * @see UserInterface
     */
    public function getSalt(): ?string
    {
        return null;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials()
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getStudyId(): ?string
    {
        return $this->studyId;
    }

    public function setStudyId(?string $studyId): self
    {
        $this->studyId = $studyId;
        return $this;
    }

    public function getAlternateEmail(): ?string
    {
        return $this->alternateEmail;
    }

    public function setAlternateEmail(?string $alternateEmail): self
    {
        $this->alternateEmail = $alternateEmail;
        return $this;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;
        return $this;
    }

    public function getRegisteredLocal(): DateTime
    {
        return $this->registeredLocal;
    }

    public function setRegisteredLocal(?DateTime $registeredLocal): self
    {
        $this->registeredLocal = $registeredLocal;
        return $this;
    }

    public function getRegisteredUtcOffset(): string
    {
        return $this->registeredUtcOffset;
    }

    public function setRegisteredUtcOffset(string $registeredUtcOffset): self
    {
        $this->registeredUtcOffset = $registeredUtcOffset;
        return $this;
    }

    public function getLastLoginLocal(): ?DateTime
    {
        return $this->lastLoginLocal;
    }

    public function setLastLoginLocal(?DateTime $lastLoginLocal): void
    {
        $this->lastLoginLocal = $lastLoginLocal;
    }

    public function getLastLoginUtcOffset(): ?string
    {
        return $this->lastLoginUtcOffset;
    }

    public function setLastLoginUtcOffset(?string $lastLoginUtcOffset): self
    {
        $this->lastLoginUtcOffset = $lastLoginUtcOffset;
        return $this;
    }

    public function getLastUpdatedLocal(): DateTime
    {
        return $this->lastUpdatedLocal;
    }

    public function setLastUpdatedLocal(DateTime $lastUpdatedLocal): self
    {
        $this->lastUpdatedLocal = $lastUpdatedLocal;
        return $this;
    }

    public function getLastUpdatedUtcOffset(): string
    {
        return $this->lastUpdatedUtcOffset;
    }

    public function setLastUpdatedUtcOffset(string $lastUpdatedUtcOffset): self
    {
        $this->lastUpdatedUtcOffset = $lastUpdatedUtcOffset;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getParticipantType(): ?int
    {
        return $this->participantType;
    }

    public function setParticipantType(?int $participantType): self
    {
        $this->participantType = $participantType;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getBirthday(): ?DateTime
    {
        return $this->birthday;
    }

    public function setBirthday(?DateTime $birthday): self
    {
        $this->birthday = $birthday;
        return $this;
    }

    public function getMedicalConditions(): ?string
    {
        return $this->medicalConditions;
    }

    public function setMedicalConditions(?string $medicalConditions): self
    {
        $this->medicalConditions = $medicalConditions;
        return $this;
    }

    public function getMedications(): ?string
    {
        return $this->medications;
    }

    public function setMedications(?string $medications): self
    {
        $this->medications = $medications;
        return $this;
    }

    public function getAllergies(): ?string
    {
        return $this->allergies;
    }

    public function setAllergies(?string $allergies): self
    {
        $this->allergies = $allergies;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function getHomePhone(): ?string
    {
        return $this->homePhone;
    }

    public function setHomePhone(?string $homePhone): self
    {
        $this->homePhone = $homePhone;
        return $this;
    }

    public function getCellPhone(): ?string
    {
        return $this->cellPhone;
    }

    public function setCellPhone(?string $cellPhone): self
    {
        $this->cellPhone = $cellPhone;
        return $this;
    }

    public function getDoctorName(): ?string
    {
        return $this->doctorName;
    }

    public function setDoctorName(?string $doctorName): self
    {
        $this->doctorName = $doctorName;
        return $this;
    }

    public function getDoctorPhone(): ?string
    {
        return $this->doctorPhone;
    }

    public function setDoctorPhone(?string $doctorPhone): self
    {
        $this->doctorPhone = $doctorPhone;
        return $this;
    }

    public function getAlt1Name(): ?string
    {
        return $this->alt1Name;
    }

    public function setAlt1Name(?string $alt1Name): self
    {
        $this->alt1Name = $alt1Name;
        return $this;
    }

    public function getAlt1Relation(): ?string
    {
        return $this->alt1Relation;
    }

    public function setAlt1Relation(?string $alt1Relation): self
    {
        $this->alt1Relation = $alt1Relation;
        return $this;
    }

    public function getAlt1Phone(): ?string
    {
        return $this->alt1Phone;
    }

    public function setAlt1Phone(?string $alt1Phone): self
    {
        $this->alt1Phone = $alt1Phone;
        return $this;
    }

    public function getAlt1AltPhone(): ?string
    {
        return $this->alt1AltPhone;
    }

    public function setAlt1AltPhone(?string $alt1AltPhone): self
    {
        $this->alt1AltPhone = $alt1AltPhone;
        return $this;
    }

    public function getAlt1Email(): ?string
    {
        return $this->alt1Email;
    }

    public function setAlt1Email(?string $alt1Email): self
    {
        $this->alt1Email = $alt1Email;
        return $this;
    }

    public function getAlt2Name(): ?string
    {
        return $this->alt2Name;
    }

    public function setAlt2Name(?string $alt2Name): self
    {
        $this->alt2Name = $alt2Name;
        return $this;
    }

    public function getAlt2Relation(): ?string
    {
        return $this->alt2Relation;
    }

    public function setAlt2Relation(?string $alt2Relation): self
    {
        $this->alt2Relation = $alt2Relation;
        return $this;
    }

    public function getAlt2Phone(): ?string
    {
        return $this->alt2Phone;
    }

    public function setAlt2Phone(?string $alt2Phone): self
    {
        $this->alt2Phone = $alt2Phone;
        return $this;
    }

    public function getAlt2AltPhone(): ?string
    {
        return $this->alt2AltPhone;
    }

    public function setAlt2AltPhone(?string $alt2AltPhone): self
    {
        $this->alt2AltPhone = $alt2AltPhone;
        return $this;
    }

    public function getAlt2Email(): ?string
    {
        return $this->alt2Email;
    }

    public function setAlt2Email(?string $alt2Email): self
    {
        $this->alt2Email = $alt2Email;
        return $this;
    }

    public function getProgram(): ?string
    {
        return $this->program;
    }

    public function setProgram(?string $program): self
    {
        $this->program = $program;
        return $this;
    }

	public function getGolPEX(): ?string
    {
		return $this->golPEX;
	}

	public function setGolPEX(?string $golPEX): self
    {
		$this->golPEX = $golPEX;
        return $this;
	}

	public function getGolMEX(): ?string
    {
		return $this->golMEX;
	}

	public function setGolMEX(?string $golMEX): self
    {
		$this->golMEX = $golMEX;
        return $this;
	}

	public function getGolWEX(): ?string
    {
		return $this->golWEX;
	}

	public function setGolWEX(?string $golWEX): self
    {
		$this->golWEX = $golWEX;
        return $this;
	}
	
	public function getGolCOGT(): ?string
	{
		return $this->golCOGT;
	}

    public function getCognitiveTestingGoal(): ?float
    {
        if (null === $this->golCOGT) {
            return null;
        }

        if ('' === $this->golCOGT) {
            return null;
        }

        return floatval($this->golCOGT);
    }

	public function setGolCOGT(?string $value): self
	{
		$this->golCOGT = $value;
        return $this;
	}
	
	public function getGolRATE(): ?string
	{
		return $this->golRATE;
	}

    public function getGoalHealth(): ?string
    {
        return $this->golRATE;
    }

    public function getGoalHealthFormatted(): ?string
    {
        if (null === $this->golRATE) {
            return null;
        }

        switch ($this->golRATE) {
            case "0":
                return "Alertness";
            case "1":
                return "Eating";
            case "2":
                return "Fatigue";
            case "3":
                return "Pain";
            case "4":
                return "Other";
        }

        return null;
    }
	
	public function setGolRATE(?string $value): self
	{
		$this->golRATE = $value;
		
		return $this;
	}
	
	public function getGolERATE(): ?string
	{
		return $this->golERATE;
	}

    public function getGoalEmotion(): ?string
    {
        return $this->golERATE;
    }

    public function getGoalEmotionFormatted(): ?string
    {
        if (null === $this->golERATE) {
            return null;
        }

        switch ($this->golERATE) {
            case "0":
                return "Motivation";
            case "1":
                return "Optimism";
            case "2":
                return "Distress";
            case "3":
                return "Loneliness";
            case "4":
                return "Other";
        }

        return null;
    }
	
	public function setGolERATE(?string $value): self
	{
		$this->golERATE = $value;
		
		return $this;
	}
	
	public function getPhysicalExerciseGoal(): float
    {
        if (is_null($this->golPEX)) {
            return 0.0;
        }

        return floatval($this->golPEX);
    }

    public function setWeightGoal(?float $value): self
    {
        if (null === $value) {
            $this->golWeight = $value;
        } else {
            $this->golWeight = "$value";
        }

        return $this;
    }

    public function getGolWeight(): ?string
    {
        return $this->golWeight;
    }

    public function getWeightGoal(): float
    {
        if (null === $this->golWeight) {
            return 0;
        }

        return floatval($this->golWeight);
    }

    public function getGolBP(): ?string
    {
        return $this->golBloodPressure;
    }

    public function getBloodPressureGoal(): BloodPressure
    {
        if (null == $this->golBloodPressure) {
            return new BloodPressure(0, 0);
        }

        $data = json_decode($this->golBloodPressure, true);

        $systolic = $data['s'];
        $diastolic = $data['d'];

        return new BloodPressure($systolic, $diastolic);
    }

    public function setBloodPressureGoalRaw(?string $value): self
    {
        $this->golBloodPressure = $value;
        return $this;
    }

    public function setPhysicalExerciseGoal(?float $physicalExerciseGoal): self
    {
        $this->golPEX = $physicalExerciseGoal;
        return $this;
    }

    /**
     * @deprecated Use getCognitiveExerciseGoal. Same thing, just a name change.
     */
    public function getMentalExerciseGoal(): float
    {
        if (is_null($this->golMEX)) {
            return 0.0;
        }

        return floatval($this->golMEX);
    }

    public function getCognitiveExerciseGoal(): float
    {
        if (is_null($this->golMEX)) {
            return 0.0;
        }

        return floatval($this->golMEX);
    }

    public function setMentalExerciseGoal(?float $mentalExerciseGoal): self
    {
        $this->golMEX = $mentalExerciseGoal;
        return $this;
    }

    public function getWellbeingExerciseGoal(): float
    {
        if (is_null($this->golWEX)) {
            return 0.0;
        }

        return floatval($this->golWEX);
    }

    public function setWellbeingExerciseGoal(?float $wellbeingExerciseGoal): self
    {
        $this->golWEX = $wellbeingExerciseGoal;
        return $this;
    }

    public function getCognitiveGoal(): float
    {
        if (null === $this->golCOGT) {
            return 0.0;
        }

        return floatval($this->golCOGT);
    }

    /**
     * @return Event[]|Collection
     */
    public function getEvents()
    {
        return $this->events;
    }

    /**
     * @return Interaction[]|Collection
     */
    public function getInteractions()
    {
        return $this->interactions;
    }

    /**
     * @return Entry[]|Collection
     */
    public function getEntries()
    {
        return $this->entries;
    }

    public function getDavisId(): ?int
    {
        return $this->davisId;
    }

    public function setDavisId(?int $davisId): self
    {
        $this->davisId = $davisId;
        return $this;
    }
	
	public function getMtet1(): ?string
	{
		return $this->mtet1;
	}
	
	public function getMtet2(): ?string
	{
		return $this->mtet2;
	}
	
	public function getMtet3(): ?string
	{
		return $this->mtet3;
	}
	
	public function getMtet4(): ?string
	{
		return $this->mtet4;
	}

	public function setMtet1(?string $val): self
	{
		$this->mtet1 = $val;
		return $this;
	}
	
	public function setMtet2(?string $val): self
	{
		$this->mtet2 = $val;
		return $this;
	}
	
	public function setMtet3(?string $val): self
	{
		$this->mtet3 = $val;
		return $this;
	}
	
	public function setMtet4(?string $val): self
	{
		$this->mtet4 = $val;
		return $this;
	}

    public function getMedicationCategories(): array
    {
        return [
            $this->mtet1 => 0,
            $this->mtet2 => 1,
            $this->mtet3 => 2,
            $this->mtet4 => 3
        ];
    }

    /**
     * @return int|null
     */
    public function getDeactivated(): ?int
    {
        return $this->deactivated;
    }

    /**
     * @param int|null $deactivated
     */
    public function setDeactivated(?int $deactivated): void
    {
        $this->deactivated = $deactivated;
    }
    
    public function isEmmaProgram(): bool
    {
        return $this->program === 'emma';
    }

    public function isDavisProgram(): bool
    {
        return $this->program === 'davis';
    }

    public function setGoal(string $goalType, string $goalValue)
    {
        switch ($goalType) {
            case 'physical_exercise';
                $this->golPEX = $goalValue;
                return;
            case 'cognitive_exercise':
                $this->golMEX = $goalValue;
                return;
            case 'wellbeing_exercise':
                $this->golWEX = $goalValue;
                return;
            case 'weight':
                $this->golWeight = $goalValue;
                return;
        }

        throw new LogicException("Unsupported goal type '$goalType'");
    }


    public function getLoginCount($doctrine): ?int
    {
        if (!$this->loginCount) {

            $accessLogRepo = $doctrine->getRepository(AccessLog::class);
            $accessLogs = $accessLogRepo->findBy(array('userId' => $this->getId()));

            $this->loginCount = count($accessLogs);
        }

        return $this->loginCount;
    }

    /**
     * Compares users by id. If either id is null, false is always returned.
     * Otherwise, if the ids are the same, true is returned.
     *
     * @param User $user
     * @return bool
     */
    public function hasSameId(User $user): bool
    {
        if (null === $this->id) {
            return false;
        }

        if (null === $user->id) {
            return false;
        }

        return $this->id === $user->id;
    }

    /**
     * @return int|null
     */
    public function getPageNumber(): ?int
    {
        return $this->pageNumber;
    }

    /**
     * @param int|null $pageNumber
     */
    public function setPageNumber(?int $pageNumber): void
    {
        $this->pageNumber = $pageNumber;
    }

    /**
     * @return mixed
     */
    public function getPage($doctrine)
    {
        if ($this->page) {
            return $this->page;
        }

        if (!$this->pageNumber) {
            return null;
        }

        $repository = $doctrine->getRepository(Page::class);
        $this->page = $repository->findOneBy(array('id' => $this->getPageNumber()));

        return $this->page;
    }

}
