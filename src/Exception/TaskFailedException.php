<?php

declare(strict_types=1);

namespace Uru\Sdk\Exception;

/** A task ended failed. getTask() is the final task record. */
class TaskFailedException extends UruException
{
    public function __construct(private readonly object $task, string $message)
    {
        parent::__construct($message);
    }

    public function getTask(): object
    {
        return $this->task;
    }
}
