<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Utility\DateRange;
use App\Utility\DateUtil;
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

    /**
     * @var string|null
     */
    private $timezone;

    public function __construct(?DateTime $start = null, ?DateTime $end = null) {
        $this->start = $start;
        $this->end = $end;
        $this->timezone = null;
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

    /**
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }

    public function setTimezone(?string $timezone): self
    {
        $this->timezone = $timezone;
        return $this;
    }

    public function toDateRange(): DateRange
    {
        $start = $this->start;
        $end = $this->end;

        if (null !== $this->timezone) {
            $start = DateUtil::dateTimeWithTimezoneOffset($this->start, $this->timezone);
            $end = DateUtil::dateTimeWithTimezoneOffset($this->end, $this->timezone);
        }

        return new DateRange($start, $end);
    }

    public function allFieldsSet(): bool
    {
        return null !== $this->start && null !== $this->end;
    }
}