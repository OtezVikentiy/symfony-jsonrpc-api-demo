<?php

declare(strict_types=1);

namespace App\RPC\V1;

use App\RPC\V1\UpdateTask\UpdateTaskRequest;
use App\RPC\V1\UpdateTask\UpdateTaskResponse;
use App\Task\TaskStatus;
use App\Task\TaskStorage;
use OV\JsonRPCAPIBundle\Core\Annotation\JsonRPCAPI;
use OV\JsonRPCAPIBundle\Core\ApiMethodInterface;
use OV\JsonRPCAPIBundle\Core\JRPCException;

#[JsonRPCAPI(
    methodName: 'updateTask',
    type: 'POST',
    summary: 'Update task fields; only provided fields change',
    tags: ['tasks'],
)]
final class UpdateTaskMethod implements ApiMethodInterface
{
    public function __construct(private readonly TaskStorage $storage)
    {
    }

    public function call(UpdateTaskRequest $request): UpdateTaskResponse
    {
        $task = $this->storage->find($request->getId());
        if ($task === null) {
            throw new JRPCException('Task not found.', JRPCException::SERVER_ERROR);
        }

        $title = $request->getTitle();
        if ($title !== null && $title !== '') {
            $task->title = $title;
        }

        $status = $request->getStatus();
        if ($status !== null && $status !== '') {
            $parsed = TaskStatus::tryFrom($status);
            if ($parsed === null) {
                throw new JRPCException(
                    'Invalid params.',
                    JRPCException::INVALID_PARAMS,
                    'status must be one of: todo, in_progress, done',
                );
            }
            $task->status = $parsed;
        }

        $assigneeEmail = $request->getAssigneeEmail();
        if ($assigneeEmail !== null && $assigneeEmail !== '') {
            $task->assigneeEmail = $assigneeEmail;
        }

        $this->storage->save($task);

        return new UpdateTaskResponse(true, $task->id, $task->title, $task->status->value, $task->assigneeEmail);
    }
}
