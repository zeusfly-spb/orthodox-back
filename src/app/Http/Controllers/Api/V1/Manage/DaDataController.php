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
    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function geoCodeAddress(Request $request): JsonResponse
    {
        $DaDataService = resolve(DaDataService::class);

        return response()->json([
            'data' => $DaDataService->geoCodeAddress($request->input('address')),
        ]);
    }
}
