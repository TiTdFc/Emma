<?php

namespace App\Utility;

class GoalProgressBar
{
    /**
     * The current value of the progress bar. May be more than goal.
     * @var float
     */
    private $value;

    /**
     * The goal for the progress bar. This can be exceeded.
     * @var float
     */
    private $goal;

    /**
     * The maximum amount of the progress bar.
     * @var float
     */
    private $max;

    /**
     * The number of steps requested to be drawn.
     * @var int
     */
    private $inputSteps;

    /**
     * The final number of steps that will be used.
     *
     * @var int
     */
    private $steps;

    /**
     * The percentage of the progress bar that the $value should occupy.
     *
     * @var float
     */
    private $amountWidth;

    /**
     * The percentage of the progress bar that the $goal amount should occupy.
     *
     * @var float
     */
    private $goalWidth;

    /**
     * The percentage width of each step displaying a value.
     * A Step shows where on the graph a value is.
     * So if a graph is from 0-100, and there are 10 steps, steps will show
     * 10, 20, 30, ..., 100, and the step width with be 10%.
     *
     * @var float
     */
    private $stepWidth;

    public function __construct(float $value, float $goal, int $steps = 10)
    {
        $this->value = $value;
        $this->goal = $goal;
        $this->inputSteps = $steps;

        $this->max = max($this->value, $this->goal);
        $this->amountWidth = $this->calculateAmountWidth($value, $goal);
        $this->goalWidth = $this->calculateGoalWidth($value, $goal);

        $this->steps = $steps;
        if ($this->max < $steps) {
            $this->steps = intval($this->max);
        }

        $this->stepWidth = $this->calculateStepWidth($this->steps);
    }

    private function calculateAmountWidth(float $value, float $goal): float
    {
        if ($value === 0.0 || $goal === 0.0) {
            return 0;
        }

        if ($value < $goal) {
            return $value / $goal;
        }

        return $goal / $value;
    }

    private function calculateGoalWidth(float $value, float $goal): float
    {
        if ($value < $goal)
        {
            return 0.0;
        }

        if ($value === 0.0) {
            return 0.0;
        }

        return ($value - $goal) / $value;
    }

    private function calculateStepWidth(int $steps): float
    {
        if ($steps === 0) {
            return 0;
        }

        return 100.0 / floatval($steps);
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function getGoal(): float
    {
        return $this->goal;
    }

    public function getMax()
    {
        return $this->max;
    }

    public function getInputSteps(): int
    {
        return $this->inputSteps;
    }

    public function getSteps(): int
    {
        return $this->steps;
    }

    public function getAmountWidth(): float
    {
        return $this->amountWidth;
    }

    public function getGoalWidth(): float
    {
        return $this->goalWidth;
    }

    public function getStepWidth(): float
    {
        return $this->stepWidth;
    }
}