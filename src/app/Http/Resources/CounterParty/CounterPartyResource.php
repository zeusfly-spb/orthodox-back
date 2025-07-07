<?php

declare(strict_types=1);

namespace App\Http\Resources\CounterParty;

use App\Http\Resources\BankAccountResource;
use App\Http\Resources\LegalRequisiteResource;
use App\Http\Resources\Tour\TourOperatorResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property bool|null $is_active
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class CounterPartyResource extends JsonResource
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
            'name' => $this->resource->name,
            'type' => $this->resource->type,
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'description' => $this->resource->description,
            'json_attributes' => $this->resource->json_attributes,
            'is_active' => $this->resource->is_active,
            'requisite' => new LegalRequisiteResource($this->whenLoaded('legalRequisite')),
            'accounts' => BankAccountResource::collection($this->whenLoaded('bankAccounts')),
            'operator' => new TourOperatorResource($this->whenLoaded('tourOperator')),
            'uploads' => $this->whenLoaded('uploads'),
            'created_at' => $this->resource->created_at?->toDateTimeString(),
            'updated_at' => $this->resource->updated_at?->toDateTimeString(),
            'deleted_at' => $this->resource->deleted_at ? Carbon::parse($this->deleted_at)->format('Y-m-d H:i:s') : null,
        ];
    }
}
