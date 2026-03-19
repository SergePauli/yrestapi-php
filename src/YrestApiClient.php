<?php

declare(strict_types=1);

namespace YrestApi;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use YrestApi\Exception\ApiException;
use YrestApi\Exception\InvalidResponseException;
use YrestApi\Exception\NetworkException;
use YrestApi\Request\RequestBuilder;

class YrestApiClient
{
    private readonly Config $config;

    public function __construct(
        string $baseUrl,
        private readonly ClientInterface $httpClient,
        private readonly RequestFactoryInterface $requestFactory,
        private readonly StreamFactoryInterface $streamFactory,
        ?string $apiKey = null,
        string $apiKeyHeader = 'Authorization',
        string $apiKeyPrefix = 'Bearer',
        array $defaultHeaders = []
    ) {
        $this->config = new Config(
            baseUrl: $baseUrl,
            apiKey: $apiKey,
            apiKeyHeader: $apiKeyHeader,
            apiKeyPrefix: $apiKeyPrefix,
            defaultHeaders: $defaultHeaders
        );
    }

    public function index(array $payload, array $headers = []): array
    {
        return $this->sendJson('POST', '/api/index', $payload, [], $headers);
    }

    public function count(array $payload, array $headers = []): int
    {
        $response = $this->sendJson('POST', '/api/count', $payload, [], $headers);

        if (!array_key_exists('count', $response) || !is_int($response['count'])) {
            throw new InvalidResponseException('YrestAPI count response must contain an integer "count" field.');
        }

        return $response['count'];
    }

    public function sendJson(
        string $method,
        string $path,
        array $body = [],
        array $query = [],
        array $headers = []
    ): array {
        $request = RequestBuilder::build(
            requestFactory: $this->requestFactory,
            streamFactory: $this->streamFactory,
            config: $this->config,
            method: $method,
            path: $path,
            query: $query,
            body: $body,
            headers: $headers
        );

        try {
            $response = $this->httpClient->sendRequest($request);
        } catch (\Psr\Http\Client\ClientExceptionInterface $exception) {
            throw new NetworkException('Request to YrestAPI failed.', 0, $exception);
        }

        if ($response->getStatusCode() >= 400) {
            throw new ApiException(
                sprintf('YrestAPI request failed with HTTP %d.', $response->getStatusCode())
            );
        }

        $decoded = json_decode((string) $response->getBody(), true);

        if (!is_array($decoded)) {
            throw new InvalidResponseException('YrestAPI response must be valid JSON.');
        }

        return $decoded;
    }
}
