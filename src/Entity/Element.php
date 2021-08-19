<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 8/19/21
 * Time: 1:06 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Element
 *
 * @ORM\Table(name="elements")
 * @ORM\Entity
 */
class Element
{
	/**
	 * @ORM\Column(name="elementId", type="integer", nullable=false)
	 * @ORM\Id
	 * @ORM\GeneratedValue(strategy="IDENTITY")
	 */
	private $elementId;

	/**
	 * @ORM\Column(name="elementType", type="time", nullable=false)
	 */
	private $elementType;

	/**
	 * @ORM\Column(name="context1", type="time", nullable=true)
	 */
	private $context1;

	/**
	 * @ORM\Column(name="context2", type="time", nullable=true)
	 */
	private $context2;

	/**
	 * @ORM\Column(name="context3", type="time", nullable=true)
	 */
	private $context3;


	/**
	 * @return mixed
	 */
	public function getElementId() {
		return $this->elementId;
	}

	/**
	 * @param mixed $elementId
	 */
	public function setElementId( $elementId ) {
		$this->elementId = $elementId;
	}

	/**
	 * @return mixed
	 */
	public function getElementType() {
		return $this->elementType;
	}

	/**
	 * @param mixed $elementType
	 */
	public function setElementType( $elementType ) {
		$this->elementType = $elementType;
	}

	/**
	 * @return mixed
	 */
	public function getContext1() {
		return $this->context1;
	}

	/**
	 * @param mixed $context1
	 */
	public function setContext1( $context1 ) {
		$this->context1 = $context1;
	}

	/**
	 * @return mixed
	 */
	public function getContext2() {
		return $this->context2;
	}

	/**
	 * @param mixed $context2
	 */
	public function setContext2( $context2 ) {
		$this->context2 = $context2;
	}

	/**
	 * @return mixed
	 */
	public function getContext3() {
		return $this->context3;
	}

	/**
	 * @param mixed $context3
	 */
	public function setContext3( $context3 ) {
		$this->context3 = $context3;
	}


}