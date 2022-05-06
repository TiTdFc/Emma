<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * GoalSettingDataExample
 *
 * @ORM\Table(name="goal_setting_data_example")
 * @ORM\Entity
 */
class GoalSettingDataExample
{
    /**
     ** @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(name="goal", type="string", length=255, nullable=true)
     */
    private $goal;

    /**
     * @ORM\Column(name="strategy", type="string", length=255, nullable=true)
     */
    private $strategy;

    /**
     * @ORM\Column(name="gs_when", type="string", length=255, nullable=true)
     */
    private $when;

    /**
     * @ORM\Column(name="gs_where", type="string", length=255, nullable=true)
     */
    private $where;

    /**
     * @ORM\Column(name="with_whom", type="string", length=255, nullable=true)
     */
    private $withWhom;

    /**
     * @ORM\Column(name="how_one", type="string", length=255, nullable=true)
     */
    private $howOne;

    /**
     * @ORM\Column(name="how_two", type="string", length=255, nullable=true)
     */
    private $howTwo;

    /**
     * @ORM\Column(name="how_three", type="string", length=255, nullable=true)
     */
    private $howThree;

    /**
     * @ORM\Column(name="how_four", type="string", length=255, nullable=true)
     */
    private $howFour;

    /**
     * @ORM\Column(name="how_five", type="string", length=255, nullable=true)
     */
    private $howFive;

    /**
     * @ORM\Column(name="how_six", type="string", length=255, nullable=true)
     */
    private $howSix;

    /**
     * @ORM\Column(name="barriers", type="string", length=255, nullable=true)
     */
    private $barriers;

    /**
     * @ORM\Column(name="alternatives", type="string", length=255, nullable=true)
     */
    private $alternatives;

    /**
     * @ORM\Column(name="motivation", type="integer", nullable=true)
     */
    private $motivation;

    /**
     * @ORM\Column(name="confidence", type="integer", nullable=true)
     */
    private $confidence;

    /**
     * @ORM\Column(name="lesson_id", type="integer")
     */
    private $lessonId;

    /**
     * @ORM\Column(name="top_three_text", type="string", length=255, nullable=true)
     */
    private $topThreeText;

    /**
     * @ORM\Column(name="ba_text", type="string", length=255, nullable=true)
     */
    private $barrierAlternativeText;

    /**
     * @ORM\Column(name="motivation_text", type="string", length=255, nullable=true)
     */
    private $motivationText;

    /**
     * @ORM\Column(name="confidence_text", type="string", length=255, nullable=true)
     */
    private $confidenceText;

    /**
     * @ORM\Column(name="how_text", type="string", length=255, nullable=true)
     */
    private $howText;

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
    public function getGoal()
    {
        return $this->goal;
    }

    /**
     * @param mixed $goal
     */
    public function setGoal($goal): void
    {
        $this->goal = $goal;
    }

    /**
     * @return mixed
     */
    public function getStrategy()
    {
        return $this->strategy;
    }

    /**
     * @param mixed $strategy
     */
    public function setStrategy($strategy): void
    {
        $this->strategy = $strategy;
    }

    /**
     * @return mixed
     */
    public function getWhen()
    {
        return $this->when;
    }

    /**
     * @param mixed $when
     */
    public function setWhen($when): void
    {
        $this->when = $when;
    }

    /**
     * @return mixed
     */
    public function getWhere()
    {
        return $this->where;
    }

    /**
     * @param mixed $where
     */
    public function setWhere($where): void
    {
        $this->where = $where;
    }

    /**
     * @return mixed
     */
    public function getWithWhom()
    {
        return $this->withWhom;
    }

    /**
     * @param mixed $withWhom
     */
    public function setWithWhom($withWhom): void
    {
        $this->withWhom = $withWhom;
    }

    /**
     * @return mixed
     */
    public function getHowOne()
    {
        return $this->howOne;
    }

    /**
     * @param mixed $howOne
     */
    public function setHowOne($howOne): void
    {
        $this->howOne = $howOne;
    }

    /**
     * @return mixed
     */
    public function getHowTwo()
    {
        return $this->howTwo;
    }

    /**
     * @param mixed $howTwo
     */
    public function setHowTwo($howTwo): void
    {
        $this->howTwo = $howTwo;
    }

    /**
     * @return mixed
     */
    public function getHowThree()
    {
        return $this->howThree;
    }

    /**
     * @param mixed $howThree
     */
    public function setHowThree($howThree): void
    {
        $this->howThree = $howThree;
    }

    /**
     * @return mixed
     */
    public function getHowFour()
    {
        return $this->howFour;
    }

    /**
     * @param mixed $howFour
     */
    public function setHowFour($howFour): void
    {
        $this->howFour = $howFour;
    }

    /**
     * @return mixed
     */
    public function getHowFive()
    {
        return $this->howFive;
    }

    /**
     * @param mixed $howFive
     */
    public function setHowFive($howFive): void
    {
        $this->howFive = $howFive;
    }

    /**
     * @return mixed
     */
    public function getHowSix()
    {
        return $this->howSix;
    }

    /**
     * @param mixed $howSix
     */
    public function setHowSix($howSix): void
    {
        $this->howSix = $howSix;
    }

    /**
     * @return mixed
     */
    public function getBarriers()
    {
        return $this->barriers;
    }

    /**
     * @param mixed $barriers
     */
    public function setBarriers($barriers): void
    {
        $this->barriers = $barriers;
    }

    /**
     * @return mixed
     */
    public function getAlternatives()
    {
        return $this->alternatives;
    }

    /**
     * @param mixed $alternatives
     */
    public function setAlternatives($alternatives): void
    {
        $this->alternatives = $alternatives;
    }

    /**
     * @return mixed
     */
    public function getMotivation()
    {
        return $this->motivation;
    }

    /**
     * @param mixed $motivation
     */
    public function setMotivation($motivation): void
    {
        $this->motivation = $motivation;
    }

    /**
     * @return mixed
     */
    public function getConfidence()
    {
        return $this->confidence;
    }

    /**
     * @param mixed $confidence
     */
    public function setConfidence($confidence): void
    {
        $this->confidence = $confidence;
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

    /**
     * @return mixed
     */
    public function getTopThreeText()
    {
        return $this->topThreeText;
    }

    /**
     * @param mixed $topThreeText
     */
    public function setTopThreeText($topThreeText): void
    {
        $this->topThreeText = $topThreeText;
    }

    /**
     * @return mixed
     */
    public function getBarrierAlternativeText()
    {
        return $this->barrierAlternativeText;
    }

    /**
     * @param mixed $barrierAlternativeText
     */
    public function setBarrierAlternativeText($barrierAlternativeText): void
    {
        $this->barrierAlternativeText = $barrierAlternativeText;
    }

    /**
     * @return mixed
     */
    public function getMotivationText()
    {
        return $this->motivationText;
    }

    /**
     * @param mixed $motivationText
     */
    public function setMotivationText($motivationText): void
    {
        $this->motivationText = $motivationText;
    }

    /**
     * @return mixed
     */
    public function getConfidenceText()
    {
        return $this->confidenceText;
    }

    /**
     * @param mixed $confidenceText
     */
    public function setConfidenceText($confidenceText): void
    {
        $this->confidenceText = $confidenceText;
    }

    /**
     * @return mixed
     */
    public function getHowText()
    {
        return $this->howText;
    }

    /**
     * @param mixed $howText
     */
    public function setHowText($howText): void
    {
        $this->howText = $howText;
    }

}