<?php

namespace App\Utility;

/**
 * Class SimpleCommunicator
 * @package App\Utility
 */
class SimpleCommunicator
{
	protected const VERB_GET =  0;
	protected const VERB_PUT =  1;
	protected const VERB_POST = 2;
	
	protected const CONTENT_TYPE_JSON = 'Content-Type: application/json';
	protected const PUT_VERB = 'PUT';
	protected const API_USERAGENT = 'dmn-web (info@managedhealthconnections.com)';
	
	public function __construct()
	{
	}

	public function GET(
		string $url, &$response)
	{
		return $this->CALL(
			$url, self::VERB_GET, "", $this->baseHeaders(), $response);
	}
	
	public function PUT(
		string $url, string $content, &$response)
	{
		return $this->CALL(
			$url, self::VERB_PUT, $content, $this->baseHeaders(), $response);
	}

	public function POST(
		string $url, string $content, &$response)
	{
		return $this->CALL(
			$url, self::VERB_POST, $content, $this->baseHeaders(), $response);
	}
	
	protected function baseHeaders()
	{
		return array(
			self::CONTENT_TYPE_JSON);
	}
	
	protected function CALL(
		string $url, int $verb, string $content, array $headers, &$response)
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
			if (strlen($content) > 0)
			{
				curl_setopt(
					$ch,
					CURLOPT_POSTFIELDS,
					$content);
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