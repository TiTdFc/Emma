<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/13/21
 * Time: 12:43 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * UserLog
 *
 * @ORM\Table(name="user_log")
 * @ORM\Entity(repositoryClass="App\Repository\UserLogRepository")
 */
class UserLog
{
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
	 * @ORM\Column(name="page_id", type="integer")
	 */
	private $pageId;

	/**
	 * @ORM\Column(name="time_stamp", type="datetime", nullable=true)
	 */
	private $timeStamp;

	/**
	 * @ORM\Column(name="action", type="string", length=255)
	 */
	private $action;

	/**
	 * @ORM\Column(name="object_clicked", type="string", length=255)
	 */
	private $objectClicked;


	/**
	 * UserLog constructor.
	 */
	public function __construct()
	{
		$this->timeStamp = new DateTime ("now");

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
	public function getTimeStamp() {
		return $this->timeStamp;
	}

	/**
	 * @param mixed $timeStamp
	 */
	public function setTimeStamp( $timeStamp ) {
		$this->timeStamp = $timeStamp;
	}

	/**
	 * @return mixed
	 */
	public function getAction() {
		return $this->action;
	}

	/**
	 * @param mixed $action
	 */
	public function setAction( $action ) {
		$this->action = $action;
	}

	/**
	 * @return mixed
	 */
	public function getObjectClicked() {
		return $this->objectClicked;
	}

	/**
	 * @param mixed $objectClicked
	 */
	public function setObjectClicked( $objectClicked ) {
		$this->objectClicked = $objectClicked;
	}

	/**
	 * @return mixed
	 */
	public function getPageId() {
		return $this->pageId;
	}

	/**
	 * @param mixed $pageId
	 */
	public function setPageId( $pageId ) {
		$this->pageId = $pageId;
	}
}