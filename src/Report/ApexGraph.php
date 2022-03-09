<?php

declare(strict_types=1);

namespace App\Report;

class ApexGraph
{
    /** @var ApexSeries[] */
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

    /** @var string */
    private $title;

    /** @var string|null */
    private $yAxisTitle;

    private $goal;

    /** @var string */
    private $xAxisType;

    /** @var bool */
    private $goalMet;

    private $progress;

    /** @var float */
    private $total;

    public function __construct(...$seriesData)
    {
        $this->min = 100000000;
        $this->max = -10000000;
        $this->ticks = 10;
        $this->data = [];
        $this->showXAxisLabels = true;
        $this->misc = null;
        $this->goalMet = false;
        $this->progress = null;
        $this->xAxisType = 'datetime';
        $this->title = '';
        $this->yAxisTitle = null;
        $this->total = 0;

        foreach($seriesData as $series) {
            $this->addData($series);
        }
    }

    public function addData(ApexSeries $series): self
    {
        $this->data[] = $series;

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

    public function ceilingMax(): self
    {
        $this->max = ceil($this->max);

        return $this;
    }

    public function considerMax(float $max): self
    {
        if ($this->max < $max) {
            $this->max = $max;
        }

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
        if ($this->max <= $value) {
            $this->max = $value;
            return $this;
        }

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

    public function setGoalMet(bool $goalMet): self
    {
        $this->goalMet = $goalMet;
        return $this;
    }

    public function getGoalMet(): bool
    {
        return $this->goalMet;
    }

    public function getProgress()
    {
        return $this->progress;
    }

    public function setProgress($progress): self
    {
        $this->progress = $progress;
        return $this;
    }

    public function getXAxisType(): string
    {
        return $this->xAxisType;
    }

    public function setXAxisType(string $xAxisType): self
    {
        $this->xAxisType = $xAxisType;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getYAxisTitle(): ?string
    {
        return $this->yAxisTitle;
    }

    public function setYAxisTitle(?string $yAxisTitle): self
    {
        $this->yAxisTitle = $yAxisTitle;
        return $this;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function setTotal(float $total): self
    {
        $this->total = $total;
        return $this;
    }

    public function toArray(): array {
        $options = [
            'chart' => [
                'height' => 360,
                'toolbar' => [
                    'show' => false,
                ]
            ],
            'title' => [
                'text' => $this->title,
                'align' => 'center',
                'style' => [
                    'fontSize' => '22px'
                ]
            ],
            'dataLabels' => [
                'enabledOnSeries' => [0]
            ],
            'tooltip' => [
                'enabledOnSeries' => [0]
            ],
            'legend' => [
                'show' => false,
            ],
            'xaxis' => [
                'type' => $this->xAxisType,
                'labels' => [
                    'show' => $this->showXAxisLabels
                ],
                'axisTicks' => [
                    'show' => false
                ],
            ],
            'yaxis' => [
                'show' => true,
                'min' => $this->min,
                'max' => $this->max,
                'decimalsInFloat' => 0,
                'tickAmount' => $this->ticks,
                'title' => [
                    'style' => [
                        'fontSize' => 18,
                        'fontWeight' => 400,
                    ]
                ],
                'labels' => [
                    'style' => [
                        'fontSize' => 18
                    ]
                ]
            ]
        ];

        if (null !== $this->yAxisTitle) {
            $options['yaxis']['title']['text'] = $this->yAxisTitle;
        }

        $series = [];
        $strokeWidth = [];
        $markers = [];
        $dashes = [];
        $colors = [];

        $containsBar = false;
        foreach($this->data as $apexSeries) {
            $series[] = [
                'type' => $apexSeries->getType(),
                'name' => $apexSeries->getName(),
                'data' => $apexSeries->getData(),
            ];

            if ($apexSeries->getType() === 'bar') {
                $containsBar = true;
            }

            $strokeWidth[] = $apexSeries->getWidth();
            $markers[] = $apexSeries->getMarkerSize();
            $dashes[] = $apexSeries->getDash();
            $colors[] = $apexSeries->getColor();
        }

        $options['series'] = $series;

        $options['stroke'] = [
            'width' => $strokeWidth,
            'curve' => 'straight',
            'dashArray' => $dashes,
        ];

        $options['markers'] = [
            'size' => $markers,
        ];

        $options['colors'] = $colors;

        if ($containsBar) {
            $options['plotOptions'] = [
                'bar' => [
                    'columnWidth' => '33%'
                ]

            ];

            $options['xaxis']['tickPlacement'] = 'between';
        }

        return $options;
    }
}
