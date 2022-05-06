<?php

namespace App\Utility;

class RadioGrid
{
	public $uname;
	public $rows;

	public function __construct(string $uname, array $rows)
	{
		$this->uname = $uname;
		$this->rows = $rows; // array of GridRow
	}
}