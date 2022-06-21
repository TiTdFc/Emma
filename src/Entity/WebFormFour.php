<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * WebFormFour
 *
 * @ORM\Table(name="web_form_four")
 * @ORM\Entity
 */
class WebFormFour
{
    /**
     ** @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(name="back_id", type="integer")
     *
     * Note: the back ID is specific to WebFormFour and indicates the last breakpoint, not the previous page
     */
    private $backId;

    /**
     * @ORM\Column(name="next_id", type="integer")
     *
     * Note: the back ID is specific to WebFormFour and indicates the next breakpoint, not the next page
     */
    private $nextId;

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
    public function getNextId()
    {
        return $this->nextId;
    }

    /**
     * @param mixed $nextId
     */
    public function setNextId($nextId): void
    {
        $this->nextId = $nextId;
    }
}