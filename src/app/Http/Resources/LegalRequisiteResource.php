<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $title
 * @property string $type
 * @property string $description
 * @property array $json_attributes
 * @property string $legal_name
 * @property string $opf_short
 * @property string|null $inn
 * @property string|null $ogrn
 * @property string|null $kpp
 * @property string|null $kpp_date
 * @property string|null $okpo
 * @property string|null $legal_address
 * @property string|null $real_address
 * @property string|null $postal_address
 * @property string|null $email
 * @property string|null $phone
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class LegalRequisiteResource extends JsonResource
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
            'title' => $this->resource->title,
            'type' => $this->resource->type,
            'description' => $this->resource->description,
            'json_attributes' => $this->resource->json_attributes,
            'legal_name' => $this->resource->legal_name,
            'opf_short' => $this->resource->opf_short,
            'inn' => $this->resource->inn,
            'ogrn' => $this->resource->ogrn,
            'ogrn_date' => $this->resource->ogrn_date,
            'kpp' => $this->resource->kpp,
            'okpo' => $this->resource->okpo,
            'legal_address' => $this->resource->legal_address,
            'real_address' => $this->resource->real_address,
            'postal_address' => $this->resource->postal_address,
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            // 'created_at' => $this->resource->created_at?->toDateTimeString(),
            // 'updated_at' => $this->resource->updated_at?->toDateTimeString(),
            // 'deleted_at' => $this->resource->deleted_at ? Carbon::parse($this->resource->deleted_at)->format('Y-m-d H:i:s') : null,
        ];
    }
}
