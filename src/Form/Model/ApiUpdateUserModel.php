<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\User;
use DateTime;

class ApiUpdateUserModel
{
    /** @var string|null */
    public $name;
    public $username;
    public $studyId;
    public $email;
    public $alternateEmail;

    /** @var DateTime|null */
    public $lastLoginLocal;

    public $lastLoginUtcOffset;

    /** @var DateTime|null */
    public $lastUpdatedLocal;
    public $lastUpdatedUtcOffset;

    /** @var DateTime|null */
    public $birthday;
    public $medicalConditions;
    public $medications;
    public $allergies;
    public $address;
    public $homePhone;
    public $cellPhone;
    public $doctorName;
    public $doctorPhone;
    public $alt1Name;
    public $alt1Relation;
    public $alt1Phone;
    public $alt1AltPhone;
    public $alt1Email;
    public $alt2Name;
    public $alt2Relation;
    public $alt2Phone;
    public $alt2AltPhone;
    public $alt2Email;
    public $golPEX;
    public $golMEX;
    public $golWEX;
    public $golWEIGHT;
    public $golBP;
    public $golCOGT;
    public $golRATE;
    public $golERATE;

    static function nullableStringToFloat(?string $value): ?float {
        if (null === $value || "" === $value) {
            return null;
        }

        return floatval($value);
    }

    public function updateUser(User $user): self
    {
        $user->setName($this->name);

        if (null !== $this->username) {
            $user->setUsername($this->username);
        }
        if (null !== $this->studyId) {
            $user->setStudyId($this->studyId);
        }

        if (null !== $this->email) {
            $user->setEmail($this->email);
        }

        $user->setAlternateEmail($this->alternateEmail);
        $user->setLastLoginLocal($this->lastLoginLocal);
        $user->setLastLoginUtcOffset($this->lastLoginUtcOffset);
        $user->setLastUpdatedLocal($this->lastUpdatedLocal);
        $user->setLastUpdatedUtcOffset($this->lastUpdatedUtcOffset);
        $user->setBirthday($this->birthday);
        $user->setMedicalConditions($this->medicalConditions);
        $user->setMedications($this->medications);
        $user->setAllergies($this->allergies);
        $user->setAddress($this->address);
        $user->setHomePhone($this->homePhone);
        $user->setCellPhone($this->cellPhone);
        $user->setDoctorName($this->doctorName);
        $user->setDoctorPhone($this->doctorPhone);
        $user->setAlt1Name($this->alt1Name);
        $user->setAlt1Relation($this->alt1Relation);
        $user->setAlt1Phone($this->alt1Phone);
        $user->setAlt1AltPhone($this->alt1AltPhone);
        $user->setAlt1Email($this->alt1Email);
        $user->setAlt2Name($this->alt2Name);
        $user->setAlt2Relation($this->alt2Relation);
        $user->setAlt2Phone($this->alt2Phone);
        $user->setAlt2AltPhone($this->alt2AltPhone);
        $user->setAlt2Email($this->alt2Email);
        $user->setPhysicalExerciseGoal(self::nullableStringToFloat($this->golPEX));
        $user->setMentalExerciseGoal(self::nullableStringToFloat($this->golMEX));
        $user->setWellbeingExerciseGoal(self::nullableStringToFloat($this->golWEX));
        $user->setWeightGoal(self::nullableStringToFloat($this->golWEIGHT));
        $user->setBloodPressureGoalRaw($this->golBP);
        $user->setGolCOGT($this->golCOGT);
        $user->setGolRATE($this->golRATE);
        $user->setGolERATE($this->golERATE);

        return $this;
    }
}