<?php

declare(strict_types=1);

namespace App\RPC\V1;

use App\RPC\V1\CreateTask\CreateTaskRequest;
use App\RPC\V1\CreateTask\CreateTaskResponse;
use App\Task\TaskStorage;
use OV\JsonRPCAPIBundle\Core\Annotation\JsonRPCAPI;
use OV\JsonRPCAPIBundle\Core\ApiMethodInterface;

#[JsonRPCAPI(
    methodName: 'createTask',
    type: 'POST',
    summary: 'Create a task',
    description: 'Creates a task in the todo status. assigneeEmail is optional.',
    tags: ['tasks'],
)]
final class CreateTaskMethod implements ApiMethodInterface
{
    public function __construct(private readonly TaskStorage $storage)
    {
    }

    public function call(CreateTaskRequest $request): CreateTaskResponse
    {
        $task = $this->storage->create($request->getTitle(), $request->getAssigneeEmail());

        return new CreateTaskResponse(true, $task->id, $task->title, $task->status->value, $task->assigneeEmail);
    }
}
