<?php

namespace Tests\Client;

use Dotsplatform\CatalogApiSdk\Exceptions\CatalogApiException;
use PHPUnit\Framework\TestCase;
use Tests\Support\TestableHttpClient;
use Tests\Support\TestConfig;

class HttpClientTimeoutsTest extends TestCase
{
    /** @var resource|null */
    private $silentServer = null;

    protected function setUp(): void
    {
        parent::setUp();
        TestConfig::reset();
        TestConfig::set('catalog-api-sdk.catalog-server.host', 'http://127.0.0.1:1/');
    }

    protected function tearDown(): void
    {
        if (is_resource($this->silentServer)) {
            fclose($this->silentServer);
        }
        TestConfig::reset();
        parent::tearDown();
    }

    public function testClientUsesDefaultTimeoutsWhenConfigHasNone(): void
    {
        $guzzleClient = (new TestableHttpClient())->exposeClient();

        $this->assertSame(2.0, $guzzleClient->getConfig('connect_timeout'));
        $this->assertSame(10.0, $guzzleClient->getConfig('timeout'));
    }

    public function testClientUsesConfiguredTimeouts(): void
    {
        TestConfig::set('catalog-api-sdk.catalog-server.connect_timeout_seconds', '1.5');
        TestConfig::set('catalog-api-sdk.catalog-server.timeout_seconds', 8);

        $guzzleClient = (new TestableHttpClient())->exposeClient();

        $this->assertSame(1.5, $guzzleClient->getConfig('connect_timeout'));
        $this->assertSame(8.0, $guzzleClient->getConfig('timeout'));
    }

    public function testZeroOrEmptyConfigFallsBackToDefaults(): void
    {
        TestConfig::set('catalog-api-sdk.catalog-server.connect_timeout_seconds', 0);
        TestConfig::set('catalog-api-sdk.catalog-server.timeout_seconds', '');

        $guzzleClient = (new TestableHttpClient())->exposeClient();

        $this->assertSame(2.0, $guzzleClient->getConfig('connect_timeout'));
        $this->assertSame(10.0, $guzzleClient->getConfig('timeout'));
    }

    public function testServerThatNeverAnswersFailsAsCatalogApiExceptionAfterTheTimeout(): void
    {
        TestConfig::set('catalog-api-sdk.catalog-server.host', $this->startSilentServer());
        TestConfig::set('catalog-api-sdk.catalog-server.timeout_seconds', 0.3);
        $client = new TestableHttpClient();

        $startedAt = microtime(true);
        try {
            $client->exposeGet('/api/v2/integration/accounts/a/companies/c/company-addresses/ca/catalog/items');
            $this->fail('The call to a server that never answers must time out.');
        } catch (CatalogApiException $exception) {
            $elapsedSeconds = microtime(true) - $startedAt;
            // The SDK turns Guzzle's ConnectException (curl error 28, timeout) into its own exception.
            $this->assertStringContainsString('cURL error 28', $exception->getMessage());
        }

        $this->assertLessThan(2.0, $elapsedSeconds);
    }

    /**
     * A listening socket that is never accepted: the kernel completes the TCP handshake, but no answer ever comes.
     */
    private function startSilentServer(): string
    {
        $silentServer = stream_socket_server('tcp://127.0.0.1:0');
        if ($silentServer === false) {
            $this->fail('Could not open a local test socket.');
        }
        $this->silentServer = $silentServer;

        return 'http://' . stream_socket_get_name($silentServer, false) . '/';
    }
}
