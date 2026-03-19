<?php

declare(strict_types=1);

namespace YrestApi\Tests;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use YrestApi\YrestApiClient;

final class ClientTest extends TestCase
{
    public function testIndexCallsApiIndexAndReturnsDecodedJson(): void
    {
        $httpClient = new class implements ClientInterface
        {
            public ?string $method = null;
            public ?string $uri = null;
            public ?string $contentType = null;

            public function sendRequest(\Psr\Http\Message\RequestInterface $request): \Psr\Http\Message\ResponseInterface
            {
                $this->method = $request->getMethod();
                $this->uri = (string) $request->getUri();
                $this->contentType = $request->getHeaderLine('Content-Type');

                return new Response(200, [], '[{"id":1}]');
            }
        };

        $psr17Factory = new Psr17Factory();
        $client = new YrestApiClient(
            baseUrl: 'http://localhost:8080',
            httpClient: $httpClient,
            requestFactory: $psr17Factory,
            streamFactory: $psr17Factory
        );

        $response = $client->index([
            'model' => 'Project',
            'preset' => 'with_members',
            'limit' => 2,
            'sorts' => ['id ASC'],
        ]);

        self::assertSame([['id' => 1]], $response);
        self::assertSame('POST', $httpClient->method);
        self::assertSame('http://localhost:8080/api/index', $httpClient->uri);
        self::assertSame('application/json', $httpClient->contentType);
    }
}
