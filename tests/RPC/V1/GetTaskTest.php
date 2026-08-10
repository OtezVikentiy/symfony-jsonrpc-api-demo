<?php

declare(strict_types=1);

namespace App\Tests\RPC\V1;

use App\Tests\RpcTestCase;

final class GetTaskTest extends RpcTestCase
{
    public function testReturnsCreatedTask(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'Find me', 'assigneeEmail' => 'bob@example.com']);

        $data = $this->rpc($client, 'getTask', ['id' => $created['result']['id']]);

        self::assertSame('Find me', $data['result']['title']);
        self::assertSame('bob@example.com', $data['result']['assigneeEmail']);
    }

    public function testMissingTaskIsServerError(): void
    {
        $client = self::createClient();

        $data = $this->rpc($client, 'getTask', ['id' => 999]);

        self::assertSame(-32000, $data['error']['code']);
    }
}
