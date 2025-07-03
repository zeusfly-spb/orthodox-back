<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Tour;

use Illuminate\Foundation\Http\FormRequest;

class TourOperatorStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'type' => ['nullable', 'string', 'min:3', 'max:255'],
            'inn' => ['nullable', 'numeric', 'min:10', 'max:12'],
            'ogrn' => ['nullable', 'string', 'max:255'],
            'kpp' => ['nullable', 'string', 'max:255'],
            'okpo' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1500'],
            'legal_address' => ['nullable', 'string', 'max:255'],
            'real_address' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Не указано имя',
            'name.string' => 'Поле должно быть строкой',
            'name.min' => 'Поле должно превышать 3 символа',
            'name.max' => 'Поле не должно превышать 255 символов',
            'type.required' => 'Не указан тип',
            'type.string' => 'Поле должно быть строкой',
            'type.min' => 'Поле должно превышать 3 символа',
            'type.max' => 'Поле не должно превышать 255 символов',
            'inn.required' => 'Не указан ИНН',
            'inn.numeric' => 'Поле должно быть числом',
            'inn.min' => 'Поле должно превышать 9 символов',
            'inn.max' => 'Поле не должно превышать 12 символов',
            'ogrn.required' => 'Не указан тип',
            'ogrn.string' => 'Поле должно быть строкой',
            'ogrn.max' => 'Поле не должно превышать 255 символов',
            'kpp.required' => 'Не указан тип',
            'kpp.string' => 'Поле должно быть строкой',
            'kpp.max' => 'Поле не должно превышать 255 символов',
            'okpo.required' => 'Не указан тип',
            'okpo.string' => 'Поле должно быть строкой',
            'okpo.max' => 'Поле не должно превышать 255 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'phone.required' => 'Не указан телефон',
            'phone.string' => 'Поле должно быть строкой',
            'phone.max' => 'Email не должен превышать 100 символов',
            'description.max' => 'Поле не должно превышать 1500 символов',
            'legal_address.required' => 'Не указан юридический адрес',
            'legal_address.string' => 'Юридический адрес должен быть строкой',
            'legal_address.max' => 'Юридический адрес не должен превышать 255 символов',
            'real_address.required' => 'Не указан фактический адрес',
            'real_address.string' => 'Фактический адрес должен быть строкой',
            'real_address.max' => 'Фактический адрес не должен превышать 255 символов',
        ];
    }
}
