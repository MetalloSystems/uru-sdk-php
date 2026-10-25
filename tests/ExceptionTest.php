<?php

declare(strict_types=1);

namespace Uru\Sdk\Tests;

use PHPUnit\Framework\TestCase;
use Uru\Sdk\Exception\ConflictException;
use Uru\Sdk\Exception\ForbiddenException;
use Uru\Sdk\Exception\InvalidException;
use Uru\Sdk\Exception\LockedException;
use Uru\Sdk\Exception\NotFoundException;
use Uru\Sdk\Exception\TaskFailedException;
use Uru\Sdk\Exception\UnauthorizedException;
use Uru\Sdk\Exception\UnlicensedException;
use Uru\Sdk\Exception\UruException;

final class ExceptionTest extends TestCase
{
    /** @return array<string, array{int, class-string<UruException>}> */
    public static function statuses(): array
    {
        return [
            '401' => [401, UnauthorizedException::class],
            '402' => [402, UnlicensedException::class],
            '403' => [403, ForbiddenException::class],
            '404' => [404, NotFoundException::class],
            '409' => [409, ConflictException::class],
            '422' => [422, InvalidException::class],
            '423' => [423, LockedException::class],
            '400' => [400, UruException::class],
            '500' => [500, UruException::class],
            '502' => [502, UruException::class],
        ];
    }

    /** @dataProvider statuses */
    public function testForStatusPicksTheClassOfTheStatus(int $status, string $class): void
    {
        $e = UruException::forStatus($status, '{"error": "nope"}');
        $this->assertSame($class, get_class($e));
        $this->assertSame($status, $e->getStatus());
        $this->assertSame($status, $e->getCode());
        $this->assertSame('nope', $e->getMessage());
        $this->assertSame('{"error": "nope"}', $e->getBody());
    }

    public function testEveryClassIsAUruException(): void
    {
        foreach ([
            UnauthorizedException::class, UnlicensedException::class, ForbiddenException::class,
            NotFoundException::class, ConflictException::class, InvalidException::class,
            LockedException::class, TaskFailedException::class,
        ] as $class) {
            $this->assertTrue(is_subclass_of($class, UruException::class), $class);
        }
    }

    public function testABodyThatIsNotTheEnvelopeFallsBackToTheStatus(): void
    {
        $e = UruException::forStatus(502, '<html>bad gateway</html>');
        $this->assertSame('HTTP 502', $e->getMessage());
        $this->assertSame('<html>bad gateway</html>', $e->getBody());
    }

    public function testJsonWithoutAStringErrorFallsBackToTheStatus(): void
    {
        $this->assertSame('HTTP 500', UruException::forStatus(500, '{"data": 1}')->getMessage());
        $this->assertSame('HTTP 500', UruException::forStatus(500, '[1]')->getMessage());
        $this->assertSame('HTTP 500', UruException::forStatus(500, '{"error": 7}')->getMessage());
        $this->assertSame('HTTP 500', UruException::forStatus(500, '7')->getMessage());
    }

    public function testTaskFailedCarriesTheTaskAndHasNoStatus(): void
    {
        $task = new \stdClass();
        $e = new TaskFailedException($task, 'disk full');
        $this->assertSame($task, $e->getTask());
        $this->assertNull($e->getStatus());
        $this->assertSame('disk full', $e->getMessage());
    }

    public function testThePreviousExceptionIsKept(): void
    {
        $previous = new \RuntimeException('x');
        $this->assertSame($previous, UruException::forStatus(404, '{}', $previous)->getPrevious());
    }
}
