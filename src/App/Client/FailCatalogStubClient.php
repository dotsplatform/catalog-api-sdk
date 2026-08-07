<?php

namespace Dotsplatform\CatalogApiSdk\Client;

use Dotsplatform\CatalogApiSdk\DTO\Params\CatalogAuthContext;
use Dotsplatform\CatalogApiSdk\DTO\Params\CatalogBatchParams;
use Dotsplatform\CatalogApiSdk\DTO\Params\CatalogItemsQueryParams;
use Dotsplatform\CatalogApiSdk\DTO\Params\CatalogSingleRowParams;
use Dotsplatform\CatalogApiSdk\DTO\Params\CatalogUploadParams;
use Dotsplatform\CatalogApiSdk\DTO\Response\CatalogBatchAccepted;
use Dotsplatform\CatalogApiSdk\DTO\Response\CatalogItemsPage;
use Dotsplatform\CatalogApiSdk\DTO\Response\CatalogUploadAccepted;
use Dotsplatform\CatalogApiSdk\Exceptions\CatalogApiException;

/**
 * Simulates catalog-api being unavailable.
 */
class FailCatalogStubClient implements CatalogClient
{
    public function upsertItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        throw $this->fail();
    }

    public function patchItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        throw $this->fail();
    }

    public function deleteItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        throw $this->fail();
    }

    public function upsertCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        throw $this->fail();
    }

    public function patchCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        throw $this->fail();
    }

    public function patchItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        throw $this->fail();
    }

    public function deleteItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        throw $this->fail();
    }

    public function patchItemById(CatalogAuthContext $auth, string $itemId, CatalogSingleRowParams $params): array
    {
        throw $this->fail();
    }

    public function deleteItemById(CatalogAuthContext $auth, string $itemId): array
    {
        throw $this->fail();
    }

    public function patchCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        throw $this->fail();
    }

    public function deleteCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        throw $this->fail();
    }

    public function patchCategoryById(CatalogAuthContext $auth, string $categoryId, CatalogSingleRowParams $params): array
    {
        throw $this->fail();
    }

    public function deleteCategoryById(CatalogAuthContext $auth, string $categoryId): array
    {
        throw $this->fail();
    }

    public function createUpload(CatalogAuthContext $auth, CatalogUploadParams $params): CatalogUploadAccepted
    {
        throw $this->fail();
    }

    public function showUpload(CatalogAuthContext $auth, string $uploadId): array
    {
        throw $this->fail();
    }

    public function showBatch(CatalogAuthContext $auth, string $batchId): array
    {
        throw $this->fail();
    }

    public function showBatchErrors(CatalogAuthContext $auth, string $batchId): string
    {
        throw $this->fail();
    }

    public function showUploadErrors(CatalogAuthContext $auth, string $uploadId): string
    {
        throw $this->fail();
    }

    public function listCategories(CatalogAuthContext $auth, ?int $status = null): array
    {
        throw $this->fail();
    }

    public function listItems(CatalogAuthContext $auth, CatalogItemsQueryParams $params): CatalogItemsPage
    {
        throw $this->fail();
    }

    public function showItem(CatalogAuthContext $auth, string $itemId): array
    {
        throw $this->fail();
    }

    private function fail(): CatalogApiException
    {
        return new CatalogApiException([], 'Catalog API is unavailable');
    }
}
