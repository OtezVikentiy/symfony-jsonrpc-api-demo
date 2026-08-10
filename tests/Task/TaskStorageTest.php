<?php

declare(strict_types=1);

namespace App\Tests\Task;

use App\Task\TaskStatus;
use App\Task\TaskStorage;
use PHPUnit\Framework\TestCase;

final class TaskStorageTest extends TestCase
{
    private string $file;
    private TaskStorage $storage;

    protected function setUp(): void
    {
        $this->file = sys_get_temp_dir() . '/demo_tasks_' . uniqid('', true) . '.json';
        $this->storage = new TaskStorage($this->file);
    }

    protected function tearDown(): void
    {
        if (is_file($this->file)) {
            unlink($this->file);
        }
    }

    public function testCreateAssignsSequentialIds(): void
    {
        $first = $this->storage->create('First');
        $second = $this->storage->create('Second', 'bob@example.com');

        self::assertSame(1, $first->id);
        self::assertSame(2, $second->id);
        self::assertSame(TaskStatus::Todo, $first->status);
        self::assertSame('bob@example.com', $second->assigneeEmail);
    }

    public function testFindReturnsNullForMissingId(): void
    {
        self::assertNull($this->storage->find(42));
    }

    public function testSaveReplacesTaskById(): void
    {
        $task = $this->storage->create('Original');
        $task->title = 'Renamed';
        $task->status = TaskStatus::Done;
        $this->storage->save($task);

        $reloaded = $this->storage->find($task->id);
        self::assertSame('Renamed', $reloaded->title);
        self::assertSame(TaskStatus::Done, $reloaded->status);
    }

    public function testDeleteRemovesTaskAndReportsMissing(): void
    {
        $task = $this->storage->create('Doomed');

        self::assertTrue($this->storage->delete($task->id));
        self::assertNull($this->storage->find($task->id));
        self::assertFalse($this->storage->delete($task->id));
    }

    public function testAllReturnsEmptyListWhenFileMissing(): void
    {
        self::assertSame([], $this->storage->all());
    }
}
