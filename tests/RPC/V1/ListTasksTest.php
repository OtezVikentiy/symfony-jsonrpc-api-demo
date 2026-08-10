<?php

declare(strict_types=1);

namespace App\Tests\RPC\V1;

use App\Tests\RpcTestCase;

final class ListTasksTest extends RpcTestCase
{
    public function testListsAllTasks(): void
    {
        $client = self::createClient();
        $this->rpc($client, 'createTask', ['title' => 'One']);
        $this->rpc($client, 'createTask', ['title' => 'Two']);

        $data = $this->rpc($client, 'listTasks');

        self::assertTrue($data['result']['success']);
        self::assertCount(2, $data['result']['tasks']);
        self::assertSame('One', $data['result']['tasks'][0]['title']);
    }

    public function testFiltersByStatus(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'Done one']);
        $this->rpc($client, 'createTask', ['title' => 'Still todo']);
        $this->rpc($client, 'updateTask', ['id' => $created['result']['id'], 'status' => 'done']);

        $data = $this->rpc($client, 'listTasks', ['status' => 'done']);

        self::assertCount(1, $data['result']['tasks']);
        self::assertSame('Done one', $data['result']['tasks'][0]['title']);
    }

    public function testUnknownStatusIsInvalidParams(): void
    {
        $client = self::createClient();

        $data = $this->rpc($client, 'listTasks', ['status' => 'archived']);

        self::assertSame(-32602, $data['error']['code']);
    }
}
