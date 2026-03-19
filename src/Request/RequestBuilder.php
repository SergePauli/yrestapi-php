<?php

declare(strict_types=1);

namespace YrestApi\Request;

use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use YrestApi\Config;

final class RequestBuilder
{
    public static function build(
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        Config $config,
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
        array $headers = []
    ): RequestInterface {
        $uri = self::buildUri($config->normalizedBaseUrl(), $path, $query);
        $request = $requestFactory->createRequest($method, $uri);

        foreach (self::buildHeaders($config, $headers, $body !== null) as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        if ($body !== null) {
            $request = $request->withBody(
                $streamFactory->createStream((string) json_encode($body, JSON_THROW_ON_ERROR))
            );
        }

        return $request;
    }

    private static function buildUri(string $baseUrl, string $path, array $query): string
    {
        $normalizedPath = '/' . ltrim($path, '/');
        $uri = $baseUrl . $normalizedPath;

        if ($query === []) {
            return $uri;
        }

        return $uri . '?' . http_build_query($query);
    }

    private static function buildHeaders(Config $config, array $headers, bool $hasJsonBody): array
    {
        $result = $config->defaultHeaders;

        if ($config->apiKey !== null && $config->apiKey !== '') {
            $result[$config->apiKeyHeader] = trim($config->apiKeyPrefix . ' ' . $config->apiKey);
        }

        if ($hasJsonBody) {
            $result['Content-Type'] = 'application/json';
        }

        foreach ($headers as $name => $value) {
            $result[$name] = $value;
        }

        return $result;
    }
}
