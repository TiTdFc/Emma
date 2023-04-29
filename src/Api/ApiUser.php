<?php

declare(strict_types=1);

namespace App\Api;

use App\Entity\User;
use Symfony\Component\Serializer\Annotation\SerializedName;

class ApiUser
{
    /** @var string */
    private $participantId;

    /** @var string */
    private $userName;

    /** @var string */
    private $roles;

    /** @var string */
    private $password;

    /** @var string */
    private $token;

    /**
     * @SerializedName("registered_local")
     * @var string
     */
    private $registeredLocal;

    /**
     * @SerializedName("registered_utcoffset")
     * @var string
     */
    private $registeredUtcOffset;

    /**
     * @SerializedName("lastLogin_local")
     * @var string
     */
    private $lastLoginLocal;

    /**
     * @SerializedName("lastLogin_utcoffset")
     * @var string
     */
    private $lastLoginUtcOffset;

    /**
     * @SerializedName("lastUpdated_local")
     * @var string
     */
    private $lastUpdatedLocal;

    /**
     * @SerializedName("lastUpdated_utcoffset")
     * @var string
     */
    private $lastUpdatedUtcOffset;

    /** @var string */
    private $name;

    /** @var string */
    private $participantType;

    /** @var string */
    private $email;

    /** @var string */
    private $birthday;

    /** @var string */
    private $medicalConditions;

    /** @var string */
    private $medications;

    /** @var string */
    private $allergies;

    /** @var string */
    private $address;

    /** @var string */
    private $homePhone;

    /** @var string */
    private $cellPhone;

    /** @var string */
    private $doctorName;

    /** @var string */
    private $doctorPhone;

    /** @var string */
    private $alt1Name;

    /** @var string */
    private $alt1Relation;

    /** @var string */
    private $alt1Phone;

    /** @var string */
    private $alt1AltPhone;

    /** @var string */
    private $alt2Name;

    /** @var string */
    private $alt2Relation;

    /** @var string */
    private $alt2Phone;

    /** @var string */
    private $alt2AltPhone;

    /** @var string */
    private $program;

    /** @var string */
    private $golPEX;

    /** @var string */
    private $golMEX;

    /** @var string */
    private $golWEX;

    /** @var string */
    private $golWEIGHT;

    /** @var string */
    private $golBP;

    /** @var string */
    private $golCOGT;

    /** @var string */
    private $golRATE;

    /** @var string */
    private $golERATE;

    /** @var string */
    private $davisId;

    /** @var string */
    private $mtet1;

    /** @var string */
    private $mtet2;

    /** @var string */
    private $mtet3;

    /** @var string */
    private $mtet4;

    /** @var string */
    private $deactivated;

    /** @var string */
    private $studyId;

    /** @var string */
    private $alternateEmail;

    /** @var string */
    private $alt1Email;

    /** @var string */
    private $alt2Email;

