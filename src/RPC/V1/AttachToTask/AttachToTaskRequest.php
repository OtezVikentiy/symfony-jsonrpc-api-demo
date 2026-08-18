<?php

declare(strict_types=1);

namespace App\RPC\V1\AttachToTask;

use Symfony\Component\HttpFoundation\File\UploadedFile;

final class AttachToTaskRequest
{
    /**
     * Declared as an ordinary typed property, like every other parameter. The bundle recognises the
     * UploadedFile type and fills it from the matching part of the multipart request - there is no
     * per-file configuration to write, and no form component involved.
     */
    private UploadedFile $file;

    private ?string $caption = null;

    public function __construct(private int $taskId)
    {
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
    {
        $this->taskId = $taskId;
    }

    public function getFile(): UploadedFile
    {
        return $this->file;
    }

    public function setFile(UploadedFile $file): void
    {
        $this->file = $file;
    }

    public function getCaption(): ?string
    {
        return $this->caption;
    }

    public function setCaption(?string $caption): void
    {
        $this->caption = $caption;
    }
}
