<?php

declare(strict_types=1);

namespace Pezos\Http;

use Pezos\Generated\Mempool\Client as MempoolClient;
use Pezos\Generated\Proto\Client as ProtoClient;
use Pezos\Generated\Shell\Client as ShellClient;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ClientFactory
{
    public static function createProto(string $host, string $path): ProtoClient
    {
        return ProtoClient::create(static::createHttpClient($host, $path));
    }

    public static function createMempool(
        string $host,
        string $path,
    ): MempoolClient {
        return MempoolClient::create(static::createHttpClient($host, $path));
    }

    public static function createShell(string $host): ShellClient
    {
        return ShellClient::create(static::createHttpClient($host));
    }

    private static function createHttpClient(string $host, string $path = ''): HttpClientInterface
    {
        $baseUri = rtrim($host, '/');
        if ('' !== $path) {
            $baseUri .= '/'.ltrim($path, '/');
        }

        return new BaseUriHttpClient(HttpClient::create(), $baseUri);
    }
}
