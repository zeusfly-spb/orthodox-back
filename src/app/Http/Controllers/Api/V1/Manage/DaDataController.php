<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Services\DaDataService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DaDataController extends Controller
{
    protected DaDataService $daDataService;

    public function __construct()
    {
        $this->daDataService = resolve(DaDataService::class);
    }

    /**
     * @throws ConnectionException|RequestException
     */
    public function suggestAddress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address' => 'string|max:255',
        ]);

        return response()->json([
            'data' => $this->daDataService->suggestAddressFromString(data_get($validated, 'address'), 5),
        ]);
    }

    /**
     * @throws ConnectionException|RequestException
     */
    public function suggestAddressFromLatLng(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => 'required|numeric|max:255',
            'lon' => 'required|numeric|max:255',
            'radius' => 'nullable|numeric|max:100',
            'count' => 'nullable|numeric|max:10',
        ]);

        $lat = (float) data_get($validated, 'lat');
        $lon = (float) data_get($validated, 'lon');
        $radius = (int) data_get($validated, 'radius', 50);
        $count = (int) data_get($validated, 'count', 5);

        return response()->json([
            'data' => $this->daDataService->suggestAddressFromGeoPoint($lat, $lon, $radius, $count),
        ]);
    }
}
