<?php

namespace App\Report;

use App\Entity\Event;
use DateInterval;
use DateTime;

class CognitiveBarReport extends DateRangeReport
{
    static function keyDate(DateTime $when): string
    {
        return $when->format('D');
    }

    public function __construct(DateTime $start, DateTime $end)
    {
        parent::__construct($start, $end, 0);

        $oneDay = new DateInterval('P1D');
        $when = clone $start;
        while($when->getTimestamp() < $end->getTimestamp()) {
            $key = self::keyDate($when);

            $this->records[$key] = 0;
            $when->add($oneDay);
        }
    }

    public function addEvent(Event $event)
    {
        if (null === $event->getHealthTrackDataCognitiveTest()) {
            return;
        }

        $key = self::keyDate($event->getEventDate());

        if (0 === $this->records[$key]) {
            $this->records[$key] = $event;
        } else {
            // If we already have a cognitive record, only update it if this one was done later in the day.
            $currentTimestamp = $this->records[$key]->getTimestampLocal();
            if($event->getTimestampLocal()->getTimestamp() > $currentTimestamp->getTimestamp()) {
                $this->records[$key] = $event;
            }
        }
    }

    public function process()
    {
        $final = [];
        foreach($this->records as $key => $value) {
            if (0 === $value) {
                $final[$key] = 0;
            } else {
                $cognitiveTest = $value->getHealthTrackDataCognitiveTest();
                $final[$key] = $cognitiveTest->getCountCorrect();

                if ($cognitiveTest->getCountShapes() > $this->graphMax) {
                    $this->graphMax = $cognitiveTest->getCountShapes();
                }
            }
        }

        $this->records = $final;
    }

    public function apexCategories(): array
    {
        return array_keys($this->records);
    }
}