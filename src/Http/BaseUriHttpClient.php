<?php

declare(strict_types=1);

namespace Pezos\Http;

use Symfony\Component\HttpClient\DecoratorTrait;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * Prepends a base URL to root-relative request URIs.
 *
 * Symfony's "base_uri" option follows RFC 3986, so a URI starting with "/"
 * replaces the base path. Jane-generated endpoints always return such URIs,
 * which makes this decorator necessary to support RPC path prefixes.
 */
final class BaseUriHttpClient implements HttpClientInterface
{
    use DecoratorTrait;

    public function __construct(HttpClientInterface $client, private readonly string $baseUri)
    {
        $this->client = $client;
    }

    /**
     * @param array<string, mixed> $options
     */
    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        if (str_starts_with($url, '/')) {
            $url = rtrim($this->baseUri, '/').$url;
        }

        return $this->client->request($method, $url, $options);
    }
}
