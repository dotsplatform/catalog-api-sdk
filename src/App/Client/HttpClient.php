<?php

namespace Dotsplatform\CatalogApiSdk\Client;

use Dotsplatform\CatalogApiSdk\Exceptions\CatalogApiException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

abstract class HttpClient
{
    /*
     * Without a timeout Guzzle waits for the catalog service forever: a hung connection or gateway would hold the
     * caller's request or job until its Lambda limit. Defaults are used when the consumer's config has no value
     * (a published config/catalog-api-sdk.php from an older SDK version does not have these keys). Same values as
     * clients-api's catalog client.
     */
    private const DEFAULT_CONNECT_TIMEOUT_SECONDS = 2.0;

    private const DEFAULT_TIMEOUT_SECONDS = 10.0;

    protected string $serviceHost;
    protected ?GuzzleClient $client = null;

    public function __construct()
    {
        $this->serviceHost = (string) config('catalog-api-sdk.catalog-server.host');
    }

    protected function makeClient(): GuzzleClient
    {
        if ($this->client === null) {
            $this->client = new GuzzleClient([
                'base_uri' => $this->serviceHost,
                'headers' => ['Accept' => 'application/json'],
                'http_errors' => false,
                'connect_timeout' => $this->getConnectTimeoutSeconds(),
                'timeout' => $this->getTimeoutSeconds(),
            ]);
        }

        return $this->client;
    }

    protected function getConnectTimeoutSeconds(): float
    {
        return $this->getSecondsConfig(
            'catalog-api-sdk.catalog-server.connect_timeout_seconds',
            self::DEFAULT_CONNECT_TIMEOUT_SECONDS,
        );
    }

    protected function getTimeoutSeconds(): float
    {
        return $this->getSecondsConfig(
            'catalog-api-sdk.catalog-server.timeout_seconds',
            self::DEFAULT_TIMEOUT_SECONDS,
        );
    }

    protected function get(string $uri, array $options = []): array
    {
        return $this->request('GET', $uri, $options);
    }

    protected function post(string $uri, array $options = []): array
    {
        return $this->request('POST', $uri, $options);
    }

    protected function patch(string $uri, array $options = []): array
    {
        return $this->request('PATCH', $uri, $options);
    }

    protected function delete(string $uri, array $options = []): array
    {
        return $this->request('DELETE', $uri, $options);
    }

    /**
     * A GET whose body is returned verbatim, not decoded. Used for the error
     * report endpoints, which stream JSON Lines (application/x-ndjson) rather
     * than a single JSON document.
     */
    protected function getRaw(string $uri, array $options = []): string
    {
        try {
            $response = $this->makeClient()->request('GET', $uri, $options);
        } catch (GuzzleException $e) {
            throw new CatalogApiException([], $e->getMessage());
        }

        $this->assertSuccessful($response);

        return (string) $response->getBody();
    }

    private function request(string $method, string $uri, array $options): array
    {
        try {
            $response = $this->makeClient()->request($method, $uri, $options);
        } catch (GuzzleException $e) {
            throw new CatalogApiException([], $e->getMessage());
        }

        $this->assertSuccessful($response);

        return $this->decode($response);
    }

    private function assertSuccessful(ResponseInterface $response): void
    {
        if ($response->getStatusCode() < 400) {
            return;
        }

        throw new CatalogApiException($this->decode($response), 'Catalog API request failed', $response->getStatusCode());
    }

    /**
     * Zero means "no timeout" for Guzzle, so a missing, empty or non-positive value falls back to the default.
     */
    private function getSecondsConfig(string $key, float $defaultSeconds): float
    {
        $configuredSeconds = config($key);
        if (! is_numeric($configuredSeconds)) {
            return $defaultSeconds;
        }

        $seconds = (float) $configuredSeconds;
        if ($seconds <= 0) {
            return $defaultSeconds;
        }

        return $seconds;
    }

    private function decode(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        if ($body === '') {
            return [];
        }

        return json_decode($body, true) ?: [];
    }
}
