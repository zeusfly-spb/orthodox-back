<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\User;

use App\Enums\Roles;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) auth()->user()?->hasRole(Roles::SYSTEM_ADMIN);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'min:2', 'max:255'],
            'full_name' => ['nullable', 'string', 'min:3', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:100',
                Rule::unique('users', 'email')
                    ->ignore($this->route()?->parameter('user'), 'id'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:40'],
            'company_name' => ['nullable', 'string', 'min:3', 'max:255'],
            'company_inn' => ['nullable', 'string', 'min:9', 'max:12'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Не указано имя',
            'name.min' => 'Поле должно превышать 2 символа',
            'name.max' => 'Поле не должно превышать 255 символов',
            'full_name.required' => 'Не указано полное имя',
            'full_name.min' => 'Поле должно превышать 3 символа',
            'full_name.max' => 'Поле не должно превышать 255 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'email.unique' => 'Такой email уже существует',
            'password.required' => 'Не указан пароль',
            'password.min' => 'Пароль должен превышать 3 символа',
            'password.max' => 'Пароль не должен превышать 40 символов',
            'company_name.required' => 'Не указано имя компании',
            'company_name.min' => 'Поле должно превышать 3 символа',
            'company_name.max' => 'Поле не должно превышать 255 символов',
            'company_inn.required' => 'Не указан ИНН компании',
            'company_inn.min' => 'Поле должно превышать 9 символа',
            'company_inn.max' => 'Поле не должно превышать 12 символов',
        ];
    }
}
