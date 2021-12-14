<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Event;

class EntityFilter
{
    /**
     * Goes through the entities, and only leaves those that have the latest timestampLocal.
     * Delete any that have the latest event of 'deleted'
     * Entities are only compared if they have the same 'token'.
     *
     * @param iterable $entities
     * @return array
     */
    public static function leaveNewestByToken(iterable $entities): array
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

    /**
     * Goes through the entities, and only leaves those that have the latest id.
     * Delete any that have the latest event of 'deleted'
     * Entities are only compared if they have the same 'token'.
     *
     * @param iterable $entities
     * @return array
     */
    public static function leaveNewestByTokenUsingId(iterable $entities): array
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
                    if ($currentEntity->getId() < $entity->getId()) {
                        $result[$key] = $entity;
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Get the latest entity for a given token from a list of entities.
     * List of entities can have entities of other tokens.
     *
     * @return mixed|null
     */
    public static function leaveNewestOneById(string $token, iterable $entities)
    {
        $filtered = self::leaveNewestByTokenUsingId($entities);

        if (!array_key_exists($token, $filtered)) {
            return null;
        }

        return $filtered[$token];
    }
}