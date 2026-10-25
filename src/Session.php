<?php

declare(strict_types=1);

namespace Uru\Sdk;

use GuzzleHttp\ClientInterface;
use Uru\Sdk\Exception\TaskFailedException;
use Uru\Sdk\Exception\UruException;
use Uru\Sdk\V1\Api\TasksApi;
use Uru\Sdk\V1\ApiException;
use Uru\Sdk\V1\Configuration;

/**
 * A signed-in connection. Make one with Uru::connect().
 *
 * This is the one file that names the API major the layer is built on (the Uru\Sdk\V1 imports above).
 */
final class Session
{
    private readonly Configuration $config;

    public function __construct(private readonly ClientInterface $http, string $apiUrl)
    {
        $this->config = (new Configuration())->setHost($apiUrl);
    }

    /**
     * A generated API class (VmsApi, TasksApi, ...) on this connection.
     *
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    public function api(string $class): object
    {
        return new $class($this->http, $this->config);
    }

    /**
     * Runs a call on a generated API class and returns the envelope's data.
     *
     * A failed response throws the UruException for its status.
     */
    public function call(callable $operation): mixed
    {
        try {
            $response = $operation();
        } catch (ApiException $e) {
            throw $e->getCode() === 0
                ? new UruException($e->getMessage(), null, '', $e)
                : UruException::forStatus($e->getCode(), (string) $e->getResponseBody(), $e);
        }
        return method_exists($response, 'getData') ? $response->getData() : $response;
    }

    /**
     * Polls a task (its id, a task ref or a task) until it ends and returns it.
     *
     * A task that ends with outcome warning is a success. A failed one throws TaskFailedException, and one
     * still running after $timeout seconds throws UruException.
     */
    public function waitTask(string|object $task, float $timeout = 600.0, float $interval = 1.0): object
    {
        $id = is_string($task) ? $task : (method_exists($task, 'getTaskId') ? $task->getTaskId() : $task->getId());
        $deadline = hrtime(true) / 1e9 + $timeout;
        while (true) {
            $current = $this->call(fn () => $this->api(TasksApi::class)->getTask($id));
            if (self::ended($current, $id)) {
                return $current;
            }
            if (hrtime(true) / 1e9 >= $deadline) {
                throw new UruException("task $id still running after {$timeout}s");
            }
            usleep((int) ($interval * 1e6));
        }
    }

    /**
     * Yields every item of a list call, asking for one page at a time.
     *
     * It takes only calls with both limit and offset: listVMs, listNodes and listDatastores. It asks
     * again from the end of what it got until a page is empty, so a server that returns fewer rows than
     * $pageSize loses none. A server that ignores offset throws UruException.
     *
     * @param callable(int, int): mixed $list called with the limit and the offset, returns a list call's envelope
     */
    public function paginate(callable $list, int $pageSize = 100): \Generator
    {
        $previous = null;
        for ($offset = 0;; $offset += count($page)) {
            $page = $this->call(fn () => $list($pageSize, $offset)) ?? [];
            if ($page === []) {
                return;
            }
            if ($page == $previous) {
                throw new UruException('the list ignored offset and sent the same page twice');
            }
            yield from $page;
            $previous = $page;
        }
    }

    private static function ended(object $task, string $id): bool
    {
        if ($task->getStatus() === 'failed' || $task->getOutcome() === 'error') {
            throw new TaskFailedException($task, $task->getMessage() ?? "task $id failed");
        }
        return $task->getStatus() === 'done';
    }
}