    public static function fromEntity(User $user): self
    {
        // 2022-01-25 15:01:00
        $dateFormat = 'Y-m-d H:i:s';
        $entity = new ApiUser();
        $entity->participantId = strval($user->getId());
        $entity->userName = $user->getUsername();
        // TODO - the rest and make sure the underscore snake case convention is used for the appropriate fields
        // ask james if he's okay adding a new column with "data" to the log. - and an "action" column - like login, or, edit_user

        $entity->token = $user->getToken();


        $entity->registeredLocal = $user->getRegisteredLocal()->format($dateFormat);
        $entity->registeredUtcOffset = $user->getRegisteredUtcOffset();

        if ($user->getLastLoginLocal() !== null) {
            $entity->lastLoginLocal = $user->getLastLoginLocal()->format($dateFormat);
        } else {
            $entity->lastLoginLocal = "";
        }

        $entity->lastLoginUtcOffset = ApiUtil::nullableStringToString($user->getLastLoginUtcOffset());

        $entity->lastUpdatedLocal = $user->getLastUpdatedLocal()->format($dateFormat);
        $entity->lastUpdatedUtcOffset = $user->getLastUpdatedUtcOffset();

        $entity->name = ApiUtil::nullableStringToString($user->getName());
        $entity->participantType = ApiUtil::nullableIntToString($user->getParticipantType());
        $entity->email = ApiUtil::nullableStringToString($user->getEmail());
        $entity->birthday = ApiUtil::formatDateTime($user->getBirthday(), $dateFormat);
        $entity->medicalConditions = ApiUtil::nullableStringToString($user->getMedicalConditions());
        $entity->medications = ApiUtil::nullableStringToString($user->getMedications());
        $entity->allergies = ApiUtil::nullableStringToString($user->getAllergies());
        $entity->address = ApiUtil::nullableStringToString($user->getAddress());
        $entity->homePhone = ApiUtil::nullableStringToString($user->getHomePhone());
        $entity->cellPhone = ApiUtil::nullableStringToString($user->getCellPhone());
        $entity->doctorName = ApiUtil::nullableStringToString($user->getDoctorName());
        $entity->doctorPhone = ApiUtil::nullableStringToString($user->getDoctorPhone());
        $entity->alt1Name = ApiUtil::nullableStringToString($user->getAlt1Name());
        $entity->alt1Relation = ApiUtil::nullableStringToString($user->getAlt1Relation());
        $entity->alt1Email = ApiUtil::nullableStringToString($user->getAlt1Email());
        $entity->alt1Phone = ApiUtil::nullableStringToString($user->getAlt1Phone());
        $entity->alt1AltPhone = ApiUtil::nullableStringToString($user->getAlt1AltPhone());
        $entity->alt2Name = ApiUtil::nullableStringToString($user->getAlt2Name());
        $entity->alt2Email = ApiUtil::nullableStringToString($user->getAlt2Email());
        $entity->alt2Relation = ApiUtil::nullableStringToString($user->getAlt2Relation());
        $entity->alt2Phone = ApiUtil::nullableStringToString($user->getAlt2Phone());
        $entity->alt2AltPhone = ApiUtil::nullableStringToString($user->getAlt2AltPhone());
        $entity->program = ApiUtil::nullableStringToString($user->getProgram());
        $entity->golPEX = ApiUtil::nullableStringToString($user->getGolPEX());
        $entity->golMEX = ApiUtil::nullableStringToString($user->getGolMEX());
        $entity->golWEX = ApiUtil::nullableStringToString($user->getGolWEX());
        $entity->golWEIGHT = ApiUtil::nullableStringToString($user->getGolWeight());
        $entity->golBP = ApiUtil::nullableStringToString($user->getGolBP());
        $entity->golCOGT = ApiUtil::nullableStringToString($user->getGolCOGT());
        $entity->golRATE = ApiUtil::nullableStringToString($user->getGolRATE());
        $entity->golERATE = ApiUtil::nullableStringToString($user->getGolERATE());
        $entity->davisId = ApiUtil::nullableIntToString($user->getDavisId());
        $entity->mtet1 = ApiUtil::nullableStringToString($user->getMtet1());
        $entity->mtet2 = ApiUtil::nullableStringToString($user->getMtet2());
        $entity->mtet3 = ApiUtil::nullableStringToString($user->getMtet3());
        $entity->mtet4 = ApiUtil::nullableStringToString($user->getMtet4());
        $entity->deactivated = ApiUtil::nullableIntToString($user->getDeactivated());
        $entity->studyId = ApiUtil::nullableStringToString($user->getStudyId());
        $entity->alternateEmail = ApiUtil::nullableStringToString($user->getAlternateEmail());

        return $entity;
    }

    public function __construct()
    {
        $this->participantId = '';
        $this->userName = '';
        $this->roles = '';
        // This should never be changed. Never return an actual value.
        $this->password = '';
        $this->token = '';
        $this->registeredLocal = '';
        $this->registeredUtcOffset = '';
        $this->lastLoginLocal = '';
        $this->lastLoginUtcOffset = '';
        $this->lastUpdatedLocal = '';
        $this->lastUpdatedUtcOffset = '';
        $this->name = '';
        $this->participantType = '';
        $this->email = '';
        $this->birthday = '';
        $this->medicalConditions = '';
        $this->medications = '';
        $this->allergies = '';
        $this->address = '';
        $this->homePhone = '';
        $this->cellPhone = '';
        $this->doctorName = '';
        $this->doctorPhone = '';
        $this->alt1Name = '';
        $this->alt1Relation = '';
        $this->alt1Phone = '';
        $this->alt1AltPhone = '';
        $this->alt2Name = '';
        $this->alt2Relation = '';
        $this->alt2Phone = '';
        $this->alt2AltPhone = '';
        $this->program = '';
        $this->golPEX = '';
        $this->golMEX = '';
        $this->golWEX = '';
        $this->golWEIGHT = '';
        $this->golBP = '';
        $this->golCOGT = '';
        $this->golRATE = '';
        $this->golERATE = '';
        $this->davisId = '';
        $this->mtet1 = '';
        $this->mtet2 = '';
        $this->mtet3 = '';
        $this->mtet4 = '';
        $this->deactivated = '';
        $this->studyId = '';
        $this->alternateEmail = '';
        $this->alt1Email = '';
        $this->alt2Email = '';
    }

