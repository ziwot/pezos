<?php

declare(strict_types=1);

namespace Pezos\Http;

use Pezos\Generated\Mempool\Client as MempoolClient;
use Pezos\Generated\Proto\Client as ProtoClient;
use Pezos\Generated\Shell\Client as ShellClient;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class ClientFactory
{
    public static function createProto(
        string $host,
        string $path = '',
        ?HttpClientInterface $client = null,
    ): ProtoClient {
        $proto = ProtoClient::create(self::createHttpClient($host, $path, $client));

        return $proto instanceof ProtoClient ? $proto : throw new \LogicException('The generated Proto client could not be created.');
    }

    public static function createMempool(
        string $host,
        string $path = '',
        ?HttpClientInterface $client = null,
    ): MempoolClient {
        $mempool = MempoolClient::create(self::createHttpClient($host, $path, $client));

        return $mempool instanceof MempoolClient ? $mempool : throw new \LogicException('The generated Mempool client could not be created.');
    }

    public static function createShell(
        string $host,
        ?HttpClientInterface $client = null,
    ): ShellClient {
        $shell = ShellClient::create(self::createHttpClient($host, '', $client));

        return $shell instanceof ShellClient ? $shell : throw new \LogicException('The generated Shell client could not be created.');
    }

    private static function createHttpClient(
        string $host,
        string $path,
        ?HttpClientInterface $client,
    ): HttpClientInterface {
        $baseUri = rtrim($host, '/');

        if ('' !== $path) {
            $baseUri .= '/'.ltrim($path, '/');
        }

        return new BaseUriHttpClient($client ?? HttpClient::create(), $baseUri);
    }
}
