<?php

declare(strict_types=1);

namespace App\Report;

class ApexSeries
{
    const COLOR_BLUE = '#2d7af6FF';
    const COLOR_ORANGE = '#e08247FF';

    /** @var string */
    private $name;

    /** @var int */
    private $width;

    /** @var int */
    private $dash;

    /** @var int */
    private $markerSize;

    /** @var string */
    private $color;

    /** @var string */
    private $type;

    /** @var array */
    private $data;

    public static function goal(string $name, array $data): self
    {
        $goalSeries = new ApexSeries($name, $data);
        $goalSeries->setDash(8)
                   ->noMarkers()
                   ->setColor(self::COLOR_ORANGE)
        ;

        return $goalSeries;
    }

    public function __construct(string $name, array $data)
    {
        $this->name = $name;
        $this->data = $data;
        $this->dash = 0;
        $this->markerSize = 8;
        $this->width = 5;
        $this->color = self::COLOR_BLUE;
        $this->type = ApexGraphType::TYPE_LINE;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDash(): int
    {
        return $this->dash;
    }

    public function setDash(int $dash): self
    {
        $this->dash = $dash;
        return $this;
    }

    public function getMarkerSize(): int
    {
        return $this->markerSize;
    }

    public function setMarkerSize(int $markerSize): self
    {
        $this->markerSize = $markerSize;
        return $this;
    }

    public function noMarkers(): self
    {
        return $this->setMarkerSize(0);
    }

    public function getWidth(): int
    {
        return $this->width;
    }

    public function setWidth(int $width): self
    {
        $this->width = $width;
        return $this;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): ApexSeries
    {
        $this->color = $color;
        return $this;
    }

    public function makeInvisible(): self
    {
        $this->noMarkers();
        $this->setWidth(0);

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getYValueForX($x)
    {
        foreach($this->data as $value)
        {
            if ($value['x'] === $x)
            {
                return $value['y'];
            }
        }

        return null;
    }

    public function getXValues(): array
    {
        $values = [];

        foreach($this->data as $xy) {
            $values[] = $xy['x'];
        }

        return $values;
    }

    public function getYValues(): array
    {
        $values = [];

        foreach($this->data as $xy) {
            $values[] = $xy['y'];
        }

        return $values;
    }

    public function isEmpty(): bool
    {
        return count($this->data) === 0;
    }

    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }
}
