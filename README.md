# catalog-api-sdk

Typed PHP client for the Dots Catalog Integration API (`catalog-api`).

```php
use Dotsplatform\CatalogApiSdk\Client\CatalogClient;
use Dotsplatform\CatalogApiSdk\DTO\Params\CatalogAuthContext;
use Dotsplatform\CatalogApiSdk\DTO\Params\CatalogBatchParams;

$auth = CatalogAuthContext::fromArray([
    'companyAddressId' => $addressId,
    'headers' => [
        'X-Internal-Gateway-Token' => config('catalog.internal_gateway_token'),
        'X-Account-Id' => $accountId,
        'Idempotency-Key' => $key,
    ],
]);

$result = app(CatalogClient::class)->upsertItems($auth, CatalogBatchParams::fromArray([
    'items' => [$row1, $row2],
]));
$result->getBatchId();
```

Bind in the consumer: `CatalogClient::class => CatalogHttpClient::class`, set
`RESOURCES_CATALOG_EXTERNAL_HOST`, and (in clients-api) forward the gateway
headers. Tests bind `SuccessCatalogStubClient` / `FailCatalogStubClient`.

The SDK is pure transport — it never verifies partner tokens; it forwards the
headers the caller supplies.
