<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Params;

use Dots\Data\DTO;

class CatalogSingleRowParams extends DTO
{
    protected array $row = [];

    public function toArray(): array
    {
        return $this->row;
    }
}
