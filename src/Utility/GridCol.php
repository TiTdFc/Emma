<?php

namespace App\Utility;

class GridCol
{
	public $uid;
	public $content;
	public $value;

	public function __construct($uid, $content, $value)
	{
		$this->uid = $uid;
		$this->content = $content;
		$this->value = $value;
	}
}