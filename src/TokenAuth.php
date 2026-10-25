<?php

declare(strict_types=1);

namespace Uru\Sdk;

use GuzzleHttp\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Uru\Sdk\Exception\UruException;

/** Fetches the service account's access token, and a new one when it expires or a call answers 401. */
final class TokenAuth
{
    /** A token this close to its expiry is replaced before the call that would use it. */
    private const EXPIRY_MARGIN = 60.0;

    private string $token = '';
    private float $expires = -INF;

    public function __construct(
        private readonly ClientInterface $http,
        private readonly string $tokenUrl,
        private readonly string $clientId,
        private readonly string $clientSecret,
    ) {
    }

    public function bearer(): string
    {
        if (self::now() >= $this->expires - self::EXPIRY_MARGIN) {
            $this->fetch();
        }
        return 'Bearer ' . $this->token;
    }

    public function invalidate(): void
    {
        $this->expires = -INF;
    }

    /** Guzzle's retry decider: a 401 on the first attempt gets one retry with a new token. */
    public function retryOn401(int $retries, RequestInterface $request, ?ResponseInterface $response, ?\Throwable $error): bool
    {
        if ($retries > 0 || $response === null || $response->getStatusCode() !== 401) {
            return false;
        }
        $this->invalidate();
        return true;
    }

    private function fetch(): void
    {
        $response = $this->http->request('POST', $this->tokenUrl, [
            'auth' => [$this->clientId, $this->clientSecret],
            'form_params' => ['grant_type' => 'client_credentials'],
            'http_errors' => false,
        ]);
        $body = (string) $response->getBody();
        if ($response->getStatusCode() !== 200) {
            throw UruException::forStatus($response->getStatusCode(), $body);
        }
        $token = json_decode($body, true);
        $this->token = $token['access_token'];
        $this->expires = self::now() + (float) ($token['expires_in'] ?? 3600);
    }

    private static function now(): float
    {
        return hrtime(true) / 1e9;
    }
}
