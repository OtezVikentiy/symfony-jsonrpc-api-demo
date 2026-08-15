<?php

declare(strict_types=1);

namespace App\RPC\V1\AttachToTask;

final class AttachToTaskResponse
{
    public function __construct(
        public readonly bool $success,
        public readonly int $taskId,
        public readonly string $originalName,
        public readonly string $storedAs,
        public readonly int $size,
        public readonly ?string $caption,
    ) {
    }
}
