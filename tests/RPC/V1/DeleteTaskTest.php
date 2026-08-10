<?php

declare(strict_types=1);

namespace App\Tests\RPC\V1;

use App\Tests\RpcTestCase;

final class DeleteTaskTest extends RpcTestCase
{
    public function testDeletesTask(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'Doomed']);

        $data = $this->rpc($client, 'deleteTask', ['id' => $created['result']['id']]);

        self::assertTrue($data['result']['success']);
        self::assertSame(-32000, $this->rpc($client, 'getTask', ['id' => $created['result']['id']])['error']['code']);
    }

    public function testMissingTaskIsServerError(): void
    {
        $client = self::createClient();

        $data = $this->rpc($client, 'deleteTask', ['id' => 999]);

        self::assertSame(-32000, $data['error']['code']);
    }
}
