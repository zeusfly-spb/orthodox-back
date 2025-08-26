<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use Aliziodev\LaravelTaxonomy\Exceptions\DuplicateSlugException;
use Aliziodev\LaravelTaxonomy\Exceptions\MissingSlugException;
use App\Enums\TaxonomyTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaxonomyStoreRequest;
use App\Http\Resources\TaxonomyResource;
use App\Models\ReferenceTaxonomy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class TaxonomyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $collection = ReferenceTaxonomy::query()->paginate($request->query('per_page', 15));

        return TaxonomyResource::collection($collection);
    }

    /**
     * Display a listing of the resource type tag.
     */
    public function getTags(Request $request): AnonymousResourceCollection
    {
        $collection = ReferenceTaxonomy::query()
            ->where('type', TaxonomyTypes::TAG->value)
            ->orderBy('title')
            ->get();

        return TaxonomyResource::collection($collection);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws ValidationException
     */
    public function store(TaxonomyStoreRequest $request): TaxonomyResource
    {
        try {
            $taxonomy = ReferenceTaxonomy::addTaxonomy($request->validated());
        } catch (DuplicateSlugException|MissingSlugException) {
            throw ValidationException::withMessages([
                'message' => 'Invalid Data',
            ]);
        }

        return new TaxonomyResource($taxonomy);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TaxonomyResource
    {
        $item = ReferenceTaxonomy::query()->findOrFail($id);

        return new TaxonomyResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaxonomyStoreRequest $request, string $id): TaxonomyResource
    {
        $item = ReferenceTaxonomy::query()->findOrFail($id);

        $item->update($request->validated());

        return new TaxonomyResource($item->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $item = ReferenceTaxonomy::query()->findOrFail($id);

        $item->delete();

        return response()->json(['message' => 'Deleted']);
    }

    /**
     * Restore the specified resource to storage.
     */
    public function restore(string $id): TaxonomyResource
    {
        $item = ReferenceTaxonomy::onlyTrashed()->findOrFail($id);

        $item->restore();

        return new TaxonomyResource($item);
    }

    /**
     * Remove the specified resource forever.
     */
    public function delete(string $id): JsonResponse
    {
        $item = ReferenceTaxonomy::onlyTrashed()->findOrFail($id);

        $item->forceDelete();

        return response()->json(['message' => 'Deleted permanently']);
    }
}
