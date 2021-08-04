<?php

namespace App\Utility;

class ButtonItem
{
	public $image;
	public $name;
	public $address;
	public $enabled;

	public function __construct(
		$image,
		$name,
		$address,
		$enabled)
	{
		$this->image = $image;
		$this->name = $name;
		$this->address = $address;
		$this->enabled = $enabled;
	}
}