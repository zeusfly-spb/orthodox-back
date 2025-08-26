<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Entity;

use App\Contracts\Services\EntityServiceInterface;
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
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Throwable;

class EntityController extends Controller
{
    public function __construct(private readonly EntityServiceInterface $entityService)
    {
        //
    }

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
        /** @var User $user */
        $user = Auth::user();

        $model = $this->entityService->createOrUpdateModel($request->validated(), $request->all(), $user->tourOperator);

        return new EntityResource($model);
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
        /** @var User $user */
        $user = Auth::user();

        $model = Entity::query()->findOrFail($id);

        $model = $this->entityService->createOrUpdateModel($request->validated(), $request->all(), $user->tourOperator, $model);

        return new EntityResource($model);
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
}
