<?php

declare(strict_types=1);

namespace App\Api;

use Exception;
use Symfony\Component\HttpFoundation\Response;

class ApiInvalidAppTokenException extends ApiAuthenticationException
{
    public function __construct(string $incomingAppToken, string $appToken, Exception $previous = null, array $headers = [], $code = 0)
    {
        $message = "Invalid app token $incomingAppToken <> $appToken";
        parent::__construct(Response::HTTP_BAD_REQUEST, $message, $previous, $headers, $code);
    }
}