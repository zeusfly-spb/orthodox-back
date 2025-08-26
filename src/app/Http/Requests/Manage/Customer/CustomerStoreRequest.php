<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
{
    /**
     * Get customer validation rules
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public static function getCustomerRules(): array
    {
        return [
            'firstname' => ['required', 'string', 'min:3', 'max:255'],
            'lastname' => ['required', 'string', 'min:3', 'max:255'],
            'patronymic' => ['nullable', 'string', 'min:3', 'max:255'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
            'passport_series' => ['nullable', 'digits:4'],
            'passport_number' => ['nullable', 'digits:6'],
            'passport_unit_name' => ['nullable', 'string', 'max:255'],
            'passport_unit_code' => ['nullable', 'string', 'max:255'],
            'passport_issue_date' => ['nullable', 'date'],
            'passport_birth_date' => ['nullable', 'date'],
            'passport_birth_place' => ['nullable', 'string', 'max:255'],
            'passport_address' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:255'],
            'snils' => ['nullable', 'digits:11'],
        ];
    }

    /**
     * Get customer validation messages
     *
     * @return array<string, string>
     */
    public static function getCustomerMessages(): array
    {
        return [
            'firstname.required' => 'Не указано имя',
            'firstname.min' => 'Значение должно превышать :min символа',
            'firstname.max' => 'Значение не должно превышать :max символов',
            'lastname.required' => 'Не указана фамилия',
            'lastname.min' => 'Значение должно превышать :min символа',
            'lastname.max' => 'Значение не должно превышать :max символов',
            'patronymic.required' => 'Не указано отчество',
            'patronymic.min' => 'Значение должно превышать :min символа',
            'patronymic.max' => 'Значение не должно превышать :max символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать :max символов',
            'phone.required' => 'Не указан телефон',
            'phone.max' => 'Телефон не должен превышать :max символов',
            'passport_series.digits' => 'Значение должно содержать :digits цифры',
            'passport_number.digits' => 'Значение должно содержать :digits цифр',
            'passport_unit_name.required' => 'Не указано кем выдан',
            'passport_unit_code.required' => 'Не указан код подразделения',
            'passport_issue_date.required' => 'Не указана дата выдачи',
            'passport_birth_date.required' => 'Не указана дата рождения',
            'passport_birth_place.required' => 'Не указано место рождения',
            'passport_address.required' => 'Не указан адрес',
            'gender.required' => 'Не указан пол',
            'gender.max' => 'Значение не должно превышать :max символов',
            'snils.digits' => 'Значение должно содержать :digits цифр',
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
        return static::getCustomerRules();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return static::getCustomerMessages();
    }
}
