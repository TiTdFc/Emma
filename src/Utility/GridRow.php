<?php

namespace App\Utility;

class GridRow
{
	public $cols;

	public function __construct(array $cols)
	{
		$this->cols = $cols; // aray of GridCol
	}
}