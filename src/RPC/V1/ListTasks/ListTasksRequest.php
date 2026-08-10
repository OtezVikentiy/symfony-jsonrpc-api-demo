<?php

declare(strict_types=1);

namespace App\RPC\V1\ListTasks;

final class ListTasksRequest
{
    private ?string $status = null;

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }
}