    public function getParticipantId(): string
    {
        return $this->participantId;
    }

    public function getUserName(): string
    {
        return $this->userName;
    }

    public function getRoles(): string
    {
        return $this->roles;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function getRegisteredLocal(): string
    {
        return $this->registeredLocal;
    }

    public function getRegisteredUtcOffset(): string
    {
        return $this->registeredUtcOffset;
    }

    public function getLastLoginLocal(): string
    {
        return $this->lastLoginLocal;
    }

    public function getLastLoginUtcOffset(): string
    {
        return $this->lastLoginUtcOffset;
    }

    public function getLastUpdatedLocal(): string
    {
        return $this->lastUpdatedLocal;
    }

    public function getLastUpdatedUtcOffset(): string
    {
        return $this->lastUpdatedUtcOffset;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getParticipantType(): string
    {
        return $this->participantType;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getBirthday(): string
    {
        return $this->birthday;
    }

    public function getMedicalConditions(): string
    {
        return $this->medicalConditions;
    }

    public function getMedications(): string
    {
        return $this->medications;
    }

    public function getAllergies(): string
    {
        return $this->allergies;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getHomePhone(): string
    {
        return $this->homePhone;
    }

    public function getCellPhone(): string
    {
        return $this->cellPhone;
    }

    public function getDoctorName(): string
    {
        return $this->doctorName;
    }

    public function getDoctorPhone(): string
    {
        return $this->doctorPhone;
    }

    public function getAlt1Name(): string
    {
        return $this->alt1Name;
    }

    public function getAlt1Relation(): string
    {
        return $this->alt1Relation;
    }

    public function getAlt1Phone(): string
    {
        return $this->alt1Phone;
    }

    public function getAlt1AltPhone(): string
    {
        return $this->alt1AltPhone;
    }

    public function getAlt2Name(): string
    {
        return $this->alt2Name;
    }

    public function getAlt2Relation(): string
    {
        return $this->alt2Relation;
    }

    public function getAlt2Phone(): string
    {
        return $this->alt2Phone;
    }

    public function getAlt2AltPhone(): string
    {
        return $this->alt2AltPhone;
    }

    public function getProgram(): string
    {
        return $this->program;
    }

    public function getGolPEX(): string
    {
        return $this->golPEX;
    }

    public function getGolMEX(): string
    {
        return $this->golMEX;
    }

    public function getGolWEX(): string
    {
        return $this->golWEX;
    }

    public function getGolWEIGHT(): string
    {
        return $this->golWEIGHT;
    }

    public function getGolBP(): string
    {
        return $this->golBP;
    }

    public function getGolCOGT(): string
    {
        return $this->golCOGT;
    }

    public function getGolRATE(): string
    {
        return $this->golRATE;
    }

    public function getGolERATE(): string
    {
        return $this->golERATE;
    }

    public function getDavisId(): string
    {
        return $this->davisId;
    }

    public function getMtet1(): string
    {
        return $this->mtet1;
    }

    public function getMtet2(): string
    {
        return $this->mtet2;
    }

    public function getMtet3(): string
    {
        return $this->mtet3;
    }

    public function getMtet4(): string
    {
        return $this->mtet4;
    }

    public function getDeactivated(): string
    {
        return $this->deactivated;
    }

    public function getStudyId(): string
    {
        return $this->studyId;
    }

    public function getAlternateEmail(): string
    {
        return $this->alternateEmail;
    }

    public function getAlt1Email(): string
    {
        return $this->alt1Email;
    }

    public function getAlt2Email(): string
    {
        return $this->alt2Email;
    }
}
