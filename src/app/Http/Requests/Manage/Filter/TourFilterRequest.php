<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Filter;

use Illuminate\Contracts\Validation\Validator;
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
            'filter.price.min' => ['nullable', 'integer', 'gt:0'],
            'filter.price.max' => ['nullable', 'integer', 'gt:0'],
            'filter.duration' => ['nullable', 'array', 'min:1', 'max:2'],
            'filter.duration.min' => ['nullable', 'integer', 'gt:0'],
            'filter.duration.max' => ['nullable', 'integer', 'gt:0'],
            'filter.customers' => ['nullable', 'array', 'min:1', 'max:2'],
            'filter.customers.min' => ['nullable', 'integer', 'gt:0'],
            'filter.customers.max' => ['nullable', 'integer', 'gt:0'],
            'filter.dates' => ['nullable', 'array', 'min:1', 'max:2'],
            'filter.dates.min' => ['nullable', 'date'],
            'filter.dates.max' => ['nullable', 'date'],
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
            'min' => 'Значение :attribute должно быть больше :min',
            'max' => 'Значение :attribute не должно быть больше :max',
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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator): void {
            $this->validateRange('price', $validator);
            $this->validateRange('duration', $validator);
            $this->validateRange('customers', $validator);
            $this->validateDateRange('dates', $validator);
        });
    }

    protected function validateRange(string $field, Validator $validator): void
    {
        $data = $this->input("filter.{$field}");

        if (isset($data['min']) && isset($data['max']) && $data['max'] < $data['min']) {
            $validator->errors()->add(
                "filter.{$field}.max",
                "Максимальное значение {$field} не может быть меньше минимального"
            );
        }
    }

    protected function validateDateRange(string $field, Validator $validator): void
    {
        $data = $this->input("filter.{$field}");

        if (isset($data['min']) && isset($data['max'])) {
            $minTimestamp = strtotime($data['min']);
            $maxTimestamp = strtotime($data['max']);

            if ($maxTimestamp < $minTimestamp) {
                $validator->errors()->add(
                    "filter.{$field}.max",
                    "Максимальное значение {$field} не может быть меньше минимального"
                );
            }
        }
    }
}
