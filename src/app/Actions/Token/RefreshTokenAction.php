<?php

declare(strict_types=1);

namespace App\Actions\Token;

use App\Contracts\JwtTokenAuthenticatable;
use Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Token;

final readonly class RefreshTokenAction
{
    private const string CACHE_KEY = 'refresh_token_request';

    private const int CACHE_LOCK_TTL = 60;

    public function handle(Token $token, Response $response, int $maxAttempts = 1): Response
    {
        $payload = $this->getTokenPayload($token);
        $subjectType = data_get($payload, 'type');
        $subject = $this->resolveSubjectFromToken($payload);
        $cacheKey = self::CACHE_KEY.':'.$subjectType.':'.$subject->id;
        $cacheLockKey = self::CACHE_KEY.'_lock:'.$subjectType.':'.$subject->id;

        $lock = Cache::lock($cacheLockKey, self::CACHE_LOCK_TTL);

        try {
            if (! $lock->get() || RateLimiter::tooManyAttempts($cacheKey, $maxAttempts)) {
                abort(Response::HTTP_TOO_MANY_REQUESTS, 'Server busy');
            }

            RateLimiter::hit($cacheKey);

            return $this->setAuthenticationHeader($response, $this->getRefreshedToken());
        } finally {
            $lock->release();
        }
    }

    private function setAuthenticationHeader(Response $response, string $token): Response
    {
        $response->headers->set('Authorization', 'Bearer '.$token);
        $response->headers->set('Access-Control-Expose-Headers', 'Authorization');
        $response->setStatusCode(Response::HTTP_FORBIDDEN);

        return $response;
    }

    private function getRefreshedToken(): ?string
    {
        try {
            $token = JWTAuth::parseToken()->refresh();
        } catch (JWTException|Throwable $e) {
            abort(Response::HTTP_UNAUTHORIZED, $e->getMessage());
        }

        return $token;
    }

    private function getTokenPayload(Token $token): array
    {
        return JWTAuth::manager()->getJWTProvider()->decode($token);
    }

    private function resolveSubjectFromToken(array $payload): JwtTokenAuthenticatable
    {
        $id = data_get($payload, 'sub');
        $type = data_get($payload, 'type');
        $modelClass = config("jwt.model_map.{$type}");

        if (! $id || ! $type || ! class_exists($modelClass)) {
            abort(Response::HTTP_UNAUTHORIZED, 'Token invalid');
        }

        $authenticatable = $modelClass::findForJwt($id);

        if (! $authenticatable) {
            abort(Response::HTTP_UNAUTHORIZED, 'Token invalid');
        }

        return $authenticatable;
    }
}
