<?php

declare(strict_types=1);

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use YrestApi\YrestApiClient;

require __DIR__ . '/../vendor/autoload.php';

$baseUrl = 'http://localhost:8080';

/** @var ClientInterface $httpClient */
/** @var RequestFactoryInterface $requestFactory */
/** @var StreamFactoryInterface $streamFactory */

$client = new YrestApiClient(
    baseUrl: $baseUrl,
    httpClient: $httpClient,
    requestFactory: $requestFactory,
    streamFactory: $streamFactory
);

$result = $client->index([
    'model' => 'Project',
    'preset' => 'with_members',
    'limit' => 2,
    'sorts' => ['id ASC'],
]);

var_dump($result);
