<?php

declare(strict_types=1);

namespace App\Report;

use DateTime;

class DayStatistic
{
    /**
     * @var DateTime
     */
    private $when;

    /**
     * @var string
     */
    private $displayName;

    /**
     * @var float
     */
    private $amount;

    public function __construct(DateTime $when, float $amount) {
        $this->when = $when;
        $this->amount = $amount;
        $this->displayName = $this->getDisplayNameFromDate($when);
    }

    private function getDisplayNameFromDate(DateTime $when) {
        return $when->format('D');
    }

    public function getWhen(): DateTime
    {
        return $this->when;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function add(float $amount): self {
        $this->amount += $amount;

        return $this;
    }
}