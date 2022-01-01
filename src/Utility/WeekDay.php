<?php

namespace App\Utility;

use http\Exception\InvalidArgumentException;

class WeekDay
{
	// indices:
	public const SU = 0;
	public const MO = 1;
	public const TU = 2;
	public const WE = 3;
	public const TH = 4;
	public const FR = 5;
	public const SA = 6;
	public const INDICES = 7;
	
	// codes:
	public const Su = 'Su';
	public const Mo = 'Mo';
	public const Tu = 'Tu';
	public const We = 'We';
	public const Th = 'Th';
	public const Fr = 'Fr';
	public const Sa = 'Sa';
	
	// names:
	public const Sunday 	= 'Sunday';
	public const Monday 	= 'Monday';
	public const Tuesday	= 'Tuesday';
	public const Wednesday 	= 'Wednesday';
	public const Thursday 	= 'Thursday';
	public const Friday 	= 'Friday';
	public const Saturday 	= 'Saturday';
	
	private $index;
	
	public function __construct($identifier)
	{
		$index = null;
		
		if (is_string($identifier))
		{
			$index = self::toIndex($identifier);
		}
		else if (is_int($identifier))
		{
			$index = $identifier;
		}
		else
		{
			throw new InvalidArgumentException('string or int expected');
		}
		
		if (($index == null) || ($index >= self::INDICES) || ($index < 0))
		{
			throw new InvalidArgumentException('bad index');
		}
		else
		{
			$this->index = $index;
		}
	}
	
	public function getIndex(): int
	{
		return $this->index;
	}
	
	public function getCode(): ?string
	{
		return self::toCode($this->index);
	}
	
	public function getName(): ?string
	{
		return self::toName($this->index);
	}
	
	public static function toIndex($code): ?int
	{
		switch ($code)
		{
			case self::Su:
				{
					return self::SU;
				}
			case self::Mo:
				{
					return self::MO;
				}
			case self::Tu:
				{
					return self::TU;
				}
			case self::We:
				{
					return self::WE;
				}
			case self::Th:
				{
					return self::TH;
				}
			case self::Fr:
				{
					return self::FR;
				}
			case self::Sa:
				{
					return self::SA;
				}
			default:
				{
					return null;
				}
		}
	}
	
	public static function toCode($index): ?string
	{
		switch ($index)
		{
			case self::SU:
				{
					return self::Su;
				}
			case self::MO:
				{
					return self::Mo;
				}
			case self::TU:
				{
					return self::Tu;
				}
			case self::WE:
				{
					return self::We;
				}
			case self::TH:
				{
					return self::Th;
				}
			case self::FR:
				{
					return self::Fr;
				}
			case self::SA:
				{
					return self::Sa;
				}
			default:
				{
					return null;
				}
		}
	}
	
	public static function toName($index): ?string
	{
		switch ($index)
		{
			case self::SU:
				{
					return self::Sunday;
				}
			case self::MO:
				{
					return self::Monday;
				}
			case self::TU:
				{
					return self::Tuesday;
				}
			case self::WE:
				{
					return self::Wednesday;
				}
			case self::TH:
				{
					return self::Thursday;
				}
			case self::FR:
				{
					return self::Friday;
				}
			case self::SA:
				{
					return self::Saturday;
				}
			default:
				{
					return null;
				}
		}
	}

}
