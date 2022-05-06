<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/6/21
 * Time: 3:33 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * WebFormOneData
 *
 * @ORM\Table(name="web_form_one_data")
 * @ORM\Entity
 */
class WebFormOneData {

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
	 * @ORM\Column(name="data_date", type="datetime", nullable=true)
	 */
	private $dataDate;

	/**
	 * @ORM\Column(name="option_one", type="string", length=255, nullable=true)
	 */
	private $optionOne;

	/**
	 * @ORM\Column(name="option_two", type="string", length=255, nullable=true)
	 */
	private $optionTwo;

	/**
	 * @ORM\Column(name="option_three", type="string", length=255, nullable=true)
	 */
	private $optionThree;

	/**
	 * @ORM\Column(name="option_four", type="string", length=255, nullable=true)
	 */
	private $optionFour;

    /**
     * @ORM\Column(name="lesson_id", type="integer")
     */
    private $lessonId;

	/**
	 * WebFormOneData constructor.
	 */
	public function __construct()
	{
		$this->dataDate = new DateTime ("now");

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
	public function getDataDate() {
		return $this->dataDate;
	}

	/**
	 * @param mixed $dataDate
	 */
	public function setDataDate( $dataDate ) {
		$this->dataDate = $dataDate;
	}

	/**
	 * @return mixed
	 */
	public function getOptionOne() {
		return $this->optionOne;
	}

	/**
	 * @param mixed $optionOne
	 */
	public function setOptionOne( $optionOne ) {
		$this->optionOne = $optionOne;
	}

	/**
	 * @return mixed
	 */
	public function getOptionTwo() {
		return $this->optionTwo;
	}

	/**
	 * @param mixed $optionTwo
	 */
	public function setOptionTwo( $optionTwo ) {
		$this->optionTwo = $optionTwo;
	}

	/**
	 * @return mixed
	 */
	public function getOptionThree() {
		return $this->optionThree;
	}

	/**
	 * @param mixed $optionThree
	 */
	public function setOptionThree( $optionThree ) {
		$this->optionThree = $optionThree;
	}

	/**
	 * @return mixed
	 */
	public function getOptionFour() {
		return $this->optionFour;
	}

	/**
	 * @param mixed $optionFour
	 */
	public function setOptionFour( $optionFour ) {
		$this->optionFour = $optionFour;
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