<?php

declare(strict_types=1);

namespace Uru\Sdk\Tests;

use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;

/** A stand-in control plane used as a Guzzle handler: counts token requests and answers routes. */
final class FakeServer
{
    public int $tokens = 0;
    public int $expiresIn = 3600;
    public bool $rejectToken = false;
    /** @var array<string, Response|callable> */
    public array $routes = [];
    /** @var list<RequestInterface> */
    public array $seen = [];
    /** @var list<array> the Guzzle options of each request */
    public array $options = [];

    public function __invoke(RequestInterface $request, array $options)
    {
        $this->seen[] = $request;
        $this->options[] = $options;
        if ($request->getUri()->getPath() === '/oauth2/token') {
            $this->tokens++;
            if ($this->rejectToken) {
                return Create::promiseFor(self::json(401, ['error' => 'invalid_client']));
            }
            return Create::promiseFor(self::json(200, [
                'access_token' => 'tok' . $this->tokens,
                'token_type' => 'Bearer',
                'expires_in' => $this->expiresIn,
            ]));
        }
        $answer = $this->routes[$request->getMethod() . ' ' . $request->getUri()->getPath()];
        return Create::promiseFor(is_callable($answer) ? $answer($request) : $answer);
    }

    public static function json(int $status, mixed $body): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($body));
    }

    public static function envelope(mixed $data, int $status = 200): Response
    {
        return self::json($status, ['data' => $data]);
    }

    /** @return list<RequestInterface> */
    public function requestsTo(string $path): array
    {
        return array_values(array_filter($this->seen, fn ($r) => $r->getUri()->getPath() === $path));
    }
}
