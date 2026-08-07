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
 * Typed client for catalog-api. Every call takes a CatalogAuthContext holding
 * the forwarded auth headers + companyAddressId; the SDK never verifies tokens
 * itself. Mirrors the partner contract surface (batches, single ops, uploads,
 * reads). Throws CatalogApiException on non-2xx.
 */
interface CatalogClient
{
    public function upsertItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted;

    public function patchItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted;

    public function deleteItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted;

    public function upsertCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted;

    public function patchCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted;

    /**
     * @throws CatalogApiException
     */
    public function patchItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array;

    /**
     * @throws CatalogApiException
     */
    public function deleteItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array;

    /**
     * @throws CatalogApiException
     */
    public function patchItemById(CatalogAuthContext $auth, string $itemId, CatalogSingleRowParams $params): array;

    /**
     * @throws CatalogApiException
     */
    public function deleteItemById(CatalogAuthContext $auth, string $itemId): array;

    /**
     * @throws CatalogApiException
     */
    public function patchCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array;

    /**
     * @throws CatalogApiException
     */
    public function deleteCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array;

    /**
     * @throws CatalogApiException
     */
    public function patchCategoryById(CatalogAuthContext $auth, string $categoryId, CatalogSingleRowParams $params): array;

    /**
     * @throws CatalogApiException
     */
    public function deleteCategoryById(CatalogAuthContext $auth, string $categoryId): array;

    public function createUpload(CatalogAuthContext $auth, CatalogUploadParams $params): CatalogUploadAccepted;

    public function showUpload(CatalogAuthContext $auth, string $uploadId): array;

    public function showBatch(CatalogAuthContext $auth, string $batchId): array;

    /**
     * The batch error report, as raw JSON Lines (application/x-ndjson).
     *
     * @throws CatalogApiException
     */
    public function showBatchErrors(CatalogAuthContext $auth, string $batchId): string;

    /**
     * The upload error report, as raw JSON Lines (application/x-ndjson).
     *
     * @throws CatalogApiException
     */
    public function showUploadErrors(CatalogAuthContext $auth, string $uploadId): string;

    public function listCategories(CatalogAuthContext $auth, ?int $status = null): array;

    public function listItems(CatalogAuthContext $auth, CatalogItemsQueryParams $params): CatalogItemsPage;

    public function showItem(CatalogAuthContext $auth, string $itemId): array;
}
