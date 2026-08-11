<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Params;

use Dots\Data\DTO;

class CatalogAuthContext extends DTO
{
    protected string $accountId;

    protected string $companyId;

    protected string $companyAddressId;

    /** @var array<string,string> */
    protected array $headers = [];

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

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
