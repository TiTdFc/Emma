<?php

declare(strict_types=1);

namespace App\Utility;

class CategoryValue
{
    /** @var string */
    private $target;

    /** @var int */
    private $rating;

    public function __construct(string $target, int $rating)
    {
        $this->target = $target;
        $this->rating = $rating;
    }

    public function getTarget(): string
    {
        return $this->target;
    }

    public function getRating(): int
    {
        return $this->rating;
    }
}
