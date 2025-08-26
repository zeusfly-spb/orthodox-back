<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Tour;

use App\Models\ReferenceTaxonomy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourStoreRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $tourOperatorId = $this->user()->tourOperator->id;

        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'route' => ['nullable', 'string', 'min:3', 'max:255'],
            'duration' => ['nullable', 'numeric', 'min:1'],
            'price' => ['nullable', 'numeric'],
            'seats' => ['nullable', 'numeric'],
            'date' => ['nullable', 'date'],
            'time' => ['nullable', 'time'],
            'day_count' => ['nullable', 'numeric'],
            'night_count' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string', 'max:1500'],
            'parameters' => ['nullable', 'array'],
            'parameters.*' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($tourOperatorId): void {
                    $type = str_replace('parameters.', '', $attribute);

                    $isType = str_starts_with($type, 'tour');

                    $exists = ReferenceTaxonomy::query()
                        ->where('id', $value)
                        ->where('type', $type)
                        ->where('tour_operator_id', $tourOperatorId)
                        ->exists();

                    if (! $exists || ! $isType) {
                        $fail("Выбранная категория {$type} не найдена или неприменима");
                    }
                },
            ],
            'points' => ['nullable', 'array'],
            'points.*.entity_id' => [
                'required',
                'integer',
                Rule::exists('entities', 'id')
                    ->where('tour_operator_id', $tourOperatorId)
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Не указано имя',
            'title.min' => 'Значение должно превышать :min символа',
            'title.max' => 'Значение не должно превышать :max символов',
            'route.required' => 'Не указан маршрут',
            'route.min' => 'Значение должно превышать :min символа',
            'route.max' => 'Значение не должно превышать :max символов',
            'description.max' => 'Значение не должно превышать :max символов',
            'string' => 'Значение должно быть строкой',
            'numeric' => 'Значение должно быть числом',
            'date' => 'Значение должно быть датой',
            'array' => 'Значение должно быть массивом',
            'parameters.*.required' => 'Необходимо выбрать значение',
            'parameters.*.integer' => 'Значение должно быть числом',
            'points.*.entity_id.integer' => 'Значение должно быть числом',
            'points.*.entity_id.exists' => 'Неверное значение',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('parameters')) {
            $parameters = array_map(fn ($value): int => (int) $value, $this->input('parameters'));
            $this->merge(['parameters' => $parameters]);
        }
    }
}
