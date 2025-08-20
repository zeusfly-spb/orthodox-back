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
            'data' => $this->daDataService->suggestAddressFromInput(data_get($validated, 'address'), 7),
        ]);
    }
}
