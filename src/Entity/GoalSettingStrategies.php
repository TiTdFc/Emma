<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * GoalSettingStrategies
 *
 * @ORM\Table(name="goal_setting_strategies")
 * @ORM\Entity
 */
class GoalSettingStrategies
{
    /**
     ** @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(name="user_id", type="integer")
     */
    private $userId;

    /**
     * @ORM\Column(name="strategy_one", type="string", length=255, nullable=true)
     */
    private $strategyOne;

    /**
     * @ORM\Column(name="strategy_two", type="string", length=255, nullable=true)
     */
    private $strategyTwo;

    /**
     * @ORM\Column(name="strategy_three", type="string", length=255, nullable=true)
     */
    private $strategyThree;

    /**
     * @ORM\Column(name="strategy_main", type="string", length=255, nullable=true)
     */
    private $strategyMain;

    /**
     * @ORM\Column(name="time_stamp", type="datetime", nullable=true)
     */
    private $timeStamp;

    /**
     * @ORM\Column(name="lesson_id", type="integer")
     */
    private $lessonId;

    /**
     * GoalSettingData constructor.
     */
    public function __construct()
    {
        $this->timeStamp = new DateTime ("now");
    }

    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param mixed $id
     */
    public function setId($id): void
    {
        $this->id = $id;
    }

    /**
     * @return mixed
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param mixed $userId
     */
    public function setUserId($userId): void
    {
        $this->userId = $userId;
    }

    /**
     * @return mixed
     */
    public function getStrategyOne()
    {
        return $this->strategyOne;
    }

    /**
     * @param mixed $strategyOne
     */
    public function setStrategyOne($strategyOne): void
    {
        $this->strategyOne = $strategyOne;
    }

    /**
     * @return mixed
     */
    public function getStrategyTwo()
    {
        return $this->strategyTwo;
    }

    /**
     * @param mixed $strategyTwo
     */
    public function setStrategyTwo($strategyTwo): void
    {
        $this->strategyTwo = $strategyTwo;
    }

    /**
     * @return mixed
     */
    public function getStrategyThree()
    {
        return $this->strategyThree;
    }

    /**
     * @param mixed $strategyThree
     */
    public function setStrategyThree($strategyThree): void
    {
        $this->strategyThree = $strategyThree;
    }

    /**
     * @return mixed
     */
    public function getStrategyMain()
    {
        return $this->strategyMain;
    }

    /**
     * @param mixed $strategyMain
     */
    public function setStrategyMain($strategyMain): void
    {
        $this->strategyMain = $strategyMain;
    }

    /**
     * @return DateTime
     */
    public function getTimeStamp(): DateTime
    {
        return $this->timeStamp;
    }

    /**
     * @param DateTime $timeStamp
     */
    public function setTimeStamp(DateTime $timeStamp): void
    {
        $this->timeStamp = $timeStamp;
    }

    /**
     * @return mixed
     */
    public function getLessonId()
    {
        return $this->lessonId;
    }

    /**
     * @param mixed $lessonId
     */
    public function setLessonId($lessonId): void
    {
        $this->lessonId = $lessonId;
    }


}