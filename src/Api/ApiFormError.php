<?php

declare(strict_types=1);

namespace App\Api;

use Symfony\Component\Form\FormErrorIterator;
use Symfony\Component\Validator\ConstraintViolation;

class ApiFormError
{
    public static function formatFormError(FormErrorIterator $formErrorIterator) {
        $errors = [];

        foreach ($formErrorIterator as $error) {
            $cause = $error->getCause();

            if ($cause instanceof ConstraintViolation) {
                $property = self::formatPropertyPath($cause->getPropertyPath());
                $errors[] = [
                    'code' => 422,
                    'message' => $cause->getMessage(),
                    'property' => $property
                ];
            }
        }

        return $errors;
    }

    private static function formatPropertyPath(string $name): string {
        if (strpos($name, 'children[') === 0) {
            // 9 is for the length of "children[
            // We subtract 10 for "children[]" we don't want the ending ].
            return substr($name, 9, strlen($name) - 10);
        }

        return $name;
    }
}
