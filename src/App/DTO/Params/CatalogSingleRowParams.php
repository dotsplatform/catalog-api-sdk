<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Params;

use Dots\Data\DTO;

/**
 * A single-operation row (patch/delete by externalId or id). The row is a free
 * map of contract fields.
 */
class CatalogSingleRowParams extends DTO
{
    protected array $row = [];

    public function toArray(): array
    {
        return $this->row;
    }
}
