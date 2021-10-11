<?php

namespace App\Utility;

use App\Entity\User;
use App\Utility\TrEx;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Aws\S3\S3Client;
use Aws\Sts\StsClient;
use Aws\Credentials\Credentials;

/**
 * Class UserOps ("User Operations")
 * @package App\Utility
 */
class UserOps
{
	/**
	 * returns 'true' if $username user has $password password
	 *
	 * @param object $doctrine doctrine
	 * @param string $username the username
	 * @param string $password the password
	 * @param mixed $user the user if valid
	 * @return bool
	 */
	public static function authenticUser(
		object $doctrine,
		string $username,
		string $password,
		&$user)
	{
		$verified = false;
		
		$usersRepo = $doctrine->getRepository(User::class);
		
		$u = $usersRepo->findOneBy(array('userName' => $username));
		
		if ($u)
		{
			$verified =
				password_verify(
					$password,
					$u->getPassword());
			
			if ($verified)
			{
				$user = $u;
			}
		}
		
		return $verified;
	}
	
	/**  DLR: Changed: filed is now 'username'
	 * returns 'true' if user with name 'email' has 'password'
	 *
	 * @param object $doctrine doctrine
	 * @param string $content json-encoded text
	 * @param mixed $user the user if valid
	 * @param mixed $params parameters object if it is object
	 * @param mixed $error error text if something went wrong
	 * @return bool
	 */
	public static function authenticUserJson(
		object $doctrine,
		string $content,
		&$user,
		&$params,
		&$error)
	{
		$verified = false;
		
		if (!empty($content))
		{
			$params = json_decode($content);
			
			$bContinue = (TrEx::isObj($params));
			
			if ($bContinue)
			{
				$username = '';
				
				if (TrEx::getVal($params, 'username', $username))
				{
					$password = '';
					
					if (TrEx::getVal($params, 'password', $password))
					{
						$u = NULL;
						
						$verified =
							self::authenticUser(
								$doctrine,
								$username,
								$password,
								$u);
						
						if ($verified)
						{
							$user = $u;
						}
					}
				}
			}
			else
			{
				$error = 'invalid JSON content';
			}
		}
		
		return $verified;
	}
	
	/**
	 * sends file to S3 bucket
	 * returns 'putObject' call response
	 *
	 * @param string $encoded the file data as base-64 text
	 * @param string $path the file path/name/ext
	 * @return object
	 */
	public static function sendToBucket(
		string $encoded,
		string $path)
	{

		$stsClient = new StsClient(
			array(
				'region' => 'us-west-2',
				'version' => '2011-06-15')
		);

		$ARN = "arn:aws:iam::255944803358:role/cmhipaa-ApplicationTemplate-RVJAF-rAppInstanceRole-BPH7Q10D5UIR";
//		$ARN = "arn:aws:iam::996509754225:role/ec2_permissions";
		$sessionName = "s3-access-example";

		$result = $stsClient->AssumeRole([
			'RoleArn' => $ARN,
			'RoleSessionName' => $sessionName,
		]);


		
		$s3_client =
			new S3Client
			(
				[
					'version'     => 'latest',
					'region'      => 'us-west-2',
					'credentials' => [
						'key'    => $result['Credentials']['AccessKeyId'],
						'secret' => $result['Credentials']['SecretAccessKey'],
						'token'  => $result['Credentials']['SessionToken']
					]
				]
			);
		
		// echo $s3_client->listObjects(['Bucket' => 'cm-develop']);//->get('Contents');
		
		$pushContent = base64_decode($encoded);
		
		// NOTE: Body must be in binary form - not base64 encoded:
		return
			$s3_client->putObject
			(
				[
					'Bucket' => 'cm-hipaa',
					'Body' => $pushContent,
					'Key' => $path
				]
			);
	}
	
	/**
	 * returns 'Response' item with $json
	 *
	 * @param string $json json-encoded text
	 * @return object
	 */
	public static function jsonResponse(
		string $json)
	{
		$response = new Response($json);
		
		$response->headers->set('Content-Type', 'application/json');
		
		return $response;
	}
}