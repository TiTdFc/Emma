<?php


namespace App\Entity;


class TimedEvent
{
    public $start; // absolute minutes from midnight
    public $end;   // absolute minutes from midnight
    public $title;
    public $description;
    public $eventId;
	public $eventDate;
	public $year;
	public $month;
	public $day;
}