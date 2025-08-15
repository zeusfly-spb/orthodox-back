<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DaDataService
{
    protected const int CACHE_TTL = 60 * 3;

    protected int $timeout = 10;

    protected readonly ?PendingRequest $httpClient;

    public function __construct()
    {
        $headers = [
            'Authorization' => 'Token '.static::getApiKey(),
            'X-Secret' => static::getSecretKey(),
        ];

        $this->httpClient = Http::acceptJson()->withHeaders($headers)->timeout($this->timeout);
    }

    /**
     * @return array{lat: ?float, lon: ?float}
     *
     * @throws ConnectionException|RequestException
     */
    public function geoCodeAddress(string $address, string $url = '/address'): array
    {
        // Проверяем кэш
        $cacheKey = hash('sha256', $address);

        $cachedData = Cache::get($cacheKey);

        if ($cachedData) {
            return $cachedData;
        }

        $response = $this->httpClient
            ->post(static::getCleanUrl().$url, [$address])
            ->throw(fn ($response) => throw new RuntimeException($response->json('message'), $response->json('status') ?? 500))
            ->json();

        $firstElement = reset($response);

        $coordinates = [
            'latitude' => data_get($firstElement, 'geo_lat'),
            'longitude' => data_get($firstElement, 'geo_lon'),
        ];

        // Сохраняем в кэш
        Cache::put($cacheKey, $coordinates, static::CACHE_TTL);

        return $coordinates;
    }

    protected static function getApiKey(): ?string
    {
        return config('services.dadata.api_key');
    }

    protected static function getSecretKey(): ?string
    {
        return config('services.dadata.secret_key');
    }

    protected static function getCleanUrl(): ?string
    {
        return config('services.dadata.clean_url');
    }

    protected static function getSuggestionsUrl(): ?string
    {
        return config('services.dadata.suggestions_url');
    }
}
