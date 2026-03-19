<?php

declare(strict_types=1);

namespace YrestApi;

final class Config
{
    public function __construct(
        public readonly string $baseUrl,
        public readonly ?string $apiKey = null,
        public readonly string $apiKeyHeader = 'Authorization',
        public readonly string $apiKeyPrefix = 'Bearer',
        public readonly array $defaultHeaders = []
    ) {
    }

    public function normalizedBaseUrl(): string
    {
        return rtrim($this->baseUrl, '/');
    }
}
