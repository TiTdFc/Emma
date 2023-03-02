<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 4/27/21
 * Time: 3:24 PM
 */

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Video
 *
 * @ORM\Table(name="video")
 * @ORM\Entity
 */
class Video {

	/**
	 ** @ORM\Id()
	 * @ORM\GeneratedValue()
	 * @ORM\Column(type="integer")
	 */
	private $id;

	/**
	 * @ORM\Column(name="link", type="string", length=255)
	 */
	private $link;

	/**
	 * @ORM\Column(name="vtt", type="string", length=255)
	 */
	private $vtt;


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
	public function getLink() {
		return $this->link;
	}

	/**
	 * @param mixed $link
	 */
	public function setLink( $link ) {
		$this->link = $link;
	}

	/**
	 * @return mixed
	 */
	public function getVtt() {
		return $this->vtt;
	}

	/**
	 * @param mixed $vtt
	 */
	public function setVtt( $vtt ): void {
		$this->vtt = $vtt;
	}

}