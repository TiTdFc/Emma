<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;
use DateTime;

class MedicationDay
{
    const BLANK = 'blank';
    const NO_MEDICATIONS = 'none';
    const SOME_MEDICATIONS = 'some';
    const ALL_MEDICATIONS = 'all';

    /**
     * @var int
     */
    private $goal;

    /**
     * @var int
     */
    private $taken;

    /**
     * @var DateTime
     */
    private $when;

    /**
     * @var DateTime
     */
    private $now;

    /**
     * @var bool
     */
    private $dataSet;

    public function __construct(DateTime $when, DateTime $now) {
        $this->goal = 0;
        $this->taken = 0;
        $this->when = clone $when;
        $this->dataSet = false;
        $this->now = $now;
    }

    public function addEvent(Event $event): self
    {
        if($event->getAction() === Event::ACTION_COMPLETE) {
            if ($event->isMedicationTaken()) {
                $this->taken++;
            }
            $this->dataSet = true;
        } else { // for CREATE/DELETE events
            $this->goal++;
        }

        return $this;
    }

    public function getTaken(): int
    {
        return $this->taken;
    }

    public function getGoal(): int
    {
        return $this->goal;
    }

    public function addGoal(int $delta): self
    {
        $this->goal += $delta;
        return $this;
    }

    public function addTaken(int $delta): self
    {
        $this->taken += $delta;
        return $this;
    }

    public function setDataSet(bool $dataSet)
    {
        $this->dataSet = $dataSet;
    }

    public function goalMet(): bool
    {
        return $this->goal <= $this->taken;
    }

    public function getWhen(): DateTime
    {
        return $this->when;
    }

    public function getDayOfWeek(): int
    {
        return intval($this->when->format('w'));
    }

    public function getDayOfMonth(): int
    {
        return intval($this->when->format('j'));
    }

    public function hasData(): bool
    {
        return $this->dataSet;
    }

    public function getState(): string
    {
        if (!$this->dataSet) {
            return self::BLANK;
        }

        if ($this->taken === 0) {
            return self::NO_MEDICATIONS;
        }

        if ($this->goalMet()) {
            return self::ALL_MEDICATIONS;
        }

        return self::SOME_MEDICATIONS;
    }
}