<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankAccountStoreRequest extends FormRequest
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
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'digits:20'],
            'bank_name' => ['required', 'string', 'max:255'],
            'bank_bik' => ['required', 'digits:9'],
            'correspondent_account' => ['required', 'digits:20'],
            'bank_inn' => ['required', 'digits_between:10,12'],
            'bank_kpp' => ['required', 'digits:9'],
            'bank_okpo' => ['nullable', 'digits_between:8,10'],
            'bank_ogrn' => ['nullable', 'digits_between:13,15'],
            'bank_swift' => ['nullable', 'digits_between:8,11'],
            'bank_city' => ['nullable', 'string', 'max:100'],
            'bank_address' => ['nullable', 'string', 'max:255'],
            'is_default' => ['sometimes', 'boolean'],
            'currency' => ['nullable', 'string', 'size:3'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Поле :attribute обязательно для заполнения.',
            'digits' => 'Поле :attribute должно содержать ровно :digits цифр.',
            'digits_between' => 'Поле :attribute должно содержать от :min до :max цифр.',
            'max' => 'Поле :attribute не должно превышать :max символов.',
            'integer' => 'Поле :attribute должно быть целым числом.',
            'boolean' => 'Поле :attribute должно быть true или false.',
            'size' => 'Поле :attribute должно быть длиной :size символа.',

            'attributes' => [
                'account_holder' => 'Имя владельца счета',
                'account_number' => 'Номер счета',
                'bank_name' => 'Название банка',
                'bank_bik' => 'БИК банка',
                'correspondent_account' => 'Корреспондентский счет',
                'bank_inn' => 'ИНН банка',
                'bank_kpp' => 'КПП банка',
                'bank_okpo' => 'ОКПО банка',
                'bank_ogrn' => 'ОГРН банка',
                'bank_swift' => 'SWIFT банка',
                'bank_city' => 'Город банка',
                'bank_address' => 'Адрес банка',
                'is_default' => 'Счет по умолчанию',
                'currency' => 'Валюта',
                'description' => 'Комментарий',
            ],
        ];
    }
}
