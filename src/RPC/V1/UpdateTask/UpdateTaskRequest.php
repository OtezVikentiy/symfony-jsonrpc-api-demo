<?php

declare(strict_types=1);

namespace App\RPC\V1\UpdateTask;

final class UpdateTaskRequest
{
    private ?string $title = null;
    private ?string $status = null;
    private ?string $assigneeEmail = null;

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

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getAssigneeEmail(): ?string
    {
        return $this->assigneeEmail;
    }

    public function setAssigneeEmail(?string $assigneeEmail): void
    {
        $this->assigneeEmail = $assigneeEmail;
    }
}
