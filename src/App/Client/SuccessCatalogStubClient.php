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

/**
 * Benign successes for tests of consuming services.
 */
class SuccessCatalogStubClient implements CatalogClient
{
    public function upsertItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return $this->acceptedBatch();
    }

    public function patchItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return $this->acceptedBatch();
    }

    public function deleteItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return $this->acceptedBatch();
    }

    public function upsertCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return $this->acceptedBatch();
    }

    public function patchCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return $this->acceptedBatch();
    }

    public function patchItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return ['id' => 'stub', 'deleted' => false];
    }

    public function deleteItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return ['id' => 'stub', 'deleted' => true];
    }

    public function patchItemById(CatalogAuthContext $auth, string $itemId, CatalogSingleRowParams $params): array
    {
        return ['id' => $itemId, 'deleted' => false];
    }

    public function deleteItemById(CatalogAuthContext $auth, string $itemId): array
    {
        return ['id' => $itemId, 'deleted' => true];
    }

    public function patchCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return ['id' => 'stub', 'deleted' => false];
    }

    public function deleteCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return ['id' => 'stub', 'deleted' => true];
    }

    public function patchCategoryById(CatalogAuthContext $auth, string $categoryId, CatalogSingleRowParams $params): array
    {
        return ['id' => $categoryId, 'deleted' => false];
    }

    public function deleteCategoryById(CatalogAuthContext $auth, string $categoryId): array
    {
        return ['id' => $categoryId, 'deleted' => true];
    }

    public function createUpload(CatalogAuthContext $auth, CatalogUploadParams $params): CatalogUploadAccepted
    {
        return CatalogUploadAccepted::fromArray([
            'status' => 'queued',
            'uploadId' => 'up_stub',
            'mode' => 'upsert',
        ]);
    }

    public function showUpload(CatalogAuthContext $auth, string $uploadId): array
    {
        return ['status' => 'completed', 'uploadId' => $uploadId];
    }

    public function showBatch(CatalogAuthContext $auth, string $batchId): array
    {
        return ['status' => 'completed', 'batchId' => $batchId];
    }

    public function showBatchErrors(CatalogAuthContext $auth, string $batchId): string
    {
        return '';
    }

    public function showUploadErrors(CatalogAuthContext $auth, string $uploadId): string
    {
        return '';
    }

    public function listCategories(CatalogAuthContext $auth, ?int $status = null): array
    {
        return ['items' => [], 'hasNext' => false];
    }

    public function listItems(CatalogAuthContext $auth, CatalogItemsQueryParams $params): CatalogItemsPage
    {
        return CatalogItemsPage::fromArray(['items' => [], 'hasNext' => false]);
    }

    public function showItem(CatalogAuthContext $auth, string $itemId): array
    {
        return ['id' => $itemId];
    }

    private function acceptedBatch(): CatalogBatchAccepted
    {
        return CatalogBatchAccepted::fromArray([
            'status' => 'accepted',
            'batchId' => 'bt_stub',
            'type' => 'items.upsert',
            'acceptedCount' => 0,
            'rejectedCount' => 0,
            'rejected' => [],
        ]);
    }
}
