<?php

declare(strict_types=1);

namespace App\Task;

final class Task
{
    public function __construct(
        public readonly int $id,
        public string $title,
        public TaskStatus $status = TaskStatus::Todo,
        public ?string $assigneeEmail = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status->value,
            'assigneeEmail' => $this->assigneeEmail,
        ];
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['title'],
            TaskStatus::from((string) $row['status']),
            isset($row['assigneeEmail']) ? (string) $row['assigneeEmail'] : null,
        );
    }
}
