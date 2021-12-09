<?php

namespace App\Entity;

use DateTime;

class EventDate
{
    /**
     * @var string the year
     */
    public $y;

    /**
     * @var string the month
     */
    public $m;

    /**
     * @var string the day
     */
    public $d;

    /**
     * @var bool
     *
     * Keeps track if the event date was set to a value or just constructed and not modified.
     * This is for backwards compatibility, as some code checks if the date was set or not.
     */
    public $set;

    /**
     * Create an event date with the year/month/day.
     *
     * The arguments are strings for backwards compatibility.
     * It was originally created from formatting a DateTime object.
     *
     * @param string $year
     * @param string $month
     * @param string $day
     */
    public function __construct(string $year = '', string $month = '', string $day = '')
    {
        $this->y = $year;
        $this->m = $month;
        $this->d = $day;
        $this->set = false;
    }

    /**
     * Creates an EventDate from a DateTime object.
     *
     * @param DateTime $dateTime
     * @return static
     */
    public static function fromDateTime(DateTime $dateTime): self
    {
        $result = new EventDate(
            $dateTime->format('Y'),
            $dateTime->format('n'),
            $dateTime->format('j')
        );

        $result->set = true;

        return $result;
    }

    /**
     * @return bool Returns true if y/m/d fields are not blank, false otherwise.
     */
    public function allDateFieldsSet(): bool
    {
        return
            $this->y !== '' &&
            $this->m !== '' &&
            $this->d !== ''
        ;
    }

    public function clear() {
        $this->y = '';
        $this->m = '';
        $this->d = '';
        $this->set = false;
    }

    public function toYearMonthDay(): string
    {
        return $this->y . '-' . $this->m . '-' . $this->d;
    }

    public function toDateTime(): DateTime
    {
        return new DateTime("{$this->y}-{$this->m}-{$this->d}");
    }

    public function decreaseMonthByOne(): self
    {
        $m = intval($this->m);
        $m--;
        $this->m = "$m";
        return $this;
    }
}