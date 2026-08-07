<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Response;

use Dots\Data\DTO;

class CatalogUploadAccepted extends DTO
{
    protected string $status;
    protected string $uploadId;
    protected string $mode;
    protected ?string $fileUrl = null;
    protected ?string $createdAt = null;
    protected ?string $statusUrl = null;

    public function getUploadId(): string
    {
        return $this->uploadId;
    }
}
