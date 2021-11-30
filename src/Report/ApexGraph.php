<?php

declare(strict_types=1);

namespace App\Report;

class ApexGraph
{
    private $data;

    /** @var float */
    private $min;

    /** @var float */
    private $max;

    /** @var int */
    private $ticks;

    /** @var boolean */
    private $showXAxisLabels;

    /** @var GraphMiscData|null */
    private $misc;

    private $goal;

    public function __construct(...$seriesData)
    {
        $this->min = 100000000;
        $this->max = -10000000;
        $this->ticks = 10;
        $this->data = [];
        $this->showXAxisLabels = true;
        $this->misc = null;

        foreach($seriesData as $series) {
            $this->addData($series);
        }
    }

    public function addData(ApexSeries $series): self
    {
        $this->data[] = [
            'name' => $series->getName(),
            'data' => $series->getData(),
            'dash' => $series->getDash(),
            'width' => $series->getWidth(),
            'markerSize' => $series->getMarkerSize(),
            'color' => $series->getColor(),
            'type' => $series->getType()
        ];

        foreach($series->getData() as $datum) {
            $y = $datum['y'];
            if ($this->max < $y) {
                $this->max = $y;
            }

            if ($this->min > $y) {
                $this->min = $y;
            }
        }

        return $this;
    }

    public function setMin(?float $value): self
    {
        $this->min = $value;

        return $this;
    }

    public function getMin(): float
    {
        return $this->min;
    }

    public function setMax(?float $max): self
    {
        $this->max = $max;

        return $this;
    }

    public function addMax(float $delta): self
    {
        $this->max += $delta;

        return $this;
    }

    public function getMax(): float
    {
        return $this->max;
    }

    public function getData()
    {
        return $this->data;
    }

    // TODO remove?
    public function getYDataValue(string $seriesName, int $dataIndex, $defaultValue  = '')
    {
        if ( !array_key_exists($seriesName, $this->data) ) {
            return $defaultValue;
        }

        $items = $this->data[$seriesName]['data'];

        if ( count($items) <= $dataIndex ) {
            return $defaultValue;
        }

        return $items[$dataIndex]['y'];
    }

    public function setTicks(int $value): self
    {
        $this->ticks = $value;
        return $this;
    }

    public function getTicks(): int
    {
        return $this->ticks;
    }

    public function roundYMaxTo(float $value): self
    {
        $remainder = $this->max % $value;
        if ($remainder == 0) {
            return $this;
        }

        $this->max += $value - $remainder;

        return $this;
    }

    public function roundY(float $value): self
    {
        // Comments below provide a sample situation to help illustrate the logic
        // $value = 10
        // $max = 300
        // $ticks = 8

        // If the max is evenly divisible by the ticks, don't need to make any adjustments
        $remainder = $this->max % $this->ticks;
        if ($remainder == 0) {
            return $this;
        }

        // 300 / 8 = 37.5
        // This is bad because each axis line increases by a fractional amount, 37.5
        // We want to round this to be a nicer number, 40 being the goal
        // $division = 37
        $division = floor($this->max / $this->ticks);

        // $remainder = 7
        $remainder = $division % $value;

        // 3
        $difference = $value - $remainder;

        // Make each step 40 = 37 + 3
        // Then the max is 40 * 8 = 320
        $this->max = ($division + $difference) * $this->ticks;

        return $this;
    }

    public function getGoal()
    {
        return $this->goal;
    }

    public function setGoal($goal)
    {
        $this->goal = $goal;
        return $this;
    }

    public function getShowXAxisLabels(): bool
    {
        return $this->showXAxisLabels;
    }

    public function setShowXAxisLabels(bool $showXAxisLabels): self
    {
        $this->showXAxisLabels = $showXAxisLabels;
        return $this;
    }

    public function setMiscData(GraphMiscData $graphMiscData): self
    {
        $this->misc = $graphMiscData;

        return $this;
    }

    public function getMiscData(): ?GraphMiscData
    {
        return $this->misc;
    }
}
