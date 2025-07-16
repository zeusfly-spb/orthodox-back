<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Partners;

use App\Http\Controllers\Controller;
use App\Http\Requests\Upload\UploadFileRequest;
use App\Http\Requests\Upload\UploadImageRequest;
use App\Models\CounterParty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CounterPartyUploadController extends Controller
{
    /**
     * Get an uploaded images from the resource.
     */
    public function getImages(Request $request, string $id): JsonResponse
    {
        $model = CounterParty::query()->with('images')->firstOrFail();

        return response()->json($model->images);
    }

    /**
     * Get an uploaded files from the resource.
     */
    public function getFiles(Request $request, string $id): JsonResponse
    {
        $model = CounterParty::query()->with('uploads')->firstOrFail();

        return response()->json($model->uploads);
    }

    /**
     * Add an uploaded image to the resource.
     */
    public function uploadImage(UploadImageRequest $request, string $id): JsonResponse
    {
        $model = CounterParty::query()->findOrFail($id);

        $validated = $request->validated();
        $images = $request->file('images');

        $uploadedImages = $model->addImages($images, $validated['gallery'] ?? 'default', [
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_featured' => $validated['is_featured'] ?? false,
        ]);

        return response()->json($uploadedImages);
    }

    /**
     * Add an uploaded file to the resource.
     */
    public function uploadFile(UploadFileRequest $request, string $id): JsonResponse
    {
        $model = CounterParty::query()->findOrFail($id);

        $validated = $request->validated();
        $files = $request->file('files');

        $uploadedFiles = $model->storeUploads($files, $validated['collection'] ?? 'default', $validated['custom_properties'] ?? []);

        return response()->json($uploadedFiles);
    }
}
