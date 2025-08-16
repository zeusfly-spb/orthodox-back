<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Http\Resources\Role\RoleResource;
use App\Http\Resources\Tour\TourOperatorResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $uuid
 * @property string|null $email_verified_at
 * @property string $email
 * @property string $name
 * @property string $full_name
 * @property string $phone
 * @property string $avatar
 * @property array $settings
 * @property array $json_attributes
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class UserResource extends JsonResource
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
            // 'uuid' => $this->uuid,
            'email_verified' => ! is_null($this->email_verified_at),
            'email' => $this->email,
            'name' => $this->name,
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'avatar' => $this->avatar,
            'settings' => $this->settings,
            'json_attributes' => $this->json_attributes,
            'deleted_at' => $this->deleted_at ? Carbon::parse($this->deleted_at)->format('Y-m-d H:i:s') : null,
            'roles' => RoleResource::collection($this->whenLoaded('roles')),
            'tour_operator' => new TourOperatorResource($this->whenLoaded('tourOperator')),
        ];
    }
}
