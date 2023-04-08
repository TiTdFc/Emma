<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/20/21
 * Time: 3:44 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\GoalSettingDataRepository;

/**
 * GoalSettingData
 *
 * @ORM\Table(name="goal_setting_data")
 * @ORM\Entity(repositoryClass=GoalSettingDataRepository::class)
 */
class GoalSettingData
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
	public function getId() {
		return $this->id;
	}

	/**
	 * @param mixed $id
	 */
	public function setId( $id ) {
		$this->id = $id;
	}

	/**
	 * @return mixed
	 */
	public function getUserId() {
		return $this->userId;
	}

	/**
	 * @param mixed $userId
	 */
	public function setUserId( $userId ) {
		$this->userId = $userId;
	}

	/**
	 * @return mixed
	 */
	public function getGoal() {
		return $this->goal;
	}

	/**
	 * @param mixed $goal
	 */
	public function setGoal( $goal ) {
		$this->goal = $goal;
	}

	/**
	 * @return mixed
	 */
	public function getStrategy() {
		return $this->strategy;
	}

	/**
	 * @param mixed $strategy
	 */
	public function setStrategy( $strategy ) {
		$this->strategy = $strategy;
	}

	/**
	 * @return mixed
	 */
	public function getWhen() {
		return $this->when;
	}

	/**
	 * @param mixed $when
	 */
	public function setWhen( $when ) {
		$this->when = $when;
	}

	/**
	 * @return mixed
	 */
	public function getWhere() {
		return $this->where;
	}

	/**
	 * @param mixed $where
	 */
	public function setWhere( $where ) {
		$this->where = $where;
	}

	/**
	 * @return mixed
	 */
	public function getWithWhom() {
		return $this->withWhom;
	}

	/**
	 * @param mixed $withWhom
	 */
	public function setWithWhom( $withWhom ) {
		$this->withWhom = $withWhom;
	}

	/**
	 * @return mixed
	 */
	public function getTimeStamp() {
		return $this->timeStamp;
	}

	/**
	 * @param mixed $timeStamp
	 */
	public function setTimeStamp( $timeStamp ) {
		$this->timeStamp = $timeStamp;
	}

	/**
	 * @return mixed
	 */
	public function getHowOne() {
		return $this->howOne;
	}

	/**
	 * @param mixed $howOne
	 */
	public function setHowOne( $howOne ) {
		$this->howOne = $howOne;
	}

	/**
	 * @return mixed
	 */
	public function getHowTwo() {
		return $this->howTwo;
	}

	/**
	 * @param mixed $howTwo
	 */
	public function setHowTwo( $howTwo ) {
		$this->howTwo = $howTwo;
	}

	/**
	 * @return mixed
	 */
	public function getHowThree() {
		return $this->howThree;
	}

	/**
	 * @param mixed $howThree
	 */
	public function setHowThree( $howThree ) {
		$this->howThree = $howThree;
	}

	/**
	 * @return mixed
	 */
	public function getHowFour() {
		return $this->howFour;
	}

	/**
	 * @param mixed $howFour
	 */
	public function setHowFour( $howFour ) {
		$this->howFour = $howFour;
	}

	/**
	 * @return mixed
	 */
	public function getHowFive() {
		return $this->howFive;
	}

	/**
	 * @param mixed $howFive
	 */
	public function setHowFive( $howFive ) {
		$this->howFive = $howFive;
	}

	/**
	 * @return mixed
	 */
	public function getHowSix() {
		return $this->howSix;
	}

	/**
	 * @param mixed $howSix
	 */
	public function setHowSix( $howSix ) {
		$this->howSix = $howSix;
	}

	/**
	 * @return mixed
	 */
	public function getBarriers() {
		return $this->barriers;
	}

	/**
	 * @param mixed $barriers
	 */
	public function setBarriers( $barriers ) {
		$this->barriers = $barriers;
	}

	/**
	 * @return mixed
	 */
	public function getAlternatives() {
		return $this->alternatives;
	}

	/**
	 * @param mixed $alternatives
	 */
	public function setAlternatives( $alternatives ) {
		$this->alternatives = $alternatives;
	}

	/**
	 * @return mixed
	 */
	public function getMotivation() {
		return $this->motivation;
	}

	/**
	 * @param mixed $motivation
	 */
	public function setMotivation( $motivation ) {
		$this->motivation = $motivation;
	}

	/**
	 * @return mixed
	 */
	public function getConfidence() {
		return $this->confidence;
	}

	/**
	 * @param mixed $confidence
	 */
	public function setConfidence( $confidence ) {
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

}