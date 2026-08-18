<?php

declare(strict_types=1);

namespace App\Tests;

use OV\JsonRPCAPIBundle\Profiler\JsonRpcDataCollector;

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

    public function testProfilerShowsCompiledRegistryAndMasksAnErroredCall(): void
    {
        $client = self::createClient();
        $client->enableProfiler();

        $data = $this->rpc($client, 'createTask', [
            'title' => 'Profiler example',
            'password' => 'must-not-appear',
        ], 91);
        self::assertSame(-32602, $data['error']['code']);

        $profile = $client->getProfile();
        self::assertNotFalse($profile);
        $collector = $profile->getCollector('ov_json_rpc_api');
        self::assertInstanceOf(JsonRpcDataCollector::class, $collector);
        self::assertSame(7, $collector->getMethodCount());
        self::assertSame(1, $collector->getCallCount());

        $call = $collector->getCallGroups()[0]['calls'][0];
        self::assertSame('createTask', $call['method']);
        self::assertSame(91, $call['id']);
        self::assertSame('***', $call['request']['params']['password']);
        self::assertSame('error', $call['outcome']);
        self::assertSame(-32602, $call['errorCode']);
        self::assertNotSame('', $call['contextId']);
        self::assertGreaterThanOrEqual(0.0, $call['durationMs']);
    }

    public function testProfilerGroupsBatchCallsAsChildren(): void
    {
        $client = self::createClient();
        $client->enableProfiler();
        $client->jsonRequest('POST', '/api/v1', [
            ['jsonrpc' => '2.0', 'method' => 'listTasks', 'params' => [], 'id' => 1],
            ['jsonrpc' => '2.0', 'method' => 'listTasks', 'params' => [], 'id' => 2],
        ]);

        $profile = $client->getProfile();
        self::assertNotFalse($profile);
        $collector = $profile->getCollector('ov_json_rpc_api');
        self::assertInstanceOf(JsonRpcDataCollector::class, $collector);
        self::assertSame(2, $collector->getCallCount());
        self::assertCount(1, $collector->getCallGroups());
        self::assertTrue($collector->getCallGroups()[0]['batch']);
        self::assertCount(2, $collector->getCallGroups()[0]['calls']);
    }
}
