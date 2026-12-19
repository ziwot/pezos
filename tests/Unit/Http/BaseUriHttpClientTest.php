<?php

declare(strict_types=1);

namespace Pezos\Tests\Unit\Http;

use Pezos\Http\BaseUriHttpClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

class BaseUriHttpClientTest extends TestCase
{
    public function testPrependsTheBaseUriToARootRelativeUrl(): void
    {
        $requested = null;
        $client    = new BaseUriHttpClient($this->mockClient($requested), 'https://example.com/chains/main');

        $client->request('GET', '/context/constants')->getStatusCode();

        self::assertSame('https://example.com/chains/main/context/constants', $requested);
    }

    public function testKeepsAbsoluteUrlsUntouched(): void
    {
        $requested = null;
        $client    = new BaseUriHttpClient($this->mockClient($requested), 'https://example.com/chains/main');

        $client->request('GET', 'https://other.example.org/health')->getStatusCode();

        self::assertSame('https://other.example.org/health', $requested);
    }

    public function testStripsTrailingSlashesFromTheBaseUri(): void
    {
        $requested = null;
        $client    = new BaseUriHttpClient($this->mockClient($requested), 'https://example.com/');

        $client->request('GET', '/health')->getStatusCode();

        self::assertSame('https://example.com/health', $requested);
    }

    private function mockClient(?string &$requested): MockHttpClient
    {
        return new MockHttpClient(static function (string $method, string $url) use (&$requested): MockResponse {
            $requested = $url;

            return new MockResponse('{}');
        });
    }
}
