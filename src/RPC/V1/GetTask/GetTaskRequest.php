<?php

declare(strict_types=1);

namespace App\RPC\V1\GetTask;

final class GetTaskRequest
{
    public function __construct(private int $id)
    {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}
