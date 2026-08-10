<?php

declare(strict_types=1);

namespace App\RPC\V1;

use App\RPC\V1\DeleteTask\DeleteTaskRequest;
use App\RPC\V1\DeleteTask\DeleteTaskResponse;
use App\Task\TaskStorage;
use OV\JsonRPCAPIBundle\Core\Annotation\JsonRPCAPI;
use OV\JsonRPCAPIBundle\Core\ApiMethodInterface;
use OV\JsonRPCAPIBundle\Core\JRPCException;

#[JsonRPCAPI(
    methodName: 'deleteTask',
    type: 'POST',
    summary: 'Delete a task by id',
    tags: ['tasks'],
)]
final class DeleteTaskMethod implements ApiMethodInterface
{
    public function __construct(private readonly TaskStorage $storage)
    {
    }

    public function call(DeleteTaskRequest $request): DeleteTaskResponse
    {
        if (!$this->storage->delete($request->getId())) {
            throw new JRPCException('Task not found.', JRPCException::SERVER_ERROR);
        }

        return new DeleteTaskResponse(true);
    }
}
