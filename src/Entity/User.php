<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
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
     * @ORM\Column(type="json")
     */
    private $roles = [];

    /**
     * @var string The hashed password
     * @ORM\Column(type="string")
     */
    private $password;

    /**
     * @ORM\Column(name="token", type="string", length=255, nullable=true)
     */
    private $token;

    /**
     * @ORM\Column(name="registered_local", type="datetime", nullable=false)
     */
    private $registeredLocal;

    /**
     * @ORM\Column(name="registered_utcoffset", type="string", length=5, nullable=false)
     */
    private $registeredUtcoffset;

    /**
     * @ORM\Column(name="lastLogin_local", type="datetime", nullable=true)
     */
    private $lastLoginLocal;

    /**
     * @ORM\Column(name="lastLogin_utcoffset", type="string", length=5, nullable=true)
     */
    private $lastLoginUtcoffset;

    /**
     * @ORM\Column(name="lastUpdated_local", type="datetime", nullable=false)
     */
    private $lastUpdatedLocal;

    /**
     * @ORM\Column(name="lastUpdated_utcoffset", type="string", length=5, nullable=false)
     */
    private $lastUpdatedUtcoffset;

    /**
     * @ORM\Column(name="name", type="text", nullable=true)
     */
    private $name;

    /**
     * @ORM\Column(name="participantType", type="integer", nullable=true)
     */
    private $participantType;

    /**
     * @ORM\Column(name="email", type="text", nullable=true)
     */
    private $email;

    /**
     * @ORM\Column(name="birthday", type="datetime", nullable=true)
     */
    private $birthday;

    //@todo - if text doesn't work, use string
    /**
     * @ORM\Column(name="medicalConditions", type="text", nullable=true)
     */
    private $medicalConditions;

    /**
     * @ORM\Column(name="medications", type="text", nullable=true)
     */
    private $medications;

    /**
     * @ORM\Column(name="allergies", type="text", nullable=true)
     */
    private $allergies;

    /**
     * @ORM\Column(name="address", type="text", nullable=true)
     */
    private $address;

    /**
     * @ORM\Column(name="homePhone", type="text", nullable=true)
     */
    private $homePhone;

    /**
     * @ORM\Column(name="cellPhone", type="text", nullable=true)
     */
    private $cellPhone;

    /**
     * @ORM\Column(name="doctorName", type="text", nullable=true)
     */
    private $doctorName;

    /**
     * @ORM\Column(name="doctorPhone", type="text", nullable=true)
     */
    private $doctorPhone;

    /**
     * @ORM\Column(name="alt1Name", type="text", nullable=true)
     */
    private $alt1Name;

    /**
     * @ORM\Column(name="alt1Relation", type="text", nullable=true)
     */
    private $alt1Relation;

    /**
     * @ORM\Column(name="alt1Phone", type="text", nullable=true)
     */
    private $alt1Phone;

    /**
     * @ORM\Column(name="alt1AltPhone", type="text", nullable=true)
     */
    private $alt1AltPhone;

    /**
     * @ORM\Column(name="alt2Name", type="text", nullable=true)
     */
    private $alt2Name;

    /**
     * @ORM\Column(name="alt2Relation", type="text", nullable=true)
     */
    private $alt2Relation;

    /**
     * @ORM\Column(name="alt2Phone", type="text", nullable=true)
     */
    private $alt2Phone;

    /**
     * @ORM\Column(name="alt2AltPhone", type="text", nullable=true)
     */
    private $alt2AltPhone;

    /**
     * @ORM\Column(name="program", type="text", nullable=true)
     */
    private $program;

	/**
	 * @ORM\Column(name="golPEX", type="text", nullable=true)
	 */
    private $golPEX;

	/**
	 * @ORM\Column(name="golMEX", type="text", nullable=true)
	 */
	private $golMEX;
	
	/**
	 * @ORM\Column(name="golWEX", type="text", nullable=true)
	 */
	private $golWEX;
	
	/**
	* @ORM\Column(name="golWEIGHT", type="text", nullable=true)
	*/
	private $golWEIGHT;
	
	/**
	* @ORM\Column(name="golBP", type="text", nullable=true)
	*/
	private $golBP;
	
	/**
	* @ORM\Column(name="golCOGT", type="text", nullable=true)
	*/
	private $golCOGT;
	
	/**
	* @ORM\Column(name="golRATE", type="text", nullable=true)
	*/
	private $golRATE;

	/**
     * @ORM\Column(name="davisId", type="integer", nullable=true)
     */
    private $davisId;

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
	 * @ORM\Column(name="mtet1", type="text", nullable=true)
	 */
	private $mtet1;
	
	/**
	 * @ORM\Column(name="mtet2", type="text", nullable=true)
	 */
	private $mtet2;
	
	/**
	 * @ORM\Column(name="mtet3", type="text", nullable=true)
	 */
	private $mtet3;
	
	/**
	 * @ORM\Column(name="mtet4", type="text", nullable=true)
	 */
	private $mtet4;
	
	
	/**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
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

    /**
     * @return mixed
     */
    public function getToken()
    {
        return $this->token;
    }

    /**
     * @param mixed $token
     */
    public function setToken($token): void
    {
        $this->token = $token;
    }

    /**
     * @return mixed
     */
    public function getRegisteredLocal()
    {
        return $this->registeredLocal;
    }

    /**
     * @param mixed $registeredLocal
     */
    public function setRegisteredLocal($registeredLocal): void
    {
        $this->registeredLocal = $registeredLocal;
    }

    /**
     * @return mixed
     */
    public function getRegisteredUtcoffset()
    {
        return $this->registeredUtcoffset;
    }

    /**
     * @param mixed $registeredUtcoffset
     */
    public function setRegisteredUtcoffset($registeredUtcoffset): void
    {
        $this->registeredUtcoffset = $registeredUtcoffset;
    }

    /**
     * @return mixed
     */
    public function getLastLoginLocal()
    {
        return $this->lastLoginLocal;
    }

    /**
     * @param mixed $lastLoginLocal
     */
    public function setLastLoginLocal($lastLoginLocal): void
    {
        $this->lastLoginLocal = $lastLoginLocal;
    }

    /**
     * @return mixed
     */
    public function getLastLoginUtcoffset()
    {
        return $this->lastLoginUtcoffset;
    }

    /**
     * @param mixed $lastLoginUtcoffset
     */
    public function setLastLoginUtcoffset($lastLoginUtcoffset): void
    {
        $this->lastLoginUtcoffset = $lastLoginUtcoffset;
    }

    /**
     * @return mixed
     */
    public function getLastUpdatedLocal()
    {
        return $this->lastUpdatedLocal;
    }

    /**
     * @param mixed $lastUpdatedLocal
     */
    public function setLastUpdatedLocal($lastUpdatedLocal): void
    {
        $this->lastUpdatedLocal = $lastUpdatedLocal;
    }

    /**
     * @return mixed
     */
    public function getLastUpdatedUtcoffset()
    {
        return $this->lastUpdatedUtcoffset;
    }

    /**
     * @param mixed $lastUpdatedUtcoffset
     */
    public function setLastUpdatedUtcoffset($lastUpdatedUtcoffset): void
    {
        $this->lastUpdatedUtcoffset = $lastUpdatedUtcoffset;
    }

    /**
     * @return mixed
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param mixed $name
     */
    public function setName($name): void
    {
        $this->name = $name;
    }

    /**
     * @return mixed
     */
    public function getParticipantType()
    {
        return $this->participantType;
    }

    /**
     * @param mixed $participantType
     */
    public function setParticipantType($participantType): void
    {
        $this->participantType = $participantType;
    }

    /**
     * @return mixed
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * @param mixed $email
     */
    public function setEmail($email): void
    {
        $this->email = $email;
    }

    /**
     * @return mixed
     */
    public function getBirthday()
    {
        return $this->birthday;
    }

    /**
     * @param mixed $birthday
     */
    public function setBirthday($birthday): void
    {
        $this->birthday = $birthday;
    }

    /**
     * @return mixed
     */
    public function getMedicalConditions()
    {
        return $this->medicalConditions;
    }

    /**
     * @param mixed $medicalConditions
     */
    public function setMedicalConditions($medicalConditions): void
    {
        $this->medicalConditions = $medicalConditions;
    }

    /**
     * @return mixed
     */
    public function getMedications()
    {
        return $this->medications;
    }

    /**
     * @param mixed $medications
     */
    public function setMedications($medications): void
    {
        $this->medications = $medications;
    }

    /**
     * @return mixed
     */
    public function getAllergies()
    {
        return $this->allergies;
    }

    /**
     * @param mixed $allergies
     */
    public function setAllergies($allergies): void
    {
        $this->allergies = $allergies;
    }

    /**
     * @return mixed
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * @param mixed $address
     */
    public function setAddress($address): void
    {
        $this->address = $address;
    }

    /**
     * @return mixed
     */
    public function getHomePhone()
    {
        return $this->homePhone;
    }

    /**
     * @param mixed $homePhone
     */
    public function setHomePhone($homePhone): void
    {
        $this->homePhone = $homePhone;
    }

    /**
     * @return mixed
     */
    public function getCellPhone()
    {
        return $this->cellPhone;
    }

    /**
     * @param mixed $cellPhone
     */
    public function setCellPhone($cellPhone): void
    {
        $this->cellPhone = $cellPhone;
    }

    /**
     * @return mixed
     */
    public function getDoctorName()
    {
        return $this->doctorName;
    }

    /**
     * @param mixed $doctorName
     */
    public function setDoctorName($doctorName): void
    {
        $this->doctorName = $doctorName;
    }

    /**
     * @return mixed
     */
    public function getDoctorPhone()
    {
        return $this->doctorPhone;
    }

    /**
     * @param mixed $doctorPhone
     */
    public function setDoctorPhone($doctorPhone): void
    {
        $this->doctorPhone = $doctorPhone;
    }

    /**
     * @return mixed
     */
    public function getAlt1Name()
    {
        return $this->alt1Name;
    }

    /**
     * @param mixed $alt1Name
     */
    public function setAlt1Name($alt1Name): void
    {
        $this->alt1Name = $alt1Name;
    }

    /**
     * @return mixed
     */
    public function getAlt1Relation()
    {
        return $this->alt1Relation;
    }

    /**
     * @param mixed $alt1Relation
     */
    public function setAlt1Relation($alt1Relation): void
    {
        $this->alt1Relation = $alt1Relation;
    }

    /**
     * @return mixed
     */
    public function getAlt1Phone()
    {
        return $this->alt1Phone;
    }

    /**
     * @param mixed $alt1Phone
     */
    public function setAlt1Phone($alt1Phone): void
    {
        $this->alt1Phone = $alt1Phone;
    }

    /**
     * @return mixed
     */
    public function getAlt1AltPhone()
    {
        return $this->alt1AltPhone;
    }

    /**
     * @param mixed $alt1AltPhone
     */
    public function setAlt1AltPhone($alt1AltPhone): void
    {
        $this->alt1AltPhone = $alt1AltPhone;
    }

    /**
     * @return mixed
     */
    public function getAlt2Name()
    {
        return $this->alt2Name;
    }

    /**
     * @param mixed $alt2Name
     */
    public function setAlt2Name($alt2Name): void
    {
        $this->alt2Name = $alt2Name;
    }

    /**
     * @return mixed
     */
    public function getAlt2Relation()
    {
        return $this->alt2Relation;
    }

    /**
     * @param mixed $alt2Relation
     */
    public function setAlt2Relation($alt2Relation): void
    {
        $this->alt2Relation = $alt2Relation;
    }

    /**
     * @return mixed
     */
    public function getAlt2Phone()
    {
        return $this->alt2Phone;
    }

    /**
     * @param mixed $alt2Phone
     */
    public function setAlt2Phone($alt2Phone): void
    {
        $this->alt2Phone = $alt2Phone;
    }

    /**
     * @return mixed
     */
    public function getAlt2AltPhone()
    {
        return $this->alt2AltPhone;
    }

    /**
     * @param mixed $alt2AltPhone
     */
    public function setAlt2AltPhone($alt2AltPhone): void
    {
        $this->alt2AltPhone = $alt2AltPhone;
    }

    /**
     * @return mixed
     */
    public function getProgram()
    {
        return $this->program;
    }

    /**
     * @param mixed $program
     */
    public function setProgram($program): void
    {
        $this->program = $program;
    }

	/**
	 * @return mixed
	 */
	public function getGolPEX() {
		return $this->golPEX;
	}

	/**
	 * @param mixed $golPEX
	 */
	public function setGolPEX( $golPEX ) {
		$this->golPEX = $golPEX;
	}
	
	/**
	 * @return mixed
	 */
	public function getGolMEX() {
		return $this->golMEX;
	}

	/**
	 * @param mixed $golMEX
	 */
	public function setGolMEX( $golMEX ) {
		$this->golMEX = $golMEX;
	}

	/**
	 * @return mixed
	 */
	public function getGolWEX() {
		return $this->golWEX;
	}

	/**
	 * @param mixed $golWEX
	 */
	public function setGolWEX( $golWEX ) {
		$this->golWEX = $golWEX;
	}
	
	public function getGolWEIGHT()
	{
		return $this->golWEIGHT;
	}

	public function setGolWEIGHT( $value )
	{
		$this->golWEIGHT = $value;
	}
	
	public function getGolBP()
	{
		return $this->golBP;
	}

	public function setGolBP( $value )
	{
		$this->golBP = $value;
	}
	
	public function getGolCOGT()
	{
		return $this->golCOGT;
	}

	public function setGolCOGT( $value )
	{
		$this->golCOGT = $value;
	}
	
	public function getGolRATE()
	{
		return $this->golRATE;
	}

	public function setGolRATE( $value )
	{
		$this->golRATE = $value;
	}

	public function getPhysicalExerciseGoal(): float
    {
        if (is_null($this->golPEX)) {
            return 0.0;
        }

        return floatval($this->golPEX);
    }

    public function setPhysicalExerciseGoal(?float $physicalExerciseGoal): self
    {
        $this->golPEX = $physicalExerciseGoal;
        return $this;
    }

    public function getMentalExerciseGoal(): float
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

    /**
     * @return mixed
     */
    public function getDavisId()
    {
        return $this->davisId;
    }

    /**
     * @param mixed $davisId
     */
    public function setDavisId($davisId): void
    {
        $this->davisId = $davisId;
    }
	
	
	public function getMtet1() : ?string
	{
		return $this->mtet1;
	}
	
	public function getMtet2() : ?string
	{
		return $this->mtet2;
	}
	
	public function getMtet3() : ?string
	{
		return $this->mtet3;
	}
	
	public function getMtet4() : ?string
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
}
