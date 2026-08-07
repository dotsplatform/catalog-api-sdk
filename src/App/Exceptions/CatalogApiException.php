<?php

namespace Dotsplatform\CatalogApiSdk\Exceptions;

use Exception;

/**
 * A catalog-api call failed at the HTTP level. `errors` carries the decoded
 * contract error envelope ({error: {code, message, requestId, details}}) when
 * the response had one.
 */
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

    /**
     * The catalog HTTP status, or 0 when the call failed before a response was
     * received (transport error / timeout).
     */
    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }
}
