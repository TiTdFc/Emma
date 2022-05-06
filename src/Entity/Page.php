<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 4/27/21
 * Time: 3:23 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Page
 *
 * @ORM\Table(name="page")
 * @ORM\Entity
 */
class Page {

	/**
	 ** @ORM\Id()
	 * @ORM\GeneratedValue()
	 * @ORM\Column(type="integer")
	 */
	private $id;

    /**
     * @ORM\Column(name="page_number", type="integer")
     */
    private $pageNumber;

	/**
	 * @ORM\Column(name="model", type="string", length=255, nullable=true)
	 */
	private $model;

	/**
	 * @ORM\Column(name="model_id", type="integer", nullable=true)
	 */
	private $modelId;

	/**
	 * @ORM\Column(name="template", type="string", length=255)
	 */
	private $template;

	/**
	 * @ORM\Column(name="next_id", type="integer")
	 */
	private $nextId;

	/**
	 * @ORM\Column(name="previous_id", type="integer")
	 */
	private $previousId;

	/**
	 * @ORM\Column(name="title", type="string", length=255, nullable=true)
	 */
	private $title;

	/**
	 * @ORM\Column(name="lesson_id", type="integer")
	 */
	private $lessonId;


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
	public function getModel() {
		return $this->model;
	}

	/**
	 * @param mixed $model
	 */
	public function setModel( $model ) {
		$this->model = $model;
	}

	/**
	 * @return mixed
	 */
	public function getModelId() {
		return $this->modelId;
	}

	/**
	 * @param mixed $modelId
	 */
	public function setModelId( $modelId ) {
		$this->modelId = $modelId;
	}

	/**
	 * @return mixed
	 */
	public function getNextId() {
		return $this->nextId;
	}

	/**
	 * @param mixed $nextId
	 */
	public function setNextId( $nextId ) {
		$this->nextId = $nextId;
	}

	/**
	 * @return mixed
	 */
	public function getPreviousId() {
		return $this->previousId;
	}

	/**
	 * @param mixed $previousId
	 */
	public function setPreviousId( $previousId ) {
		$this->previousId = $previousId;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @param mixed $title
	 */
	public function setTitle( $title ) {
		$this->title = $title;
	}

	/**
	 * @return mixed
	 */
	public function getLessonId() {
		return $this->lessonId;
	}

	/**
	 * @param mixed $lessonId
	 */
	public function setLessonId( $lessonId ) {
		$this->lessonId = $lessonId;
	}

	/**
	 * @return mixed
	 */
	public function getTemplate() {
		return $this->template;
	}

	/**
	 * @param mixed $template
	 */
	public function setTemplate( $template ) {
		$this->template = $template;
	}

    /**
     * @return mixed
     */
    public function getPageNumber()
    {
        return $this->pageNumber;
    }

    /**
     * @param mixed $pageNumber
     */
    public function setPageNumber($pageNumber): void
    {
        $this->pageNumber = $pageNumber;
    }


}