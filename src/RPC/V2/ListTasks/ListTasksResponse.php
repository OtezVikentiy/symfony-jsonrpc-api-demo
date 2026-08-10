<?php

declare(strict_types=1);

namespace App\RPC\V2\ListTasks;

final class ListTasksResponse
{
    /** @var list<TaskView> */
    private array $tasks = [];

    public function __construct(
        public readonly bool $success,
        public readonly int $total,
        public readonly int $page,
        public readonly int $perPage,
    ) {
    }

    public function getTasks(): array
    {
        return $this->tasks;
    }

    public function addTask(TaskView $task): self
    {
        $this->tasks[] = $task;

        return $this;
    }
}
