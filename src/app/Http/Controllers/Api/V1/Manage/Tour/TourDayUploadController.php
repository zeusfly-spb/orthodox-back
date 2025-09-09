<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Upload\UploadImageRequest;
use App\Models\Tour\Tour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TourDayUploadController extends Controller
{
    /**
     * Get an uploaded images from the resource.
     */
    public function getImages(Request $request, string $tourId, string $dayId): JsonResponse
    {
        $tour = Tour::query()->with('days.images')->findOrFail($tourId);

        $model = $tour->days()->findOrFail($dayId);

        return response()->json($model->images);
    }

    /**
     * Add an uploaded image to the resource.
     */
    public function uploadImage(UploadImageRequest $request, string $tourId, string $dayId): JsonResponse
    {
        $tour = Tour::query()->findOrFail($tourId);

        $model = $tour->days()->findOrFail($dayId);

        $validated = $request->validated();
        $images = $request->file('images');

        $uploadedImages = $model->addImages($images, $validated['gallery'] ?? 'default', [
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_featured' => $validated['is_featured'] ?? false,
        ]);

        return response()->json($uploadedImages);
    }
}
