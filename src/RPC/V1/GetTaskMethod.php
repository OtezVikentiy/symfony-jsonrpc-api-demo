<?php

declare(strict_types=1);

namespace App\RPC\V1;

use App\RPC\V1\GetTask\GetTaskRequest;
use App\RPC\V1\GetTask\GetTaskResponse;
use App\Task\TaskStorage;
use OV\JsonRPCAPIBundle\Core\Annotation\JsonRPCAPI;
use OV\JsonRPCAPIBundle\Core\ApiMethodInterface;
use OV\JsonRPCAPIBundle\Core\JRPCException;

#[JsonRPCAPI(
    methodName: 'getTask',
    type: 'POST',
    summary: 'Get a task by id',
    tags: ['tasks'],
)]
final class GetTaskMethod implements ApiMethodInterface
{
    public function __construct(private readonly TaskStorage $storage)
    {
    }

    public function call(GetTaskRequest $request): GetTaskResponse
    {
        $task = $this->storage->find($request->getId());
        if ($task === null) {
            throw new JRPCException('Task not found.', JRPCException::SERVER_ERROR);
        }

        return new GetTaskResponse(true, $task->id, $task->title, $task->status->value, $task->assigneeEmail);
    }
}
