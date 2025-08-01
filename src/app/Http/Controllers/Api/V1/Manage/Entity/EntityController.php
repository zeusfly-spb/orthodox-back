<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Entity;

use App\Enums\EntityTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Entity\EntityStoreRequest;
use App\Http\Resources\EntityResource;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\TaxonomyResource;
use App\Models\Entity\Entity;
use App\Models\ReferenceTaxonomy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class EntityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Entity::class)
            ->with([
                'taxonomies',
                'legalRequisite',
                'bankAccounts',
                'geoLocation',
                'geoArea',
                'uploads',
                'images',
            ]
            )
            ->allowedFilters([
                AllowedFilter::exact('entityType.id'),
                AllowedFilter::partial('entityType.title'),
                AllowedFilter::partial('entityType.slug'),
                'title',
                'type',
                'inn',
                'ogrn',
                'kpp',
                'okpo',
                'email',
                'phone',
                'legal_address',
                'real_address',
            ])
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate($request->query('per_page', 15));

        return new PaginatedResourceWrapper(EntityResource::collection($collection));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EntityStoreRequest $request): EntityResource
    {
        $item = Entity::query()->create($request->validated());

        return new EntityResource($item);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): EntityResource
    {
        $item = Entity::query()->with([
            'taxonomies',
            'legalRequisite',
            'bankAccounts',
            'geoLocation',
            'geoArea',
            'uploads',
            'images',
        ])->findOrFail($id);

        return new EntityResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EntityStoreRequest $request, string $id): EntityResource
    {
        $item = Entity::query()->findOrFail($id);

        $item->update($request->validated());

        return new EntityResource($item->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $item = Entity::query()->findOrFail($id);

        $item->delete();

        return response()->json(['message' => 'Deleted']);
    }

    /**
     * Display available parameters of the resource.
     */
    public function getParameters(Request $request): AnonymousResourceCollection
    {
        $collection = ReferenceTaxonomy::query()
            ->with('children', fn ($query) => $query->orderBy('title'))
            ->whereNull('parent_id')
            ->whereIn('type', EntityTypes::getValues())
            ->get();

        return TaxonomyResource::collection($collection);
    }

    /**
     * Sync parameters of the resource.
     */
    protected function syncParameters(Entity $model, ?array $parameters): void
    {
        if ($parameters === null || $parameters === []) {
            return;
        }

        $model->syncTaxonomies(array_values($parameters));
    }
}
