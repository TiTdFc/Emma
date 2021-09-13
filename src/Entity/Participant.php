<?php

namespace App\Entity;

use App\Repository\ParticipantRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=ParticipantRepository::class)
 * @ORM\Table(name="participants")
 */
class Participant
{
    /**
     * @var int
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     * @ORM\Column(name="participantId", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $id;

    /**
     * @var string|null
     *
     * @ORM\Column(name="golPEX", type="text", nullable=true)
     */
    private $physicalExerciseGoal;

    /**
     * @var string|null
     *
     * @ORM\Column(name="golMEX", type="text", nullable=true)
     */
    private $mentalExerciseGoal;

    /**
     * @var string|null
     *
     * @ORM\Column(name="golWEX", type="text", nullable=true)
     */
    private $wellbeingExerciseGoal;

    /**
     * @var string
     *
     * @ORM\Column(name="userName", type="text", nullable=false)
     */
    private $username;

    /**
     * @var string
     *
     * @ORM\Column(name="password", type="text", nullable=false)
     */
    private $password;

    /**
     * @var string
     *
     * @ORM\Column(name="token", type="string", length=255, nullable=false)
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
     * @ORM\Column(name="participantType", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $participantType;

    /**
     * @var string|null
     *
     * @ORM\Column(name="email", type="text", nullable=true)
     */
    private $email;

    /**
     * @var DateTime|null
     *
     * @ORM\Column(name="birthday", type="date", nullable=true)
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
     * @var string|null
     *
     * @ORM\Column(name="alt1Name", type="text", nullable=true)
     */
    private $alt1Name;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alt1Relation", type="text", nullable=true)
     */
    private $alt1Relation;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alt1Phone", type="text", nullable=true)
     */
    private $alt1Phone;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alt1AltPhone", type="text", nullable=true)
     */
    private $alt1AltPhone;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alt2Name", type="text", nullable=true)
     */
    private $alt2Name;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alt2Relation", type="text", nullable=true)
     */
    private $alt2Relation;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alt2Phone", type="text", nullable=true)
     */
    private $alt2Phone;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alt2AltPhone", type="text", nullable=true)
     */
    private $alt2AltPhone;

    /**
     * @var string|null
     *
     * @ORM\Column(name="program", type="text", nullable=true)
     */
    private $program;

    /**
     * @ORM\OneToMany(targetEntity=Event::class, mappedBy="participant")
     */
    private $events;

    public function __construct()
    {
        $this->events = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPhysicalExerciseGoal(): float
    {
        return floatval($this->physicalExerciseGoal);
    }

    public function setPhysicalExerciseGoal($physicalExerciseGoal): self
    {
        $this->physicalExerciseGoal = $physicalExerciseGoal;
        return $this;
    }

    public function getMentalExerciseGoal(): float
    {
        return floatval($this->mentalExerciseGoal);
    }

    public function setMentalExerciseGoal($mentalExerciseGoal): self
    {
        $this->mentalExerciseGoal = $mentalExerciseGoal;
        return $this;
    }

    public function getWellbeingExerciseGoal(): float
    {
        return floatval($this->wellbeingExerciseGoal);
    }

    public function setWellbeingExerciseGoal($wellbeingExerciseGoal): self
    {
        $this->wellbeingExerciseGoal = $wellbeingExerciseGoal;
        return $this;
    }

    /**
     * @return Collection|Event[]
     */
    public function getEvents(): Collection
    {
        return $this->events;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;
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

    public function getRegisteredLocal(): DateTime
    {
        return $this->registeredLocal;
    }

    public function setRegisteredLocal(DateTime $registeredLocal): self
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

    public function setLastLoginLocal(?DateTime $lastLoginLocal): self
    {
        $this->lastLoginLocal = $lastLoginLocal;
        return $this;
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

    public function getProgram(): ?string
    {
        return $this->program;
    }

    public function setProgram(?string $program): self
    {
        $this->program = $program;
        return $this;
    }
}
