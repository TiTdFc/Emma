<?php


namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * WebFormSix
 *
 * @ORM\Table(name="web_form_six")
 * @ORM\Entity
 */
class WebFormSix {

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
     * @ORM\Column(name="break_text", type="string", length=255, nullable=true)
     */
    private $breakText;

    /**
     * @ORM\Column(name="back_id", type="integer")
     */
    private $backId;

    /**
     * @ORM\Column(name="previous_lesson", type="integer")
     */
    private $previousLesson;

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
    public function getQuestion()
    {
        return $this->question;
    }

    /**
     * @param mixed $question
     */
    public function setQuestion($question): void
    {
        $this->question = $question;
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

    /**
     * @return mixed
     */
    public function getPreviousLesson()
    {
        return $this->previousLesson;
    }

    /**
     * @param mixed $previousLesson
     */
    public function setPreviousLesson($previousLesson): void
    {
        $this->previousLesson = $previousLesson;
    }

}