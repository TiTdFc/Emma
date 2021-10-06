<?php

namespace App\Utility;

/**
 * Class TrEx ("Tree Explorer")
 * @package App\Utility
 */
class TrEx
{
	/**
	 * returns 'true' if $obj has a property named in $prp
	 *
	 * @param mixed $obj the object
	 * @param string $prp the name of the property
	 * @return bool
	 */
	public static function hasPrp($obj, string $prp)
	{
		return (property_exists($obj, $prp));
	}
	
	/**
	 * returns 'true' if $str is not empty
	 *
	 * @param string $str the string
	 * @return bool
	 */
	public static function hasVal(string $str)
	{
		return (strlen($str) > 0);
	}
	
	/**
	 * returns 'true' if $obj is an object
	 *
	 * @param mixed $obj the object
	 * @return bool
	 */
	public static function isObj($obj)
	{
		return (is_object($obj));
	}
	
	/**
	 * returns 'true' if $arr is an array
	 *
	 * @param mixed $arr the array
	 * @return bool
	 */
	public static function isArr($arr)
	{
		return (is_array($arr));
	}
	
	/**
	 * returns an object (by reference) in $obj
	 *  if parent object $par has an object property named $prp.
	 * returns 'true' if the object was found.
	 *
	 * @param mixed $par the parent object
	 * @param string $prp the name of the property
	 * @param mixed $obj the returned object
	 * @return bool
	 */
	public static function getObj($par, string $prp, &$obj)
	{
		$obj = NULL;
		
		$res =
			(self::hasPrp($par, $prp));
		
		if ($res)
		{
			$obj = $par->$prp;
			
			$res =
				(self::isObj($obj));
		}
		
		return $res;
	}
	
	/**
	 * returns an array (by reference) in $arr
	 *  if parent object $par has an array property named $prp.
	 * returns 'true' if the array was found.
	 *
	 * @param mixed $par the parent object
	 * @param string $prp the name of the property
	 * @param mixed $arr the returned array
	 * @return bool
	 */
	public static function getArr($par, string $prp, &$arr)
	{
		$arr = NULL;
		
		$res =
			(self::hasPrp($par, $prp));
		
		if ($res)
		{
			$arr = $par->$prp;
			
			$res =
				(self::isArr($arr));
		}
		
		return $res;
	}
	
	/**
	 * returns a string (by reference) in $val
	 *  if parent object $par has a string property named $prp.
	 * returns 'true' if the string was found.
	 *
	 * @param mixed $par the parent object
	 * @param string $prp the name of the property
	 * @param string $val the returned string
	 * @return bool
	 */
	public static function getVal($par, string $prp, string &$val)
	{
		$val = "";
		
		$res =
			(self::hasPrp($par, $prp));
		
		if ($res)
		{
			$val = $par->$prp;
			
			$res =
				(self::hasVal($val));
		}
		
		return $res;
	}
}