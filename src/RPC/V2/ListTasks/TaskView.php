<?php

declare(strict_types=1);

namespace App\RPC\V2\ListTasks;

final class TaskView
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $status,
        public readonly ?string $assigneeEmail,
    ) {
    }
}
