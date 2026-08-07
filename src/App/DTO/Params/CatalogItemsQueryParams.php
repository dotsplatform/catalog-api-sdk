<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Params;

use Dots\Data\DTO;

class CatalogItemsQueryParams extends DTO
{
    protected array $externalId = [];
    protected ?string $externalCategoryId = null;
    protected bool $includeDescendants = false;
    protected ?string $ean = null;
    protected ?string $brandName = null;
    protected ?int $status = null;
    protected ?string $updatedAfter = null;
    protected int $page = 1;
    protected int $perPage = 100;

    public function toArray(): array
    {
        return array_filter(parent::toArray(), static fn ($v): bool => $v !== null && $v !== [] && $v !== false);
    }
}
