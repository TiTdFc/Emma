<?php

declare(strict_types=1);

namespace App\Utility;

use LogicException;

class ProgressBar
{
    /**
     * Assume 0 is minimum
     *
     * @var int
     */
    private $value;

    /**
     * @var int
     */
    private $max;

    public function __construct(int $value, int $max)
    {
        if ($max < $value) {
            throw new LogicException("Max can not be less than value");
        }

        $this->value = $value;
        $this->max = $max;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function getMax(): int
    {
        return $this->max;
    }

    public function percent(): float
    {
        return $this->percentDecimal() * 100;
    }

    public function percentDecimal(): float
    {
        return $this->value / $this->max;
    }
}