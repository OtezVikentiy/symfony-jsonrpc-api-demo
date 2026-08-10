<?php

declare(strict_types=1);

namespace App\Tests\RPC\V2;

use App\Tests\RpcTestCase;

final class ListTasksTest extends RpcTestCase
{
    public function testPaginatesResults(): void
    {
        $client = self::createClient();
        for ($i = 1; $i <= 7; ++$i) {
            $this->rpc($client, 'createTask', ['title' => 'Task ' . $i]);
        }

        $data = $this->rpc($client, 'listTasks', ['page' => 2, 'perPage' => 3], version: 2);

        self::assertSame(7, $data['result']['total']);
        self::assertSame(2, $data['result']['page']);
        self::assertSame(3, $data['result']['perPage']);
        self::assertCount(3, $data['result']['tasks']);
        self::assertSame('Task 4', $data['result']['tasks'][0]['title']);
    }

    public function testDefaultsToFirstPageOfTen(): void
    {
        $client = self::createClient();
        for ($i = 1; $i <= 12; ++$i) {
            $this->rpc($client, 'createTask', ['title' => 'Task ' . $i]);
        }

        $data = $this->rpc($client, 'listTasks', [], version: 2);

        self::assertSame(12, $data['result']['total']);
        self::assertCount(10, $data['result']['tasks']);
    }

    public function testV1StaysUnpaginated(): void
    {
        $client = self::createClient();
        for ($i = 1; $i <= 12; ++$i) {
            $this->rpc($client, 'createTask', ['title' => 'Task ' . $i]);
        }

        $data = $this->rpc($client, 'listTasks');

        self::assertCount(12, $data['result']['tasks']);
    }
}
