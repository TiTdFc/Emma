<?php

namespace App\Utility;

use http\Exception\InvalidArgumentException;

class WeekDays
{
	public const Delimiter = ' ';
	
	private $days;
	
	public function __construct($days)
	{
		if (is_string($days))
		{
			$this->$days = self::toArray($days);
		}
		else if (is_array($days))
		{
			$this->$days = $days;
		}
		else
		{
			throw new InvalidArgumentException('string or array expected');
		}
	}
	
	public function getArray(): array
	{
		return $this->days;
	}
	
	public function getString(): string
	{
		return self::toString($this->days);
	}

	public static function toArray(string $weekDays): array
	{
		$result = array();
		
		// iterating numerically to preserve day order/position:
		for ($index = 0; $index < WeekDay::INDICES; $index++)
		{
			$count = substr_count($weekDays, WeekDay::toCode($index));
			
			if ($count > 0)
			{
				array_push($result, new WeekDay($index));
			}
		}
		
		return $result;
	}
	
	public static function toString(array $weekDays): string
	{
		return join(self::Delimiter, $weekDays);
	}
}
