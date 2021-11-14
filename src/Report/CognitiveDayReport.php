<?php

declare(strict_types=1);

namespace App\Report;

use App\Entity\Event;
use App\Utility\CognitiveTestResult;
use DateInterval;
use DateTime;

class CognitiveDayReport extends DateRangeReport
{
    static function keyDate(DateTime $when): string
    {
        return $when->format('n/j/Y');
    }

    public function __construct(DateTime $start, DateTime $end, float $goal)
    {
        parent::__construct($start, $end, $goal);

        $oneDay = new DateInterval('P1D');
        $when = clone $start;
        while($when->getTimestamp() < $end->getTimestamp()) {
            $key = self::keyDate($when);

            $this->records[$key] = null;
            $when->add($oneDay);
        }
    }

    public function addEvent(Event $event)
    {
        if (null === $event->getHealthTrackDataCognitiveTest()) {
            return;
        }

        $key = self::keyDate($event->getEventDate());

        if (null === $this->records[$key]) {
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
            if (null === $value) {
                continue;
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
}