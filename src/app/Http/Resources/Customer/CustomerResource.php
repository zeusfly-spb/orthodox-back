<?php

declare(strict_types=1);

namespace App\Http\Resources\Customer;

use App\Http\Resources\Tour\TourBookingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $firstname
 * @property string $lastname
 * @property string|null $patronymic
 * @property string $email
 * @property string $phone
 * @property string $description
 * @property array $json_attributes
 * @property string $passport_series
 * @property string $passport_number
 * @property string|null $passport_issue_date
 * @property string|null $passport_unit_name
 * @property string|null $passport_unit_code
 * @property string|null $passport_birth_date
 * @property string|null $passport_birth_place
 * @property string|null $passport_address
 * @property string $gender
 * @property string $snils
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'patronymic' => $this->patronymic,
            'email' => $this->email,
            'phone' => $this->phone,
            'description' => $this->description,
            'json_attributes' => $this->json_attributes,

            'passport_series' => $this->passport_series,
            'passport_number' => $this->passport_number,
            'passport_issue_date' => $this->passport_issue_date,
            'passport_unit_name' => $this->passport_unit_name,
            'passport_unit_code' => $this->passport_unit_code,
            'passport_birth_date' => $this->passport_birth_date,
            'passport_birth_place' => $this->passport_birth_place,
            'passport_address' => $this->passport_address,
            'gender' => $this->gender,
            'snils' => $this->snils,

            'bookings' => TourBookingResource::collection($this->whenLoaded('bookings')),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->whenNotNull($this->deleted_at),

            //            'passport' => [
            //                'series' => $this->passport_series,
            //                'number' => $this->passport_number,
            //                'issue_date' => $this->passport_issue_date,
            //                'unit_name' => $this->passport_unit_name,
            //                'unit_code' => $this->passport_unit_code,
            //                'birth_date' => $this->passport_birth_date,
            //                'birth_place' => $this->passport_birth_place,
            //                'address' => $this->passport_address,
            //            ],
        ];
    }
}
