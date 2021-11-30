<?php

declare(strict_types=1);

namespace App\Report;

class Series
{
    /** @var float */
    private $min;

    /** @var float */
    private $max;

    /** @var float */
    private $total;

    /** @var array  */
    private $data;

    public function __construct(array $data)
    {
        $this->min = 10000000.0;
        $this->max = -10000000.0;
        $this->total = 0.0;
        $this->data = $data;

        foreach($data as $datum)
        {
            $y = $datum['y'];
            if ($y < $this->min) {
                $this->min = $y;
            }

            if ($y > $this->max) {
                $this->max = $y;
            }

            $this->total += $y;
        }
    }

    public function getYMin(): float
    {
        return $this->min;
    }

    public function getYMax(): float
    {
        return $this->max;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function toArray(): array
    {
        return $this->data;
    }
}