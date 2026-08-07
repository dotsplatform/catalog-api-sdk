<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Params;

use Dots\Data\DTO;

/**
 * The forwarded auth context. companyAddressId scopes the URL; the rest are
 * headers the caller already holds (partner tokens on the public edge, or the
 * gateway's internal token + account id when called behind the gateway) plus
 * an optional Idempotency-Key / Api-Lang.
 */
class CatalogAuthContext extends DTO
{
    protected string $companyAddressId;

    /** @var array<string,string> */
    protected array $headers = [];

    public function getCompanyAddressId(): string
    {
        return $this->companyAddressId;
    }

    /**
     * @return array<string,string>
     */
    public function toHeaders(): array
    {
        return $this->headers;
    }
}
