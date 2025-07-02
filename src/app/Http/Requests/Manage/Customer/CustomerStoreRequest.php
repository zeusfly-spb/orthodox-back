<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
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
            'name' => ['nullable', 'string', 'min:3', 'max:255'],
            'firstname' => ['required', 'string', 'min:3', 'max:255'],
            'lastname' => ['required', 'string', 'min:3', 'max:255'],
            'patronymic' => ['nullable', 'string', 'min:3', 'max:255'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
            'passport_series' => ['required', 'digits:4'],
            'passport_number' => ['required', 'digits:6'],
            'passport_unit_name' => ['nullable', 'string', 'max:255'],
            'passport_unit_code' => ['nullable', 'string', 'max:255'],
            'passport_issue_date' => ['nullable', 'date'],
            'passport_birth_date' => ['nullable', 'date'],
            'passport_birth_place' => ['nullable', 'string', 'max:255'],
            'passport_address' => ['nullable', 'string', 'max:255'],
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
            'firstname.required' => 'Не указано имя',
            'firstname.string' => 'Поле должно быть строкой',
            'firstname.min' => 'Поле должно превышать 3 символа',
            'firstname.max' => 'Поле не должно превышать 255 символов',
            'lastname.required' => 'Не указана фамилия',
            'lastname.string' => 'Поле должно быть строкой',
            'lastname.min' => 'Поле должно превышать 3 символа',
            'lastname.max' => 'Поле не должно превышать 255 символов',
            'patronymic.required' => 'Не указано отчество',
            'patronymic.string' => 'Поле должно быть строкой',
            'patronymic.min' => 'Поле должно превышать 3 символа',
            'patronymic.max' => 'Поле не должно превышать 255 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'phone.required' => 'Не указан телефон',
            'phone.string' => 'Поле должно быть строкой',
            'phone.max' => 'Email не должен превышать 100 символов',
            'passport_series.digits' => 'Поле должно содержать 4 цифры',
            'passport_number.digits' => 'Поле должно содержать 6 цифр',
            'passport_unit_name.required' => 'Не указано кем выдан',
            'passport_unit_name.string' => 'Поле должно быть строкой',
            'passport_unit_code.required' => 'Не указан код подразделения',
            'passport_unit_code.string' => 'Поле должно быть строкой',
            'passport_issue_date.required' => 'Не указана дата выдачи',
            'passport_issue_date.date' => 'Поле должно быть датой',
            'passport_birth_date.required' => 'Не указана дата рождения',
            'passport_birth_date.date' => 'Поле должно быть датой',
            'passport_birth_place.required' => 'Не указано место рождения',
            'passport_birth_place.string' => 'Поле должно быть строкой',
            'passport_address.required' => 'Не указан адрес',
            'passport_address.string' => 'Поле должно быть строкой',
        ];
    }
}
