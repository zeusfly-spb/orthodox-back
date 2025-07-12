<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string $name
 * @property string $type
 * @property string $description
 * @property int|null $parent_id
 * @property array|null $meta
 * @property int|null $sort_order
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class TaxonomyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title ?? $this->resource->name,
            'slug' => $this->resource->slug,
            'type' => $this->resource->type,
            'description' => $this->resource->description,
            'parent_id' => $this->resource->parent_id,
            'meta' => $this->resource->meta,
            'sort_order' => $this->resource->sort_order,
            // 'tour_operator_id' => $this->resource->tour_operator_id,

            //            'nested' => [
            //                'lft' => $this->resource->lft,
            //                'rgt' => $this->resource->rgt,
            //                'depth' => $this->resource->depth,
            //            ],

            'parent' => $this->whenLoaded('parent', fn (): TaxonomyResource => new self($this->resource->parent)),
            'children' => $this->whenLoaded('children', fn () => self::collection($this->resource->children)),
        ];
    }
}
