<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Utility\DateUtil;
use DateTime;
use Symfony\Component\Validator\Constraints as Assert;

class ApiTimestampModel
{
    /**
     * @var string|null
     * @Assert\NotNull()
     */
    private $timestampLocal;

    /**
     * @var string|null
     * @Assert\NotNull()
     */
    private $timestampUtcOffset;

    public function __construct()
    {
    }

    public function getTimestampLocal(): ?string
    {
        return $this->timestampLocal;
    }

    public function setTimestampLocal(?string $timestampLocal): self
    {
        $this->timestampLocal = $timestampLocal;
        return $this;
    }

    public function getTimestampUtcOffset(): ?string
    {
        return $this->timestampUtcOffset;
    }

    public function setTimestampUtcOffset(?string $timestampUtcOffset): self
    {
        $this->timestampUtcOffset = $timestampUtcOffset;
        return $this;
    }

    public function toDateTime(): DateTime
    {
        return DateUtil::utcFromStrings($this->timestampLocal, $this->timestampUtcOffset);
    }
}