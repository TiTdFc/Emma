<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Event
 *
 * @ORM\Table(name="events")
 * @ORM\Entity
 */
class Event extends BaseEvent
{
    const TRACK_TYPE_NONE = '';
    const TRACK_TYPE_PHYSICAL = 'phex';
    const TRACK_TYPE_MENTAL = 'meex';
    const TRACK_TYPE_WELLBEING = 'wellx';
    const TRACK_TYPE_WEIGHT = 'weight';
    const TRACK_TYPE_BLOOD_PRESSURE = 'bp';
    const TRACK_TYPE_MEDICATION = 'meds';
    const TRACK_TYPE_COGNITIVE = 'cogt';
    const TRACK_TYPE_HEALTH = 'hrt';
    const TRACK_TYPE_EMOTION = 'ert';

    const ACTION_CREATE = 'create';
    const ACTION_EDIT = 'edit';
    const ACTION_DELETE = 'delete';
    const ACTION_COMPLETE = 'complete';
    const ACTION_TRACKED = 'tracked';

    const TYPE_SCHEDULED = 'scheduled';
    const TYPE_TODO = 'todo';

    const RECURRING_NONE = 'none';
    const RECURRING_DAILY = 'daily';
    const RECURRING_DAY = 'day';
    const RECURRING_WEEKLY = 'weekly';
    const RECURRING_MONTHLY = 'monthly';
    const RECURRING_YEARLY = 'yearly';

    const EVENT_TYPE_BLANK = '';
    const EVENT_TYPE_SCHEDULED = 'scheduled';
    const EVENT_TYPE_TODO = 'todo';
}
