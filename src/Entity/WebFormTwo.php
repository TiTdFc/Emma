<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 3/29/21
 * Time: 4:21 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * WebFormTwo
 *
 * @ORM\Table(name="web_form_two")
 * @ORM\Entity
 */
class WebFormTwo {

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
	 * @ORM\Column(name="back_text", type="string", length=255)
	 */
	private $backText;

	/**
	 * @ORM\Column(name="next_text", type="string", length=255)
	 */
	private $nextText;

    /**
     * @ORM\Column(name="break_text", type="string", length=255, nullable=true)
     */
    private $breakText;

    /**
     * @ORM\Column(name="back_id", type="integer")
     *
     * Note: the back ID is specific to WebFormTwo and indicates the last breakpoint, not the previous page
     */
    private $backId;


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
    public function getBackText()
    {
        return $this->backText;
    }

    /**
     * @param mixed $backText
     */
    public function setBackText($backText): void
    {
        $this->backText = $backText;
    }

    /**
     * @return mixed
     */
    public function getNextText()
    {
        return $this->nextText;
    }

    /**
     * @param mixed $nextText
     */
    public function setNextText($nextText): void
    {
        $this->nextText = $nextText;
    }

    /**
     * @return mixed
     */
    public function getBreakText()
    {
        return $this->breakText;
    }

    /**
     * @param mixed $breakText
     */
    public function setBreakText($breakText): void
    {
        $this->breakText = $breakText;
    }

    /**
     * @return mixed
     */
    public function getBackId()
    {
        return $this->backId;
    }

    /**
     * @param mixed $backId
     */
    public function setBackId($backId): void
    {
        $this->backId = $backId;
    }


}