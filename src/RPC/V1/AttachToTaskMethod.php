<?php

declare(strict_types=1);

namespace App\RPC\V1;

use App\RPC\V1\AttachToTask\AttachToTaskRequest;
use App\RPC\V1\AttachToTask\AttachToTaskResponse;
use App\Task\TaskStorage;
use OV\JsonRPCAPIBundle\Core\Annotation\JsonRPCAPI;
use OV\JsonRPCAPIBundle\Core\ApiMethodInterface;
use OV\JsonRPCAPIBundle\Core\JRPCException;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * The only method in this demo that receives a file.
 *
 * `acceptsMultipart: true` is what opens the transport for it; every other method here keeps
 * answering `-32600` to a multipart request, even though multipart is switched on for the
 * application. That is the point of the two-level opt-in.
 */
#[JsonRPCAPI(
    methodName: 'attachToTask',
    type: 'POST',
    summary: 'Attach a file to a task',
    description: 'Sent as multipart/form-data: the "jsonrpc" field carries the request object, the "file" part carries the bytes.',
    tags: ['tasks'],
    acceptsMultipart: true,
)]
final class AttachToTaskMethod implements ApiMethodInterface
{
    public function __construct(
        private readonly TaskStorage $storage,
        private readonly ValidatorInterface $validator,
        private readonly string $attachmentDir,
    ) {
    }

    public function call(AttachToTaskRequest $request): AttachToTaskResponse
    {
        $task = $this->storage->find($request->getTaskId());
        if ($task === null) {
            throw new JRPCException('Task not found.', JRPCException::SERVER_ERROR);
        }

        // The bundle has already checked that this is an UploadedFile that really arrived, and that
        // it is within multipart.max_file_bytes. Rules specific to one method belong here, through
        // the ordinary validator - this one only takes small documents and images.
        $violations = $this->validator->validate($request->getFile(), new Assert\File(
            maxSize: '1Mi',
            mimeTypes: ['image/jpeg', 'image/png', 'application/pdf', 'text/plain'],
        ));

        if ($violations->count() > 0) {
            throw new JRPCException('Invalid params.', JRPCException::INVALID_PARAMS, (string) $violations->get(0)->getMessage());
        }

        $file = $request->getFile();
        $storedAs = sprintf('task-%d-%s.%s', $task->id, bin2hex(random_bytes(4)), $file->getClientOriginalExtension());
        $size = (int) $file->getSize();

        // move() is why the method wants an UploadedFile rather than a pile of metadata: it is the
        // one call that turns a PHP temporary upload into a file the application owns.
        $file->move($this->attachmentDir, $storedAs);

        return new AttachToTaskResponse(true, $task->id, $file->getClientOriginalName(), $storedAs, $size, $request->getCaption());
    }
}
