<?php

declare(strict_types=1);

namespace App\Tests\RPC\V1;

use App\Tests\RpcTestCase;

final class CreateTaskTest extends RpcTestCase
{
    public function testCreatesTaskWithDefaults(): void
    {
        $client = self::createClient();

        $data = $this->rpc($client, 'createTask', ['title' => 'Write the demo']);

        self::assertTrue($data['result']['success']);
        self::assertSame(1, $data['result']['id']);
        self::assertSame('Write the demo', $data['result']['title']);
        self::assertSame('todo', $data['result']['status']);
        self::assertNull($data['result']['assigneeEmail']);
    }

    public function testMissingTitleIsInvalidParams(): void
    {
        $client = self::createClient();

        $data = $this->rpc($client, 'createTask', []);

        self::assertSame(-32602, $data['error']['code']);
    }

    public function testWrongTitleTypeIsInvalidParams(): void
    {
        $client = self::createClient();

        $data = $this->rpc($client, 'createTask', ['title' => 123]);

        self::assertSame(-32602, $data['error']['code']);
    }
}
