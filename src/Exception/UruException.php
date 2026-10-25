<?php

declare(strict_types=1);

namespace Uru\Sdk\Exception;

/** An API call or a task failed. The status is the HTTP status, null when there was none. */
class UruException extends \RuntimeException
{
    public function __construct(string $message, private readonly ?int $status = null, private readonly string $body = '', ?\Throwable $previous = null)
    {
        parent::__construct($message, $status ?? 0, $previous);
    }

    /** The exception for a failed response. 400 and 5xx are a plain UruException. */
    public static function forStatus(int $status, string $body, ?\Throwable $previous = null): self
    {
        $class = match ($status) {
            401 => UnauthorizedException::class,
            402 => UnlicensedException::class,
            403 => ForbiddenException::class,
            404 => NotFoundException::class,
            409 => ConflictException::class,
            422 => InvalidException::class,
            423 => LockedException::class,
            default => self::class,
        };
        return new $class(self::messageOf($status, $body), $status, $body, $previous);
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    private static function messageOf(int $status, string $body): string
    {
        $decoded = json_decode($body, true);
        $message = is_array($decoded) ? ($decoded['error'] ?? null) : null;
        return is_string($message) ? $message : "HTTP $status";
    }
}
