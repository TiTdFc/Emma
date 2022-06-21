<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/20/21
 * Time: 12:32 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * GoalSettingPlan
 *
 * @ORM\Table(name="goal_setting_plan")
 * @ORM\Entity
 */
class GoalSettingPlan
{
	/**
	 ** @ORM\Id()
	 * @ORM\GeneratedValue()
	 * @ORM\Column(type="integer")
	 */
	private $id;

	/**
	 * @ORM\Column(name="subtitle", type="string", length=255)
	 */
	private $subtitle;

	/**
	 * @ORM\Column(name="question_one", type="string", length=255)
	 */
	private $questionOne;

	/**
	 * @ORM\Column(name="question_two", type="string", length=255, nullable=true)
	 */
	private $questionTwo;

	/**
	 * @ORM\Column(name="main_question", type="string", length=255)
	 */
	private $mainQuestion;

	/**
	 * @ORM\Column(name="hint", type="string", length=255)
	 */
	private $hint;

    /**
     * @ORM\Column(name="audio_file", type="string", length=255)
     */
    private $audioFile;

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
	public function getSubtitle() {
		return $this->subtitle;
	}

	/**
	 * @param mixed $subtitle
	 */
	public function setSubtitle( $subtitle ) {
		$this->subtitle = $subtitle;
	}

	/**
	 * @return mixed
	 */
	public function getQuestionOne() {
		return $this->questionOne;
	}

	/**
	 * @param mixed $questionOne
	 */
	public function setQuestionOne( $questionOne ) {
		$this->questionOne = $questionOne;
	}

	/**
	 * @return mixed
	 */
	public function getQuestionTwo() {
		return $this->questionTwo;
	}

	/**
	 * @param mixed $questionTwo
	 */
	public function setQuestionTwo( $questionTwo ) {
		$this->questionTwo = $questionTwo;
	}

	/**
	 * @return mixed
	 */
	public function getMainQuestion() {
		return $this->mainQuestion;
	}

	/**
	 * @param mixed $mainQuestion
	 */
	public function setMainQuestion( $mainQuestion ) {
		$this->mainQuestion = $mainQuestion;
	}

	/**
	 * @return mixed
	 */
	public function getHint() {
		return $this->hint;
	}

	/**
	 * @param mixed $hint
	 */
	public function setHint( $hint ) {
		$this->hint = $hint;
	}

    /**
     * @return mixed
     */
    public function getAudioFile()
    {
        return $this->audioFile;
    }

    /**
     * @param mixed $audioFile
     */
    public function setAudioFile($audioFile): void
    {
        $this->audioFile = $audioFile;
    }


}