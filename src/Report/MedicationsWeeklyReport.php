<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\MedicationDay;
use DateInterval;
use DateTime;

class MedicationsWeeklyReport extends DateRangeReport
{
    /**
     * @var MedicationDay[]
     */
    private $dayData = [];

    public static function keyDate(DateTime $dateTime): string
    {
        return $dateTime->format('n/j/Y');
    }

    public function __construct(DateTime $start, DateTime $end)
    {
        parent::__construct($start, $end, 0);
        $this->graphMin = 0;
        $this->graphMax = 7;
        $this->setYAxisIncrement(1);
        $this->setRoundTo(1);

        $when = clone $start;
        $dayOfWeek = intval($when->format('w'));
        if ($dayOfWeek !== 0) {
            $when->sub(new DateInterval("P{$dayOfWeek}D"));
        }

        $oneWeek = new DateInterval('P1W');
        while($when < $end) {
            $key = self::keyDate($when);
            $this->records[$key] = 0;
            $when->add($oneWeek);
        }
    }

    public function addEvent(Event $event)
    {
        $key = self::keyDate($event->getEventDate());

        if (!array_key_exists($key, $this->dayData)) {
            $this->dayData[$key] = new MedicationDay($event->getEventDate(), 4, new DateTime());
        }

        $this->dayData[$key]->addEvent($event);
    }

    public function process()
    {
        foreach($this->dayData as $datum) {
            $when = clone $datum->getWhen();
            $dayOfWeek = intval($when->format('w'));
            if ($dayOfWeek !== 0) {
                $daysTillSunday = 7 - $dayOfWeek;
                $when->add(new DateInterval("P${daysTillSunday}D"));
            }

            $key = self::keyDate($when);

            if (!array_key_exists($key, $this->records)) {
                $this->records[$key] = 0;
            }

            if ($datum->goalMet()) {
                $this->records[$key]++;
            }
        }
    }
}
