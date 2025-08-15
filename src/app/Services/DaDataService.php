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
     * @throws ConnectionException|RequestException
     */
    public function suggestAddressFromInput(string $query, string $url = '/suggest/address'): array
    {
        $response = $this->httpClient
            ->post(static::getSuggestionsUrl().$url, [
                'query' => $query,
                'count' => 5,
            ])
            ->throw(fn ($response) => throw new RuntimeException($response->json('message'), $response->json('status') ?? 500))
            ->json();

        $formattedResponse = [];

        if (! empty($response['suggestions'])) {
            $formattedResponse = array_map(fn ($item): array => [
                'value' => data_get($item, 'value'),
                'region' => data_get($item, 'data.region').' '.data_get($item, 'data.region_type_full'),
                'city_with_type' => data_get($item, 'data.city_with_type'),
                'settlement_with_type' => data_get($item, 'data.settlement_with_type'),
                'area_with_type' => data_get($item, 'data.area_with_type'),
                'latitude' => data_get($item, 'data.geo_lat'),
                'longitude' => data_get($item, 'data.geo_lon'),
                'fias_id' => data_get($item, 'data.fias_id'),
                'fias_level' => data_get($item, 'data.fias_level'),
            ], $response['suggestions']);
        }

        if ($formattedResponse === []) {
            throw new RuntimeException('Ничего не найдено', 400);
        }

        return reset($formattedResponse);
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
