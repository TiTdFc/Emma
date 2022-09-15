<?php

namespace App\Entity;

use App\Traits\LocalTimestampableTrait;
use App\Utility\DateRange;
use App\Utility\DateUtil;
use App\Utility\OpenDateRange;
use App\Utility\Uuid;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="training_events")
 * @ORM\Entity
 */
class TrainingEvent extends BaseEvent
{
}
