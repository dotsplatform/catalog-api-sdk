<?php

namespace Dotsplatform\CatalogApiSdk\DTO\Params;

use Dots\Data\DTO;

class CatalogUploadParams extends DTO
{
    protected string $fileUrl;
    protected string $mode;
    protected ?string $fileChecksum = null;
    protected ?string $callbackUrl = null;
    protected bool $dryRun = false;
    protected bool $force = false;
}
