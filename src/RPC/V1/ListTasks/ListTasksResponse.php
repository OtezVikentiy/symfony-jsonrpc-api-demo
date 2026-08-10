<?php

declare(strict_types=1);

namespace App\RPC\V1\ListTasks;

final class ListTasksResponse
{
    /** @var list<TaskView> */
    private array $tasks = [];

    public function __construct(public readonly bool $success = true)
    {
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
