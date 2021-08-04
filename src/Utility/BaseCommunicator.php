<?php

namespace App\Utility;

/**
 * Class BaseCommunicator
 * @package App\Utility
 *
 * All input (content) is in JSON format
 */
class BaseCommunicator
{
	protected const VERB_GET =  0;
	protected const VERB_PUT =  1;
	protected const VERB_POST = 2;
	
	protected const JSON_ENCODED = 'Content-Type: application/json';
	protected const PUT_VERB = 'PUT';
	protected const API_USERAGENT = 'dmn-web (info@managedhealthconnections.com)';
	
	public function __construct()
	{
	}

	public function GET(
		string $url, &$response)
	{
		return $this->CALL(
			$url, self::VERB_GET, array(), $this->baseHeaders(), $response);
	}
	
	public function GETP(
		string $url, array $parameters, &$response)
	{
		return $this->CALL(
			$url, self::VERB_GET, $parameters, $this->baseHeaders(), $response);
	}

	public function PUT(
		string $url, array $parameters, &$response)
	{
		return $this->CALL(
			$url, self::VERB_PUT, $parameters, $this->baseHeaders(), $response);
	}

	public function POST(
		string $url, array $parameters, &$response)
	{
		return $this->CALL(
			$url, self::VERB_POST, $parameters, $this->baseHeaders(), $response);
	}
	
	protected function baseHeaders()
	{
		return array(
			self::JSON_ENCODED);
	}
	
	protected function CALL(
		string $url, int $verb, array $parameters, array $headers, &$response)
	{
		$isGet = false;
		$isPut = false;
		
		$ch = NULL;
		
		switch ($verb)
		{
			case self::VERB_PUT:
				{
					$isPut = true;
					
					break;
				}
			case self::VERB_POST:
				{
					$isGet = false;
					
					break;
				}
			case self::VERB_GET:
			default:
				{
					$isGet = true;
				}
		}
		
		// handle GET parameters passed in array; add to url:
		if ($isGet && ($parameters!= NULL) && (count($parameters) > 0))
		{
			$pairs = array();
			
			foreach ($parameters as $key => $value)
			{
				array_push($pairs, $key . '=' . $value);
			}
			
			$url = $url . '?' . join('&', $pairs);
		}
		
		$ch = curl_init($url);
		
		// handle verbs other than GET (presently restricted to POST and PUT)
		if (!$isGet)
		{
			if ($isPut)
			{
				curl_setopt(
					$ch,
					CURLOPT_CUSTOMREQUEST,
					self::PUT_VERB);
			}
			
			curl_setopt(
				$ch,
				CURLOPT_POST,
				true);
			
			// build PUT/POST content:
			if (count($parameters) > 0)
			{
				curl_setopt(
					$ch,
					CURLOPT_POSTFIELDS,
					json_encode($parameters));
			}
		}
		
		// Returns the data/output as a string instead of raw data
		curl_setopt(
			$ch,
			CURLOPT_RETURNTRANSFER,
			true);
		
		// Good practice to let people know who's accessing their servers.
		// See https://en.wikipedia.org/wiki/User_agent
		curl_setopt(
			$ch,
			CURLOPT_USERAGENT,
			self::API_USERAGENT);
		
		//Build headers:
		curl_setopt(
			$ch,
			CURLOPT_HTTPHEADER,
			$headers);
		
		// get stringified data/output. See CURLOPT_RETURNTRANSFER
		$response = json_decode(curl_exec($ch));
		
		// get info about the request
		$info = curl_getinfo($ch);
		
		// close curl resource to free up system resources
		curl_close($ch);
		
		return $info;
	}
}