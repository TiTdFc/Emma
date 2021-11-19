<?php

namespace App\Utility;

use DateTime;
use DateInterval;

class TimeSpec
{
	public const longDateFormat			= 'F j, Y';
	public const dateFormat				= 'Y-m-d';
	public const timeFormat				= 'H:i:s';
	public const minFormat				= 'i';
	public const horFormat				= 'H';
	public const dateTimeFormat			= 'Y-m-d H:i:s';
	public const twelveHourTimeFormat	= 'g:i A';
	public const dateAtMidnightFormat	= 'Y-m-d 00:00:00';
	public const quarterPrefix			= 'Y-m-d H:';
	public const quarterSuffix			= ':00';
	
	public const quarter0 = "00";
	public const quarter1 = "15";
	public const quarter2 = "30";
	public const quarter3 = "45";
	
	public const noon = 12;
	
	public const hourIntervalSpec = 'PT1H';
	public const thirtyMinIntervalSpec = 'PT30M';
	public const eighteenMinIntervalSpec = 'PT18M';
	
	public $dateTime;

	public function __construct(
		string $stringTime,
		string $formatString =
			self::dateTimeFormat)
	{
		$this->dateTime =
			DateTime::createFromFormat(
				$formatString,
				$stringTime);
	}
	
	public static function timeFromTwelveHourString(
		string $stringTime)
			: DateTime
	{
		$timeSpec =
			new TimeSpec(
				$stringTime,
	self::twelveHourTimeFormat);

		return $timeSpec->dateTime;
	}
	
	public function getMinute() : int
	{
		return $this->dateTime->format(self::minFormat);
	}
	
	public function getMinuteString() : string
	{
		$minute = $this->getMinute();
		
		if ($minute < 10)
		{
			return '0' . strval($minute);
		}
		else
		{
			return strval($minute);
		}
	}
	
	public function getHour24() : int
	{
		return $this->dateTime->format(self::horFormat);
	}
	
	public function getHour12() : int
	{
		$hour24 =
			$this->dateTime->format(
				self::horFormat);
		
		if ($hour24 == 0)
		{
			return 12;
		}
		else if ($hour24 > 12)
		{
			return $hour24 - 12;
		}
		else
		{
			return $hour24;
		}
	}
	
	public function getNearestQuarter() : TimeSpec
	{
		$prefixString =
			$this->dateTime->format(
				self::quarterPrefix);
		
		$minutes = $this->getMinute();
		
		$minutesResult = self::quarter0;
		
		if ($minutes >= self::quarter3)
		{
			$minutesResult = self::quarter3;
		}
		else if ($minutes >= self::quarter2)
		{
			$minutesResult = self::quarter2;
		}
		else if ($minutes >= self::quarter1)
		{
			$minutesResult = self::quarter1;
		}

		$stringTime = $prefixString . $minutesResult . self::quarterSuffix;
		
		return new TimeSpec($stringTime);
	}
	
	public function getNextHour() : TimeSpec
	{
		$copy = new TimeSpec(
			$this->dateTime->format(
				self::dateTimeFormat));
		
		$copy->dateTime->add(new DateInterval(
			self::hourIntervalSpec));
		
		return $copy;
	}
	
	public function getThirtyMinLater() : TimeSpec
	{
		$copy = new TimeSpec(
			$this->dateTime->format(
				self::dateTimeFormat));
		
		$copy->dateTime->add(new DateInterval(
			self::thirtyMinIntervalSpec));
		
		return $copy;
	}
	
	public function getEighteenMinLater() : TimeSpec
	{
		$copy = new TimeSpec(
			$this->dateTime->format(
				self::dateTimeFormat));
		
		$copy->dateTime->add(new DateInterval(
			self::eighteenMinIntervalSpec));
		
		return $copy;
	}
	
	public function getIsPm() : bool
	{
		return ($this->getHour24() > 11);
	}
	
	public function getLongDateString()
	{
		return $this->dateTime->format(self::longDateFormat);
	}
	
	public function getDateString()
	{
		return $this->dateTime->format(self::dateFormat);
	}
	
	public function getSimpleTimeString()
	{
		return $this->dateTime->format(self::twelveHourTimeFormat);
	}
	
	public function getTimeString()
	{
		return $this->dateTime->format(self::timeFormat);
	}
}