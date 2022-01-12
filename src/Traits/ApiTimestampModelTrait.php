<?php

declare(strict_types=1);

namespace App\Traits;

use DateTime;

/**
 * Multiple entities come in the API with a timestamp and a timezone offset.
 * This trait provides those fields and convenience methods to work with them.
 */
trait ApiTimestampModelTrait
{
    /** @var string */
    private $timestampLocal;

    /** @var string */
    private $timestampUtcOffset;

    public function getTimestampLocal(): string
    {
        return $this->timestampLocal;
    }

    public function getTimestampLocalAsDate(): DateTime
    {
        return new DateTime($this->timestampLocal);
    }

    public function setTimestampLocal(string $timestampLocal): self
    {
        $this->timestampLocal = $timestampLocal;
        return $this;
    }

    public function getTimestampUtcOffset(): string
    {
        return $this->timestampUtcOffset;
    }

    public function setTimestampUtcOffset(string $timestampUtcOffset): self
    {
        $this->timestampUtcOffset = $timestampUtcOffset;
        return $this;
    }

    protected function initializeApiTimestampModelTrait()
    {
        $this->timestampLocal = '';
        $this->timestampUtcOffset = '';
    }
}
