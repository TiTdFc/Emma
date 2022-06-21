<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 3/30/21
 * Time: 4:06 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * WebFormOne
 *
 * @ORM\Table(name="web_form_one")
 * @ORM\Entity
 */
class WebFormOne {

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
	 * @ORM\Column(name="options", type="array", length=255)
	 */
	private $options;

	/**
	 * @ORM\Column(name="hint", type="string", length=255)
	 */
	private $hint;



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
	public function getOptions() {
		return $this->options;
	}

	/**
	 * @param mixed $options
	 */
	public function setOptions( $options ) {
		$this->options = $options;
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


}