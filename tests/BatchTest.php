<?php

declare(strict_types=1);

namespace App\Tests;

final class BatchTest extends RpcTestCase
{
    public function testBatchExecutesEveryCall(): void
    {
        $client = self::createClient();

        $client->jsonRequest('POST', '/api/v1', [
            ['jsonrpc' => '2.0', 'method' => 'createTask', 'params' => ['title' => 'From batch'], 'id' => 1],
            ['jsonrpc' => '2.0', 'method' => 'listTasks', 'params' => [], 'id' => 2],
        ]);

        $data = json_decode((string) $client->getResponse()->getContent(), true);

        self::assertCount(2, $data);
        self::assertArrayHasKey('result', $data[0]);
        self::assertArrayHasKey('result', $data[1]);
    }

    public function testOversizedBatchIsRejected(): void
    {
        $client = self::createClient();

        $batch = [];
        for ($i = 1; $i <= 6; ++$i) {
            $batch[] = ['jsonrpc' => '2.0', 'method' => 'listTasks', 'params' => [], 'id' => $i];
        }
        $client->jsonRequest('POST', '/api/v1', $batch);

        $data = json_decode((string) $client->getResponse()->getContent(), true);

        self::assertSame(-32600, $data['error']['code']);
    }
}
