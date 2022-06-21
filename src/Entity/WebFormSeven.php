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
 * WebFormSeven
 *
 * @ORM\Table(name="web_form_seven")
 * @ORM\Entity
 */
class WebFormSeven {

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
     * @ORM\Column(name="hint", type="string", length=255, nullable=true)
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
    public function getOptionOne()
    {
        return $this->optionOne;
    }

    /**
     * @param mixed $optionOne
     */
    public function setOptionOne($optionOne): void
    {
        $this->optionOne = $optionOne;
    }

    /**
     * @return mixed
     */
    public function getOptionTwo()
    {
        return $this->optionTwo;
    }

    /**
     * @param mixed $optionTwo
     */
    public function setOptionTwo($optionTwo): void
    {
        $this->optionTwo = $optionTwo;
    }

    /**
     * @return mixed
     */
    public function getOptionThree()
    {
        return $this->optionThree;
    }

    /**
     * @param mixed $optionThree
     */
    public function setOptionThree($optionThree): void
    {
        $this->optionThree = $optionThree;
    }

    /**
     * @return mixed
     */
    public function getOptionFour()
    {
        return $this->optionFour;
    }

    /**
     * @param mixed $optionFour
     */
    public function setOptionFour($optionFour): void
    {
        $this->optionFour = $optionFour;
    }

    /**
     * @return mixed
     */
    public function getHint()
    {
        return $this->hint;
    }

    /**
     * @param mixed $hint
     */
    public function setHint($hint): void
    {
        $this->hint = $hint;
    }


}