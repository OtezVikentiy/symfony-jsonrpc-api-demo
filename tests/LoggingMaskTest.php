<?php

declare(strict_types=1);

namespace App\Tests;

final class LoggingMaskTest extends RpcTestCase
{
    public function testAssigneeEmailIsMaskedInLogs(): void
    {
        $client = self::createClient();

        $this->rpc($client, 'createTask', ['title' => 'Sensitive', 'assigneeEmail' => 'alice@example.com']);

        $records = json_encode(self::getContainer()->get('monolog.handler.main')->getRecords());

        self::assertStringContainsString('createTask', $records);
        self::assertStringNotContainsString('alice@example.com', $records);
        self::assertStringContainsString('***', $records);
    }
}
