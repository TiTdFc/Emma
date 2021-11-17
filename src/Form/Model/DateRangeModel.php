<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Utility\DateRange;
use DateTime;

class DateRangeModel
{
    /**
     * @var DateTime|null
     */
    private $start;

    /**
     * @var DateTime|null
     */
    private $end;

    public function __construct(?DateTime $start = null, ?DateTime $end = null) {
        $this->start = $start;
        $this->end = $end;
    }

    /**
     * @return DateTime|null
     */
    public function getStart(): ?DateTime
    {
        return $this->start;
    }

    /**
     * @param DateTime|null $start
     * @return DateRangeModel
     */
    public function setStart(?DateTime $start): DateRangeModel
    {
        $this->start = $start;
        return $this;
    }

    public function getEnd(): ?DateTime
    {
        return $this->end;
    }

    public function setEnd(?DateTime $end): DateRangeModel
    {
        $this->end = $end;
        return $this;
    }

    public function toDateRange(): DateRange
    {
        return new DateRange($this->start, $this->end);
    }

    public function allFieldsSet(): bool
    {
        return null !== $this->start && null !== $this->end;
    }
}