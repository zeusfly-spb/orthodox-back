<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\CounterParty;

use Illuminate\Foundation\Http\FormRequest;

class CounterPartyStoreRequest extends FormRequest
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
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1500'],
            'json_attributes' => ['nullable', 'array'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Не указано имя',
            'name.min' => 'Значение должно превышать 3 символа',
            'name.max' => 'Значение не должно превышать 255 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'phone.required' => 'Не указан телефон',
            'phone.max' => 'Телефон не должен превышать 100 символов',
            'description.max' => 'Значение не должно превышать 1500 символов',
            'string' => 'Значение :attribute должно быть строкой',
            'boolean' => 'Значение :attribute должно быть true/false',
            'array' => 'Значение :attribute должно быть массивом',
            'date' => 'Значение :attribute должно быть датой',
        ];
    }
}
