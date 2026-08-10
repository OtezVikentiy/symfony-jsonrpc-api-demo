<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class RpcTestCase extends WebTestCase
{
    protected function setUp(): void
    {
        $storageFile = dirname(__DIR__) . '/var/data/tasks_test.json';
        if (is_file($storageFile)) {
            unlink($storageFile);
        }
    }

    /** @return array<string, mixed> */
    protected function rpc(
        KernelBrowser $client,
        string $method,
        array $params = [],
        int|string|null $id = 1,
        int $version = 1,
    ): array {
        $client->jsonRequest('POST', sprintf('/api/v%d', $version), [
            'jsonrpc' => '2.0',
            'method' => $method,
            'params' => $params,
            'id' => $id,
        ]);

        $data = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertIsArray($data, 'Expected a JSON object in response');

        return $data;
    }
}
