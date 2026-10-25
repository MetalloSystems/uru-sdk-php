<?php

declare(strict_types=1);

namespace Uru\Sdk;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;

final class Uru
{
    private const API_PATH = '/api/v1';

    /**
     * Signs in as a service account and returns the connection.
     *
     * $url is the control plane's address, such as https://uru.example.com. Wrong credentials throw
     * UnauthorizedException here.
     *
     * Options: verify (bool or CA bundle path, default true), timeout (seconds, default 30) and handler (a Guzzle
     * handler replacing the network, for tests).
     *
     * @param array{verify?: bool|string, timeout?: float, handler?: callable} $options
     */
    public static function connect(string $url, string $clientId, string $clientSecret, array $options = []): Session
    {
        $url = rtrim($url, '/');
        $common = [
            'verify' => $options['verify'] ?? true,
            'timeout' => $options['timeout'] ?? 30.0,
        ];
        $handler = $options['handler'] ?? null;

        $tokenHttp = new Client($common + ['handler' => HandlerStack::create($handler)]);
        $auth = new TokenAuth($tokenHttp, $url . '/oauth2/token', $clientId, $clientSecret);
        $auth->bearer();

        $stack = HandlerStack::create($handler);
        // The retry sits outside the header, so a retried request gets the new token.
        $stack->push(Middleware::retry([$auth, 'retryOn401'], static fn () => 0));
        $stack->push(Middleware::mapRequest(
            static fn (RequestInterface $request) => $request->withHeader('Authorization', $auth->bearer())
        ));

        return new Session(new Client($common + ['handler' => $stack]), $url . self::API_PATH);
    }
}
