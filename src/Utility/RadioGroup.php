<?php

namespace App\Utility;

class RadioGroup
{
	public $uname;
	public $options;

	public function __construct(string $uname, array $options)
	{
		$this->uname = $uname;
		$this->options = $options; // array of GroupItem
	}
}