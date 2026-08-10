<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SmokeTest extends WebTestCase
{
    public function testUnknownMethodReturnsMethodNotFound(): void
    {
        $client = self::createClient();
        $client->jsonRequest('POST', '/api/v1', [
            'jsonrpc' => '2.0',
            'method' => 'nope',
            'params' => [],
            'id' => 1,
        ]);

        $data = json_decode((string) $client->getResponse()->getContent(), true);

        self::assertSame('2.0', $data['jsonrpc']);
        self::assertSame(-32601, $data['error']['code']);
    }
}
