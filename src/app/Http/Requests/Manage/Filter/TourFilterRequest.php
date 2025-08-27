<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Filter;

use Illuminate\Foundation\Http\FormRequest;

class TourFilterRequest extends FormRequest
{
    /**
     * Get validation rules
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public static function getRules(): array
    {
        return [
            'filter' => ['nullable', 'array', 'min:1', 'max:30'],
            'filter.price' => ['nullable', 'array', 'min:1', 'max:2'],
            'filter.price.min' => ['nullable', 'integer', 'min:1', 'gt:0'],
            'filter.price.max' => ['nullable', 'integer', 'min:1', 'gte:filter.price.min'],
            'filter.duration' => ['nullable', 'array', 'min:1', 'max:2'],
            'filter.duration.min' => ['nullable', 'integer', 'min:1', 'gt:0'],
            'filter.duration.max' => ['nullable', 'integer', 'min:1', 'gte:filter.duration.min'],
            'filter.customers' => ['nullable', 'array', 'min:1', 'max:2'],
            'filter.customers.min' => ['nullable', 'integer', 'min:1', 'gt:0'],
            'filter.customers.max' => ['nullable', 'integer', 'min:1', 'gte:filter.customers.min'],
            'filter.dates' => ['nullable', 'array', 'min:1', 'max:2'],
            'filter.dates.min' => ['nullable', 'date'],
            'filter.dates.max' => ['nullable', 'date'], // 'regex:/^\d{4}-\d{2}-\d{2}$/'
        ];
    }

    /**
     * Get validation messages
     *
     * @return array<string, string>
     */
    public static function getMessages(): array
    {
        return [
            'gt' => 'Значение :attribute должно быть больше :value',
            'gte' => 'Значение :attribute должно быть больше :value',
            'integer' => 'Значение :attribute должно быть числом',
            'array' => 'Значение :attribute должно быть массивом',
            'string' => 'Значение :attribute должно быть строкой',
            'date' => 'Значение :attribute должно быть датой',
        ];
    }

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
        return static::getRules();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return static::getMessages();
    }
}
