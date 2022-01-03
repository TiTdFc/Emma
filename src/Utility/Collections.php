<?php

declare(strict_types=1);

namespace App\Utility;

use Countable;
use Exception;
use InvalidArgumentException;
use LogicException;
use Ramsey\Uuid\UuidInterface;
use Symfony\Component\PropertyAccess\PropertyAccessor;

class Collections
{
    /**
     * For each item, gets the $key value from the item and returns an array of the keys.
     *
     * Note that the array might contain duplicates.
     *
     * @param $items
     * @param $key
     *
     * @return array
     */
    public static function pluck(iterable $items, string $key): array
    {
        $propertyAccessor = new PropertyAccessor();

        $pluckedItems = [];

        foreach ($items as $item) {
            $pluckedItems[] = $propertyAccessor->getValue($item, $key);
        }

        return $pluckedItems;
    }

    /**
     * For each item, gets the $key value from the item and returns an array of the keys.
     *
     * @param $items
     * @param $key
     *
     * @return array
     */
    public static function pluckNoDuplicates(iterable $items, string $key): array
    {
        $propertyAccessor = new PropertyAccessor();

        $pluckedItems = [];
        $properties = [];

        foreach ($items as $item) {
            $value = $propertyAccessor->getValue($item, $key);

            if (array_key_exists($value, $properties)) {
                continue;
            }

            $properties[$value] = true;
            $pluckedItems[] = $value;
        }

        return $pluckedItems;
    }

    /**
     * Returns an associative array where each key points to an item.
     * The key is the property value of item returned by $key.
     *
     * If you have an array of objects with uuids, you can then create an associative array
     * where each key is the uuid and it maps to the object.
     *
     * This method assumes the key will be unique.
     *
     * @param $items
     * @param $key
     *
     * @return array
     *
     * @throws LogicException if the keys are not unique
     */
    public static function mapByKeyUnique(iterable $items, string $key): array
    {
        $result = [];

        $propertyAccessor = new PropertyAccessor();

        foreach ($items as $item) {
            $itemKey = $propertyAccessor->getValue($item, $key);

            if (array_key_exists($itemKey, $result)) {
                throw new LogicException("Key $itemKey already in result. Property path $key");
            }

            $result[$itemKey] = $item;
        }

        return $result;
    }

    /**
     * Returns all of the keys that are in $keys, but not in $array.
     */
    public static function findMissingArrayKeys(array $array, iterable $keys): array
    {
        $missingKeys = [];

        foreach($keys as $key)
        {
            if (!array_key_exists($key, $array))
            {
                $missingKeys[] = $key;
            }
        }

        return $missingKeys;
    }

    public static function removeWhere(array& $ara, callable $remove) {
        $toRemove = [];

        foreach($ara as $key => $value) {
            if($remove($value)) {
                $toRemove[] = $key;
            }
        }

        foreach($toRemove as $key) {
            unset($ara[$key]);
        }
    }
}
