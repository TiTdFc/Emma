<?php

declare(strict_types=1);

namespace App\Utility;

class CognitiveTestResult
{
    /**
     * @var int
     */
    private $countShapes;

    /**
     * @var int
     */
    private $countCorrect;

    /**
     * @var float
     */
    private $percentCorrect;

    /**
     * @var float
     */
    private $averageResponseTime;

    public function __construct(
        int $countShapes,
        int $countCorrect,
        float $percentCorrect,
        float $averageResponseTime)
    {
        $this->countShapes = $countShapes;
        $this->countCorrect = $countCorrect;
        $this->percentCorrect = $percentCorrect;
        $this->averageResponseTime = $averageResponseTime;
    }

    public function getCountShapes(): int
    {
        return $this->countShapes;
    }

    public function getCountCorrect(): int
    {
        return $this->countCorrect;
    }

    public function getPercentCorrect(): float
    {
        return $this->percentCorrect;
    }

    public function getAverageResponseTime(): float
    {
        return $this->averageResponseTime;
    }
}
