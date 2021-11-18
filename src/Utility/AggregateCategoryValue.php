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

    public function __construct(DateTime $when)
    {
        $this->when = $when;
        $this->value = 0.0;
    }

    public function getWhen(): DateTime
    {
        return $this->when;
    }

    public function add(CategoryValue $categoryValue): self
    {
        $this->value += $categoryValue->getRating();
        $this->count++;

        return $this;
    }

    public function getAverage(): float
    {
        return $this->value / floatval($this->count);
    }
}