<?php

declare(strict_types=1);

namespace App\RPC\V1\DeleteTask;

final class DeleteTaskResponse
{
    public function __construct(public readonly bool $success)
    {
    }
}
