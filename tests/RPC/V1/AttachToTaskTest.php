<?php

declare(strict_types=1);

namespace App\Tests\RPC\V1;

use App\Tests\RpcTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class AttachToTaskTest extends RpcTestCase
{
    /** @var list<string> */
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        parent::tearDown();

        foreach ($this->tempFiles as $tempFile) {
            if (is_file($tempFile)) {
                unlink($tempFile);
            }
        }

        $this->tempFiles = [];
    }

    public function testFileReachesTheMethodAndIsStored(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'Has an attachment']);
        $taskId = $created['result']['id'];

        $data = $this->multipartRpc(
            $client,
            $this->envelope('attachToTask', ['taskId' => $taskId, 'caption' => 'cover page']),
            $this->upload('notes.txt', 'a small text attachment'),
        );

        self::assertTrue($data['result']['success']);
        self::assertSame('notes.txt', $data['result']['originalName']);
        self::assertSame($taskId, $data['result']['taskId']);
        self::assertSame('cover page', $data['result']['caption']);
        self::assertFileExists(dirname(__DIR__, 3) . '/var/data/attachments/' . $data['result']['storedAs']);

        unlink(dirname(__DIR__, 3) . '/var/data/attachments/' . $data['result']['storedAs']);
    }

    /**
     * Multipart is switched on for the whole application, so this is the check that matters: a method
     * that has not declared acceptsMultipart is still refused.
     */
    public function testAMethodThatDidNotOptInStillRefusesMultipart(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'No attachment here']);

        $data = $this->multipartRpc(
            $client,
            $this->envelope('getTask', ['id' => $created['result']['id']]),
            $this->upload('notes.txt', 'nope'),
        );

        self::assertSame(-32600, $data['error']['code']);
    }

    public function testAMimeTypeTheMethodDoesNotWantIsRejected(): void
    {
        $client = self::createClient();
        $created = $this->rpc($client, 'createTask', ['title' => 'Picky about types']);

        $data = $this->multipartRpc(
            $client,
            $this->envelope('attachToTask', ['taskId' => $created['result']['id']]),
            $this->upload('thing.bin', "\x00\x01\x02binary"),
        );

        self::assertSame(-32602, $data['error']['code']);
    }

    public function testAnUnknownTaskIsAServerError(): void
    {
        $client = self::createClient();

        $data = $this->multipartRpc(
            $client,
            $this->envelope('attachToTask', ['taskId' => 999]),
            $this->upload('notes.txt', 'orphan'),
        );

        self::assertSame(-32000, $data['error']['code']);
    }

    /**
     * The Content-Type has to be set by hand. BrowserKit builds the request through
     * Request::create(), which labels a POST application/x-www-form-urlencoded unless told
     * otherwise - and the bundle reads the transport from that header, so without this the request
     * arrives looking like an ordinary form post with an empty body.
     *
     * @return array<string, mixed>
     */
    private function multipartRpc(KernelBrowser $client, string $envelope, UploadedFile $file): array
    {
        $client->request(
            'POST',
            '/api/v1',
            ['jsonrpc' => $envelope],
            ['file' => $file],
            ['CONTENT_TYPE' => 'multipart/form-data; boundary=----demoboundary'],
        );

        $data = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertIsArray($data, 'Expected a JSON object in response');

        return $data;
    }

    private function envelope(string $method, array $params): string
    {
        return (string) json_encode([
            'jsonrpc' => '2.0',
            'method' => $method,
            'params' => $params,
            'id' => 1,
        ]);
    }

    private function upload(string $name, string $contents): UploadedFile
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'demo_upload_');
        file_put_contents($path, $contents);
        $this->tempFiles[] = $path;

        return new UploadedFile($path, $name, null, null, true);
    }
}
