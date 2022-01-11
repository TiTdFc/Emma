<?php

declare(strict_types=1);

namespace App\Api;

use Exception;
use Symfony\Component\Form\Form;
use Symfony\Component\Form\FormErrorIterator;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\PropertyAccess\PropertyAccessor;
use Symfony\Component\Validator\ConstraintViolation;

class ApiException extends HttpException
{
    private $data;

    public static function invalidJson(): self
    {
        return new ApiException(Response::HTTP_BAD_REQUEST, 'Invalid JSON');
    }

    public static function fromFormErrors(FormInterface $form): self
    {
        $errors = [];

        foreach ($form->getErrors(true) as $error) {
            $cause = $error->getCause();

            if ($cause instanceof ConstraintViolation) {
                $errors[] = [
                    'message' => $cause->getMessage(),
                    'property' => $cause->getPropertyPath()
                ];
            }
        }

        $exception = new ApiException(Response::HTTP_UNPROCESSABLE_ENTITY, "Invalid Data");
        $exception->set('errors', $errors);

        return $exception;
    }

    public function __construct(int $statusCode, string $message, Exception $previous = null, array $headers = [], $code = 0)
    {
        parent::__construct($statusCode, $message, $previous, $headers, $code);
        $this->data = ['message' => $message];
    }

    public function set($name, $value): self
    {
        $this->data[$name] = $value;

        return $this;
    }

    public function getData(): array
    {
        return $this->data;
    }
}
