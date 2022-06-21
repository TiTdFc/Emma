<?php

declare(strict_types=1);

namespace App\Api;

use Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * ApiInvalidPasswordException should be thrown whenever the API receives an invalid password for a given user.
 * Note that the response message does not tell the user this, it just reports that "Authentication Failed".
 * This is so a user doesn't know if the email/username is actually valid. So a user can't find out that someone else
 * is signed up.
 */
class ApiInvalidPasswordException extends ApiAuthenticationException
{
    public function __construct(Exception $previous = null, array $headers = [], $code = 0)
    {
        $message = 'Authentication Failed';
        parent::__construct(Response::HTTP_UNAUTHORIZED, $message, $previous, $headers, $code);
    }
}