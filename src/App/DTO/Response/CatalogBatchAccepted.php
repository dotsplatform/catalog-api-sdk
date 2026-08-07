<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Response;

use Dots\Data\DTO;

class CatalogBatchAccepted extends DTO
{
    protected string $status;
    protected string $batchId;
    protected string $type;
    protected int $acceptedCount = 0;
    protected int $rejectedCount = 0;
    protected array $rejected = [];
    protected ?string $statusUrl = null;

    public function getBatchId(): string
    {
        return $this->batchId;
    }

    public function getRejected(): array
    {
        return $this->rejected;
    }
}
