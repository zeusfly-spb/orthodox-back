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
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Throwable;

class EntityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Entity::class)
            ->with(array_filter(Entity::RELATIONS, static fn (string $val): bool => $val !== 'bankAccounts'))
            ->allowedFilters([
                AllowedFilter::exact('entityType.id'),
                AllowedFilter::partial('entityType.title'),
                AllowedFilter::partial('entityType.slug'),
                AllowedFilter::exact('tags.slug'),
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
     *
     * @throws Throwable
     */
    public function store(EntityStoreRequest $request): EntityResource
    {
        $validated = $request->validated();
        $storeData = Arr::except($validated, Entity::REQUEST_EXCEPTS);
        $parameters = data_get($validated, 'parameters', []);
        $tags = data_get($validated, 'tags', []);
        $requisite = data_get($validated, 'requisite', []);
        $lat = data_get($validated, 'latitude');
        $lng = data_get($validated, 'longitude');

        /** @var User $user */
        $user = Auth::user();
        $modelId = null;

        DB::transaction(function () use ($storeData, $parameters, $tags, $requisite, $lat, $lng, $user, &$modelId): void {
            /** @var Entity $model */
            $model = $user->tourOperator->entities()->create($storeData);
            $this->syncParameters($model, [...$parameters, ...$tags]);
            if ($lat && $lng) {
                $model->storeGeoLocation((float) $lat, (float) $lng);
            }
            $model->legalRequisite()->updateOrCreate([], [...$requisite, ...['legal_name' => data_get($requisite, 'legal_name', $model->getAttribute('title'))]]);
            $modelId = $model->getKey();
        });

        $freshModel = Entity::with(Entity::RELATIONS)->findOrFail($modelId);

        return new EntityResource($freshModel);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): EntityResource
    {
        $model = Entity::query()->with(Entity::RELATIONS)->findOrFail($id);

        return new EntityResource($model);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(EntityStoreRequest $request, string $id): EntityResource
    {
        $model = Entity::query()->findOrFail($id);

        $validated = $request->validated();
        $storeData = Arr::except($validated, Entity::REQUEST_EXCEPTS);
        $parameters = data_get($validated, 'parameters', []);
        $tags = data_get($validated, 'tags', []);
        $requisite = data_get($validated, 'requisite', []);
        $lat = data_get($validated, 'latitude');
        $lng = data_get($validated, 'longitude');

        DB::transaction(function () use ($storeData, $parameters, $tags, $requisite, $lat, $lng, $model): void {
            $model->update($storeData);
            $this->syncParameters($model, [...$parameters, ...$tags]);
            if ($lat && $lng) {
                $model->storeGeoLocation((float) $lat, (float) $lng);
            }
            $model->legalRequisite()->updateOrCreate([], [...$requisite, ...['legal_name' => data_get($requisite, 'legal_name', $model->getAttribute('title'))]]);
        });

        $freshModel = Entity::with(Entity::RELATIONS)->findOrFail($model->getKey());

        return new EntityResource($freshModel);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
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
