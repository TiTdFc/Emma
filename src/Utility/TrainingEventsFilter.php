<?php

namespace App\Utility;

use App\Entity\TrainingEvent;

class TrainingEventsFilter
{
    public static function filtered(
        array $events, string $thisDateString)
    : array
    {
        $filtered = array();

        $thisDateSpec =
            new TimeSpec(
                $thisDateString,
                TimeSpec::dateAtMidnightFormat);

        foreach ($events as $event)
        {
            //echo $event->getEventId();

            $eventDate = $event->getEventDate();
            $isRecurring = ($event->getRecurring() > 0);
            $recurringFrequency = $event->getRecurringFrequency();

            $showEvent = false;

            $thisYear = $thisDateSpec->dateTime->format('Y');
            $thisMonth = $thisDateSpec->dateTime->format('n');
            $thisDOM = $thisDateSpec->dateTime->format('j');
            $thisDOW = $thisDateSpec->dateTime->format('w');
            $thisEpoch = $thisDateSpec->dateTime->format('U');

            $eventYear = $eventDate->format('Y');
            $eventMonth = $eventDate->format('n');
            $eventDOM = $eventDate->format('j');
            $eventDOW = $eventDate->format('w');
            $eventEpoch = $eventDate->format('U');

            $isAfterStart = ($thisEpoch > $eventEpoch);
            $sameMonth = ($eventMonth == $thisMonth);
            $sameDay = ($eventDOM == $thisDOM);

            // test for: event is today:
            $sameYear = ($eventYear == $thisYear);
            $isToday = ($sameYear && $sameMonth && $sameDay);
            $showEvent = ($showEvent || $isToday);

            // test for: event is recurring daily:
            $isDaily = ($recurringFrequency == 'day');
            $isRecurringDaily = ($isDaily && $isRecurring && $isAfterStart);
            $showEvent = ($showEvent || $isRecurringDaily);

            // test for: event is recurring weekly:
            $eventRecurringToday = false;
            switch ($thisDOW)
            {
                case 0:
                {
                    $eventRecurringToday = ($event->getRecurringSunday() > 0);

                    break;
                }
                case 1:
                {
                    $eventRecurringToday = ($event->getRecurringMonday() > 0);

                    break;
                }
                case 2:
                {
                    $eventRecurringToday = ($event->getRecurringTuesday() > 0);

                    break;
                }
                case 3:
                {
                    $eventRecurringToday = ($event->getRecurringWednesday() > 0);

                    break;
                }
                case 4:
                {
                    $eventRecurringToday = ($event->getRecurringThursday() > 0);

                    break;
                }
                case 5:
                {
                    $eventRecurringToday = ($event->getRecurringFriday() > 0);

                    break;
                }
                case 6:
                {
                    $eventRecurringToday = ($event->getRecurringSaturday() > 0);

                    break;
                }
                default:
                {
                    $eventRecurringToday = false;
                }
            }

            $isWeekly = ($recurringFrequency == 'week');
            $isRecurringWeekly = ($isWeekly && $isRecurring && $isAfterStart && $eventRecurringToday);
            $showEvent = ($showEvent || $isRecurringWeekly);

            // test for: event is recurring monthly:
            $isMonthly = ($recurringFrequency == 'month');
            $isTodayDOM = ($eventDOM == $thisDOM);
            $isRecurringMonthly = ($isMonthly && $isRecurring && $isAfterStart && $isTodayDOM);
            $showEvent = ($showEvent || $isRecurringMonthly);

            // test for: event is recurring yearly:
            $isYearly = ($recurringFrequency == 'year');
            $isTodayYearly = ($sameMonth && $sameDay);
            $isRecurringYearly = ($isYearly && $isRecurring && $isAfterStart && $isTodayYearly);
            $showEvent = ($showEvent || $isRecurringYearly);

            if ($showEvent)
            {
                array_push($filtered, $event);
            }
        }

        return $filtered;
    }
}