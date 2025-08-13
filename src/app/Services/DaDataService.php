<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class DaDataService
{
    private int $timeout = 10;

    private readonly ?PendingRequest $httpClient;

    public function __construct()
    {
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => 'Token '.static::getApiKey(),
        ];

        if (static::getSecretKey() !== null) {
            $headers['X-Secret'] = static::getSecretKey();
        }

        $this->httpClient = Http::withHeaders($headers)->timeout($this->timeout);
    }

    /**
     * @throws ConnectionException
     */
    public function geoCodeAddress(string $address): array
    {
        $response = $this->httpClient->post(static::getGeoCodingUrl(), [$address]);

        $responseArr = $response->json();

        $firstElement = reset($responseArr);

        return [
            'lat' => data_get($firstElement, 'geo_lat'),
            'lon' => data_get($firstElement, 'geo_lon'),
        ];
    }

    protected static function getApiKey(): ?string
    {
        return config('services.dadata.api_key');
    }

    protected static function getSecretKey(): ?string
    {
        return config('services.dadata.secret_key');
    }

    protected static function getGeoCodingUrl(): ?string
    {
        return config('services.dadata.geo_coding_url');
    }
}
