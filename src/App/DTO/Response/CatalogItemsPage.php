<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Response;

use Dots\Data\DTO;

class CatalogItemsPage extends DTO
{
    protected array $items = [];
    protected bool $hasNext = false;

    public function getItems(): array
    {
        return $this->items;
    }

    public function hasNext(): bool
    {
        return $this->hasNext;
    }
}
