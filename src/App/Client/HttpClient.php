<?php

namespace Dotsplatform\CatalogApiSdk\Client;

use Dotsplatform\CatalogApiSdk\Exceptions\CatalogApiException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

abstract class HttpClient
{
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
                // Let 4xx/5xx return a response so assertSuccessful()/getRaw()
                // can surface catalog's error envelope + status. Without this,
                // Guzzle throws on every error response and it is reported as a
                // generic transport failure.
                'http_errors' => false,
            ]);
        }

        return $this->client;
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

    private function decode(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        if ($body === '') {
            return [];
        }

        return json_decode($body, true) ?: [];
    }
}
