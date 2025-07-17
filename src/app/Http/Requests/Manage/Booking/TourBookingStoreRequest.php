<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourBookingStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tour_id' => ['required', 'numeric',
                Rule::exists('tours', 'id')
                    ->where('tour_operator_id', $this->user()->tourOperator->id)
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'customers' => ['required', 'array', 'min:1'],
            'description' => ['nullable', 'string', 'max:500'],
            'json_attributes' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tour_id.required' => 'Не указан тур',
            'tour_id.exists' => 'Тур не найден',
            'description.max' => 'Поле не должно превышать 500 символов',
            'customers.required' => 'Не указан заказчик',
            'customers.min' => 'Не указан заказчик',
            'numeric' => 'Поле должно быть числом',
            'array' => 'Поле должно быть массивом',
            'string' => 'Поле должно быть строкой',
            'date' => 'Поле должно быть датой',
        ];
    }
}
