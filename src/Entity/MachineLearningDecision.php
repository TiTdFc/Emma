<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * MachineLearningDecision
 *
 * @ORM\Table(name="ml_decision")
 * @ORM\Entity(repositoryClass="App\Repository\MachineLearningDecisionRepository")
 */
class MachineLearningDecision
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
     * @ORM\Column(name="current_page_id", type="integer")
     */
    private $currentPageId;

    /**
     * @ORM\Column(name="decision_page_id", type="integer")
     */
    private $decisionPageId;

    /**
     * @ORM\Column(name="time_stamp", type="datetime", nullable=true)
     */
    private $timeStamp;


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
    public function getCurrentPageId()
    {
        return $this->currentPageId;
    }

    /**
     * @param mixed $currentPageId
     */
    public function setCurrentPageId($currentPageId): void
    {
        $this->currentPageId = $currentPageId;
    }

    /**
     * @return mixed
     */
    public function getDecisionPageId()
    {
        return $this->decisionPageId;
    }

    /**
     * @param mixed $decisionPageId
     */
    public function setDecisionPageId($decisionPageId): void
    {
        $this->decisionPageId = $decisionPageId;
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

}