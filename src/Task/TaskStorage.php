<?php

declare(strict_types=1);

namespace App\Task;

final class TaskStorage
{
    public function __construct(private readonly string $storageFile)
    {
    }

    /** @return list<Task> */
    public function all(): array
    {
        if (!is_file($this->storageFile)) {
            return [];
        }

        $rows = json_decode((string) file_get_contents($this->storageFile), true);
        if (!is_array($rows)) {
            return [];
        }

        return array_map(static fn (array $row): Task => Task::fromArray($row), $rows);
    }

    public function find(int $id): ?Task
    {
        foreach ($this->all() as $task) {
            if ($task->id === $id) {
                return $task;
            }
        }

        return null;
    }

    public function create(string $title, ?string $assigneeEmail = null): Task
    {
        $tasks = $this->all();

        $nextId = 1;
        foreach ($tasks as $existing) {
            $nextId = max($nextId, $existing->id + 1);
        }

        $task = new Task($nextId, $title, TaskStatus::Todo, $assigneeEmail);
        $tasks[] = $task;
        $this->write($tasks);

        return $task;
    }

    public function save(Task $task): void
    {
        $tasks = $this->all();
        foreach ($tasks as $index => $existing) {
            if ($existing->id === $task->id) {
                $tasks[$index] = $task;
                $this->write($tasks);

                return;
            }
        }
    }

    public function delete(int $id): bool
    {
        $tasks = $this->all();
        foreach ($tasks as $index => $existing) {
            if ($existing->id === $id) {
                unset($tasks[$index]);
                $this->write(array_values($tasks));

                return true;
            }
        }

        return false;
    }

    /** @param list<Task> $tasks */
    private function write(array $tasks): void
    {
        $dir = dirname($this->storageFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $rows = array_map(static fn (Task $task): array => $task->toArray(), $tasks);
        file_put_contents(
            $this->storageFile,
            json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX,
        );
    }
}
