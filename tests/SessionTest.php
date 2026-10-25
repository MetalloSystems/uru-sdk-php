<?php

declare(strict_types=1);

namespace Uru\Sdk\Tests;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Uru\Sdk\Exception\ConflictException;
use Uru\Sdk\Exception\InvalidException;
use Uru\Sdk\Exception\NotFoundException;
use Uru\Sdk\Exception\TaskFailedException;
use Uru\Sdk\Exception\UnauthorizedException;
use Uru\Sdk\Exception\UruException;
use Uru\Sdk\Session;
use Uru\Sdk\Uru;
use Uru\Sdk\V1\Api\TasksApi;
use Uru\Sdk\V1\Api\VmsApi;
use Uru\Sdk\V1\Model\CreateVMRequest;

require_once __DIR__ . '/FakeServer.php';

final class SessionTest extends TestCase
{
    private const BASE = 'https://uru.test';
    private const TASK_ID = '0198a3b0-0000-7000-8000-000000000001';

    private function connect(FakeServer $server): Session
    {
        return Uru::connect(self::BASE, 'sa-id', 'sa-secret', ['handler' => $server]);
    }

    private function task(string $status, ?string $outcome = null, ?string $message = null): Response
    {
        return FakeServer::envelope(array_filter(
            ['id' => self::TASK_ID, 'status' => $status, 'outcome' => $outcome, 'message' => $message],
            fn ($v) => $v !== null
        ));
    }

    public function testConnectSendsTheCredentialsToTheTokenEndpointWithBasicAuth(): void
    {
        $server = new FakeServer();
        $this->connect($server);
        $request = $server->seen[0];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(self::BASE . '/oauth2/token', (string) $request->getUri());
        $this->assertSame('Basic c2EtaWQ6c2Etc2VjcmV0', $request->getHeaderLine('Authorization'));
        $this->assertSame('grant_type=client_credentials', (string) $request->getBody());
        $this->assertStringStartsWith('application/x-www-form-urlencoded', $request->getHeaderLine('Content-Type'));
    }

    public function testConnectWithWrongCredentialsThrowsUnauthorizedWithTheServersMessage(): void
    {
        $server = new FakeServer();
        $server->rejectToken = true;
        try {
            $this->connect($server);
            $this->fail('expected UnauthorizedException');
        } catch (UnauthorizedException $e) {
            $this->assertSame('invalid_client', $e->getMessage());
            $this->assertSame(401, $e->getStatus());
        }
    }

    public function testATrailingSlashOnTheUrlIsHarmless(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::envelope([]);
        $session = Uru::connect(self::BASE . '/', 'a', 'b', ['handler' => $server]);
        $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        $this->assertSame(self::BASE . '/api/v1/vms', (string) end($server->seen)->getUri());
    }

    public function testCallsCarryTheBearerTokenUnderApiV1(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::envelope([]);
        $session = $this->connect($server);
        $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        $request = end($server->seen);
        $this->assertSame(self::BASE . '/api/v1/vms', (string) $request->getUri());
        $this->assertSame('Bearer tok1', $request->getHeaderLine('Authorization'));
    }

    public function testCallUnwrapsTheEnvelope(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::envelope([['uuid' => 'a', 'name' => 'web']]);
        $session = $this->connect($server);
        $vms = $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        $this->assertSame('web', $vms[0]->getName());
    }

    public function testCallReturnsTheTaskRefOfA202(): void
    {
        $server = new FakeServer();
        $server->routes['POST /api/v1/vms'] = FakeServer::envelope(['task_id' => self::TASK_ID, 'vm_id' => 'vm1'], 202);
        $session = $this->connect($server);
        $ref = $session->call(fn () => $session->api(VmsApi::class)->createVM(
            new CreateVMRequest(['name' => 'web', 'vcpus' => 1, 'memory_mb' => 512])
        ));
        $this->assertSame(self::TASK_ID, $ref->getTaskId());
        $this->assertSame('vm1', $ref->getVmId());
    }

