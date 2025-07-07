<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $account_holder
 * @property string $account_number
 * @property string $description
 * @property array $json_attributes
 * @property string $bank_name
 * @property int|null $bank_bik
 * @property int|null $correspondent_account
 * @property int|null $bank_inn
 * @property string|null $bank_kpp
 * @property string|null $bank_okpo
 * @property string|null $bank_ogrn
 * @property string|null $bank_swift
 * @property string|null $bank_city
 * @property string|null $bank_address
 * @property bool $is_default
 * @property string $currency
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class BankAccountResource extends JsonResource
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
            'account_holder' => $this->resource->account_holder,
            'account_number' => $this->resource->account_number,
            'bank_name' => $this->resource->bank_name,
            'bank_bik' => $this->resource->bank_bik,
            'correspondent_account' => $this->resource->correspondent_account,
            'bank_inn' => $this->resource->bank_inn,
            'bank_kpp' => $this->resource->bank_kpp,
            'bank_okpo' => $this->resource->bank_okpo,
            'bank_ogrn' => $this->resource->bank_ogrn,
            'bank_swift' => $this->resource->bank_swift,
            'bank_city' => $this->resource->bank_city,
            'bank_address' => $this->resource->bank_address,
            'is_default' => $this->resource->is_default,
            'currency' => $this->resource->currency,
            'description' => $this->resource->description,
        ];
    }
}
