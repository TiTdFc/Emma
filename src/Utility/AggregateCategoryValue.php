<?php

declare(strict_types=1);

namespace App\Utility;

use DateTime;

class AggregateCategoryValue
{
    /** @var DateTime */
    private $when;

    /** @var float */
    private $value;

    /**
     * @var int
     *
     * The total number of events that happened for this value.
     * Increment the counter for each one
     */
    private $count;

    public function __construct(?DateTime $when = null)
    {
        if (null === $when) {
            $when = new DateTime('1960-1-1'); // random date from the past
        }

        $this->when = $when;
        $this->value = 0.0;
        $this->count = 0;
    }

    public function getWhen(): DateTime
    {
        return $this->when;
    }

    public function add(CategoryValue $categoryValue): self
    {
        $this->value += $categoryValue->getRating() + 1;
        $this->count++;

        return $this;
    }

    public function getAverage(): float
    {
        if ($this->count === 0) {
            return $this->value;
        }

        return $this->value / floatval($this->count);
    }

    public function hasData(): bool
    {
        return 0 !== $this->count;
    }
}