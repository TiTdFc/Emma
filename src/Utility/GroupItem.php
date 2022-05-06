<?php

namespace App\Utility;

class GroupItem
{
	public $uid;
	public $content;
	public $value;
	public $default;

	public function __construct($uid, $content, $value, $default)
	{
		$this->uid = $uid;
		$this->content = $content;
		$this->value = $value;
		$this->default = $default;
	}
}