<?php

declare(strict_types=1);

namespace App\RPC\V2;

use App\RPC\V2\ListTasks\ListTasksRequest;
use App\RPC\V2\ListTasks\ListTasksResponse;
use App\RPC\V2\ListTasks\TaskView;
use App\Task\Task;
use App\Task\TaskStatus;
use App\Task\TaskStorage;
use OV\JsonRPCAPIBundle\Core\Annotation\JsonRPCAPI;
use OV\JsonRPCAPIBundle\Core\ApiMethodInterface;
use OV\JsonRPCAPIBundle\Core\JRPCException;

#[JsonRPCAPI(
    methodName: 'listTasks',
    type: 'POST',
    summary: 'List tasks with pagination and optional status filter',
    tags: ['tasks'],
)]
final class ListTasksMethod implements ApiMethodInterface
{
    private const MAX_PER_PAGE = 100;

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

        $page = max(1, $request->getPage());
        $perPage = min(self::MAX_PER_PAGE, max(1, $request->getPerPage()));
        $pageTasks = array_slice($tasks, ($page - 1) * $perPage, $perPage);

        $response = new ListTasksResponse(true, count($tasks), $page, $perPage);
        foreach ($pageTasks as $task) {
            $response->addTask(new TaskView($task->id, $task->title, $task->status->value, $task->assigneeEmail));
        }

        return $response;
    }
}
