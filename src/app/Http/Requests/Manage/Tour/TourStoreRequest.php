<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Tour;

use App\Enums\TaxonomyTypes;
use App\Enums\TourServiceTypes;
use App\Models\Entity\Entity;
use App\Models\ReferenceTaxonomy;
use App\Models\Tour\Tour;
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
            'template_id' => ['nullable', 'integer',
                Rule::exists(Tour::getModel()->getTable(), 'id')
                    ->where(fn ($q) => $q->whereNull(Tour::TEMPLATE_KEY)->where('is_template', true)),
            ],
            'is_template' => ['nullable', 'boolean'],
            'title' => ['required_without:template_id', 'string', 'min:3', 'max:255'],
            'route' => ['nullable', 'string', 'min:3', 'max:255'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'gt:0'],
            'seats' => ['nullable', 'integer'],
            'date' => ['nullable', 'date'],
            'date_start' => ['nullable', 'date'],
            'date_end' => ['nullable', 'date'],
            'time' => ['nullable', 'date_format:H:i'],
            'day_count' => ['nullable', 'integer'],
            'night_count' => ['nullable', 'integer'],
            'travel_time' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['nullable', 'integer', 'min:1', 'max:4'],
            'comfort' => ['nullable', 'integer', 'min:1', 'max:4'],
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
            'tags' => ['nullable', 'array'],
            'tags.*' => [
                'required',
                'integer',
                Rule::exists(ReferenceTaxonomy::getModel()->getTable(), 'id')
                    ->where('tour_operator_id', $tourOperatorId)
                    ->where('type', TaxonomyTypes::TAG->value),
            ],
            'days' => ['nullable', 'array'],
            'days.*.description' => ['required', 'string', 'max:1500'],
            'notes' => ['nullable', 'array'],
            'notes.*.content' => ['required', 'string', 'max:1500'],
            'services' => ['nullable', 'array'],
            'services.*.type' => ['required', 'string', Rule::in(TourServiceTypes::getValues())],
            'services.*.entity_id' => [
                'nullable',
                'integer',
                Rule::exists(Entity::getModel()->getTable(), 'id')
                    ->where('tour_operator_id', $tourOperatorId)
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'entities' => ['nullable', 'array'],
            'entities.*.entity_id' => [
                'required',
                'integer',
                Rule::exists(Entity::getModel()->getTable(), 'id')
                    ->where('tour_operator_id', $tourOperatorId)
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'points' => ['nullable', 'array'],
            'points.*.entity_id' => [
                'nullable',
                'integer',
                Rule::exists(Entity::getModel()->getTable(), 'id')
                    ->where('tour_operator_id', $tourOperatorId)
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'points.*.title' => ['nullable', 'required_without:points.*.entity_id', 'string', 'max:255'],
            'points.*.latitude' => ['nullable', 'required_without:points.*.entity_id', 'numeric'],
            'points.*.longitude' => ['nullable', 'required_without:points.*.entity_id', 'numeric'],
            'points.*.description' => ['nullable', 'string', 'max:1500'],
            'points.*.address' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $tourServiceTypes = implode(', ', TourServiceTypes::getValues());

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
            'integer' => 'Значение должно быть числом',
            'date' => 'Значение должно быть датой',
            'time' => 'Значение должно быть временем',
            'array' => 'Значение должно быть массивом',
            'max' => 'Значение не должно превышать :max символов',
            'gt' => 'Значение должно быть больше :value',
            'required' => 'Значение не должно быть пустым',
            'entities.*.entity_id.integer' => 'Значение должно быть числом',
            'entities.*.entity_id.exists' => 'Неверное значение',
            'points.*.entity_id.integer' => 'Значение должно быть числом',
            'points.*.entity_id.exists' => 'Неверное значение',
            'points.*.title.required_without' => 'Необходимо указать значение',
            'points.*.latitude.required_without' => 'Необходимо указать значение',
            'points.*.longitude.required_without' => 'Необходимо указать значение',
            'parameters.*.required' => 'Необходимо выбрать значение',
            'parameters.*.integer' => 'Значение должно быть числом',
            'tags.*.integer' => 'Значение :attribute должно быть числом',
            'tags.*.exists' => 'Неверное :attribute значение',
            'services.*.type.required' => 'Необходимо указать тип',
            'services.*.type.in' => 'Допустимые значения типа: '.$tourServiceTypes,
            'services.*.entity_id.integer' => 'Значение должно быть числом',
            'services.*.entity_id.exists' => 'Неверное значение',
            'days.*.description.required' => 'Необходимо описание',
            'notes.*.content.required' => 'Необходимо содержание',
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

        $this->merge(['is_template' => false]);
    }
}
