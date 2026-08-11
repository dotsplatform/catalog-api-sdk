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

class CatalogHttpClient extends HttpClient implements CatalogClient
{
    private const string BASE = '/api/v2/integration/accounts/%s/companies/%s/company-addresses/%s/catalog';

    public function upsertItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return CatalogBatchAccepted::fromArray(
            $this->post($this->url($auth, '/items'), $this->write($auth, $params)),
        );
    }

    public function patchItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return CatalogBatchAccepted::fromArray(
            $this->patch($this->url($auth, '/items'), $this->write($auth, $params)),
        );
    }

    public function deleteItems(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return CatalogBatchAccepted::fromArray(
            $this->delete($this->url($auth, '/items'), $this->write($auth, $params)),
        );
    }

    public function upsertCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return CatalogBatchAccepted::fromArray(
            $this->post($this->url($auth, '/categories'), $this->write($auth, $params)),
        );
    }

    public function patchCategories(CatalogAuthContext $auth, CatalogBatchParams $params): CatalogBatchAccepted
    {
        return CatalogBatchAccepted::fromArray(
            $this->patch($this->url($auth, '/categories'), $this->write($auth, $params)),
        );
    }

    public function patchItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return $this->patch($this->url($auth, '/items/by-external-id'), $this->write($auth, $params));
    }

    public function deleteItemByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return $this->delete($this->url($auth, '/items/by-external-id'), $this->write($auth, $params));
    }

    public function patchItemById(CatalogAuthContext $auth, string $itemId, CatalogSingleRowParams $params): array
    {
        return $this->patch($this->url($auth, '/items/'.$itemId), $this->write($auth, $params));
    }

    public function deleteItemById(CatalogAuthContext $auth, string $itemId): array
    {
        return $this->delete($this->url($auth, '/items/'.$itemId), ['headers' => $auth->toHeaders()]);
    }

    public function patchCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return $this->patch($this->url($auth, '/categories/by-external-id'), $this->write($auth, $params));
    }

    public function deleteCategoryByExternalId(CatalogAuthContext $auth, CatalogSingleRowParams $params): array
    {
        return $this->delete($this->url($auth, '/categories/by-external-id'), $this->write($auth, $params));
    }

    public function patchCategoryById(CatalogAuthContext $auth, string $categoryId, CatalogSingleRowParams $params): array
    {
        return $this->patch($this->url($auth, '/categories/'.$categoryId), $this->write($auth, $params));
    }

    public function deleteCategoryById(CatalogAuthContext $auth, string $categoryId): array
    {
        return $this->delete($this->url($auth, '/categories/'.$categoryId), ['headers' => $auth->toHeaders()]);
    }

    public function createUpload(CatalogAuthContext $auth, CatalogUploadParams $params): CatalogUploadAccepted
    {
        return CatalogUploadAccepted::fromArray(
            $this->post($this->url($auth, '/uploads'), $this->write($auth, $params)),
        );
    }

    public function showUpload(CatalogAuthContext $auth, string $uploadId): array
    {
        return $this->get($this->url($auth, '/uploads/'.$uploadId), ['headers' => $auth->toHeaders()]);
    }

    public function showBatch(CatalogAuthContext $auth, string $batchId): array
    {
        return $this->get($this->url($auth, '/batches/'.$batchId), ['headers' => $auth->toHeaders()]);
    }

    public function showBatchErrors(CatalogAuthContext $auth, string $batchId): string
    {
        return $this->getRaw($this->url($auth, '/batches/'.$batchId.'/errors'), ['headers' => $auth->toHeaders()]);
    }

    public function showUploadErrors(CatalogAuthContext $auth, string $uploadId): string
    {
        return $this->getRaw($this->url($auth, '/uploads/'.$uploadId.'/errors'), ['headers' => $auth->toHeaders()]);
    }

    public function listCategories(CatalogAuthContext $auth, ?int $status = null): array
    {
        $options = ['headers' => $auth->toHeaders()];
        if ($status !== null) {
            $options['query'] = ['status' => $status];
        }

        return $this->get($this->url($auth, '/categories'), $options);
    }

    public function listItems(CatalogAuthContext $auth, CatalogItemsQueryParams $params): CatalogItemsPage
    {
        return CatalogItemsPage::fromArray($this->get($this->url($auth, '/items'), [
            'headers' => $auth->toHeaders(),
            'query' => $params->toArray(),
        ]));
    }

    public function showItem(CatalogAuthContext $auth, string $itemId): array
    {
        return $this->get($this->url($auth, '/items/'.$itemId), ['headers' => $auth->toHeaders()]);
    }

    private function url(CatalogAuthContext $auth, string $path): string
    {
        $base = sprintf(
            self::BASE,
            $auth->getAccountId(),
            $auth->getCompanyId(),
            $auth->getCompanyAddressId(),
        );

        return $base.$path;
    }

    /**
     * Guzzle options for a write: forwarded auth headers + JSON body.
     */
    private function write(CatalogAuthContext $auth, object $params): array
    {
        return [
            'headers' => $auth->toHeaders(),
            'json' => $params->toArray(),
        ];
    }
}
