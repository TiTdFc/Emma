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
    public function getMedicationsData() {
        $existingData = json_decode($this->healthTrackData, true);
        if (null === $existingData) {
            return null;
        }

        return [
            'slot' => $existingData['slot'],
            'value' => $existingData['value']
        ];
    }

    public function setMedicationData(string $slot, bool $on) {
        $this->healthTrackData = json_encode([
            'slot' => $slot,
            'value' => $on
        ]);
    }
}
