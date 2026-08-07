<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Params;

use Dots\Data\DTO;

/**
 * A batch body — {items: [...]} or {categories: [...]}. Rows are passed as
 * plain arrays (contract camelCase shape) to keep the SDK contract-neutral.
 */
class CatalogBatchParams extends DTO
{
    protected array $items = [];
    protected array $categories = [];

    public function toArray(): array
    {
        $data = parent::toArray();

        return array_filter($data, static fn (array $rows): bool => $rows !== []);
    }
}
