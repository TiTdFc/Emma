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

    public function __construct(DateTime $when, int $goal, DateTime $now) {
        $this->goal = $goal;
        $this->taken = 0;
        $this->when = clone $when;
        $this->dataSet = false;
        $this->now = $now;
    }

    public function addEvent(Event $event): self
    {
        if ($event->getAction() === Event::ACTION_DELETE) {
            $this->goal--;
        } elseif($event->getAction() === Event::ACTION_COMPLETE && $event->getHealthTrackDataInt() === 1) {
            $this->taken++;
        }

        $this->dataSet = true;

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
        $nowPastDay = ($this->now->getTimestamp() - $this->when->getTimestamp()) > 0;
        if (!$this->dataSet && !$nowPastDay) {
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