<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DaDataService
{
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
    public function suggestAddressFromString(string $query, int $count = 5, string $url = '/suggest/address'): array
    {
        $response = $this->httpClient
            ->post(static::getSuggestionsUrl().$url, [
                'query' => $query,
                'count' => $count,
            ])
            ->throw(fn ($response) => throw new RuntimeException($response->json('message'), $response->json('status') ?? 500))
            ->json();

        return static::formatResponseArray(data_get($response, 'suggestions', []));
    }

    /**
     * @throws ConnectionException|RequestException
     */
    public function suggestAddressFromGeoPoint(float $lat, float $lon, int $radius = 50, int $count = 5, string $url = '/geolocate/address'): array
    {
        $response = $this->httpClient
            ->post(static::getSuggestionsUrl().$url, [
                'lat' => $lat,
                'lon' => $lon,
                'radius_meters' => $radius,
                'count' => $count,
            ])
            ->throw(fn ($response) => throw new RuntimeException($response->json('message'), $response->json('status') ?? 500))
            ->json();

        return static::formatResponseArray(data_get($response, 'suggestions', []));
    }

    /**
     * @return array|array[]
     */
    protected static function formatResponseArray(array $suggestions): array
    {
        $formattedResponse = [];

        if ($suggestions !== []) {
            $formattedResponse = array_map(fn ($item): array => [
                'value' => data_get($item, 'value'),
                'latitude' => data_get($item, 'data.geo_lat'),
                'longitude' => data_get($item, 'data.geo_lon'),
                'postal_code' => data_get($item, 'data.postal_code'),
                'country' => data_get($item, 'data.country'),
                'region' => data_get($item, 'data.region'),
                'region_with_type' => data_get($item, 'data.region_with_type'),
                'city' => data_get($item, 'data.city'),
                'city_with_type' => data_get($item, 'data.city_with_type'),
                'street' => data_get($item, 'data.street'),
                'street_with_type' => data_get($item, 'data.street_with_type'),
                'house' => data_get($item, 'data.house'),
                'house_type' => data_get($item, 'data.house_type'),
                'flat' => data_get($item, 'data.flat'),
                'flat_type' => data_get($item, 'data.flat_type'),
                'area' => data_get($item, 'data.area'),
                'area_with_type' => data_get($item, 'data.area_with_type'),
                'settlement' => data_get($item, 'data.settlement'),
                'settlement_with_type' => data_get($item, 'data.settlement_with_type'),
            ], $suggestions);
        }

        if ($formattedResponse === []) {
            throw new RuntimeException('Ничего не найдено', 404);
        }

        return $formattedResponse;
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
