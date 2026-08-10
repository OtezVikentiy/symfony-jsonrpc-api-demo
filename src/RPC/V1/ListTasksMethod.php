<?php

declare(strict_types=1);

namespace App\RPC\V1;

use App\RPC\V1\ListTasks\ListTasksRequest;
use App\RPC\V1\ListTasks\ListTasksResponse;
use App\RPC\V1\ListTasks\TaskView;
use App\Task\Task;
use App\Task\TaskStatus;
use App\Task\TaskStorage;
use OV\JsonRPCAPIBundle\Core\Annotation\JsonRPCAPI;
use OV\JsonRPCAPIBundle\Core\ApiMethodInterface;
use OV\JsonRPCAPIBundle\Core\JRPCException;

#[JsonRPCAPI(
    methodName: 'listTasks',
    type: 'POST',
    summary: 'List tasks, optionally filtered by status',
    tags: ['tasks'],
)]
final class ListTasksMethod implements ApiMethodInterface
{
    public function __construct(private readonly TaskStorage $storage)
    {
    }

    public function call(ListTasksRequest $request): ListTasksResponse
    {
        $tasks = $this->storage->all();

        $status = $request->getStatus();
        if ($status !== null && $status !== '') {
            if (TaskStatus::tryFrom($status) === null) {
                throw new JRPCException(
                    'Invalid params.',
                    JRPCException::INVALID_PARAMS,
                    'status must be one of: todo, in_progress, done',
                );
            }
            $tasks = array_values(array_filter(
                $tasks,
                static fn (Task $task): bool => $task->status->value === $status,
            ));
        }

        $response = new ListTasksResponse();
        foreach ($tasks as $task) {
            $response->addTask(new TaskView($task->id, $task->title, $task->status->value, $task->assigneeEmail));
        }

        return $response;
    }
}
