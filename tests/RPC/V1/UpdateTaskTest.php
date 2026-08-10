<?php

declare(strict_types=1);

namespace App\Tests\RPC\V1;

use App\Tests\RpcTestCase;

final class UpdateTaskTest extends RpcTestCase
{
    public function testUpdatesOnlyProvidedFields(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'Draft', 'assigneeEmail' => 'bob@example.com']);

        $data = $this->rpc($client, 'updateTask', [
            'id' => $created['result']['id'],
            'status' => 'in_progress',
        ]);

        self::assertSame('Draft', $data['result']['title']);
        self::assertSame('in_progress', $data['result']['status']);
        self::assertSame('bob@example.com', $data['result']['assigneeEmail']);
    }

    public function testUnknownStatusIsInvalidParams(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'Draft']);

        $data = $this->rpc($client, 'updateTask', ['id' => $created['result']['id'], 'status' => 'archived']);

        self::assertSame(-32602, $data['error']['code']);
    }

    public function testMissingTaskIsServerError(): void
    {
        $client = self::createClient();

        $data = $this->rpc($client, 'updateTask', ['id' => 999, 'title' => 'Ghost']);

        self::assertSame(-32000, $data['error']['code']);
    }
}
