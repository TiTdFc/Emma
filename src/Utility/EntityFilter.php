<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;

class EntityFilter
{
    /**
     * Goes through the entities, and only leaves those that have the latest timestampLocal.
     * Delete any that have the latest event of 'deleted'
     *
     * @param iterable $entities
     * @return array
     */
    public static function leaveNewest(iterable $entities): array
    {
        $result = [];

        foreach($entities as $entity)
        {
            $key = $entity->getToken();
            if (!array_key_exists($key, $result)) {
                $result[$key] = $entity;
            } else {
                if ($entity->getAction() === Event::ACTION_DELETE) {
                    unset($result[$key]);
                } else {
                    // Event is already in the list, leave only the most recent one.
                    $currentEntity = $result[$key];
                    if ($currentEntity->isBefore($entity)) {
                        $result[$key] = $entity;
                    }
                }
            }
        }

        return array_values($result);
    }
}