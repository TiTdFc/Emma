<?php


namespace App\Entity;


class ToDoEvent
{
    public $id;
    public $title;
    public $description;
    public $isHiPri;
    public $isHealthTrack;
    public $isRepeating;
    public $startTime;
	public $endTime;
	public $eventDate;
	public $year;
	public $month;
	public $day;
}