    /** @return array<string, array{int, class-string<UruException>}> */
    public static function failures(): array
    {
        return [
            '404' => [404, NotFoundException::class],
            '409' => [409, ConflictException::class],
            '422' => [422, InvalidException::class],
            '500' => [500, UruException::class],
        ];
    }

    /** @dataProvider failures */
    public function testCallThrowsTheTypedExceptionOfAFailedResponse(int $status, string $class): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::json($status, ['error' => 'boom']);
        $session = $this->connect($server);
        try {
            $session->call(fn () => $session->api(VmsApi::class)->listVMs());
            $this->fail('expected ' . $class);
        } catch (UruException $e) {
            $this->assertSame($class, get_class($e));
            $this->assertSame('boom', $e->getMessage());
            $this->assertSame($status, $e->getStatus());
            $this->assertInstanceOf(\Uru\Sdk\V1\ApiException::class, $e->getPrevious());
        }
    }

    public function testCallThrowsForAStatusTheSpecDoesNotDocument(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = new Response(503, [], 'down');
        $session = $this->connect($server);
        try {
            $session->call(fn () => $session->api(VmsApi::class)->listVMs());
            $this->fail('expected UruException');
        } catch (UruException $e) {
            $this->assertSame(503, $e->getStatus());
            $this->assertSame('down', $e->getBody());
        }
    }

    public function testCallThrowsAPlainUruExceptionWithoutAStatusWhenTheServerCannotBeReached(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = function ($request) {
            throw new \GuzzleHttp\Exception\ConnectException('cannot connect', $request);
        };
        $session = $this->connect($server);
        try {
            $session->call(fn () => $session->api(VmsApi::class)->listVMs());
            $this->fail('expected UruException');
        } catch (UruException $e) {
            $this->assertSame(UruException::class, get_class($e));
            $this->assertNull($e->getStatus());
            $this->assertStringContainsString('cannot connect', $e->getMessage());
            $this->assertInstanceOf(\Uru\Sdk\V1\ApiException::class, $e->getPrevious());
        }
    }

    public function testA401FetchesANewTokenAndRetriesOnce(): void
    {
        $server = new FakeServer();
        $answers = [FakeServer::json(401, ['error' => 'expired']), FakeServer::envelope([])];
        $server->routes['GET /api/v1/vms'] = function () use (&$answers) {
            return array_shift($answers);
        };
        $session = $this->connect($server);
        $this->assertSame([], $session->call(fn () => $session->api(VmsApi::class)->listVMs()));
        $this->assertSame(2, $server->tokens);
        $this->assertSame('Bearer tok2', end($server->seen)->getHeaderLine('Authorization'));
    }

    public function testASecond401IsThrownNotRetriedAgain(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::json(401, ['error' => 'expired']);
        $session = $this->connect($server);
        $this->expectException(UnauthorizedException::class);
        try {
            $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        } finally {
            $this->assertSame(2, $server->tokens);
        }
    }

    public function testATokenAboutToExpireIsReplacedBeforeTheCall(): void
    {
        $server = new FakeServer();
        $server->expiresIn = 30;
        $server->routes['GET /api/v1/vms'] = FakeServer::envelope([]);
        $session = $this->connect($server);
        $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        $this->assertSame(2, $server->tokens);
        $this->assertSame('Bearer tok2', end($server->seen)->getHeaderLine('Authorization'));
    }

    public function testAFreshTokenIsReused(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::envelope([]);
        $session = $this->connect($server);
        $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        $this->assertSame(1, $server->tokens);
    }

    public function testWaitTaskPollsUntilDoneAndReturnsTheTask(): void
    {
        $server = new FakeServer();
        $answers = [$this->task('running'), $this->task('running'), $this->task('done', 'ok')];
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = function () use (&$answers) {
            return array_shift($answers);
        };
        $task = $this->connect($server)->waitTask(self::TASK_ID, 5.0, 0.0);
        $this->assertSame('done', $task->getStatus());
        $this->assertSame('ok', $task->getOutcome());
        $this->assertCount(3, $server->requestsTo('/api/v1/tasks/' . self::TASK_ID));
    }

    public function testWaitTaskAcceptsATaskRef(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = $this->task('done', 'ok');
        $server->routes['POST /api/v1/vms'] = FakeServer::envelope(['task_id' => self::TASK_ID, 'vm_id' => 'vm1'], 202);
        $session = $this->connect($server);
        $ref = $session->call(fn () => $session->api(VmsApi::class)->createVM(
            new CreateVMRequest(['name' => 'web', 'vcpus' => 1, 'memory_mb' => 512])
        ));
        $this->assertSame(self::TASK_ID, $session->waitTask($ref, 5.0, 0.0)->getId());
    }

    public function testWaitTaskAcceptsATask(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = $this->task('done', 'ok');
        $session = $this->connect($server);
        $task = $session->call(fn () => $session->api(TasksApi::class)->getTask(self::TASK_ID));
        $this->assertSame(self::TASK_ID, $session->waitTask($task, 5.0, 0.0)->getId());
    }

    public function testWaitTaskTreatsAWarningAsSuccess(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = $this->task('done', 'warning', 'pending reboot');
        $this->assertSame('warning', $this->connect($server)->waitTask(self::TASK_ID, 5.0, 0.0)->getOutcome());
    }

    public function testWaitTaskThrowsTaskFailedWithTheTaskMessage(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = $this->task('failed', 'error', 'no capacity');
        try {
            $this->connect($server)->waitTask(self::TASK_ID, 5.0, 0.0);
            $this->fail('expected TaskFailedException');
        } catch (TaskFailedException $e) {
            $this->assertSame('no capacity', $e->getMessage());
            $this->assertSame(self::TASK_ID, $e->getTask()->getId());
        }
    }

    public function testWaitTaskWithoutAMessageStillSaysWhichTaskFailed(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = $this->task('failed');
        try {
            $this->connect($server)->waitTask(self::TASK_ID, 5.0, 0.0);
            $this->fail('expected TaskFailedException');
        } catch (TaskFailedException $e) {
            $this->assertStringContainsString(self::TASK_ID, $e->getMessage());
        }
    }

    public function testWaitTaskThrowsAfterTheTimeoutWhenItKeepsRunning(): void
    {
        $server = new FakeServer();
        $polls = 0;
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = function () use (&$polls) {
            $this->assertLessThan(100, ++$polls, 'waitTask kept polling past its timeout');
            return $this->task('running');
        };
        try {
            $this->connect($server)->waitTask(self::TASK_ID, 0.05, 0.01);
            $this->fail('expected a timeout');
        } catch (UruException $e) {
            $this->assertNull($e->getStatus());
            $this->assertStringContainsString(self::TASK_ID, $e->getMessage());
            $this->assertStringContainsString('still running', $e->getMessage());
        }
    }

    public function testWaitTaskThrowsAFailedPoll(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = FakeServer::json(404, ['error' => 'no such task']);
        $this->expectException(NotFoundException::class);
        $this->connect($server)->waitTask(self::TASK_ID, 5.0, 0.0);
    }

    /** @return \Closure(\Psr\Http\Message\RequestInterface): Response */
    private function pagesOf(int $count, ?int $clamp = null): \Closure
    {
        $items = array_map(fn ($i) => ['uuid' => (string) $i, 'name' => "vm$i"], range(0, $count - 1));
        return function ($request) use ($items, $clamp) {
            parse_str($request->getUri()->getQuery(), $q);
            $limit = $clamp === null ? (int) $q['limit'] : min((int) $q['limit'], $clamp);
            return FakeServer::envelope(array_slice($items, (int) ($q['offset'] ?? 0), $limit));
        };
    }

    /** @return list<int> */
    private function offsetsAsked(FakeServer $server): array
    {
        return array_map(function ($r) {
            parse_str($r->getUri()->getQuery(), $q);
            return (int) $q['offset'];
        }, $server->requestsTo('/api/v1/vms'));
    }

    private function listVms(Session $session, int $pageSize): \Generator
    {
        return $session->paginate(fn (int $limit, int $offset) => $session->api(VmsApi::class)->listVMs(null, $limit, $offset), $pageSize);
    }

    public function testPaginateWalksEveryPageAndStopsOnAnEmptyOne(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = $this->pagesOf(5);
        $names = [];
        foreach ($this->listVms($this->connect($server), 2) as $vm) {
            $names[] = $vm->getName();
        }
        $this->assertSame(['vm0', 'vm1', 'vm2', 'vm3', 'vm4'], $names);
        $this->assertSame([0, 2, 4, 5], $this->offsetsAsked($server));
    }

    public function testPaginateAsksAgainAfterAnExactlyFullLastPage(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = $this->pagesOf(4);
        $this->assertCount(4, iterator_to_array($this->listVms($this->connect($server), 2), false));
        $this->assertSame([0, 2, 4], $this->offsetsAsked($server));
    }

    public function testPaginateLosesNothingWhenTheServerClampsThePageSize(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = $this->pagesOf(5, 2);
        $all = iterator_to_array($this->listVms($this->connect($server), 100), false);
        $this->assertSame(['vm0', 'vm1', 'vm2', 'vm3', 'vm4'], array_map(fn ($vm) => $vm->getName(), $all));
        $this->assertSame([0, 2, 4, 5], $this->offsetsAsked($server));
    }

    public function testPaginateGivesUpOnAServerThatIgnoresOffset(): void
    {
        $server = new FakeServer();
        $asked = 0;
        $server->routes['GET /api/v1/vms'] = function () use (&$asked) {
            $this->assertLessThan(50, ++$asked, 'paginate kept asking a server that ignores offset');
            return FakeServer::envelope([['uuid' => 'a', 'name' => 'x'], ['uuid' => 'b', 'name' => 'y']]);
        };
        $pages = $this->listVms($this->connect($server), 2);
        try {
            iterator_to_array($pages, false);
            $this->fail('expected UruException');
        } catch (UruException $e) {
            $this->assertStringContainsString('ignored offset', $e->getMessage());
        }
        $this->assertCount(2, $this->offsetsAsked($server));
    }

    public function testPaginateIsLazy(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = $this->pagesOf(6);
        $session = $this->connect($server);
        $pages = $this->listVms($session, 3);
        $this->assertCount(0, $server->requestsTo('/api/v1/vms'));
        $pages->current();
        $this->assertCount(1, $server->requestsTo('/api/v1/vms'));
    }

    public function testPaginateOfAnEmptyListYieldsNothing(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::envelope([]);
        $session = $this->connect($server);
        $this->assertSame([], iterator_to_array($this->listVms($session, 100)));
    }

    public function testTlsIsVerifiedUnlessToldOtherwise(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/vms'] = FakeServer::envelope([]);
        $session = $this->connect($server);
        $session->call(fn () => $session->api(VmsApi::class)->listVMs());
        $this->assertCount(2, $server->options);
        foreach ($server->options as $options) {
            $this->assertTrue($options['verify']);
        }

        $off = new FakeServer();
        Uru::connect(self::BASE, 'a', 'b', ['handler' => $off, 'verify' => false]);
        $this->assertFalse($off->options[0]['verify']);
    }

    public function testApiBuildsAGeneratedApiClassOnTheSessionsConnection(): void
    {
        $server = new FakeServer();
        $server->routes['GET /api/v1/tasks/' . self::TASK_ID] = $this->task('done', 'ok');
        $session = $this->connect($server);
        $this->assertInstanceOf(TasksApi::class, $session->api(TasksApi::class));
        $envelope = $session->api(TasksApi::class)->getTask(self::TASK_ID);
        $this->assertSame('done', $envelope->getData()->getStatus());
    }
}
