<?php

declare(strict_types=1);

namespace App\RPC\V1\UpdateTask;

final class UpdateTaskResponse
{
    public function __construct(
        public readonly bool $success,
        public readonly int $id,
        public readonly string $title,
        public readonly string $status,
        public readonly ?string $assigneeEmail,
    ) {
    }
}
