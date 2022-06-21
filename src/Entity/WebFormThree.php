<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 3/15/21
 * Time: 11:08 AM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * WebFormThree
 *
 * @ORM\Table(name="web_form_three")
 * @ORM\Entity
 */
class WebFormThree {

	/**
	 ** @ORM\Id()
	 * @ORM\GeneratedValue()
	 * @ORM\Column(type="integer")
	 */
	private $id;

	/**
	 * @ORM\Column(name="question", type="string", length=255)
	 */
	private $question;

	/**
	 * @ORM\Column(name="correct", type="string", length=255, nullable=true)
	 */
	private $correct;

	/**
	 * @ORM\Column(name="incorrect", type="string", length=255, nullable=true)
	 */
	private $incorrect;

	/**
	 * @ORM\Column(name="hint", type="string", length=255)
	 */
	private $hint;

	/**
	 * @ORM\Column(name="correct_option", type="string", length=255)
	 */
	private $correctOption;

	/**
	 * @ORM\Column(name="incorrect_option", type="string", length=255)
	 */
	private $incorrectOption;

	/**
	 * @ORM\Column(name="incorrect_option_two", type="string", length=255, nullable=true)
	 */
	private $incorrectOptionTwo;

	/**
	 * @ORM\Column(name="incorrect_option_three", type="string", length=255, nullable=true)
	 */
	private $incorrectOptionThree;

	/**
	 * @ORM\Column(name="image", type="string", length=255, nullable=true)
	 */
	private $image;

	/**
	 * @ORM\Column(name="order", type="integer")
	 */
	private $order;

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
	public function getQuestion() {
		return $this->question;
	}

	/**
	 * @param mixed $question
	 */
	public function setQuestion( $question ) {
		$this->question = $question;
	}

	/**
	 * @return mixed
	 */
	public function getCorrect() {
		return $this->correct;
	}

	/**
	 * @param mixed $correct
	 */
	public function setCorrect( $correct ) {
		$this->correct = $correct;
	}

	/**
	 * @return mixed
	 */
	public function getIncorrect() {
		return $this->incorrect;
	}

	/**
	 * @param mixed $incorrect
	 */
	public function setIncorrect( $incorrect ) {
		$this->incorrect = $incorrect;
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
	public function getCorrectOption() {
		return $this->correctOption;
	}

	/**
	 * @param mixed $correctOption
	 */
	public function setCorrectOption( $correctOption ) {
		$this->correctOption = $correctOption;
	}

	/**
	 * @return mixed
	 */
	public function getIncorrectOption() {
		return $this->incorrectOption;
	}

	/**
	 * @param mixed $incorrectOption
	 */
	public function setIncorrectOption( $incorrectOption ) {
		$this->incorrectOption = $incorrectOption;
	}

	/**
	 * @return mixed
	 */
	public function getOrder() {
		return $this->order;
	}

	/**
	 * @param mixed $order
	 */
	public function setOrder( $order ) {
		$this->order = $order;
	}

	/**
	 * @return mixed
	 */
	public function getIncorrectOptionTwo() {
		return $this->incorrectOptionTwo;
	}

	/**
	 * @param mixed $incorrectOptionTwo
	 */
	public function setIncorrectOptionTwo( $incorrectOptionTwo ) {
		$this->incorrectOptionTwo = $incorrectOptionTwo;
	}

	/**
	 * @return mixed
	 */
	public function getImage() {
		return $this->image;
	}

	/**
	 * @param mixed $image
	 */
	public function setImage( $image ) {
		$this->image = $image;
	}

	/**
	 * @return mixed
	 */
	public function getIncorrectOptionThree() {
		return $this->incorrectOptionThree;
	}

	/**
	 * @param mixed $incorrectOptionThree
	 */
	public function setIncorrectOptionThree( $incorrectOptionThree ) {
		$this->incorrectOptionThree = $incorrectOptionThree;
	}


}