<?php

declare(strict_types=1);

namespace App\Api;

use DateTime;

class ApiUtil
{
    public static function boolToString(bool $value): string
    {
        return $value ? "1" : "0";
    }

    public static function nullableStringToString(?string $value): string
    {
        if (null === $value) {
            return '';
        }

        return $value;
    }

    public static function formatDateTime(?DateTime $dateTime): string
    {
        if (null === $dateTime) {
            return '';
        }

        return $dateTime->format('Y-m-d H:i:s');
    }

    public static function formatDate(?DateTime $dateTime): string
    {
        if (null === $dateTime) {
            return '';
        }

        return $dateTime->format('Y-m-d');
    }

    public static function formatTime(?DateTime $dateTime): string
    {
        if (null === $dateTime) {
            return '';
        }

        return $dateTime->format('H:i:s');
    }
}