<?php

namespace App\Utility;

/**
 * BloodPressure represents the systolic and diastolic blood pressure.
 * It is used as a utility class to make it easier to access the properties.
 */
class BloodPressure
{
    /**
     * @var int
     */
    private $systolic;

    /**
     * @var int
     */
    private $diastolic;

    /**
     * @param int $systolic
     * @param int $diastolic
     */
    public function __construct(int $systolic, int $diastolic)
    {
        $this->systolic = $systolic;
        $this->diastolic = $diastolic;
    }

    public function getSystolic(): int
    {
        return $this->systolic;
    }

    public function getDiastolic(): int
    {
        return $this->diastolic;
    }

    public function getMax(): int
    {
        return max($this->systolic, $this->diastolic);
    }

    public function getMin(): int
    {
        return min($this->systolic, $this->diastolic);
    }
}