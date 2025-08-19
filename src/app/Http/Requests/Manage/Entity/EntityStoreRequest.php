<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Entity;

use App\Models\ReferenceTaxonomy;
use Illuminate\Foundation\Http\FormRequest;

class EntityStoreRequest extends FormRequest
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
        $tourOperatorId = $this->user()->tourOperator->id;

        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'type' => ['nullable', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'parameters' => ['nullable', 'array'],
            'parameters.entityType' => ['required', 'integer'],
            'parameters.*' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($tourOperatorId): void {
                    $type = str_replace('parameters.', '', $attribute);

                    $isType = str_starts_with($type, 'entity');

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
            'requisite' => ['nullable', 'array'],
            'requisite.legal_name' => ['nullable', 'string', 'max:255'],
            'requisite.description' => ['nullable', 'string', 'max:1500'],
            'requisite.inn' => ['nullable', 'digits_between:10,12'],
            'requisite.ogrn' => ['nullable', 'digits_between:13,15'],
            'requisite.kpp' => ['nullable', 'digits:9'],
            'requisite.okpo' => ['nullable', 'digits_between:8,10'],
            'requisite.legal_address' => ['nullable', 'string', 'max:255'],
            'requisite.real_address' => ['nullable', 'string', 'max:255'],
            'requisite.postal_address' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Не указано название',
            'title.min' => 'Поле должно превышать 3 символа',
            'title.max' => 'Поле не должно превышать 255 символов',
            'type.required' => 'Не указан тип',
            'type.min' => 'Поле должно превышать 3 символа',
            'type.max' => 'Поле не должно превышать 255 символов',
            'description.max' => 'Поле не должно превышать 1500 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'phone.required' => 'Не указан телефон',
            'phone.max' => 'Поле не должно превышать 100 символов',
            'requisite.*.inn.required' => 'Не указан ИНН',
            'requisite.*.ogrn.required' => 'Не указан ОГРН',
            'requisite.*.kpp.required' => 'Не указан КПП',
            'requisite.*.okpo.required' => 'Не указан ОКПО',
            'requisite.*.legal_address.required' => 'Не указан юридический адрес',
            'requisite.*.legal_address.max' => 'Юридический адрес не должен превышать 255 символов',
            'requisite.*.real_address.required' => 'Не указан фактический адрес',
            'requisite.*.real_address.max' => 'Фактический адрес не должен превышать 255 символов',
            'string' => 'Поле должно быть строкой',
            'digits_between' => 'Поле должно содержать от :min до :max цифр.',
            'array' => 'Поле должно быть массивом',
            'numeric' => 'Поле должно быть числом',
            'parameters.*.required' => 'Необходимо выбрать значение',
            'parameters.*.integer' => 'Значение должно быть числом',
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
