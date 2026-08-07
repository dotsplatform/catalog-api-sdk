<?php

namespace Dotsplatform\CatalogApiSdk\Exceptions;

use Exception;

class CatalogApiException extends Exception
{
    public function __construct(
        private readonly array $errors = [],
        string $message = 'Catalog API request failed',
        private readonly int $httpStatus = 0,
    ) {
        parent::__construct($message);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }
}
