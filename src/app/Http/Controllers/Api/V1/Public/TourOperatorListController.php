<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Models\TourOperator\TourOperator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TourOperatorListController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $operators = TourOperator::query()->withoutGlobalScopes()
            ->where('is_active', '=', true)
            ->get()->pluck('name', 'id')->toArray();

        return response()->json(['data' => $operators]);
    }
}
